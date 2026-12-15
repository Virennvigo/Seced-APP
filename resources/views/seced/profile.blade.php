@extends('seced.layout')
@section('title', match($user->role) {
    'admin' => 'Profil Admin',
    'pengajar' => 'Profil Pengajar',
    default => 'Profil & Progres',
})
@section('content')
@php
    $isAdmin = $user->role === 'admin';
    $isInstructor = $user->role === 'pengajar';
@endphp

<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">
        @if($isAdmin)
            Profil Admin
        @elseif($isInstructor)
            Profil Pengajar
        @else
            Profil & Progres
        @endif
    </h1>
    <p class="text-sm text-slate-500 mt-1">
        @if($isAdmin)
            Kelola informasi dan keamanan akun administrator SecEd.
        @elseif($isInstructor)
            Pantau jumlah modul dan materi yang telah kamu buat serta kelola akun pengajar SecEd.
        @else
            Lihat perjalanan belajarmu dan kelola akun SecEd.
        @endif
    </p>
</div>

@if($isAdmin)
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 mb-6 flex flex-col sm:flex-row items-center gap-5">
        <div class="w-16 h-16 rounded-full bg-slate-900 text-white font-bold text-lg flex items-center justify-center shrink-0">
            {{ strtoupper(substr($user->name, 0, 2)) }}
        </div>
        <div class="text-center sm:text-left">
            <h2 class="text-base font-bold text-slate-900">{{ $user->name }}</h2>
            <div class="text-xs text-slate-400">{{ $user->email }}</div>
            <span class="inline-block mt-2 px-3 py-0.5 rounded-full bg-slate-100 text-slate-700 text-xs font-medium">Admin</span>
            <div class="text-xs text-slate-500 mt-2">
                Bergabung sejak {{ $user->created_at?->translatedFormat('d F Y') }}
            </div>
        </div>
    </div>
@elseif($isInstructor)
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 text-center">
            @if($user->avatarUrl())
                <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}"
                     class="w-16 h-16 rounded-full object-cover border border-slate-200 mx-auto">
            @else
                <div class="w-16 h-16 rounded-full bg-indigo-50 text-indigo-700 font-bold text-lg flex items-center justify-center mx-auto">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
            @endif
            <h2 class="text-base font-bold text-slate-900 mt-3">{{ $user->name }}</h2>
            <div class="text-xs text-slate-400">{{ $user->email }}</div>
            <span class="inline-block mt-2 px-3 py-0.5 rounded-full bg-indigo-50 text-indigo-700 text-xs font-medium">Pengajar</span>
            <div class="mt-4 pt-4 border-t border-slate-100 text-xs text-slate-500">
                Bergabung sejak {{ $user->created_at?->translatedFormat('d F Y') }}
            </div>
        </div>

        <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 flex flex-col justify-between">
                <div class="text-xs text-slate-400">Modul yang Dibuat</div>
                <div class="text-3xl font-bold text-slate-900 mt-2">{{ $instructorModulesCount ?? 0 }}</div>
                <div class="text-xs text-slate-500 mt-2">Total modul pembelajaran yang kamu susun</div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 flex flex-col justify-between">
                <div class="text-xs text-slate-400">Materi yang Dibuat</div>
                <div class="text-3xl font-bold text-blue-600 mt-2">{{ $instructorLessonsCount ?? 0 }}</div>
                <div class="text-xs text-slate-500 mt-2">Total materi pembelajaran yang kamu unggah</div>
            </div>
        </div>
    </div>
@else
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 text-center">
            @if($user->avatarUrl())
                <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}"
                     class="w-16 h-16 rounded-full object-cover border border-slate-200 mx-auto">
            @else
                <div class="w-16 h-16 rounded-full bg-blue-50 text-blue-600 font-bold text-lg flex items-center justify-center mx-auto">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
            @endif
            <h2 class="text-base font-bold text-slate-900 mt-3">{{ $user->name }}</h2>
            <div class="text-xs text-slate-400">{{ $user->email }}</div>
            <span class="inline-block mt-2 px-3 py-0.5 rounded-full bg-blue-50 text-blue-600 text-xs font-medium">{{ $user->level ?? 'Pemula' }}</span>
            <div class="mt-4 pt-4 border-t border-slate-100 text-xs text-slate-500 space-y-1">
                <div>Bergabung sejak {{ $user->created_at?->translatedFormat('d F Y') }}</div>
                <div>Tujuan: {{ $user->goal ?? 'Memahami dasar keamanan siber.' }}</div>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-5">
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6">
                <div class="flex justify-between items-baseline">
                    <div>
                        <div class="text-base font-bold text-slate-900">Progres Keseluruhan</div>
                        <div class="text-xs text-slate-500 mt-0.5">{{ $completedCount }} dari {{ $totalLessons }} materi selesai di {{ $modules->count() }} modul</div>
                    </div>
                    <div class="text-2xl font-bold text-blue-600">{{ $overallPercent }}%</div>
                </div>
                <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden mt-3">
                    <div class="h-full bg-blue-600 rounded-full" style="width: {{ $overallPercent }}%"></div>
                </div>
                <div class="text-xs text-slate-400 mt-2">Sedikit demi sedikit, pemahamanmu semakin kuat.</div>
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div class="bg-white rounded-2xl border border-slate-200/80 p-4">
                    <div class="text-xs text-slate-400">Materi Selesai</div>
                    <div class="text-xl font-bold text-slate-900 mt-1">{{ $completedCount }}</div>
                    <div class="text-[11px] text-emerald-600 mt-1">+2 minggu ini</div>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200/80 p-4">
                    <div class="text-xs text-slate-400">Lab Aktif</div>
                    <div class="text-xl font-bold text-slate-900 mt-1">{{ $activeLabsCount }}</div>
                    <div class="text-[11px] text-emerald-600 mt-1">Siap dilanjutkan</div>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200/80 p-4">
                    <div class="text-xs text-slate-400">Poin</div>
                    <div class="text-xl font-bold text-slate-900 mt-1">{{ number_format($user->points, 0, ',', '.') }}</div>
                    <div class="text-[11px] text-emerald-600 mt-1">Top 10% kelas</div>
                </div>
            </div>
        </div>
    </div>
@endif

@if(in_array($user->role, ['pengguna', 'pengajar'], true))
<div class="bg-white rounded-2xl border border-slate-200/80 p-6 mb-6">
    <h3 class="text-base font-bold text-slate-900 mb-1">Foto Profil</h3>
    <p class="text-xs text-slate-500 mb-4">Unggah foto berukuran kecil (maksimal 512 KB · JPG, JPEG, PNG, atau WebP).</p>

    <div class="flex flex-wrap items-center gap-4">
        @if($user->avatarUrl())
            <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}"
                 class="w-16 h-16 rounded-full object-cover border border-slate-200 shrink-0">
        @else
            <div class="w-16 h-16 rounded-full bg-slate-800 text-white text-base font-semibold flex items-center justify-center shrink-0">
                {{ strtoupper(substr($user->name, 0, 2)) }}
            </div>
        @endif

        <form method="POST" action="{{ route('profile.avatar') }}" enctype="multipart/form-data" class="flex flex-wrap items-center gap-2.5">
            @csrf
            @method('PATCH')
            <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" required
                   class="text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
            <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium">
                Simpan Foto
            </button>
        </form>
    </div>
</div>
@endif

@if(! $isAdmin && ! $isInstructor)
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6">
        <h3 class="text-base font-bold text-slate-900 mb-4">Progres per Modul</h3>
        <div class="space-y-4">
            @foreach($modules as $m)
            <div>
                <div class="flex justify-between text-xs mb-1">
                    <span class="font-medium text-slate-800">{{ $m->title }}</span>
                    <span class="text-slate-400">{{ $m->percent }}% · {{ $m->done_count }}/{{ $m->total_count }}</span>
                </div>
                <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                    <div class="h-full bg-blue-600 rounded-full" style="width: {{ $m->percent }}%"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 p-6">
        <h3 class="text-base font-bold text-slate-900 mb-4">Riwayat Belajar</h3>
        <div class="divide-y divide-slate-100">
            @forelse($activities as $act)
            <div class="py-3 flex items-center justify-between gap-3">
                <div>
                    <div class="text-[11px] text-slate-400">{{ $act->created_at?->translatedFormat('d M Y') }}</div>
                    <div class="text-xs font-semibold text-slate-900">{{ $act->title }}</div>
                    <div class="text-[11px] text-slate-400">{{ $act->category }} · {{ $act->activity_type }}{{ $act->meta_text ? ' · '.$act->meta_text : '' }}</div>
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-emerald-50 text-emerald-700">{{ $act->badge_text }}</span>
            </div>
            @empty
            <p class="text-xs text-slate-400 py-4">Belum ada aktivitas belajar tercatat.</p>
            @endforelse
        </div>
    </div>
</div>
@endif

<div class="bg-white rounded-2xl border border-slate-200/80 p-6">
    <h3 class="text-base font-bold text-slate-900 mb-4">Pengaturan Akun</h3>

    <form method="POST" action="{{ route('profile.update') }}" class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @csrf
        @method('PATCH')
        <div class="space-y-4">
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full rounded-lg border border-slate-200 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full rounded-lg border border-slate-200 px-3.5 py-2 text-sm">
            </div>
            <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium">
                Simpan Perubahan
            </button>
        </div>

        @if(! $isAdmin && ! $isInstructor)
        <div class="space-y-4 text-xs">
            <label class="flex items-center justify-between gap-4 cursor-pointer">
                <div>
                    <div class="font-semibold text-slate-800">Pengingat belajar</div>
                    <div class="text-slate-400">Terima pengingat belajar mingguan melalui email.</div>
                </div>
                <input type="checkbox" name="reminder_enabled" value="1" {{ $user->reminder_enabled ? 'checked' : '' }} class="w-4 h-4 accent-blue-600">
            </label>

            <label class="flex items-center justify-between gap-4 cursor-pointer">
                <div>
                    <div class="font-semibold text-slate-800">Informasi materi baru</div>
                    <div class="text-slate-400">Dapatkan kabar hanya saat ada materi dan modul terbaru yang diunggah pengajar.</div>
                </div>
                <input type="checkbox" name="new_content_notified" value="1" {{ $user->new_content_notified ? 'checked' : '' }} class="w-4 h-4 accent-blue-600">
            </label>
        </div>
        @endif
    </form>

    <div class="mt-6 pt-6 border-t border-slate-100">
        <h4 class="text-sm font-bold text-slate-900 mb-3">Ubah Kata Sandi</h4>
        @if($errors->any())
            <div class="mb-3 p-3 rounded-lg bg-red-50 text-red-600 text-xs">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('profile.password') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
            @csrf
            @method('PATCH')
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Kata Sandi Saat Ini</label>
                <input type="password" name="current_password" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Kata Sandi Baru</label>
                <input type="password" name="password" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-xs">
            </div>
            <div class="flex gap-2">
                <div class="flex-1">
                    <label class="block text-xs font-medium text-slate-700 mb-1">Konfirmasi Baru</label>
                    <input type="password" name="password_confirmation" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-xs">
                </div>
                <button type="submit" class="px-4 py-2 rounded-lg border border-slate-200 hover:border-blue-600 text-xs font-medium text-slate-800 shrink-0">
                    Ubah Kata Sandi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection