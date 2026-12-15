<?php

use App\Http\Controllers\Api\AuthAndProfileController;
use App\Http\Controllers\Api\LearningController;
use App\Models\ChatMessage;
use App\Models\ChatThread;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/auth/register', [AuthAndProfileController::class, 'register']);
    Route::post('/auth/login', [AuthAndProfileController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', fn (Request $r) => response()->json($r->user()));
        Route::get('/profile', [AuthAndProfileController::class, 'profile']);
        Route::patch('/profile/account', [AuthAndProfileController::class, 'updateAccount']);

        Route::get('/modules', [LearningController::class, 'modules']);
        Route::post('/lessons/{lesson}/complete', [LearningController::class, 'completeLesson']);
        Route::post('/quizzes/{quiz}/submit', [LearningController::class, 'submitQuiz']);
        Route::post('/labs/{lab}/progress', [LearningController::class, 'updateLabProgress']);

        // Endpoint Chat (Web & Mobile)
        Route::get('/chat/thread', function (Request $r) {
            $thread = ChatThread::with(['messages.sender', 'instructor'])
                ->where('user_id', $r->user()->id)
                ->latest('last_message_at')
                ->first();

            if (! $thread) {
                $thread = ChatThread::create([
                    'user_id' => $r->user()->id,
                    'subject' => 'Asisten & Bantuan Pengajar',
                    'status' => 'bot',
                    'last_message_at' => now(),
                ]);
                $thread->load(['messages.sender', 'instructor']);
            }

            return response()->json($thread);
        });

        Route::post('/chat/{thread}/messages', function (Request $r, ChatThread $thread) {
            abort_unless($thread->user_id === $r->user()->id, 403);
            $data = $r->validate(['message' => ['required', 'string', 'max:2000']]);

            $msg = ChatMessage::create([
                'chat_thread_id' => $thread->id,
                'sender_id' => $r->user()->id,
                'sender_type' => 'user',
                'message' => trim($data['message']),
            ]);
            $thread->update(['last_message_at' => now()]);

            return response()->json($msg, 201);
        });

        Route::post('/chat/{thread}/escalate', function (Request $r, ChatThread $thread) {
            abort_unless($thread->user_id === $r->user()->id, 403);
            $thread->update(['status' => 'waiting_instructor', 'last_message_at' => now()]);

            $botMsg = ChatMessage::create([
                'chat_thread_id' => $thread->id,
                'sender_id' => null,
                'sender_type' => 'bot',
                'message' => 'Permintaan terhubung ke pengajar telah dikirim.',
            ]);

            return response()->json(['status' => $thread->status, 'message' => $botMsg]);
        });
    });
});