@extends('seced.layout')
@section('title', 'Dashboard Admin')
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Dashboard Admin</h1>
    <p class="text-sm text-slate-500 mt-1">Pantau aktivitas peserta dan pengajar serta tanggapi pertanyaan chat.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5">
        <div class="text-xs text-slate-400">Total Peserta</div>
        <div class="text-2xl font-bold text-slate-900 mt-1">{{ $learners->count() }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5">
        <div class="text-xs text-slate-400">Total Pengajar</div>
        <div class="text-2xl font-bold text-slate-900 mt-1">{{ $instructors->count() }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5">
        <div class="text-xs text-slate-400">Chat Menunggu / Aktif</div>
        <div class="text-2xl font-bold text-blue-600 mt-1">{{ $openChatsCount }}</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6">
        <h2 class="text-base font-bold text-slate-900 mb-4">Pemantauan Peserta</h2>
        <div class="divide-y divide-slate-100 text-xs">
            @forelse($learners as $l)
            <div class="py-3 flex items-center justify-between gap-3">
                <div>
                    <div class="font-semibold text-slate-900">{{ $l->name }}</div>
                    <div class="text-slate-400">{{ $l->email }} · {{ $l->completed_lessons_count }}/{{ $totalLessons }} materi</div>
                </div>
                <span class="font-semibold text-blue-600">{{ $l->progress_percent }}%</span>
            </div>
            @empty
            <p class="text-slate-400 py-3">Belum ada data peserta.</p>
            @endforelse
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 p-6">
        <h2 class="text-base font-bold text-slate-900 mb-4">Daftar Pengajar</h2>
        <div class="divide-y divide-slate-100 text-xs">
            @forelse($instructors as $ins)
            <div class="py-3 flex items-center justify-between gap-3">
                <div>
                    <div class="font-semibold text-slate-900">{{ $ins->name }}</div>
                    <div class="text-slate-400">{{ $ins->email }}</div>
                </div>
                <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 font-medium">Pengajar</span>
            </div>
            @empty
            <p class="text-slate-400 py-3">Belum ada data pengajar.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection