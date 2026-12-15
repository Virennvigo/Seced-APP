<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — SecEd</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#0B1528] flex items-center justify-center p-4">
<div class="w-full max-w-md bg-white rounded-2xl p-8 shadow-xl">
    <div class="text-center mb-6">
        <div class="w-10 h-10 rounded-xl bg-[#0B1528] text-white font-bold flex items-center justify-center mx-auto mb-2">S</div>
        <h1 class="text-lg font-bold text-slate-900">Daftar Akun</h1>
        <p class="text-xs text-slate-400 mt-1">Langkah pertama untuk memahami keamanan siber. Tidak perlu pengalaman sebelumnya.</p>
    </div>

    @if($errors->any())
        <div class="mb-4 p-3 rounded-lg bg-red-50 text-red-600 text-xs">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="space-y-3.5">
        @csrf
        <div>
            <label class="block text-xs font-medium text-slate-700 mb-1">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required
                   class="w-full rounded-lg border border-slate-200 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-700 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@seced.id" required
                   class="w-full rounded-lg border border-slate-200 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-700 mb-1">Kata Sandi</label>
            <input type="password" name="password" placeholder="Buat kata sandi" required
                   class="w-full rounded-lg border border-slate-200 px-3.5 py-2 text-sm">
            <p class="text-[11px] text-slate-400 mt-1">Minimal 8 karakter, gabungkan huruf dan angka.</p>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-700 mb-1">Konfirmasi Kata Sandi</label>
            <input type="password" name="password_confirmation" placeholder="Ulangi kata sandi" required
                   class="w-full rounded-lg border border-slate-200 px-3.5 py-2 text-sm">
        </div>
        <button type="submit" class="w-full py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium mt-2">
            Daftar Akun
        </button>
    </form>

    <p class="mt-5 text-center text-xs text-slate-500">
        Sudah punya akun? <a href="{{ route('login') }}" class="text-blue-600 font-medium hover:underline">Masuk</a>
    </p>
</div>
</body>
</html>