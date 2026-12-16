@extends('seced.layout')
@section('title', 'Pantau Progres Pengguna')
@section('content')
@php
    $totalLessons = $totalLessons ?? \App\Models\Lesson::count();
    $learners = $learners ?? collect();
@endphp

<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Pantau Progres Pengguna</h1>
        <p class="text-sm text-slate-500 mt-1">Rekap penyelesaian materi dan poin seluruh peserta belajar.</p>
    </div>
    <a href="{{ route('dashboard') }}"
       class="inline-flex items-center justify-center px-4 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-medium shrink-0 whitespace-nowrap transition">
        ← Kembali ke Dashboard
    </a>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 overflow-x-auto">
    <table class="w-full min-w-[600px] text-left text-xs">
        <thead>
            <tr class="border-b border-slate-100 text-slate-400">
                <th class="py-2.5 pr-4">Nama Peserta</th>
                <th class="py-2.5 pr-4">Email</th>
                <th class="py-2.5 pr-4">Materi Selesai</th>
                <th class="py-2.5 pr-4 w-44">Progres</th>
                <th class="py-2.5 text-right">Poin</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($learners as $l)
                @php
                    $completedCount = isset($l->completed_lessons_count)
                        ? (int) $l->completed_lessons_count
                        : (method_exists($l, 'completedLessons') ? $l->completedLessons()->count() : 0);
                    $percent = isset($l->progress_percent)
                        ? (int) $l->progress_percent
                        : ($totalLessons > 0 ? min(100, (int) round(($completedCount / $totalLessons) * 100)) : 0);
                @endphp
                <tr>
                    <td class="py-3 pr-4 font-semibold text-slate-900 whitespace-nowrap">{{ $l->name }}</td>
                    <td class="py-3 pr-4 text-slate-500">{{ $l->email }}</td>
                    <td class="py-3 pr-4 text-slate-700 whitespace-nowrap">{{ $completedCount }} / {{ $totalLessons }}</td>
                    <td class="py-3 pr-4">
                        <div class="flex items-center gap-2.5">
                            <div class="flex-1 h-2 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full bg-blue-600 rounded-full" style="width: {{ $percent }}%"></div>
                            </div>
                            <span class="font-semibold text-blue-600 w-9 text-right">{{ $percent }}%</span>
                        </div>
                    </td>
                    <td class="py-3 text-right font-semibold text-slate-900 whitespace-nowrap">
                        {{ number_format($l->points ?? 0, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="py-6 text-center text-slate-400">
                        Belum ada data peserta belajar.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection