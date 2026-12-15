@extends('seced.layout')
@section('title', 'Pantau Progres Pengguna')
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Pantau Progres Pengguna</h1>
    <p class="text-sm text-slate-500 mt-1">Rekap penyelesaian materi dan poin seluruh peserta belajar.</p>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 p-6 overflow-x-auto">
    <table class="w-full text-left text-xs">
        <thead>
            <tr class="border-b border-slate-100 text-slate-400">
                <th class="py-2.5">Nama Peserta</th>
                <th class="py-2.5">Email</th>
                <th class="py-2.5">Materi Selesai</th>
                <th class="py-2.5">Progres</th>
                <th class="py-2.5 text-right">Poin</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($learners as $l)
            <tr>
                <td class="py-3 font-semibold text-slate-900">{{ $l->name }}</td>
                <td class="py-3 text-slate-500">{{ $l->email }}</td>
                <td class="py-3 text-slate-700">{{ $l->completed_lessons_count }} / {{ $totalLessons }}</td>
                <td class="py-3 font-semibold text-blue-600">{{ $l->progress_percent }}%</td>
                <td class="py-3 text-right font-semibold text-slate-900">{{ number_format($l->points, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection