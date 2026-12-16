<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\ChatThread;
use App\Models\Lab;
use App\Models\LearningActivity;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class SecEdWebController extends Controller
{
    public function showLogin()
    {
        return Auth::check() ? redirect()->route('dashboard') : view('seced.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }

        return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->withInput();
    }

    public function showRegister()
    {
        return Auth::check() ? redirect()->route('dashboard') : view('seced.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => 'pengguna',
            'password' => Hash::make($validated['password']),
            'level' => 'Pemula',
            'goal' => 'Memahami dasar keamanan siber.',
            'points' => 0,
        ]);

        UserNotification::create([
            'user_id' => $user->id,
            'title' => 'Selamat datang di SecEd!',
            'body' => 'Mulai perjalanan belajar keamanan siber dari modul Dasar Cybersecurity.',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function dashboard()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $totalLessons = Lesson::count();
            $learners = User::where('role', 'pengguna')
                ->withCount('completedLessons')
                ->orderBy('name')
                ->get()
                ->map(function ($u) use ($totalLessons) {
                    $u->progress_percent = $totalLessons > 0
                        ? min(100, (int) round(($u->completed_lessons_count / $totalLessons) * 100))
                        : 0;
                    return $u;
                });

            $instructors = User::where('role', 'pengajar')->orderBy('name')->get();
            $openChatsCount = ChatThread::whereIn('status', ['waiting_instructor', 'with_instructor'])->count();

            return view('seced.admin_dashboard', compact(
                'user',
                'learners',
                'instructors',
                'totalLessons',
                'openChatsCount'
            ));
        }

        if ($user->role === 'pengajar') {
            $totalLessons = Lesson::count();
            $activeLabsCount = Lab::count();

            $students = User::where('role', 'pengguna')
                ->withCount('completedLessons')
                ->orderByDesc('points')
                ->orderBy('name')
                ->get()
                ->map(function ($student) use ($totalLessons) {
                    $student->progress_percent = $totalLessons > 0
                        ? min(100, (int) round(($student->completed_lessons_count / $totalLessons) * 100))
                        : 0;
                    return $student;
                });

            $studentCount = $students->count();
            $avgProgress = $studentCount > 0
                ? (int) round($students->avg('progress_percent'))
                : 0;

            return view('seced.dashboard', compact(
                'user',
                'students',
                'studentCount',
                'totalLessons',
                'avgProgress',
                'activeLabsCount'
            ));
        }

        $completedIds = $user->completedLessons()->pluck('lessons.id');

        $modules = Module::with('lessons')->orderBy('sort_order')->get()->map(function ($m) use ($completedIds) {
            $total = $m->lessons->count();
            $done = $m->lessons->whereIn('id', $completedIds)->count();
            $m->percent = $total > 0 ? (int) round(($done / $total) * 100) : 0;
            return $m;
        });

        $lastLesson = $user->last_lesson_id
            ? Lesson::with('module')->find($user->last_lesson_id)
            : Lesson::with('module')->first();

        $activeLabsCount = $user->labs()->wherePivot('status', 'in_progress')->count();

        return view('seced.dashboard', [
            'user' => $user,
            'completedCount' => $completedIds->count(),
            'activeLabsCount' => $activeLabsCount,
            'modules' => $modules,
            'lastLesson' => $lastLesson,
        ]);
    }

    public function instructorProgress()
    {
        $user = Auth::user();
        abort_unless(in_array($user->role, ['pengajar', 'admin'], true), 403);

        $totalLessons = Lesson::count();
        $learners = User::where('role', 'pengguna')
            ->withCount('completedLessons')
            ->orderByDesc('points')
            ->orderBy('name')
            ->get()
            ->map(function ($l) use ($totalLessons) {
                $l->progress_percent = $totalLessons > 0
                    ? min(100, (int) round(($l->completed_lessons_count / $totalLessons) * 100))
                    : 0;
                return $l;
            });

        return view('seced.instructor_progress', compact('user', 'learners', 'totalLessons'));
    }

    public function reviewMaterials(Request $request)
    {
        $user = Auth::user();
        abort_unless(in_array($user->role, ['pengajar', 'admin'], true), 403);

        $search = $request->query('q');
        $query = Module::with(['lessons' => function ($q) {
            $q->orderBy('sort_order')->latest('id');
        }])->orderBy('sort_order');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'ilike', "%{$search}%")
                  ->orWhere('description', 'ilike', "%{$search}%");
            });
        }

        $modules = $query->get();

        return view('seced.instructor_review_materials', compact('user', 'modules', 'search'));
    }

    public function materials(Request $request)
    {
        $user = Auth::user();
        $completedIds = $user ? $user->completedLessons()->pluck('lessons.id') : collect();
        $search = $request->query('q');
        $filter = $request->query('filter', 'all'); // all | in_progress | completed

        $query = Module::with('lessons')->orderBy('sort_order');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'ilike', "%{$search}%")
                  ->orWhere('description', 'ilike', "%{$search}%");
            });
        }

        $allModules = $query->get()->map(function ($m) use ($completedIds) {
            $total = $m->lessons->count();
            $done = $m->lessons->whereIn('id', $completedIds)->count();
            $m->done_count = $done;
            $m->total_count = $total;
            $m->percent = $total > 0 ? (int) round(($done / $total) * 100) : 0;
            $m->is_completed = ($total > 0 && $done === $total);
            $m->status_label = $m->is_completed ? 'Selesai' : ($done > 0 ? 'Sedang dipelajari' : 'Tersedia');
            return $m;
        });

        $counts = [
            'all' => $allModules->count(),
            'in_progress' => $allModules->where('is_completed', false)->count(),
            'completed' => $allModules->where('is_completed', true)->count(),
        ];

        $modules = match ($filter) {
            'completed' => $allModules->where('is_completed', true),
            'in_progress' => $allModules->where('is_completed', false),
            default => $allModules,
        };

        $lastLesson = ($user && $user->last_lesson_id)
            ? Lesson::with('module')->find($user->last_lesson_id)
            : null;

        return view('seced.materials', compact('user', 'modules', 'lastLesson', 'search', 'filter', 'counts'));
    }

    public function lessonDetail(Lesson $lesson)
    {
        if (! Auth::check()) {
            return redirect()->route('login')
                ->with('info', 'Silakan login atau daftar akun terlebih dahulu untuk mulai belajar dan menyimpan progres.');
        }

        $user = Auth::user();

        $lesson->load(['module.lessons', 'quiz']);
        $completedIds = $user->role === 'pengguna'
            ? $user->completedLessons()->pluck('lessons.id')->toArray()
            : [];

        $total = $lesson->module->lessons->count();
        $done = $lesson->module->lessons->whereIn('id', $completedIds)->count();
        $percent = $total > 0 ? (int) round(($done / $total) * 100) : 0;

        $prevLesson = Lesson::where('module_id', $lesson->module_id)
            ->where('sort_order', '<', $lesson->sort_order)
            ->orderByDesc('sort_order')
            ->first();

        $nextLesson = Lesson::where('module_id', $lesson->module_id)
            ->where('sort_order', '>', $lesson->sort_order)
            ->orderBy('sort_order')
            ->first();

        return view('seced.lesson', compact('user', 'lesson', 'completedIds', 'done', 'total', 'percent', 'prevLesson', 'nextLesson'));
    }

    public function completeLesson(Lesson $lesson)
    {
        $user = Auth::user();
        abort_if($user->role === 'admin', 403);

        $lesson->load('module.lessons', 'quiz');

        DB::transaction(function () use ($user, $lesson) {
            if (! $user->completedLessons()->where('lesson_id', $lesson->id)->exists()) {
                $user->completedLessons()->attach($lesson->id, ['completed_at' => now()]);
                $user->increment('points', 50);

                LearningActivity::create([
                    'user_id' => $user->id,
                    'title' => $lesson->title,
                    'category' => $lesson->module->title ?? 'Materi',
                    'activity_type' => 'Bacaan',
                    'badge_text' => 'Selesai',
                ]);
            }

            $next = Lesson::where('module_id', $lesson->module_id)
                ->where('sort_order', '>', $lesson->sort_order)
                ->orderBy('sort_order')
                ->first();

            $user->update(['last_lesson_id' => $next?->id ?? $lesson->id]);
            $this->checkAndIssueCertificate($user, $lesson->module);
        });

        if ($lesson->quiz) {
            return redirect()->route('quiz.show', $lesson->quiz->id);
        }

        $next = Lesson::where('module_id', $lesson->module_id)
            ->where('sort_order', '>', $lesson->sort_order)
            ->orderBy('sort_order')
            ->first();

        if ($next && $next->type === 'quiz' && $next->quiz) {
            return redirect()->route('quiz.show', $next->quiz->id);
        }

        return $next
            ? redirect()->route('lesson.show', $next->id)->with('success', 'Materi selesai! +50 Poin.')
            : redirect()->route('materials')->with('success', 'Selamat! Seluruh materi pada modul ini selesai.');
    }

    public function showQuiz(Quiz $quiz)
    {
        $user = Auth::user();
        abort_if($user->role === 'admin', 403);

        $quiz->load('questions', 'lesson.module');
        return view('seced.quiz', compact('user', 'quiz'));
    }

    public function submitQuiz(Request $request, Quiz $quiz)
    {
        $user = Auth::user();
        abort_if($user->role === 'admin', 403);

        $quiz->load('questions', 'lesson.module');

        $answers = $request->input('answers', []);
        $total = $quiz->questions->count();
        $correct = 0;
        $details = [];

        foreach ($quiz->questions as $idx => $q) {
            $chosen = $answers[$q->id] ?? null;
            $isCorrect = $chosen === $q->correct_option;
            if ($isCorrect) {
                $correct++;
            }
            $details[] = [
                'number' => $idx + 1,
                'question' => $q->question,
                'chosen' => $chosen,
                'correct_option' => $q->correct_option,
                'is_correct' => $isCorrect,
                'explanation' => $q->explanation,
            ];
        }

        $wrong = $total - $correct;
        $score = $total > 0 ? (int) round(($correct / $total) * 100) : 0;
        $passed = $score >= $quiz->passing_score;

        DB::transaction(function () use ($user, $quiz, $score, $correct, $wrong, $passed, $details) {
            QuizAttempt::create([
                'user_id' => $user->id,
                'quiz_id' => $quiz->id,
                'score' => $score,
                'correct_count' => $correct,
                'wrong_count' => $wrong,
                'passed' => $passed,
                'details' => $details,
            ]);

            if ($passed) {
                $user->increment('points', 100);
                if (! $user->completedLessons()->where('lesson_id', $quiz->lesson_id)->exists()) {
                    $user->completedLessons()->attach($quiz->lesson_id, ['completed_at' => now()]);
                }
                $this->checkAndIssueCertificate($user, $quiz->lesson->module);
            }

            LearningActivity::create([
                'user_id' => $user->id,
                'title' => $quiz->title,
                'category' => $quiz->lesson->module->title ?? 'Kuis',
                'activity_type' => 'Kuis',
                'badge_text' => $passed ? 'Lulus' : 'Belum Lulus',
                'meta_text' => "Nilai {$score}/100",
            ]);
        });

        return redirect()->route('quiz.result', $quiz->id);
    }

    public function quizResult(Quiz $quiz)
    {
        $user = Auth::user();
        abort_if($user->role === 'admin', 403);

        $quiz->load('lesson.module');
        $attempt = QuizAttempt::where('user_id', $user->id)
            ->where('quiz_id', $quiz->id)
            ->latest()
            ->firstOrFail();

        return view('seced.quiz_result', compact('user', 'quiz', 'attempt'));
    }

    public function labs(Request $request)
    {
        $user = Auth::user();
        abort_unless($user->role === 'pengguna', 403);

        $labs = Lab::all();
        $userLabs = $user->labs()->get()->keyBy('id');

        $selectedId = $request->query('lab_id') ?? ($labs->first()?->id);
        $selectedLab = $labs->firstWhere('id', (int) $selectedId) ?? $labs->first();

        return view('seced.labs', compact('user', 'labs', 'userLabs', 'selectedLab'));
    }

    public function runLabCommand(Request $request, Lab $lab)
    {
        $user = Auth::user();
        abort_unless($user->role === 'pengguna', 403);

        $cmd = trim((string) $request->input('command', ''));
        $host = $lab->target_host ?? 'server-latihan.seced.local';

        // Simulasi terisolasi yang aman (tidak mengeksekusi perintah OS sungguhan)
        $output = match (true) {
            $cmd === 'help' => "Perintah simulasi tersedia:\n- scope : lihat ruang lingkup & izin target\n- nmap {$host} : pindai port layanan pada target simulasi\n- verify <port> : verifikasi layanan terbuka (contoh: verify 22)",
            $cmd === 'scope' => "[IZIN SIMULASI VALID]\nTarget: {$host}\nLingkup: Hanya port TCP standar (22, 80, 443) pada sandbox SecEd.",
            str_starts_with($cmd, 'nmap') => "Starting Nmap Simulation 7.94 at " . now()->format('Y-m-d H:i') . " WIB\nNmap scan report for {$host} (10.10.14.25)\nPORT    STATE    SERVICE\n22/tcp  open     ssh\n80/tcp  closed   http\n443/tcp filtered https\n\nNmap done: 1 IP address (1 host up) scanned in 0.42 seconds",
            str_starts_with($cmd, 'verify 22') => "[BERHASIL] Port 22/tcp (SSH) teridentifikasi sebagai layanan yang menerima koneksi (open).",
            default => "Perintah '{$cmd}' tidak dikenali di sandbox. Ketik 'help' untuk melihat daftar perintah.",
        };

        $pivot = $user->labs()->where('lab_id', $lab->id)->first()?->pivot;
        $doneSteps = $pivot && $pivot->completed_steps ? json_decode($pivot->completed_steps, true) : [];

        if ($cmd === 'scope' && ! in_array(0, $doneSteps, true)) {
            $doneSteps[] = 0;
        }
        if (str_starts_with($cmd, 'nmap') && ! in_array(1, $doneSteps, true)) {
            $doneSteps[] = 1;
        }
        if (str_starts_with($cmd, 'verify 22') && ! in_array(2, $doneSteps, true)) {
            $doneSteps[] = 2;
        }

        $totalSteps = count($lab->steps ?? []);
        $status = ($totalSteps > 0 && count($doneSteps) >= $totalSteps) ? 'completed' : 'in_progress';

        if ($status === 'completed' && (! $pivot || $pivot->status !== 'completed')) {
            $user->increment('points', 150);
            LearningActivity::create([
                'user_id' => $user->id,
                'title' => "Lab: {$lab->title}",
                'category' => $lab->category,
                'activity_type' => 'Lab Praktik',
                'badge_text' => 'Selesai',
            ]);
        }

        $user->labs()->syncWithoutDetaching([
            $lab->id => [
                'status' => $status,
                'completed_steps' => json_encode(array_values($doneSteps)),
            ],
        ]);

        return redirect()->route('labs', ['lab_id' => $lab->id])
            ->with('terminal_cmd', $cmd)
            ->with('terminal_output', $output);
    }

    public function updateLabStep(Request $request, Lab $lab)
    {
        $user = Auth::user();
        abort_unless($user->role === 'pengguna', 403);

        $stepIndex = (int) $request->input('step_index', 0);

        $pivot = $user->labs()->where('lab_id', $lab->id)->first()?->pivot;
        $doneSteps = $pivot && $pivot->completed_steps ? json_decode($pivot->completed_steps, true) : [];

        if (! in_array($stepIndex, $doneSteps, true)) {
            $doneSteps[] = $stepIndex;
        }

        $totalSteps = count($lab->steps ?? []);
        $status = ($totalSteps > 0 && count($doneSteps) >= $totalSteps) ? 'completed' : 'in_progress';

        $user->labs()->syncWithoutDetaching([
            $lab->id => [
                'status' => $status,
                'completed_steps' => json_encode(array_values($doneSteps)),
            ],
        ]);

        return redirect()->route('labs', ['lab_id' => $lab->id])->with('success', 'Langkah lab tersimpan!');
    }

    public function certificates()
    {
        $user = Auth::user();

        if ($user->role !== 'pengguna') {
            abort(403, 'Sertifikat hanya tersedia untuk peserta (role pengguna).');
        }

        $certificates = $user->certificates()->with('module')->latest('issued_at')->get();
        $modules = Module::with('lessons')->orderBy('sort_order')->get();
        $completedIds = $user->completedLessons()->pluck('lessons.id');

        return view('seced.certificates', compact('user', 'certificates', 'modules', 'completedIds'));
    }

    public function showCertificate(Certificate $certificate)
    {
        abort_unless(Auth::user()->role === 'pengguna' && $certificate->user_id === Auth::id(), 403);
        $certificate->load('user', 'module');
        return view('seced.certificate_view', compact('certificate'));
    }

    public function profile()
    {
        $user = Auth::user();
        $completedIds = $user->completedLessons()->pluck('lessons.id');
        $totalLessons = Lesson::count();
        $completedCount = $completedIds->count();
        $overallPercent = $totalLessons > 0 ? (int) round(($completedCount / $totalLessons) * 100) : 0;

        $modules = Module::with('lessons')->orderBy('sort_order')->get()->map(function ($m) use ($completedIds) {
            $total = $m->lessons->count();
            $done = $m->lessons->whereIn('id', $completedIds)->count();
            $m->done_count = $done;
            $m->total_count = $total;
            $m->percent = $total > 0 ? (int) round(($done / $total) * 100) : 0;
            return $m;
        });

        $activeLabsCount = $user->labs()->wherePivot('status', 'in_progress')->count();
        $activities = $user->activities()->latest()->limit(6)->get();

        $instructorModulesCount = 0;
        $instructorLessonsCount = 0;

        if ($user->role === 'pengajar') {
            $instructorModulesCount = Module::where('created_by', $user->id)->count();
            $instructorLessonsCount = Lesson::where('created_by', $user->id)->count();
        }

        return view('seced.profile', compact(
            'user',
            'overallPercent',
            'completedCount',
            'totalLessons',
            'modules',
            'activeLabsCount',
            'activities',
            'instructorModulesCount',
            'instructorLessonsCount'
        ));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,' . $user->id],
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'reminder_enabled' => $request->has('reminder_enabled'),
            'new_content_notified' => $request->has('new_content_notified'),
        ]);

        return back()->with('success', 'Perubahan profil berhasil disimpan.');
    }

    public function updateAvatar(Request $request)
    {
        $user = Auth::user();

        abort_unless(in_array($user->role, ['pengguna', 'pengajar'], true), 403);

        $validated = $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:512'], // maks 512 KB
        ], [
            'avatar.max' => 'Ukuran foto profil maksimal 512 KB.',
            'avatar.image' => 'File harus berupa gambar.',
            'avatar.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WebP.',
        ]);

        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        $path = $validated['avatar']->store('avatars', 'public');
        $user->update(['avatar' => $path]);

        return back()->with('success', 'Foto profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        $request->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Kata sandi berhasil diperbarui.');
    }

    public function markNotificationsRead()
    {
        Auth::user()->userNotifications()->update(['is_read' => true]);
        return back();
    }

    private function checkAndIssueCertificate(User $user, ?Module $module): void
    {
        if (! $module || $user->role !== 'pengguna') {
            return;
        }

        $moduleLessonIds = $module->lessons()->pluck('id');
        if ($moduleLessonIds->isEmpty()) {
            return;
        }

        $completedInModule = $user->completedLessons()
            ->whereIn('lessons.id', $moduleLessonIds)
            ->count();

        if ($completedInModule >= $moduleLessonIds->count()) {
            $cert = Certificate::firstOrCreate(
                ['user_id' => $user->id, 'module_id' => $module->id],
                [
                    'certificate_number' => 'SECED-' . date('Y') . '-' . strtoupper(Str::random(6)),
                    'issued_at' => now(),
                ]
            );

            if ($cert->wasRecentlyCreated) {
                UserNotification::create([
                    'user_id' => $user->id,
                    'title' => 'Sertifikat Baru Terbit!',
                    'body' => "Selamat! Kamu telah menyelesaikan modul {$module->title} dan berhak atas sertifikat {$cert->certificate_number}.",
                ]);
            }
        }
    }
}