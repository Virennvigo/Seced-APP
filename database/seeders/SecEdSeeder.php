<?php

namespace Database\Seeders;

use App\Models\Lab;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Database\Seeder;

class SecEdSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun 3 Role
        $admin = User::updateOrCreate(
            ['email' => 'admin@seced.id'],
            [
                'name' => 'Admin SecEd',
                'role' => 'admin',
                'password' => 'password123',
                'level' => 'Admin',
                'goal' => 'Mengelola platform SecEd.',
                'points' => 0,
            ]
        );

        $pengajar = User::updateOrCreate(
            ['email' => 'pengajar@seced.id'],
            [
                'name' => 'Sabrina Delinda',
                'role' => 'pengajar',
                'password' => 'password123',
                'level' => 'Instruktur',
                'goal' => 'Membimbing peserta belajar keamanan siber.',
                'points' => 0,
            ]
        );

        $pengguna = User::updateOrCreate(
            ['email' => 'virennvigo@seced.id'],
            [
                'name' => 'Virenn Vigo',
                'role' => 'pengguna',
                'password' => 'password123',
                'level' => 'Pemula',
                'goal' => 'Memahami dasar keamanan siber.',
                'points' => 1240,
            ]
        );

        UserNotification::firstOrCreate(
            ['user_id' => $pengguna->id, 'title' => 'Selamat datang di SecEd!'],
            ['body' => 'Mulai pelajari modul Keamanan Jaringan atau coba Lab Praktik simulasi.']
        );

        // 2. Empat Modul Utama
        $mDasar = Module::firstOrCreate(
            ['title' => 'Dasar Cybersecurity'],
            [
                'subtitle' => 'Fondasi keamanan digital · 1 jam 20 menit',
                'description' => 'Kenali ancaman siber, lindungi akun, dan bangun kebiasaan digital yang aman.',
                'level' => 'Pemula',
                'estimated_minutes' => 80,
                'sort_order' => 1,
            ]
        );

        $mJaringan = Module::firstOrCreate(
            ['title' => 'Keamanan Jaringan'],
            [
                'subtitle' => 'Dasar Keamanan Jaringan · 2 jam',
                'description' => 'Pahami IP, port, firewall, dan cara mengenali layanan dalam jaringan.',
                'level' => 'Pemula',
                'estimated_minutes' => 120,
                'sort_order' => 2,
            ]
        );

        $mWeb = Module::firstOrCreate(
            ['title' => 'Keamanan Web'],
            [
                'subtitle' => 'Pengenalan Web Security · 1 jam 30 menit',
                'description' => 'Pelajari cara kerja web serta dasar risiko SQL injection dan XSS.',
                'level' => 'Pemula',
                'estimated_minutes' => 90,
                'sort_order' => 3,
            ]
        );

        $mKripto = Module::firstOrCreate(
            ['title' => 'Kriptografi'],
            [
                'subtitle' => 'Cryptography Dasar · 2 jam 15 menit',
                'description' => 'Bedakan enkripsi dan hashing untuk memahami perlindungan data.',
                'level' => 'Pemula',
                'estimated_minutes' => 135,
                'sort_order' => 4,
            ]
        );

        Lesson::firstOrCreate(
            ['module_id' => $mDasar->id, 'title' => 'Ancaman Siber & Kebiasaan Aman'],
            [
                'type' => 'reading',
                'duration_minutes' => 15,
                'objectives' => 'Mengenali phishing, kata sandi kuat, dan autentikasi berlapis (2FA).',
                'content' => 'Keamanan siber dimulai dari kebiasaan dasar seperti menggunakan kata sandi unik, mengaktifkan 2FA, dan memverifikasi tautan sebelum login.',
                'safety_note' => 'Selalu periksa domain asli sebelum memasukkan kredensial akun.',
                'sort_order' => 1,
            ]
        );

        $lessonScan = Lesson::firstOrCreate(
            ['module_id' => $mJaringan->id, 'title' => 'Mengenal Port Scanning'],
            [
                'type' => 'reading',
                'duration_minutes' => 15,
                'objectives' => 'Menjelaskan fungsi port scanning, membedakan status port, dan memahami batas izin sebelum melakukan pemindaian.',
                'content' => 'Bayangkan alamat IP sebagai alamat sebuah gedung, dan port sebagai pintunya. Layanan web biasanya menggunakan port 80 (HTTP) atau 443 (HTTPS), sedangkan SSH sering menggunakan port 22.',
                'code_sample' => "22/tcp   open     ssh\n80/tcp   closed   http\n443/tcp  filtered https",
                'safety_note' => 'Pindai hanya perangkat milikmu atau target dengan izin tertulis. Untuk belajar, gunakan lingkungan simulasi aman di Lab Praktik SecEd.',
                'sort_order' => 1,
            ]
        );

        $quizLesson = Lesson::firstOrCreate(
            ['module_id' => $mJaringan->id, 'title' => 'Kuis: Mengenal Port Scanning'],
            [
                'type' => 'quiz',
                'duration_minutes' => 10,
                'sort_order' => 2,
            ]
        );

        $quiz = Quiz::firstOrCreate(
            ['lesson_id' => $quizLesson->id],
            ['title' => 'Kuis: Mengenal Port Scanning', 'passing_score' => 80]
        );

        if ($quiz->questions()->count() === 0) {
            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question' => 'Hasil pemindaian menunjukkan port 22 berstatus "open". Apa artinya?',
                'option_a' => 'Perangkat tidak terhubung ke jaringan.',
                'option_b' => 'Ada layanan yang menerima koneksi pada port 22.',
                'option_c' => 'Semua data di perangkat sudah terenkripsi.',
                'option_d' => 'Port tersebut pasti memiliki celah keamanan.',
                'correct_option' => 'B',
                'explanation' => 'Status open berarti ada layanan yang menerima koneksi. Ini tidak otomatis membuktikan adanya celah keamanan.',
                'sort_order' => 1,
            ]);
        }

        Lesson::firstOrCreate(
            ['module_id' => $mWeb->id, 'title' => 'Dasar SQL Injection & Pencegahan'],
            [
                'type' => 'reading',
                'duration_minutes' => 20,
                'objectives' => 'Memahami cara input pengguna memengaruhi query SQL dan bagaimana parameterized query mencegahnya.',
                'content' => 'SQL Injection terjadi ketika input pengguna digabungkan langsung ke string query SQL tanpa validasi atau parameterisasi yang aman.',
                'safety_note' => 'Uji teknik keamanan web hanya pada aplikasi latihan terisolasi milikmu sendiri.',
                'sort_order' => 1,
            ]
        );

        Lesson::firstOrCreate(
            ['module_id' => $mKripto->id, 'title' => 'Enkripsi vs Hashing'],
            [
                'type' => 'reading',
                'duration_minutes' => 20,
                'objectives' => 'Membedakan enkripsi (dapat didekripsi dengan kunci) dan hashing (fungsi satu arah).',
                'content' => 'Kata sandi sebaiknya di-hash menggunakan algoritma modern seperti bcrypt atau Argon2, bukan disimpan sebagai teks biasa.',
                'safety_note' => 'Hindari algoritma hash lama seperti MD5 atau SHA-1 untuk menyimpan kata sandi.',
                'sort_order' => 1,
            ]
        );

        $pengguna->update(['last_lesson_id' => $lessonScan->id]);

        // 3. Empat Lab Praktik
        $labsData = [
            [
                'title' => 'Mengenal Port Scanning',
                'category' => 'Keamanan Jaringan',
                'duration_minutes' => 15,
                'level' => 'Pemula',
                'target_host' => 'server-latihan.seced.local',
                'summary' => 'Baca hasil pemindaian simulasi untuk mengidentifikasi port terbuka, tertutup, dan terfilter.',
                'steps' => [
                    ['title' => 'Kenali target dan izin', 'desc' => 'Jalankan perintah scope di konsol simulasi.'],
                    ['title' => 'Amati hasil pemindaian', 'desc' => 'Jalankan nmap server-latihan.seced.local.'],
                    ['title' => 'Tentukan layanan terbuka', 'desc' => 'Jalankan verify 22 untuk memastikan layanan SSH.'],
                ],
            ],
            [
                'title' => 'SQL Injection Dasar',
                'category' => 'Keamanan Web',
                'duration_minutes' => 30,
                'level' => 'Pemula',
                'target_host' => 'web-lab.seced.local',
                'summary' => 'Pelajari bagaimana input yang tidak tersanitasi memengaruhi query dan cara memperbaikinya.',
                'steps' => [
                    ['title' => 'Tinjau alur login simulasi', 'desc' => 'Pahami parameter input form login.'],
                    ['title' => 'Identifikasi titik rawan', 'desc' => 'Amati dampak input karakter khusus pada query.'],
                    ['title' => 'Terapkan perbaikan', 'desc' => 'Gunakan prepared statement / query terparameter.'],
                ],
            ],
            [
                'title' => 'Membaca Aturan Firewall',
                'category' => 'Keamanan Jaringan',
                'duration_minutes' => 20,
                'level' => 'Pemula',
                'target_host' => 'fw-sim.seced.local',
                'summary' => 'Evaluasi aturan allow/deny firewall berbasis port dan protokol.',
                'steps' => [
                    ['title' => 'Baca kebijakan default', 'desc' => 'Cek aturan masuk (inbound) dan keluar (outbound).'],
                    ['title' => 'Uji akses layanan', 'desc' => 'Bandingkan trafik yang diizinkan dan diblokir.'],
                    ['title' => 'Simpulkan aturan aman', 'desc' => 'Pastikan hanya port yang dibutuhkan yang terbuka.'],
                ],
            ],
            [
                'title' => 'Mengenal Hash Kata Sandi',
                'category' => 'Kriptografi',
                'duration_minutes' => 15,
                'level' => 'Pemula',
                'target_host' => 'crypto-lab.seced.local',
                'summary' => 'Bandingkan hasil hash dan pahami pentingnya salt pada penyimpanan kata sandi.',
                'steps' => [
                    ['title' => 'Amati nilai hash', 'desc' => 'Bandingkan dua input yang sangat mirip.'],
                    ['title' => 'Pahami efek avalanche', 'desc' => 'Perhatikan perubahan signifikan pada output hash.'],
                    ['title' => 'Tinjau keamanan penyimpanan', 'desc' => 'Pastikan penggunaan salt dan algoritma kuat.'],
                ],
            ],
        ];

        foreach ($labsData as $data) {
            Lab::firstOrCreate(['title' => $data['title']], $data);
        }
    }
}