<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SecEd') — Security Education</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased overflow-x-hidden">
<div class="min-h-screen flex flex-col md:flex-row">
    {{-- Overlay gelap saat sidebar terbuka di HP --}}
    <div id="sidebarOverlay" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-950/50 z-30 hidden md:hidden"></div>

    {{-- Sidebar --}}
    <aside id="sidebar" class="fixed md:static inset-y-0 left-0 z-40 w-64 -translate-x-full md:translate-x-0 transition-transform duration-200 bg-[#081224] text-slate-300 flex flex-col justify-between shrink-0">
        <div>
            <div class="px-6 py-5 flex items-center justify-between border-b border-slate-800/70">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center text-white font-bold">S</div>
                    <span class="text-white font-semibold text-lg tracking-tight">SecEd</span>
                </div>
                <button type="button" onclick="toggleSidebar()" class="md:hidden text-slate-400 hover:text-white text-lg px-2">
                    ✕
                </button>
            </div>

            <nav class="px-3 py-5 space-y-1 text-sm">
                <a href="{{ auth()->check() ? route('dashboard') : route('login') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-slate-800/90 text-white font-medium' : 'hover:bg-slate-800/50 text-slate-400' }}">
                    <span>Dashboard</span>
                </a>

                @if(auth()->check() && auth()->user()->role === 'pengajar')
                    <a href="{{ route('instructor.materials.review') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('instructor.materials.review') || request()->routeIs('lesson.*') || request()->routeIs('quiz.*') ? 'bg-slate-800/90 text-white font-medium' : 'hover:bg-slate-800/50 text-slate-400' }}">
                        <span>Review Materi</span>
                    </a>
                @elseif(! auth()->check() || auth()->user()->role !== 'admin')
                    <a href="{{ route('materials') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('home') || request()->routeIs('materials') || request()->routeIs('lesson.*') || request()->routeIs('quiz.*') ? 'bg-slate-800/90 text-white font-medium' : 'hover:bg-slate-800/50 text-slate-400' }}">
                        <span>Materi Belajar</span>
                    </a>
                @endif

                @if(! auth()->check() || auth()->user()->role === 'pengguna')
                    <a href="{{ auth()->check() ? route('labs') : route('login') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('labs') ? 'bg-slate-800/90 text-white font-medium' : 'hover:bg-slate-800/50 text-slate-400' }}">
                        <span>Lab Praktik</span>
                    </a>
                @endif

                @if(auth()->check() && auth()->user()->role === 'pengguna')
                    <a href="{{ route('certificates') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('certificates*') ? 'bg-slate-800/90 text-white font-medium' : 'hover:bg-slate-800/50 text-slate-400' }}">
                        <span>Sertifikat</span>
                    </a>
                @endif

                @if(auth()->check() && auth()->user()->role === 'pengajar')
                    <a href="{{ route('chat.user') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('chat.user') ? 'bg-slate-800/90 text-white font-medium' : 'hover:bg-slate-800/50 text-slate-400' }}">
                        <span>Chat ke Admin</span>
                    </a>
                @elseif(! auth()->check() || auth()->user()->role !== 'admin')
                    <a href="{{ auth()->check() ? route('chat.user') : route('login') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('chat.user') ? 'bg-slate-800/90 text-white font-medium' : 'hover:bg-slate-800/50 text-slate-400' }}">
                        <span>Chat & Bantuan</span>
                    </a>
                @endif

                @if(auth()->check() && in_array(auth()->user()->role, ['pengajar', 'admin'], true))
                    <a href="{{ route('instructor.desk') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('instructor.desk') ? 'bg-slate-800/90 text-white font-medium' : 'hover:bg-slate-800/50 text-slate-400' }}">
                        <span>Chat</span>
                    </a>
                    @if(auth()->user()->role === 'pengajar')
                        <a href="{{ route('instructor.progress') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('instructor.progress') ? 'bg-slate-800/90 text-white font-medium' : 'hover:bg-slate-800/50 text-slate-400' }}">
                            <span>Pantau Progres</span>
                        </a>
                    @endif
                    <a href="{{ route('instructor.lesson.create') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('instructor.lesson.create') ? 'bg-slate-800/90 text-white font-medium' : 'hover:bg-slate-800/50 text-slate-400' }}">
                        <span>Buat Materi & Kuis</span>
                    </a>
                @endif

                @if(auth()->check() && auth()->user()->role === 'admin')
                    <a href="{{ route('admin.panel') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.*') ? 'bg-slate-800/90 text-white font-medium' : 'hover:bg-slate-800/50 text-slate-400' }}">
                        <span>Admin Panel</span>
                    </a>
                @endif
            </nav>
        </div>

        @auth
            <div class="p-4 border-t border-slate-800/70">
                <div class="flex items-center gap-3">
                    @if(auth()->user()->avatarUrl())
                        <img src="{{ auth()->user()->avatarUrl() }}" alt="{{ auth()->user()->name }}"
                             class="w-9 h-9 rounded-full object-cover border border-slate-600 shrink-0">
                    @else
                        <div class="w-9 h-9 rounded-full bg-slate-700 text-white text-xs font-semibold flex items-center justify-center shrink-0">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </div>
                    @endif
                    <div class="min-w-0 flex-1">
                        <div class="text-sm font-medium text-white truncate">{{ auth()->user()->name }}</div>
                        <div class="text-xs text-slate-400 truncate">{{ ucfirst(auth()->user()->role ?? 'pengguna') }}{{ auth()->user()->role === 'pengguna' ? ' · ' . (auth()->user()->level ?? 'Pemula') : '' }}</div>
                    </div>
                </div>
                <div class="mt-2.5 flex items-center justify-between text-xs">
                    <a href="{{ route('profile') }}" class="text-blue-400 hover:underline">
                        {{ auth()->user()->role === 'pengguna' ? 'Profil & Progres →' : 'Profil →' }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-slate-400 hover:text-white">Keluar</button>
                    </form>
                </div>
            </div>
        @else
            <div class="p-4 border-t border-slate-800/70 space-y-2">
                <p class="text-xs text-slate-400">Lihat daftar materi dulu, lalu masuk atau daftar akun untuk mulai belajar.</p>
                <div class="flex gap-2">
                    <a href="{{ route('login') }}" class="flex-1 text-center py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="flex-1 text-center py-2 rounded-lg border border-slate-700 hover:border-slate-500 text-slate-200 text-xs font-medium">
                        Daftar
                    </a>
                </div>
            </div>
        @endauth
    </aside>

    {{-- Main Area --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 bg-white border-b border-slate-200/70 px-4 sm:px-8 flex items-center justify-between md:justify-end relative">
            <button type="button" onclick="toggleSidebar()" class="md:hidden inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border border-slate-200 text-slate-700 text-sm">
                <span>☰</span>
                <span class="text-xs font-medium">Menu</span>
            </button>

            @auth
                @php
                    $notifQuery = auth()->user()->userNotifications();
                    if (auth()->user()->role !== 'pengguna') {
                        $notifQuery->where('title', 'not like', '%Sertifikat%');
                    }
                    $notifs = $notifQuery->limit(5)->get();
                    $unread = $notifs->where('is_read', false)->count();
                @endphp
                <details class="relative">
                    <summary class="list-none cursor-pointer w-9 h-9 rounded-full border border-slate-200 flex items-center justify-center text-slate-600 text-sm relative">
                        🔔
                        @if($unread > 0)
                            <span class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-blue-600 text-white text-[10px] flex items-center justify-center">{{ $unread }}</span>
                        @endif
                    </summary>
                    <div class="absolute right-0 mt-2 w-72 sm:w-80 bg-white rounded-2xl border border-slate-200 shadow-lg p-4 z-50">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-bold text-slate-900">Notifikasi</span>
                            @if($unread > 0)
                                <form method="POST" action="{{ route('notifications.read') }}">
                                    @csrf
                                    <button type="submit" class="text-[11px] text-blue-600 hover:underline">Tandai dibaca</button>
                                </form>
                            @endif
                        </div>
                        <div class="divide-y divide-slate-100 max-h-60 overflow-y-auto">
                            @forelse($notifs as $n)
                                <div class="py-2.5 text-xs {{ $n->is_read ? 'opacity-65' : '' }}">
                                    <div class="font-semibold text-slate-800">{{ $n->title }}</div>
                                    <div class="text-slate-500 mt-0.5">{{ $n->body }}</div>
                                </div>
                            @empty
                                <p class="text-xs text-slate-400 py-3">Belum ada notifikasi.</p>
                            @endforelse
                        </div>
                    </div>
                </details>
            @else
                <div class="flex items-center gap-2 text-xs">
                    <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-lg border border-slate-200 text-slate-700 hover:border-blue-600 font-medium">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium">
                        Daftar Akun
                    </a>
                </div>
            @endauth
        </header>

        <main class="flex-1 px-4 sm:px-8 py-5 sm:py-7 max-w-6xl w-full mx-auto">
            @if(session('success'))
                <div class="mb-5 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('info'))
                <div class="mb-5 px-4 py-3 rounded-xl bg-blue-50 border border-blue-200 text-blue-700 text-sm">
                    {{ session('info') }}
                </div>
            @endif
            @if($errors->any())
                <div class="mb-5 px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif
            @yield('content')
        </main>

        <footer class="px-4 sm:px-8 py-5 border-t border-slate-200/60 text-xs text-slate-400 flex flex-col sm:flex-row gap-2 justify-between">
            <span>SecEd · Belajar aman, selangkah demi selangkah.</span>
            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('instructor.desk') }}" class="hover:text-slate-600">Respons chat peserta & pengajar</a>
                @elseif(auth()->user()->role === 'pengajar')
                    <a href="{{ route('chat.user') }}" class="hover:text-slate-600">Chat ke Admin</a>
                @else
                    <a href="{{ route('chat.user') }}" class="hover:text-slate-600">Butuh bantuan?</a>
                @endif
            @else
                <a href="{{ route('login') }}" class="hover:text-slate-600">Masuk untuk bantuan</a>
            @endauth
        </footer>
    </div>
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }
</script>
</body>
</html>