<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Nilai role: 'admin', 'pengajar', 'pengguna'
            $table->string('role')->default('pengguna')->after('email');
        });

        Schema::create('chat_threads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // siswa / pengguna
            $table->foreignId('instructor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('subject')->default('Bantuan Belajar Cybersecurity');
            // mode: 'bot' | 'waiting_instructor' | 'with_instructor' | 'closed'
            $table->string('status')->default('bot');
            $table->timestamp('last_message_at')->nullable();
            $table->timestamps();
        });

        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chat_thread_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sender_id')->nullable()->constrained('users')->nullOnDelete();
            // sender_type: 'user' | 'bot' | 'instructor'
            $table->string('sender_type');
            $table->text('message');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
        Schema::dropIfExists('chat_threads');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};