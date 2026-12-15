@extends('seced.layout')
@section('title', 'Admin Panel')
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Admin Panel & Manajemen Role</h1>
    <p class="text-sm text-slate-500 mt-1">Atur hak akses akun antara Admin, Pengajar, dan Pengguna.</p>
</div>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4">
        <div class="text-xs text-slate-400">Total Akun</div>
        <div class="text-xl font-bold text-slate-900 mt-1">{{ $stats['total_users'] }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4">
        <div class="text-xs text-slate-400">Admin</div>
        <div class="text-xl font-bold text-slate-900 mt-1">{{ $stats['admin'] }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4">
        <div class="text-xs text-slate-400">Pengajar</div>
        <div class="text-xl font-bold text-slate-900 mt-1">{{ $stats['pengajar'] }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4">
        <div class="text-xs text-slate-400">Pengguna</div>
        <div class="text-xl font-bold text-slate-900 mt-1">{{ $stats['pengguna'] }}</div>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 p-6 overflow-x-auto">
    <table class="w-full text-left text-xs">
        <thead>
            <tr class="border-b border-slate-100 text-slate-400">
                <th class="py-2.5">Nama</th>
                <th class="py-2.5">Email</th>
                <th class="py-2.5">Role Saat Ini</th>
                <th class="py-2.5 text-right">Ubah Role</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($users as $u)
            <tr>
                <td class="py-3 font-semibold text-slate-900">{{ $u->name }}</td>
                <td class="py-3 text-slate-500">{{ $u->email }}</td>
                <td class="py-3"><span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-600 font-medium">{{ $u->role }}</span></td>
                <td class="py-3 text-right">
                    <form method="POST" action="{{ route('admin.users.role', $u->id) }}" class="inline-flex gap-2">
                        @csrf
                        @method('PATCH')
                        <select name="role" class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs">
                            <option value="pengguna" {{ $u->role === 'pengguna' ? 'selected' : '' }}>pengguna</option>
                            <option value="pengajar" {{ $u->role === 'pengajar' ? 'selected' : '' }}>pengajar</option>
                            <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>admin</option>
                        </select>
                        <button type="submit" class="px-3 py-1 rounded-lg bg-blue-600 text-white font-medium">Simpan</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection