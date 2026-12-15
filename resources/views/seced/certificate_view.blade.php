@extends('seced.layout')
@section('title', 'Sertifikat ' . $certificate->certificate_number)
@section('content')
<div class="mb-4 flex justify-between items-center">
    <a href="{{ route('certificates') }}" class="text-xs text-blue-600 hover:underline">← Kembali ke Daftar Sertifikat</a>
    <button onclick="window.print()" class="px-4 py-2 rounded-lg bg-blue-600 text-white text-xs font-medium">Cetak / Simpan PDF</button>
</div>

<div class="bg-white rounded-2xl border-2 border-slate-200 p-10 text-center max-w-3xl mx-auto shadow-sm">
    <div class="text-xs font-bold tracking-widest uppercase text-blue-600">SecEd · Security Education</div>
    <h1 class="text-2xl font-bold text-slate-900 mt-3">Sertifikat Penyelesaian Modul</h1>
    <p class="text-xs text-slate-500 mt-4">Diberikan kepada:</p>
    <div class="text-3xl font-bold text-slate-900 mt-2">{{ $certificate->user->name }}</div>
    <p class="text-xs text-slate-500 mt-4">Atas keberhasilan menyelesaikan seluruh materi dan evaluasi pada modul:</p>
    <div class="text-lg font-bold text-blue-600 mt-1">{{ $certificate->module->title }}</div>

    <div class="mt-8 pt-6 border-t border-slate-100 flex justify-between text-xs text-slate-500">
        <div>Nomor Sertifikat: <span class="font-mono font-semibold text-slate-800">{{ $certificate->certificate_number }}</span></div>
        <div>Tanggal Terbit: {{ $certificate->issued_at->translatedFormat('d F Y') }}</div>
    </div>
</div>
@endsection