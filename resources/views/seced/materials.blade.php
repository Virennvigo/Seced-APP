@extends('seced.layout')
@section('title', 'Materi Belajar')
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Materi Belajar</h1>
    <p class="text-sm text-slate-500 mt-1">Bangun fondasi keamanan siber, satu materi setiap hari.</p>
</div>

@if($lastLesson)
<div class="bg-blue-50/70 border border-blue-100 rounded-2xl p-5 mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <div class="text-[11px] font-bold tracking-wider uppercase text-blue-600">Lanjutkan dari Terakhir</div>
        <div class="text-base font-bold text-slate-900 mt-0.5">{{ $lastLesson->title }}</div>
        <div class="text-xs text-slate-500 mt-0.5">{{ $lastLesson->module->title ?? '' }} · {{ $lastLesson->duration_minutes }} menit</div>
    </div>
    <a href="{{ route('lesson.show', $lastLesson->id) }}"
       class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium">
        Buka Materi →
    </a>
</div>
@endif

<form method="GET" action="{{ route('materials') }}" class="mb-5 flex justify-end">
    <input type="text" name="q" value="{{ $search }}" placeholder="Cari materi belajar..."
           class="w-full sm:w-64 rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs">
</form>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    @foreach($modules as $m)
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-3">
                <div class="w-9 h-9 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-sm">◈</div>
                <span class="px-2.5 py-1 rounded-full text-[11px] font-medium bg-blue-50 text-blue-600">{{ $m->status_label }}</span>
            </div>
            <h2 class="text-base font-bold text-slate-900">{{ $m->title }}</h2>
            <p class="text-xs text-slate-400 mt-0.5">{{ $m->subtitle }}</p>
            <p class="text-xs text-slate-600 mt-2.5 leading-relaxed">{{ $m->description }}</p>
        </div>

        <div class="mt-5">
            <div class="flex justify-between text-xs mb-1.5">
                <span class="text-slate-500">{{ $m->done_count }} dari {{ $m->total_count }} materi selesai</span>
                <span class="font-semibold text-blue-600">{{ $m->percent }}%</span>
            </div>
            <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden mb-4">
                <div class="h-full bg-blue-600 rounded-full" style="width: {{ $m->percent }}%"></div>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-xs text-slate-400">Tingkat {{ strtolower($m->level) }}</span>
                @php $firstLesson = $m->lessons->first(); @endphp
                @if($firstLesson)
                    <a href="{{ route('lesson.show', $firstLesson->id) }}"
                       class="px-3.5 py-2 rounded-lg border border-slate-200 hover:border-blue-600 text-xs font-medium text-slate-800">
                        Lanjutkan Belajar →
                    </a>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection