<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\ChatThread;
use App\Models\Lab;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatAndRoleController extends Controller
{
    public function userChat()
    {
        $user = Auth::user();

        if ($user->role === 'pengajar') {
            $latestThread = ChatThread::with(['messages.sender', 'instructor'])
                ->where('user_id', $user->id)
                ->latest('last_message_at')
                ->first();

            if (! $latestThread) {
                $latestThread = ChatThread::create([
                    'user_id' => $user->id,
                    'subject' => 'Chat Pengajar ke Admin',
                    'status' => 'waiting_instructor',
                    'last_message_at' => now(),
                ])->load('messages.sender', 'instructor');
            }

            return view('seced.chat_user', compact('user', 'latestThread'));
        }

        $thread = ChatThread::firstOrCreate(
            ['user_id' => $user->id, 'status' => 'bot'],
            ['subject' => 'Asisten & Bantuan Sistem/Pengajar', 'last_message_at' => now()]
        );

        $latestThread = ChatThread::with(['messages.sender', 'instructor'])
            ->where('user_id', $user->id)
            ->latest('last_message_at')
            ->first() ?? $thread->load('messages.sender', 'instructor');

        return view('seced.chat_user', compact('user', 'latestThread'));
    }

    public function sendUserMessage(Request $request, ChatThread $thread)
    {
        abort_unless($thread->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $text = trim($validated['message']);
        $sender = Auth::user();

        ChatMessage::create([
            'chat_thread_id' => $thread->id,
            'sender_id' => $sender->id,
            'sender_type' => 'user',
            'message' => $text,
        ]);

        $thread->update(['last_message_at' => now()]);

        if ($thread->status === 'bot') {
            $reply = $this->generateBotReply($text);
            ChatMessage::create([
                'chat_thread_id' => $thread->id,
                'sender_id' => null,
                'sender_type' => 'bot',
                'message' => $reply,
            ]);
            $thread->update(['last_message_at' => now()]);
        } elseif ($sender->role === 'pengajar') {
            $adminIds = User::where('role', 'admin')->pluck('id');
            foreach ($adminIds as $adminId) {
                UserNotification::create([
                    'user_id' => $adminId,
                    'title' => 'Pesan Chat dari Pengajar',
                    'body' => "{$sender->name} mengirim pesan: \"{$text}\"",
                ]);
            }
        }

        return redirect()->route('chat.user');
    }

    public function requestInstructor(Request $request, ChatThread $thread)
    {
        abort_unless($thread->user_id === Auth::id(), 403);

        $topic = $request->input('topic', 'pengajar');
        $subject = $topic === 'admin'
            ? 'Bantuan Sistem & Chatbot (Admin)'
            : 'Bantuan Materi & Lab (Pengajar)';

        $thread->update([
            'subject' => $subject,
            'status' => 'waiting_instructor',
            'last_message_at' => now(),
        ]);

        ChatMessage::create([
            'chat_thread_id' => $thread->id,
            'sender_id' => null,
            'sender_type' => 'bot',
            'message' => $topic === 'admin'
                ? 'Permintaan bantuan seputar sistem/chatbot telah diteruskan ke Admin.'
                : 'Permintaan diskusi materi/lab telah diteruskan ke Pengajar.',
        ]);

        $targetRoles = $topic === 'admin' ? ['admin'] : ['pengajar'];
        $staffIds = User::whereIn('role', $targetRoles)->pluck('id');
        $sender = Auth::user();
        $senderRoleLabel = $sender->role === 'pengajar' ? 'Pengajar' : 'Peserta';

        foreach ($staffIds as $staffId) {
            UserNotification::create([
                'user_id' => $staffId,
                'title' => $topic === 'admin' ? 'Permintaan Bantuan ke Admin' : 'Permintaan Chat dari Peserta',
                'body' => "{$sender->name} ({$senderRoleLabel}) meminta bantuan pada thread: {$subject}.",
            ]);
        }

        return redirect()->route('chat.user')->with('success', "Permintaan diteruskan ke {$topic}.");
    }

    // --- PENGAJAR & ADMIN: PANTAU PROGRES PENGGUNA ---
    public function monitorUsersProgress()
    {
        $totalLessons = Lesson::count();
        $learners = User::where('role', 'pengguna')
            ->withCount('completedLessons')
            ->orderBy('name')
            ->get()
            ->map(function ($u) use ($totalLessons) {
                $u->progress_percent = $totalLessons > 0
                    ? (int) round(($u->completed_lessons_count / $totalLessons) * 100)
                    : 0;
                return $u;
            });

        return view('seced.instructor_progress', compact('learners', 'totalLessons'));
    }

    // --- PENGAJAR & ADMIN: BUAT MODUL, MATERI, KUIS & LAB ---
    public function createLessonForm()
    {
        $modules = Module::orderBy('sort_order')->get();
        $labs = Lab::orderBy('id')->get();
        return view('seced.instructor_lesson_create', compact('modules', 'labs'));
    }

    public function storeModule(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $lastOrder = Module::max('sort_order') ?? 0;

        $module = Module::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? 'Modul pembelajaran keamanan siber.',
            'sort_order' => $lastOrder + 1,
            'created_by' => Auth::id(),
        ]);

        if (Auth::user()->role === 'pengajar') {
            $this->notifyNewContent(
                'Modul Baru Tersedia!',
                "Pengajar baru saja mengunggah modul terbaru: {$module->title}."
            );
        }

        return back()->with('success', 'Modul baru berhasil ditambahkan.');
    }

    public function storeLesson(Request $request)
    {
        $validated = $request->validate([
            'module_id' => ['required', 'exists:modules,id'],
            'title' => ['required', 'string', 'max:150'],
            'type' => ['required', 'in:reading,video,quiz'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:300'],
            'objectives' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'code_sample' => ['nullable', 'string'],
            'safety_note' => ['nullable', 'string'],
            // Opsional: langsung buat kuis (termasuk kuis evaluasi lab)
            'create_quiz' => ['nullable', 'boolean'],
            'quiz_title' => ['nullable', 'string', 'max:150'],
            'passing_score' => ['nullable', 'integer', 'min:0', 'max:100'],
            'question' => ['nullable', 'string'],
            'option_a' => ['nullable', 'string'],
            'option_b' => ['nullable', 'string'],
            'option_c' => ['nullable', 'string'],
            'option_d' => ['nullable', 'string'],
            'correct_option' => ['nullable', 'in:A,B,C,D'],
            'explanation' => ['nullable', 'string'],
        ]);

        $lastOrder = Lesson::where('module_id', $validated['module_id'])->max('sort_order') ?? 0;

        $lesson = Lesson::create([
            'module_id' => $validated['module_id'],
            'title' => $validated['title'],
            'type' => $validated['type'],
            'duration_minutes' => $validated['duration_minutes'],
            'objectives' => $validated['objectives'] ?? null,
            'content' => $validated['content'] ?? null,
            'code_sample' => $validated['code_sample'] ?? null,
            'safety_note' => $validated['safety_note'] ?? null,
            'sort_order' => $lastOrder + 1,
            'created_by' => Auth::id(),
        ]);

        $lesson->load('module');

        if ($request->boolean('create_quiz') && ! empty($validated['question'])) {
            $quiz = Quiz::create([
                'lesson_id' => $lesson->id,
                'title' => $validated['quiz_title'] ?: "Kuis: {$lesson->title}",
                'passing_score' => $validated['passing_score'] ?? 80,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question' => $validated['question'],
                'option_a' => $validated['option_a'] ?? 'Opsi A',
                'option_b' => $validated['option_b'] ?? 'Opsi B',
                'option_c' => $validated['option_c'] ?? 'Opsi C',
                'option_d' => $validated['option_d'] ?? 'Opsi D',
                'correct_option' => $validated['correct_option'] ?? 'A',
                'explanation' => $validated['explanation'] ?? null,
                'sort_order' => 1,
            ]);
        }

        if (Auth::user()->role === 'pengajar') {
            $moduleTitle = $lesson->module->title ?? 'Modul';
            $this->notifyNewContent(
                'Materi Baru Tersedia!',
                "Pengajar baru saja mengunggah materi \"{$lesson->title}\" pada modul {$moduleTitle}."
            );
        }

        return redirect()->route('materials')->with('success', 'Materi (dan kuis bila diisi) berhasil disimpan.');
    }

    public function storeLab(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:100'],
            'duration_minutes' => ['required', 'integer', 'min:5', 'max:240'],
            'level' => ['required', 'string', 'max:50'],
            'target_host' => ['required', 'string', 'max:150'],
            'summary' => ['required', 'string'],
            'step_1_title' => ['required', 'string', 'max:150'],
            'step_1_desc' => ['required', 'string', 'max:255'],
        ]);

        Lab::create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'duration_minutes' => $validated['duration_minutes'],
            'level' => $validated['level'],
            'target_host' => $validated['target_host'],
            'summary' => $validated['summary'],
            'steps' => [
                ['title' => $validated['step_1_title'], 'desc' => $validated['step_1_desc']],
            ],
        ]);

        return redirect()->route('labs')->with('success', 'Lab simulasi baru berhasil ditambahkan.');
    }

    // --- MEJA CHAT PENGAJAR & ADMIN ---
    public function instructorDesk(Request $request)
    {
        $actor = Auth::user();

        $query = ChatThread::with(['user', 'instructor', 'messages.sender'])
            ->whereIn('status', ['waiting_instructor', 'with_instructor'])
            ->where('user_id', '!=', $actor->id)
            ->latest('last_message_at');

        if ($actor->role === 'pengajar') {
            $query->whereHas('user', function ($q) {
                $q->where('role', 'pengguna');
            })->where('subject', 'not like', '%Admin%');
        } elseif ($actor->role === 'admin') {
            $query->whereHas('user', function ($q) {
                $q->whereIn('role', ['pengguna', 'pengajar']);
            });
        }

        $threads = $query->get();
        $selectedId = $request->query('thread_id') ?? ($threads->first()?->id);
        $selectedThread = $threads->firstWhere('id', (int) $selectedId) ?? $threads->first();

        return view('seced.chat_instructor', compact('threads', 'selectedThread'));
    }

    public function replyInstructor(Request $request, ChatThread $thread)
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $responder = Auth::user();

        $thread->update([
            'instructor_id' => $responder->id,
            'status' => 'with_instructor',
            'last_message_at' => now(),
        ]);

        ChatMessage::create([
            'chat_thread_id' => $thread->id,
            'sender_id' => $responder->id,
            'sender_type' => 'instructor',
            'message' => trim($validated['message']),
        ]);

        if ($thread->user_id && $thread->user_id !== $responder->id) {
            UserNotification::create([
                'user_id' => $thread->user_id,
                'title' => 'Balasan Chat Baru',
                'body' => "{$responder->name} membalas pesanmu di ruang chat.",
            ]);
        }

        return redirect()->route('instructor.desk', ['thread_id' => $thread->id]);
    }

    // --- ADMIN PANEL ---
    public function adminPanel()
    {
        $users = User::orderByDesc('created_at')->get();
        $stats = [
            'total_users' => $users->count(),
            'pengajar' => $users->where('role', 'pengajar')->count(),
            'pengguna' => $users->where('role', 'pengguna')->count(),
            'admin' => $users->where('role', 'admin')->count(),
        ];

        return view('seced.admin', compact('users', 'stats'));
    }

    public function updateUserRole(Request $request, User $targetUser)
    {
        $validated = $request->validate([
            'role' => ['required', 'in:admin,pengajar,pengguna'],
        ]);

        $targetUser->update(['role' => $validated['role']]);

        return back()->with('success', "Role {$targetUser->name} diubah menjadi {$validated['role']}.");
    }

    private function notifyNewContent(string $title, string $body): void
    {
        $recipientIds = User::where('role', 'pengguna')
            ->where('new_content_notified', true)
            ->pluck('id');

        if ($recipientIds->isEmpty()) {
            return;
        }

        $now = now();
        $rows = $recipientIds->map(fn ($userId) => [
            'user_id' => $userId,
            'title' => $title,
            'body' => $body,
            'is_read' => false,
            'created_at' => $now,
            'updated_at' => $now,
        ])->all();

        UserNotification::insert($rows);
    }

    private function generateBotReply(string $input): string
    {
        $q = strtolower($input);

        return match (true) {
            str_contains($q, 'login') || str_contains($q, 'akun') || str_contains($q, 'error') || str_contains($q, 'sistem') =>
                "Jika terkait kendala akun, tampilan, atau alur sistem/chatbot, kamu bisa meneruskan chat ini ke Admin dengan tombol 'Hubungkan ke Admin'.",
            str_contains($q, 'port') || str_contains($q, 'nmap') =>
                "Port scanning memeriksa status port (open, closed, filtered) pada target simulasi aman. Untuk pertanyaan materi atau lab, klik 'Hubungkan ke Pengajar'.",
            str_contains($q, 'sql') || str_contains($q, 'xss') || str_contains($q, 'web') =>
                "Keamanan web membahas kerentanan seperti SQL Injection dan XSS serta pencegahannya. Klik 'Hubungkan ke Pengajar' bila ingin diskusi lebih dalam.",
            str_contains($q, 'hash') || str_contains($q, 'enkripsi') || str_contains($q, 'kripto') =>
                "Enkripsi memakai kunci dan dapat didekripsi, sedangkan hashing bersifat satu arah. Klik 'Hubungkan ke Pengajar' jika butuh bantuan materi.",
            default =>
                "Saya Asisten SecEd. Pilih 'Hubungkan ke Pengajar' untuk pertanyaan materi/kuis/lab, atau 'Hubungkan ke Admin' untuk pertanyaan sistem/chatbot.",
        };
    }
}