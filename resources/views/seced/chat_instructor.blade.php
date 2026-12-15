@extends('seced.layout')
@php
    $isAdmin = auth()->check() && auth()->user()->role === 'admin';
    $pageTitle = $isAdmin ? 'Respons Chat Peserta & Pengajar' : 'Meja Pengajar';
    $replyPlaceholder = $isAdmin ? 'Tulis balasan admin...' : 'Tulis balasan pengajar...';
@endphp

@section('title', $pageTitle)
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">{{ $pageTitle }}</h1>
    <p class="text-sm text-slate-500 mt-1">
        {{ $isAdmin
            ? 'Tanggapi pertanyaan dan permintaan bantuan dari pengajar maupun peserta.'
            : 'Tanggapi pertanyaan peserta yang meminta bantuan pengajar.' }}
    </p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Daftar Thread dari Peserta & Pengajar --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 space-y-2.5">
        @forelse($threads as $t)
            @php
                $isSelected = $selectedThread && $selectedThread->id === $t->id;
                $senderRole = $t->user->role ?? 'pengguna';
                $senderRoleLabel = $senderRole === 'pengajar' ? 'Pengajar' : 'Peserta';
            @endphp
            <a href="{{ route('instructor.desk', ['thread_id' => $t->id]) }}"
               class="block p-3.5 rounded-xl border transition {{ $isSelected ? 'border-blue-600 bg-blue-50/40' : 'border-slate-200/70 hover:border-slate-300' }}">
                <div class="flex items-center justify-between gap-2">
                    <div class="text-xs font-bold text-slate-900 truncate">{{ $t->user->name ?? 'Pengguna' }}</div>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $senderRole === 'pengajar' ? 'bg-indigo-50 text-indigo-700' : 'bg-slate-100 text-slate-700' }}">
                        {{ $senderRoleLabel }}
                    </span>
                </div>
                <div class="text-[11px] text-slate-500 mt-1">Status: {{ $t->status }}</div>
                @if($t->subject)
                    <div class="text-[11px] text-slate-400 truncate mt-0.5">{{ $t->subject }}</div>
                @endif
            </a>
        @empty
            <p class="text-xs text-slate-400 text-center py-8">Belum ada pesan masuk dari peserta atau pengajar.</p>
        @endforelse
    </div>

    {{-- Panel Percakapan --}}
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-6 flex flex-col justify-between min-h-[420px]">
        @if($selectedThread)
            @php
                $threadSenderRole = ($selectedThread->user->role ?? 'pengguna') === 'pengajar' ? 'Pengajar' : 'Peserta';
            @endphp
            <div>
                <div class="pb-4 border-b border-slate-100">
                    <div class="text-sm font-bold text-slate-900">
                        Percakapan dengan {{ $selectedThread->user->name ?? 'Pengguna' }}
                        <span class="text-xs font-normal text-slate-500">({{ $threadSenderRole }} · {{ $selectedThread->user->email ?? '-' }})</span>
                    </div>
                </div>

                <div class="space-y-3 my-4 max-h-[300px] overflow-y-auto pr-1">
                    @forelse($selectedThread->messages as $msg)
                        @php
                            $isStaffReply = in_array($msg->sender_type, ['instructor', 'admin'], true);
                            $msgSenderName = $msg->sender->name
                                ?? (($msg->sender->role ?? null) === 'admin' ? 'Admin' : 'Pengajar');
                        @endphp
                        <div class="flex {{ $isStaffReply ? 'justify-end' : 'justify-start' }}">
                            <div class="max-w-lg rounded-2xl px-4 py-3 text-xs leading-relaxed {{ $isStaffReply ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-800' }}">
                                <div class="text-[10px] font-semibold opacity-75 mb-1">
                                    @if($msg->sender_type === 'user')
                                        {{ $selectedThread->user->name ?? $threadSenderRole }} ({{ $threadSenderRole }})
                                    @elseif($isStaffReply)
                                        {{ (($msg->sender->role ?? null) === 'admin') ? 'Admin' : 'Pengajar' }} ({{ $msgSenderName }})
                                    @else
                                        Bot SecEd
                                    @endif
                                </div>
                                <div>{{ $msg->message }}</div>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-8">Belum ada pesan pada percakapan ini.</p>
                    @endforelse
                </div>
            </div>

            <form method="POST" action="{{ route('instructor.reply', $selectedThread->id) }}" class="pt-4 border-t border-slate-100 flex gap-2">
                @csrf
                <input type="text" name="message" placeholder="{{ $replyPlaceholder }}" required
                       class="flex-1 rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium">
                    Balas
                </button>
            </form>
        @else
            <div class="flex items-center justify-center h-full text-xs text-slate-400 py-16">
                Pilih percakapan di sebelah kiri untuk menanggapi pesan.
            </div>
        @endif
    </div>
</div>
@endsection