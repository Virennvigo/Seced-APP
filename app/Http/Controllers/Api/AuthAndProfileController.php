<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthAndProfileController extends Controller
{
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
            'password' => Hash::make($validated['password']),
            'level' => 'Pemula',
            'goal' => 'Memahami dasar keamanan siber.',
            'points' => 0,
        ]);

        $token = $user->createToken('seced-client')->plainTextToken;

        return response()->json([
            'message' => 'Akun berhasil dibuat.',
            'token' => $token,
            'user' => $user,
        ], 201);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return response()->json(['message' => 'Email atau kata sandi tidak valid.'], 401);
        }

        $token = $user->createToken('seced-client')->plainTextToken;

        return response()->json([
            'message' => 'Berhasil masuk.',
            'token' => $token,
            'user' => $user,
        ]);
    }

    public function profile(Request $request)
    {
        $user = $request->user();
        $completedLessonIds = $user->completedLessons()->pluck('lessons.id');
        $totalLessons = Lesson::count();
        $completedCount = $completedLessonIds->count();
        $overallPercent = $totalLessons > 0 ? (int) round(($completedCount / $totalLessons) * 100) : 0;

        $modules = Module::with('lessons')->orderBy('sort_order')->get()->map(function ($module) use ($completedLessonIds) {
            $total = $module->lessons->count();
            $done = $module->lessons->whereIn('id', $completedLessonIds)->count();
            return [
                'id' => $module->id,
                'title' => $module->title,
                'completed_lessons' => $done,
                'total_lessons' => $total,
                'percentage' => $total > 0 ? (int) round(($done / $total) * 100) : 0,
            ];
        });

        return response()->json([
            'user' => $user,
            'summary' => [
                'overall_percentage' => $overallPercent,
                'completed_lessons' => $completedCount,
                'total_lessons' => $totalLessons,
                'total_modules' => $modules->count(),
                'active_labs' => $user->labs()->wherePivot('status', 'in_progress')->count(),
                'points' => $user->points,
            ],
            'module_progress' => $modules,
            'activities' => $user->activities()->latest()->limit(10)->get(),
        ]);
    }

    public function updateAccount(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,' . $user->id],
            'reminder_enabled' => ['sometimes', 'boolean'],
            'new_content_notified' => ['sometimes', 'boolean'],
        ]);

        $user->update($validated);

        return response()->json([
            'message' => 'Pengaturan akun diperbarui.',
            'user' => $user->fresh(),
        ]);
    }
}