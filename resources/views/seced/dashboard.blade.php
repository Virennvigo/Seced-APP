@extends('seced.layout')
@section('title', 'Dashboard')
@section('content')

@if(($user->role ?? 'pengguna') === 'pengajar')
    @php
        $students = $students ?? collect();
        $totalLessons = $totalLessons ?? \App\Models\Lesson::count();
        $totalModules = $totalModules ?? \App\Models\Module::count();
        $studentCount = $studentCount ?? $students->count();
        $avgProgress = $avgProgress ?? ($studentCount > 0
            ? (int) round($students->avg(function ($s) use ($totalLessons) {
                $doneCount = isset($s->completed_lessons_count)
                    ? (int) $s->completed_lessons_count
                    : (method_exists($s, 'completedLessons') ? $s->completedLessons()->count() : 0);
                return $totalLessons > 0 ? min(100, (int) round(($doneCount / $totalLessons) * 100)) : 0;
            }))
            : 0);
    @endphp

    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="min-w-0">
            <h1 class="text-2xl font-bold text-slate-900">Halo, {{ explode(' ', $user->name)[0] }}!</h1>
            <p class="text-sm text-slate-500 mt-1">Dashboard Pengajar · Pantauan progres belajar pengguna SecEd.</p>
        </div>
        <div class="flex flex-wrap gap-2 shrink-0">
            <a href="{{ route('instructor.progress') }}"
               class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium shrink-0 whitespace-nowrap transition">
                Detail Pantauan Progres
            </a>
            <a href="{{ route('instructor.lesson.create') }}"
               class="px-4 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-medium shrink-0 whitespace-nowrap transition">
                + Buat Materi & Kuis
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5">
            <div class="text-xs text-slate-500">Total Pengguna Terpantau</div>
            <div class="text-2xl font-bold text-slate-900 mt-2">{{ $studentCount }}</div>
            <div class="text-xs text-slate-500 mt-2">Akun role pengguna aktif</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5">
            <div class="text-xs text-slate-500">Rata-rata Progres Pengguna</div>
            <div class="text-2xl font-bold text-slate-900 mt-2">{{ $avgProgress }}%</div>
            <div class="text-xs text-blue-600 mt-2">Dari {{ $totalLessons }} materi tersedia</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5">
            <div class="text-xs text-slate-500">Materi & Modul Tersedia</div>
            <div class="text-2xl font-bold text-slate-900 mt-2">{{ $totalLessons }}</div>
            <div class="text-xs text-emerald-600 mt-2">Tersebar di {{ $totalModules }} modul · siap direview</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-6 min-w-0">
            <div class="flex items-center justify-between gap-2 mb-5">
                <h2 class="text-base font-bold text-slate-900">Pantauan Progres Pengguna</h2>
                <a href="{{ route('instructor.progress') }}" class="text-xs font-medium text-blue-600 hover:underline shrink-0 whitespace-nowrap">
                    Lihat semua →
                </a>
            </div>

            @if($students->isNotEmpty())
                <div class="space-y-4">
                    @foreach($students->take(6) as $student)
                        @php
                            $doneLessons = isset($student->completed_lessons_count)
                                ? (int) $student->completed_lessons_count
                                : (method_exists($student, 'completedLessons') ? $student->completedLessons()->count() : 0);
                            $progressPct = $totalLessons > 0 ? min(100, (int) round(($doneLessons / $totalLessons) * 100)) : 0;
                        @endphp
                        <div class="p-4 rounded-xl bg-slate-50/80 border border-slate-100">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 mb-2">
                                <div class="min-w-0">
                                    <div class="text-sm font-semibold text-slate-900 truncate">{{ $student->name }}</div>
                                    <div class="text-xs text-slate-500 truncate">
                                        {{ $student->email }} · {{ $student->level ?? 'Pemula' }}
                                    </div>
                                </div>
                                <div class="text-xs font-semibold text-blue-600 shrink-0">
                                    {{ $progressPct }}% ({{ $doneLessons }}/{{ $totalLessons }} materi) · {{ number_format($student->points ?? 0, 0, ',', '.') }} poin
                                </div>
                            </div>
                            <div class="w-full h-2 bg-slate-200/80 rounded-full overflow-hidden">
                                <div class="h-full bg-blue-600 rounded-full" style="width: {{ $progressPct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-slate-500">Belum ada data progres pengguna yang tercatat.</p>
            @endif
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 space-y-3 min-w-0">
            <h2 class="text-base font-bold text-slate-900 mb-2">Aksi Pengajar</h2>
            <a href="{{ route('instructor.materials.review') }}"
               class="block p-4 rounded-xl bg-slate-50 hover:bg-blue-50/60 border border-slate-100 transition">
                <div class="text-sm font-semibold text-slate-900">Review Materi</div>
                <div class="text-xs text-slate-500 mt-1">Periksa materi yang tersedia atau baru dibuat</div>
            </a>
            <a href="{{ route('instructor.desk') }}"
               class="block p-4 rounded-xl bg-slate-50 hover:bg-blue-50/60 border border-slate-100 transition">
                <div class="text-sm font-semibold text-slate-900">Balas Chat Peserta</div>
                <div class="text-xs text-slate-500 mt-1">Jawab pertanyaan & kendala belajar pengguna</div>
            </a>
            <a href="{{ route('chat.user') }}"
               class="block p-4 rounded-xl bg-slate-50 hover:bg-blue-50/60 border border-slate-100 transition">
                <div class="text-sm font-semibold text-slate-900">Hubungi Admin</div>
                <div class="text-xs text-slate-500 mt-1">Koordinasi modul, sistem, atau bantuan admin</div>
            </a>
        </div>
    </div>
@else
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Halo, {{ explode(' ', $user->name)[0] }}!</h1>
        <p class="text-sm text-slate-500 mt-1">Selamat datang kembali di SecEd. Mari belajar cybersecurity hari ini.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5">
            <div class="text-xs text-slate-500">Materi Selesai</div>
            <div class="text-2xl font-bold text-slate-900 mt-2">{{ $completedCount }}</div>
            <div class="text-xs text-emerald-600 mt-2">+2 minggu ini</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5">
            <div class="text-xs text-slate-500">Lab Aktif</div>
            <div class="text-2xl font-bold text-slate-900 mt-2">{{ $activeLabsCount }}</div>
            <div class="text-xs text-emerald-600 mt-2">Lingkungan simulasi siap</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5">
            <div class="text-xs text-slate-500">Poin</div>
            <div class="text-2xl font-bold text-slate-900 mt-2">{{ number_format($user->points, 0, ',', '.') }}</div>
            <div class="text-xs text-emerald-600 mt-2">Top 10% kelas</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-6">
            <h2 class="text-base font-bold text-slate-900 mb-5">Progres Belajar</h2>
            <div class="space-y-5">
                @foreach($modules as $m)
                    <div>
                        <div class="flex justify-between text-xs font-medium mb-1.5">
                            <span class="text-slate-700">{{ $m->title }}</span>
                            <span class="text-blue-600">{{ $m->percent }}%</span>
                        </div>
                        <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-blue-600 rounded-full" style="width: {{ $m->percent }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-6">
            <h2 class="text-base font-bold text-slate-900 mb-4">Lanjutkan Belajar</h2>
            @if($lastLesson)
                <a href="{{ route('lesson.show', $lastLesson->id) }}"
                   class="block p-4 rounded-xl bg-slate-50 hover:bg-blue-50/60 border border-slate-100 transition">
                    <div class="text-sm font-semibold text-slate-900">{{ $lastLesson->title }}</div>
                    <div class="text-xs text-slate-500 mt-1">{{ $lastLesson->duration_minutes }} menit • {{ ucfirst($lastLesson->type) }}</div>
                </a>
            @endif
            <a href="{{ route('labs') }}"
               class="mt-3 block p-4 rounded-xl bg-slate-50 hover:bg-blue-50/60 border border-slate-100 transition">
                <div class="text-sm font-semibold text-slate-900">Lab Simulasi Aman</div>
                <div class="text-xs text-slate-500 mt-1">30 menit • Lab</div>
            </a>
        </div>
    </div>
@endif
@endsection