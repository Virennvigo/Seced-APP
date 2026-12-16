<?php

use App\Http\Controllers\Web\ChatAndRoleController;
use App\Http\Controllers\Web\SecEdWebController;
use Illuminate\Support\Facades\Route;

// Halaman awal menampilkan daftar materi yang tersedia
Route::get('/', [SecEdWebController::class, 'materials'])->name('home');
Route::get('/materi', [SecEdWebController::class, 'materials'])->name('materials');

Route::get('/login', [SecEdWebController::class, 'showLogin'])->name('login');
Route::post('/login', [SecEdWebController::class, 'login']);
Route::get('/register', [SecEdWebController::class, 'showRegister'])->name('register');
Route::post('/register', [SecEdWebController::class, 'register']);
Route::post('/logout', [SecEdWebController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [SecEdWebController::class, 'dashboard'])->name('dashboard');
    Route::get('/materi/{lesson}', [SecEdWebController::class, 'lessonDetail'])->name('lesson.show');
    Route::post('/materi/{lesson}/selesai', [SecEdWebController::class, 'completeLesson'])->name('lesson.complete');

    Route::get('/kuis/{quiz}', [SecEdWebController::class, 'showQuiz'])->name('quiz.show');
    Route::post('/kuis/{quiz}/kumpulkan', [SecEdWebController::class, 'submitQuiz'])->name('quiz.submit');
    Route::get('/kuis/{quiz}/hasil', [SecEdWebController::class, 'quizResult'])->name('quiz.result');

    Route::get('/lab-praktik', [SecEdWebController::class, 'labs'])->name('labs');
    Route::post('/lab-praktik/{lab}/perintah', [SecEdWebController::class, 'runLabCommand'])->name('lab.command');
    Route::post('/lab-praktik/{lab}/langkah', [SecEdWebController::class, 'updateLabStep'])->name('lab.step');

    Route::get('/sertifikat', [SecEdWebController::class, 'certificates'])->name('certificates');
    Route::get('/sertifikat/{certificate}', [SecEdWebController::class, 'showCertificate'])->name('certificates.show');

    Route::get('/profil', [SecEdWebController::class, 'profile'])->name('profile');
    Route::patch('/profil', [SecEdWebController::class, 'updateProfile'])->name('profile.update');
    Route::patch('/profil/foto', [SecEdWebController::class, 'updateAvatar'])->name('profile.avatar');
    Route::patch('/profil/password', [SecEdWebController::class, 'updatePassword'])->name('profile.password');

    Route::post('/notifikasi/baca', [SecEdWebController::class, 'markNotificationsRead'])->name('notifications.read');

    // Chatbot Pengguna
    Route::get('/bantuan-chat', [ChatAndRoleController::class, 'userChat'])->name('chat.user');
    Route::post('/bantuan-chat/{thread}/kirim', [ChatAndRoleController::class, 'sendUserMessage'])->name('chat.send');
    Route::post('/bantuan-chat/{thread}/hubungkan-pengajar', [ChatAndRoleController::class, 'requestInstructor'])->name('chat.escalate');

    // Workspace Pengajar & Admin
    Route::middleware('role:pengajar,admin')->group(function () {
        Route::get('/pengajar/chat', [ChatAndRoleController::class, 'instructorDesk'])->name('instructor.desk');
        Route::post('/pengajar/chat/{thread}/balas', [ChatAndRoleController::class, 'replyInstructor'])->name('instructor.reply');
        Route::get('/pengajar/progres-pengguna', [ChatAndRoleController::class, 'monitorUsersProgress'])->name('instructor.progress');
        Route::get('/pengajar/review-materi', [SecEdWebController::class, 'reviewMaterials'])->name('instructor.materials.review');
        Route::get('/pengajar/materi/buat', [ChatAndRoleController::class, 'createLessonForm'])->name('instructor.lesson.create');
        Route::post('/pengajar/materi', [ChatAndRoleController::class, 'storeLesson'])->name('instructor.lesson.store');
        Route::post('/pengajar/modul', [ChatAndRoleController::class, 'storeModule'])->name('instructor.module.store');
    });

    // Panel Admin
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin', [ChatAndRoleController::class, 'adminPanel'])->name('admin.panel');
        Route::patch('/admin/users/{targetUser}/role', [ChatAndRoleController::class, 'updateUserRole'])->name('admin.users.role');
    });
});