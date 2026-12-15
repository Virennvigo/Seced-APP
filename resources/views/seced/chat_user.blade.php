@extends('seced.layout')
@section('title', 'Chat & Pengajar')
@section('content')
@php
    $isAdminTopic = str_contains((string) $latestThread->subject, 'Admin');
    $targetLabel = $isAdminTopic ? 'Admin' : 'Pengajar';
@endphp

<div class="mb-5 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Asisten Belajar & Bantuan</h1>
        <p class="text-sm text-slate-500 mt-1">Tanya bot otomatis atau sambungkan percakapan ke pengajar (materi/lab) maupun admin (sistem/chatbot).</p>
    </div>

    @if($latestThread->status === 'bot')
        <div class="flex gap-2">
            <form method="POST" action="{{ route('chat.escalate', $latestThread->id) }}">
                @csrf
                <input type="hidden" name="topic" value="pengajar">
                <button type="submit" class="px-3.5 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium">
                    Hubungkan ke Pengajar
                </button>
            </form>
            <form method="POST" action="{{ route('chat.escalate', $latestThread->id) }}">
                @csrf
                <input type="hidden" name="topic" value="admin">
                <button type="submit" class="px-3.5 py-2 rounded-lg border border-slate-300 hover:border-blue-600 text-slate-800 text-xs font-medium">
                    Hubungkan ke Admin
                </button>
            </form>
        </div>
    @else
        <span class="px-3 py-1.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
            Status: {{ $latestThread->status === 'waiting_instructor' ? "Menunggu {$targetLabel}" : "Terhubung dengan {$targetLabel}" }}
        </span>
    @endif
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 p-6 space-y-4">
    <div id="chat-messages-box" class="space-y-3 max-h-[420px] overflow-y-auto pr-1">
        @forelse($latestThread->messages as $msg)
            @php $isMe = $msg->sender_type === 'user'; @endphp
            <div class="flex {{ $isMe ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-lg rounded-2xl px-4 py-3 text-xs leading-relaxed {{ $isMe ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-800' }}">
                    <div class="text-[10px] font-semibold opacity-75 mb-1">
                        @if($msg->sender_type === 'user')
                            Kamu
                        @elseif($msg->sender_type === 'instructor')
                            @php $roleLabel = ($msg->sender->role ?? null) === 'admin' ? 'Admin' : 'Pengajar'; @endphp
                            {{ $roleLabel }} ({{ $msg->sender->name ?? $roleLabel }})
                        @else
                            Bot SecEd
                        @endif
                    </div>
                    <div>{{ $msg->message }}</div>
                </div>
            </div>
        @empty
            <p class="text-xs text-slate-400 text-center py-8">Mulai ketik pertanyaan seputar materi, lab, atau sistem cybersecurity.</p>
        @endforelse
    </div>

    <form method="POST" action="{{ route('chat.send', $latestThread->id) }}" class="pt-4 border-t border-slate-100 flex gap-2">
        @csrf
        <input type="text" name="message" placeholder="Tulis pesan..." required
               class="flex-1 rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs">
        <button type="submit" class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium">
            Kirim
        </button>
    </form>
</div>

<script>
const box = document.getElementById('chat-messages-box');
if (box) {
    box.scrollTop = box.scrollHeight;
}

setInterval(async () => {
    try {
        const res = await fetch(`{{ route('chat.user') }}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        if (!res.ok) return;
        const html = await res.text();
        const doc = new DOMParser().parseFromString(html, 'text/html');
        const newBox = doc.getElementById('chat-messages-box');
        if (newBox && box && newBox.innerHTML.trim() !== box.innerHTML.trim()) {
            const wasAtBottom = box.scrollHeight - box.scrollTop - box.clientHeight < 60;
            box.innerHTML = newBox.innerHTML;
            if (wasAtBottom) {
                box.scrollTop = box.scrollHeight;
            }
        }
    } catch (_) {}
}, 4000);
</script>
@endsection