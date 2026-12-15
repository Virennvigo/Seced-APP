@extends('seced.layout')
@section('title', 'Sertifikat')
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Sertifikat Kelulusan</h1>
    <p class="text-sm text-slate-500 mt-1">Bukti penyelesaian modul keamanan siber di SecEd.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    @foreach($modules as $m)
    @php
        $cert = $certificates->firstWhere('module_id', $m->id);
        $total = $m->lessons->count();
        $done = $m->lessons->whereIn('id', $completedIds)->count();
    @endphp
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-3">
                <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $cert ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                    {{ $cert ? 'Tersedia' : 'Terkunci' }}
                </span>
                @if($cert)
                    <span class="font-mono text-xs text-slate-400">{{ $cert->certificate_number }}</span>
                @endif
            </div>
            <h2 class="text-base font-bold text-slate-900">{{ $m->title }}</h2>
            <p class="text-xs text-slate-500 mt-1">Progres penyelesaian: {{ $done }} dari {{ $total }} materi</p>
        </div>

        <div class="mt-5">
            @if($cert)
                <a href="{{ route('certificates.show', $cert->id) }}"
                   class="inline-block px-4 py-2 rounded-lg bg-blue-600 text-white text-xs font-medium">
                    Lihat & Cetak Sertifikat →
                </a>
            @else
                <span class="text-xs text-slate-400">Selesaikan seluruh materi & kuis modul ini untuk membuka sertifikat.</span>
            @endif
        </div>
    </div>
    @endforeach
</div>
@endsection