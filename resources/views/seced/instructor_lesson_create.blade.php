@extends('seced.layout')
@section('title', 'Tambah Materi')
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Tambah Materi Pembelajaran</h1>
    <p class="text-sm text-slate-500 mt-1">Buat materi baru untuk modul cybersecurity SecEd.</p>
</div>

<form method="POST" action="{{ route('instructor.lesson.store') }}" class="bg-white rounded-2xl border border-slate-200/80 p-7 space-y-4 max-w-3xl">
    @csrf
    <div>
        <label class="block text-xs font-medium text-slate-700 mb-1">Modul</label>
        <select name="module_id" required class="w-full rounded-lg border border-slate-200 px-3.5 py-2 text-sm">
            @foreach($modules as $m)
                <option value="{{ $m->id }}" {{ (string) old('module_id') === (string) $m->id ? 'selected' : '' }}>
                    {{ $m->title }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-medium text-slate-700 mb-1">Judul Materi</label>
            <input type="text" name="title" value="{{ old('title') }}" placeholder="Contoh: Mengenal Phishing & Social Engineering" required
                   class="w-full rounded-lg border border-slate-200 px-3.5 py-2 text-sm">
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Tipe</label>
                <select name="type" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                    <option value="reading" {{ old('type', 'reading') === 'reading' ? 'selected' : '' }}>Bacaan</option>
                    <option value="video" {{ old('type') === 'video' ? 'selected' : '' }}>Video</option>
                    <option value="quiz" {{ old('type') === 'quiz' ? 'selected' : '' }}>Kuis</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Durasi (Menit)</label>
                <input type="number" name="duration_minutes" value="{{ old('duration_minutes', 15) }}" min="1" required
                       class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
            </div>
        </div>
    </div>

    <div>
        <label class="block text-xs font-medium text-slate-700 mb-1">Tujuan Pembelajaran</label>
        <input type="text" name="objectives" value="{{ old('objectives') }}" placeholder="Setelah membaca, peserta dapat..."
               class="w-full rounded-lg border border-slate-200 px-3.5 py-2 text-sm">
    </div>

    <div>
        <label class="block text-xs font-medium text-slate-700 mb-1">Isi Materi</label>
        <textarea name="content" rows="5" required class="w-full rounded-lg border border-slate-200 px-3.5 py-2 text-sm">{{ old('content') }}</textarea>
    </div>

    <div>
        <label class="block text-xs font-medium text-slate-700 mb-1">Contoh Output / Kode (Opsional)</label>
        <textarea name="code_sample" rows="2" class="w-full rounded-lg border border-slate-200 px-3.5 py-2 font-mono text-xs">{{ old('code_sample') }}</textarea>
    </div>

    <div>
        <label class="block text-xs font-medium text-slate-700 mb-1">Catatan Etika & Keamanan Simulasi</label>
        <input type="text" name="safety_note" value="{{ old('safety_note') }}" placeholder="Gunakan hanya lingkungan simulasi aman yang diizinkan."
               class="w-full rounded-lg border border-slate-200 px-3.5 py-2 text-sm">
    </div>

    <div class="pt-2 flex gap-3">
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium">
            Simpan Materi
        </button>
        <a href="{{ auth()->check() && auth()->user()->role === 'admin' ? route('dashboard') : route('materials') }}"
           class="px-4 py-2.5 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 hover:bg-slate-50">
            Batal
        </a>
    </div>
</form>
@endsection