@extends('seced.layout')
@section('title', $lesson->title)
@section('content')
@php
    $role = $user->role ?? 'pengguna';
    $isStaff = in_array($role, ['pengajar', 'admin'], true);
@endphp

<div class="mb-5">
    <h1 class="text-xl font-bold text-slate-900">{{ $lesson->module->title }}</h1>
    <div class="text-xs text-slate-400 mt-0.5 break-words">
        {{ $role === 'pengajar' ? 'Review Materi' : 'Materi Belajar' }} / {{ $lesson->module->title }} / {{ $lesson->title }}
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 h-fit">
        <div class="text-sm font-bold text-slate-900">Daftar Materi</div>
        @if($role === 'pengguna')
            <div class="text-xs text-slate-500 mt-1">{{ $done }} dari {{ $total }} materi selesai · {{ $percent }}%</div>
            <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden mt-2 mb-4">
                <div class="h-full bg-blue-600 rounded-full" style="width: {{ $percent }}%"></div>
            </div>
        @else
            <div class="text-xs text-slate-500 mt-1 mb-4">{{ $total }} materi pada modul ini</div>
        @endif

        <ul class="space-y-1.5 text-xs">
            @foreach($lesson->module->lessons as $item)
                @php $isDone = in_array($item->id, $completedIds, true); @endphp
                <li>
                    <a href="{{ route('lesson.show', $item->id) }}"
                       class="flex items-center justify-between gap-2 px-3 py-2 rounded-lg {{ $item->id === $lesson->id ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}">
                        <span class="min-w-0 break-words">{{ $item->title }}</span>
                        @if($role === 'pengguna' && $isDone)
                            <span class="text-emerald-600 font-bold shrink-0">✓</span>
                        @endif
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-7 min-w-0">
        <div class="flex flex-wrap items-center gap-2 text-xs mb-3">
            <span class="px-2.5 py-1 rounded-full bg-blue-50 text-blue-600 font-medium">
                Materi {{ $lesson->sort_order }} dari {{ $total }}
            </span>
            <span class="text-slate-400">
                {{ $lesson->duration_minutes }} menit · {{ ucfirst($lesson->type ?? 'reading') }} {{ strtolower($lesson->module->level ?? 'pemula') }}
            </span>
            @if($isStaff)
                <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 font-medium">
                    Mode Review ({{ ucfirst($role) }})
                </span>
            @endif
        </div>

        <h2 class="text-xl font-bold text-slate-900 break-words">{{ $lesson->title }}</h2>

        @if($lesson->objectives)
            <div class="mt-4 p-4 rounded-xl bg-blue-50/70 border border-blue-100 text-xs text-blue-900">
                <div class="font-semibold mb-1">Tujuan Pembelajaran:</div>
                <p>{{ $lesson->objectives }}</p>
            </div>
        @endif

        <div class="mt-5 text-sm text-slate-700 leading-relaxed space-y-3 break-words">
            <p>{{ $lesson->content }}</p>
        </div>

        @if($lesson->code_sample)
            <div class="mt-5 p-4 rounded-xl bg-slate-50 border border-slate-200/80 font-mono text-xs text-slate-800 whitespace-pre-wrap overflow-x-auto">{{ $lesson->code_sample }}</div>
        @endif

        @if($lesson->safety_note)
            <div class="mt-5 p-4 rounded-xl bg-amber-50 border border-amber-200/80 text-xs text-amber-900">
                {{ $lesson->safety_note }}
            </div>
        @endif

        @if($isStaff && $lesson->quiz)
            <div class="mt-5 p-4 rounded-xl bg-slate-50 border border-slate-200/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="text-xs">
                    <div class="font-semibold text-slate-900">Kuis Terkait: {{ $lesson->quiz->title }}</div>
                    <div class="text-slate-500 mt-0.5">Nilai kelulusan minimum: {{ $lesson->quiz->passing_score }}</div>
                </div>
                @if($role === 'pengajar')
                    <a href="{{ route('quiz.show', $lesson->quiz->id) }}"
                       class="inline-flex items-center justify-center px-3.5 py-2 rounded-lg border border-slate-200 bg-white hover:border-blue-600 hover:text-blue-600 text-slate-700 text-xs font-medium shrink-0">
                        Pratinjau Kuis →
                    </a>
                @endif
            </div>
        @endif

        <div class="mt-7 pt-5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
            @if($prevLesson)
                <a href="{{ route('lesson.show', $prevLesson->id) }}"
                   class="px-4 py-2 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 hover:bg-slate-50">
                    ← Materi Sebelumnya
                </a>
            @else
                <span></span>
            @endif

            @if($role === 'pengguna')
                <form method="POST" action="{{ route('lesson.complete', $lesson->id) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium">
                        Selesai & Lanjut →
                    </button>
                </form>
            @elseif($role === 'pengajar')
                <div class="flex flex-wrap items-center gap-2">
                    @if($nextLesson)
                        <a href="{{ route('lesson.show', $nextLesson->id) }}"
                           class="px-4 py-2.5 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 hover:bg-slate-50">
                            Materi Berikutnya →
                        </a>
                    @endif
                    <a href="{{ route('instructor.materials.review') }}"
                       class="px-4 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium">
                        Kembali ke Review Materi
                    </a>
                </div>
            @else
                <a href="{{ route('dashboard') }}"
                   class="px-4 py-2.5 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 hover:bg-slate-50">
                    Kembali ke Dashboard
                </a>
            @endif
        </div>
    </div>
</div>
@endsection