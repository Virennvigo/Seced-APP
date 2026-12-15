<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('level')->default('Pemula')->after('password');
            $table->string('goal')->nullable()->after('level');
            $table->unsignedInteger('points')->default(0)->after('goal');
            $table->boolean('reminder_enabled')->default(true)->after('points');
            $table->boolean('new_content_notified')->default(false)->after('reminder_enabled');
            $table->unsignedBigInteger('last_lesson_id')->nullable()->after('new_content_notified');
        });

        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->text('description')->nullable();
            $table->string('level')->default('Pemula');
            $table->unsignedInteger('estimated_minutes')->default(60);
            $table->unsignedInteger('sort_order')->default(1);
            $table->timestamps();
        });

        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->enum('type', ['reading', 'video', 'quiz'])->default('reading');
            $table->unsignedInteger('duration_minutes')->default(15);
            $table->text('objectives')->nullable();
            $table->longText('content')->nullable();
            $table->text('code_sample')->nullable();
            $table->text('safety_note')->nullable();
            $table->unsignedInteger('sort_order')->default(1);
            $table->timestamps();
        });

        Schema::create('lesson_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lesson_id')->constrained()->cascadeOnDelete();
            $table->timestamp('completed_at')->nullable();
            $table->unique(['user_id', 'lesson_id']);
        });

        Schema::create('quizzes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->unsignedInteger('passing_score')->default(80);
            $table->timestamps();
        });

        Schema::create('quiz_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')->constrained()->cascadeOnDelete();
            $table->text('question');
            $table->string('option_a');
            $table->string('option_b');
            $table->string('option_c');
            $table->string('option_d');
            $table->enum('correct_option', ['A', 'B', 'C', 'D']);
            $table->text('explanation')->nullable();
            $table->unsignedInteger('sort_order')->default(1);
        });

        Schema::create('quiz_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('quiz_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('score');
            $table->unsignedInteger('correct_count');
            $table->unsignedInteger('wrong_count');
            $table->boolean('passed');
            $table->json('details');
            $table->timestamps();
        });

        Schema::create('labs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category');
            $table->unsignedInteger('duration_minutes')->default(20);
            $table->string('level')->default('Pemula');
            $table->string('target_host')->nullable();
            $table->text('summary')->nullable();
            $table->json('steps');
            $table->timestamps();
        });

        Schema::create('lab_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lab_id')->constrained()->cascadeOnDelete();
            $table->enum('status', ['not_started', 'in_progress', 'completed'])->default('not_started');
            $table->json('completed_steps')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'lab_id']);
        });

        Schema::create('learning_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('category');
            $table->string('activity_type');
            $table->string('badge_text');
            $table->string('meta_text')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_activities');
        Schema::dropIfExists('lab_user');
        Schema::dropIfExists('labs');
        Schema::dropIfExists('quiz_attempts');
        Schema::dropIfExists('quiz_questions');
        Schema::dropIfExists('quizzes');
        Schema::dropIfExists('lesson_user');
        Schema::dropIfExists('lessons');
        Schema::dropIfExists('modules');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'level',
                'goal',
                'points',
                'reminder_enabled',
                'new_content_notified',
                'last_lesson_id',
            ]);
        });
    }
};