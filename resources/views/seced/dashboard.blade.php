@extends('seced.layout')
@section('title', 'Dashboard')
@section('content')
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
@endsection