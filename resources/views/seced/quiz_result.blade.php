@extends('seced.layout')
@section('title', 'Hasil Kuis')
@section('content')
<div class="mb-5">
    <h1 class="text-xl font-bold text-slate-900">Hasil Kuis</h1>
    <div class="text-xs text-slate-400 mt-0.5">{{ $quiz->lesson->module->title ?? '' }} / {{ $quiz->title }}</div>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 p-6 mb-6 flex flex-wrap items-center gap-6">
    <div class="w-24 h-24 rounded-full border-4 border-blue-600 flex flex-col items-center justify-center">
        <span class="text-2xl font-bold text-blue-600">{{ $attempt->score }}</span>
        <span class="text-[11px] text-slate-400">dari 100</span>
    </div>
    <div class="flex-1">
        <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $attempt->passed ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
            {{ $attempt->passed ? 'Lulus' : 'Belum Lulus' }} · Nilai minimum {{ $quiz->passing_score }}
        </span>
        <h2 class="text-lg font-bold text-slate-900 mt-2">
            {{ $attempt->passed ? 'Bagus! Dasarnya sudah kamu pahami.' : 'Yuk coba lagi untuk mencapai nilai minimum.' }}
        </h2>
        <div class="text-xs mt-2 flex gap-4">
            <span class="text-emerald-600 font-semibold">{{ $attempt->correct_count }} benar</span>
            <span class="text-red-500 font-semibold">{{ $attempt->wrong_count }} salah</span>
        </div>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('quiz.show', $quiz->id) }}" class="px-4 py-2 rounded-lg border border-slate-200 text-xs font-medium">Ulangi Kuis</a>
        <a href="{{ route('labs') }}" class="px-4 py-2 rounded-lg bg-blue-600 text-white text-xs font-medium">Lanjut Belajar →</a>
    </div>
</div>

<div class="space-y-3">
    @foreach($attempt->details ?? [] as $d)
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5">
        <div class="flex justify-between items-start gap-3">
            <div class="text-sm font-semibold text-slate-900">{{ $d['number'] }}. {{ $d['question'] }}</div>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $d['is_correct'] ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-600' }}">
                {{ $d['is_correct'] ? 'Benar' : 'Salah' }}
            </span>
        </div>
        <div class="text-xs mt-2 {{ $d['is_correct'] ? 'text-emerald-600' : 'text-red-500' }}">
            Jawabanmu: {{ $d['chosen'] ?? '-' }}
        </div>
        @if(! $d['is_correct'])
        <div class="text-xs text-emerald-600 mt-0.5">Jawaban benar: {{ $d['correct_option'] }}</div>
        @endif
        @if(!empty($d['explanation']))
        <p class="text-xs text-slate-500 mt-2">{{ $d['explanation'] }}</p>
        @endif
    </div>
    @endforeach
</div>
@endsection