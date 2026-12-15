<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lab;
use App\Models\LearningActivity;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LearningController extends Controller
{
    public function modules(Request $request)
    {
        $user = $request->user();
        $completedIds = $user->completedLessons()->pluck('lessons.id');

        $query = Module::with(['lessons' => fn ($q) => $q->orderBy('sort_order')])
            ->orderBy('sort_order');

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'ilike', "%{$search}%")
                  ->orWhere('description', 'ilike', "%{$search}%");
            });
        }

        $modules = $query->get()->map(function ($module) use ($completedIds) {
            $total = $module->lessons->count();
            $done = $module->lessons->whereIn('id', $completedIds)->count();

            return [
                'id' => $module->id,
                'title' => $module->title,
                'subtitle' => $module->subtitle,
                'description' => $module->description,
                'level' => $module->level,
                'estimated_minutes' => $module->estimated_minutes,
                'completed_lessons' => $done,
                'total_lessons' => $total,
                'percentage' => $total > 0 ? (int) round(($done / $total) * 100) : 0,
                'status' => $done === $total && $total > 0 ? 'Selesai' : 'Sedang dipelajari',
            ];
        });

        $lastLesson = $user->last_lesson_id
            ? Lesson::with('module')->find($user->last_lesson_id)
            : null;

        return response()->json([
            'last_lesson' => $lastLesson,
            'modules' => $modules,
        ]);
    }

    public function completeLesson(Request $request, Lesson $lesson)
    {
        $user = $request->user();

        DB::transaction(function () use ($user, $lesson) {
            $alreadyCompleted = $user->completedLessons()->where('lesson_id', $lesson->id)->exists();

            if (! $alreadyCompleted) {
                $user->completedLessons()->attach($lesson->id, ['completed_at' => now()]);
                $user->increment('points', 50);

                LearningActivity::create([
                    'user_id' => $user->id,
                    'title' => $lesson->title,
                    'category' => $lesson->module->title ?? 'Materi',
                    'activity_type' => $lesson->type === 'video' ? 'Video' : 'Bacaan',
                    'badge_text' => 'Selesai',
                ]);
            }

            $nextLesson = Lesson::where('module_id', $lesson->module_id)
                ->where('sort_order', '>', $lesson->sort_order)
                ->orderBy('sort_order')
                ->first();

            $user->update([
                'last_lesson_id' => $nextLesson?->id ?? $lesson->id,
            ]);
        });

        return response()->json([
            'message' => 'Materi ditandai selesai.',
            'points' => $user->fresh()->points,
        ]);
    }

    public function submitQuiz(Request $request, Quiz $quiz)
    {
        $user = $request->user();
        $quiz->load('questions', 'lesson.module');

        $validated = $request->validate([
            'answers' => ['required', 'array'],
        ]);

        $totalQuestions = $quiz->questions->count();
        $correctCount = 0;
        $details = [];

        foreach ($quiz->questions as $q) {
            $userAnswer = $validated['answers'][$q->id] ?? null;
            $isCorrect = $userAnswer === $q->correct_option;

            if ($isCorrect) {
                $correctCount++;
            }

            $details[] = [
                'question_id' => $q->id,
                'question' => $q->question,
                'user_answer' => $userAnswer,
                'correct_option' => $q->correct_option,
                'is_correct' => $isCorrect,
                'explanation' => $q->explanation,
            ];
        }

        $wrongCount = $totalQuestions - $correctCount;
        $score = $totalQuestions > 0 ? (int) round(($correctCount / $totalQuestions) * 100) : 0;
        $passed = $score >= $quiz->passing_score;

        DB::transaction(function () use ($user, $quiz, $score, $correctCount, $wrongCount, $passed, $details) {
            QuizAttempt::create([
                'user_id' => $user->id,
                'quiz_id' => $quiz->id,
                'score' => $score,
                'correct_count' => $correctCount,
                'wrong_count' => $wrongCount,
                'passed' => $passed,
                'details' => $details,
            ]);

            if ($passed) {
                $user->increment('points', 100);
            }

            LearningActivity::create([
                'user_id' => $user->id,
                'title' => $quiz->title,
                'category' => $quiz->lesson->module->title ?? 'Kuis',
                'activity_type' => 'Kuis',
                'badge_text' => $passed ? 'Lulus' : 'Perlu Latihan',
                'meta_text' => "Nilai {$score}/100",
            ]);
        });

        return response()->json([
            'score' => $score,
            'passing_score' => $quiz->passing_score,
            'passed' => $passed,
            'correct_count' => $correctCount,
            'wrong_count' => $wrongCount,
            'details' => $details,
        ]);
    }

    public function updateLabProgress(Request $request, Lab $lab)
    {
        $user = $request->user();

        $validated = $request->validate([
            'completed_steps' => ['required', 'array'],
            'completed_steps.*' => ['integer', 'min:0'],
        ]);

        $stepsCount = count($lab->steps ?? []);
        $doneCount = count(array_unique($validated['completed_steps']));
        $status = $stepsCount > 0 && $doneCount >= $stepsCount ? 'completed' : 'in_progress';

        $user->labs()->syncWithoutDetaching([
            $lab->id => [
                'status' => $status,
                'completed_steps' => json_encode(array_values(array_unique($validated['completed_steps']))),
            ],
        ]);

        return response()->json([
            'message' => 'Progres lab tersimpan.',
            'status' => $status,
            'completed_steps_count' => $doneCount,
            'total_steps' => $stepsCount,
        ]);
    }
}