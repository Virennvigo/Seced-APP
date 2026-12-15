@extends('seced.layout')
@section('title', $lesson->title)
@section('content')
<div class="mb-5">
    <h1 class="text-xl font-bold text-slate-900">{{ $lesson->module->title }}</h1>
    <div class="text-xs text-slate-400 mt-0.5">Materi Belajar / {{ $lesson->module->title }} / {{ $lesson->title }}</div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 h-fit">
        <div class="text-sm font-bold text-slate-900">Daftar Materi</div>
        <div class="text-xs text-slate-500 mt-1">{{ $done }} dari {{ $total }} materi selesai · {{ $percent }}%</div>
        <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden mt-2 mb-4">
            <div class="h-full bg-blue-600 rounded-full" style="width: {{ $percent }}%"></div>
        </div>

        <ul class="space-y-1.5 text-xs">
            @foreach($lesson->module->lessons as $item)
                @php $isDone = in_array($item->id, $completedIds, true); @endphp
                <li>
                    <a href="{{ route('lesson.show', $item->id) }}"
                       class="flex items-center justify-between px-3 py-2 rounded-lg {{ $item->id === $lesson->id ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}">
                        <span>{{ $item->title }}</span>
                        @if($isDone)
                            <span class="text-emerald-600 font-bold">✓</span>
                        @endif
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-7">
        <div class="flex items-center gap-2 text-xs mb-3">
            <span class="px-2.5 py-1 rounded-full bg-blue-50 text-blue-600 font-medium">Materi {{ $lesson->sort_order }} dari {{ $total }}</span>
            <span class="text-slate-400">{{ $lesson->duration_minutes }} menit · Bacaan {{ strtolower($lesson->module->level) }}</span>
        </div>

        <h2 class="text-xl font-bold text-slate-900">{{ $lesson->title }}</h2>

        @if($lesson->objectives)
        <div class="mt-4 p-4 rounded-xl bg-blue-50/70 border border-blue-100 text-xs text-blue-900">
            <div class="font-semibold mb-1">Setelah membaca, kamu dapat:</div>
            <p>{{ $lesson->objectives }}</p>
        </div>
        @endif

        <div class="mt-5 text-sm text-slate-700 leading-relaxed space-y-3">
            <p>{{ $lesson->content }}</p>
        </div>

        @if($lesson->code_sample)
        <div class="mt-5 p-4 rounded-xl bg-slate-50 border border-slate-200/80 font-mono text-xs text-slate-800 whitespace-pre-line">{{ $lesson->code_sample }}</div>
        @endif

        @if($lesson->safety_note)
        <div class="mt-5 p-4 rounded-xl bg-amber-50 border border-amber-200/80 text-xs text-amber-900">
            {{ $lesson->safety_note }}
        </div>
        @endif

        <div class="mt-7 pt-5 border-t border-slate-100 flex items-center justify-between">
            @if($prevLesson)
                <a href="{{ route('lesson.show', $prevLesson->id) }}" class="px-4 py-2 rounded-lg border border-slate-200 text-xs font-medium text-slate-700">
                    Materi Sebelumnya
                </a>
            @else
                <span></span>
            @endif

            <form method="POST" action="{{ route('lesson.complete', $lesson->id) }}">
                @csrf
                <button type="submit" class="px-4 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium">
                    Selesai & Lanjut →
                </button>
            </form>
        </div>
    </div>
</div>
@endsection