@extends('seced.layout')
@section('title', 'Review Materi')
@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Review Materi</h1>
        <p class="text-sm text-slate-500 mt-1">Tinjau materi yang sudah tersedia maupun yang baru dibuat sebelum dipakai peserta.</p>
    </div>
    <a href="{{ route('instructor.lesson.create') }}"
       class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium shrink-0 whitespace-nowrap transition">
        + Buat Materi & Kuis
    </a>
</div>

<form method="GET" action="{{ route('instructor.materials.review') }}" class="mb-6 flex flex-col sm:flex-row gap-2.5 max-w-xl">
    <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Cari judul modul atau deskripsi..."
           class="flex-1 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm text-slate-800">
    <div class="flex gap-2">
        <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-medium">
            Cari
        </button>
        @if(! empty($search))
            <a href="{{ route('instructor.materials.review') }}"
               class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-slate-600 text-xs font-medium flex items-center">
                Reset
            </a>
        @endif
    </div>
</form>

<div class="space-y-5">
    @forelse($modules as $m)
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pb-4 border-b border-slate-100">
                <div>
                    <h2 class="text-base font-bold text-slate-900">{{ $m->title }}</h2>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $m->description ?: $m->subtitle }}</p>
                </div>
                <span class="text-xs font-medium px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 self-start sm:self-auto shrink-0">
                    {{ $m->lessons->count() }} Materi
                </span>
            </div>

            <div class="mt-4 divide-y divide-slate-100">
                @forelse($m->lessons as $lesson)
                    <div class="py-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-sm font-semibold text-slate-900">{{ $lesson->title }}</span>
                                <span class="text-[11px] px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 font-medium">
                                    {{ ucfirst($lesson->type ?? 'reading') }}
                                </span>
                                @if($lesson->quiz)
                                    <span class="text-[11px] px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 font-medium">
                                        Ada Kuis
                                    </span>
                                @endif
                            </div>
                            <div class="text-xs text-slate-500 mt-1">
                                Durasi {{ $lesson->duration_minutes ?? 15 }} menit
                                @if(! empty($lesson->objectives))
                                    · {{ \Illuminate\Support\Str::limit($lesson->objectives, 90) }}
                                @endif
                            </div>
                        </div>

                        <a href="{{ route('lesson.show', $lesson->id) }}"
                           class="inline-flex items-center justify-center px-3.5 py-2 rounded-lg border border-slate-200 hover:border-blue-600 hover:text-blue-600 text-slate-700 text-xs font-medium shrink-0 whitespace-nowrap transition">
                            Review Materi →
                        </a>
                    </div>
                @empty
                    <p class="py-3 text-xs text-slate-400">Belum ada materi pada modul ini.</p>
                @endforelse
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-slate-200/80 p-8 text-center text-sm text-slate-500">
            Tidak ada modul atau materi yang cocok dengan pencarian.
        </div>
    @endforelse
</div>
@endsection