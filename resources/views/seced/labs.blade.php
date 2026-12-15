@extends('seced.layout')
@section('title', 'Lab Praktik')
@section('content')
<div class="mb-5">
    <h1 class="text-2xl font-bold text-slate-900">Lab Praktik</h1>
    <p class="text-sm text-slate-500 mt-1">Ubah pemahaman menjadi keterampilan melalui latihan terpandu.</p>
</div>

<div class="p-4 rounded-xl bg-blue-50/80 border border-blue-100 text-xs text-blue-900 mb-6">
    <span class="font-semibold">Lingkungan simulasi aman:</span> Semua target dan data latihan bersifat fiktif serta terisolasi. Tidak ada pemindaian ke jaringan publik. Gunakan hanya target yang disediakan SecEd.
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-4">
        @foreach($labs as $lab)
        @php
            $pivot = $userLabs->get($lab->id)?->pivot;
            $doneSteps = $pivot && $pivot->completed_steps ? json_decode($pivot->completed_steps, true) : [];
            $isSelected = $selectedLab && $selectedLab->id === $lab->id;
        @endphp
        <div class="bg-white rounded-2xl border {{ $isSelected ? 'border-blue-600 ring-1 ring-blue-600' : 'border-slate-200/80' }} p-5 flex items-center justify-between gap-4">
            <div>
                <div class="text-base font-bold text-slate-900">{{ $lab->title }}</div>
                <div class="text-xs text-slate-400 mt-0.5">{{ $lab->category }} · {{ $lab->duration_minutes }} menit · {{ $lab->level }}</div>
                <div class="text-xs text-slate-500 mt-3">{{ count($doneSteps) }} dari {{ count($lab->steps ?? []) }} langkah</div>
            </div>
            <div class="mt-5 pt-4 border-t border-slate-100">
    <div class="text-xs font-bold text-slate-800 mb-2">Konsol Simulasi Aman</div>
    <div class="bg-[#081224] text-emerald-400 font-mono text-[11px] p-3.5 rounded-xl min-h-[110px] whitespace-pre-line">
        @if(session('terminal_output'))
$ {{ session('terminal_cmd') }}
{{ session('terminal_output') }}
        @else
Ketik perintah di bawah (coba: help, scope, nmap {{ $selectedLab->target_host }}, verify 22)
        @endif
    </div>
    <form method="POST" action="{{ route('lab.command', $selectedLab->id) }}" class="mt-2.5 flex gap-2">
        @csrf
        <input type="text" name="command" placeholder="Contoh: nmap {{ $selectedLab->target_host }}" required
               class="flex-1 rounded-lg border border-slate-200 px-3 py-2 font-mono text-xs">
        <button type="submit" class="px-3.5 py-2 rounded-lg bg-blue-600 text-white text-xs font-medium">
            Jalankan
        </button>
    </form>
</div>
            <a href="{{ route('labs', ['lab_id' => $lab->id]) }}"
               class="px-3.5 py-2 rounded-lg text-xs font-medium {{ $isSelected ? 'bg-blue-50 text-blue-600' : 'border border-slate-200 text-slate-700 hover:border-blue-600' }}">
                {{ $isSelected ? 'Dipilih' : 'Lihat Lab →' }}
            </a>
        </div>
        @endforeach
    </div>

    @if($selectedLab)
    @php
        $pivot = $userLabs->get($selectedLab->id)?->pivot;
        $doneSteps = $pivot && $pivot->completed_steps ? json_decode($pivot->completed_steps, true) : [];
    @endphp
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 h-fit">
        <div class="flex gap-2 text-[11px] mb-3">
            <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-600 font-medium">Petunjuk Lab</span>
            <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600">{{ $selectedLab->level }}</span>
        </div>
        <h2 class="text-lg font-bold text-slate-900">{{ $selectedLab->title }}</h2>
        <p class="text-xs text-slate-500 mt-1.5">{{ $selectedLab->summary }}</p>

        @if($selectedLab->target_host)
        <div class="mt-4 p-3.5 rounded-xl bg-slate-50 border border-slate-200/70">
            <div class="text-[10px] font-bold tracking-wider uppercase text-slate-400">Target Simulasi</div>
            <div class="font-mono text-xs font-semibold text-slate-800 mt-1">{{ $selectedLab->target_host }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Hanya tersedia di dalam simulasi SecEd.</div>
        </div>
        @endif

        <div class="mt-5 space-y-3">
            @foreach($selectedLab->steps ?? [] as $i => $step)
            @php $stepDone = in_array($i, $doneSteps, true); @endphp
            <form method="POST" action="{{ route('lab.step', $selectedLab->id) }}" class="flex items-start justify-between gap-2 text-xs">
                @csrf
                <input type="hidden" name="step_index" value="{{ $i }}">
                <div>
                    <div class="font-semibold {{ $stepDone ? 'text-emerald-700' : 'text-slate-800' }}">
                        {{ $stepDone ? '✓ ' : '○ ' }}{{ $step['title'] }}
                    </div>
                    <div class="text-slate-400 mt-0.5">{{ $step['desc'] }}</div>
                </div>
                @unless($stepDone)
                <button type="submit" class="text-blue-600 hover:underline shrink-0">Selesai</button>
                @endunless
            </form>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection