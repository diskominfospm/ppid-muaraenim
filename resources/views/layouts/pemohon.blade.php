<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Pemohon') — PPID Muara Enim</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex flex-col ppid-page-bg text-slate-800 antialiased">
    <a href="#main-content"
        class="sr-only focus:not-sr-only focus:absolute focus:top-0 focus:left-0 focus:z-50 focus:bg-blue-700 focus:text-white focus:px-4 focus:py-2">
        Langsung ke konten utama
    </a>

    <header
        class="sticky top-0 z-40 border-b border-white/10 bg-slate-950/88 text-white shadow-[0_18px_50px_rgba(15,23,42,0.18)] backdrop-blur-xl"
        x-data="{ mobileOpen: false }">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" aria-label="Navigasi pemohon">
            <div class="flex items-center justify-between py-3">
                <a href="{{ route('pemohon.dashboard') }}" class="flex items-center gap-3">
                    <span
                        class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-300 to-orange-500 text-slate-950 shadow-lg shadow-orange-500/20">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </span>
                    <span class="leading-tight">
                        <span class="block text-base font-black">Portal Pemohon</span>
                        <span
                            class="hidden text-[11px] font-medium uppercase tracking-[0.18em] text-blue-100/70 sm:block">PPID
                            Muara Enim</span>
                    </span>
                </a>

                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('pemohon.dashboard') }}"
                        class="ppid-nav-link px-3.5 py-2 text-sm font-semibold {{ request()->routeIs('pemohon.dashboard') ? 'bg-white/16 text-white' : '' }}">Dashboard</a>
                    <a href="{{ route('pemohon.permohonan.index') }}"
                        class="ppid-nav-link px-3.5 py-2 text-sm font-semibold {{ request()->routeIs('pemohon.permohonan.*') ? 'bg-white/16 text-white' : '' }}">Permohonan</a>
                    <a href="{{ route('pemohon.keberatan.index') }}"
                        class="ppid-nav-link px-3.5 py-2 text-sm font-semibold {{ request()->routeIs('pemohon.keberatan.*') ? 'bg-white/16 text-white' : '' }}">Keberatan</a>
                    <a href="{{ route('pemohon.profil.edit') }}"
                        class="ppid-nav-link px-3.5 py-2 text-sm font-semibold {{ request()->routeIs('pemohon.profil.*') ? 'bg-white/16 text-white' : '' }}">Profil</a>

                    <form method="POST" action="{{ route('logout') }}" class="ml-3">
                        @csrf
                        <button type="submit"
                            class="rounded-full border border-red-300/20 bg-red-500/14 px-4 py-2 text-sm font-bold text-red-100 transition hover:bg-red-500/24">Logout</button>
                    </form>
                </div>

                <button @click="mobileOpen = !mobileOpen" class="md:hidden rounded-xl bg-white/10 p-2 hover:bg-white/20"
                    aria-label="Toggle menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>

            <div x-show="mobileOpen" x-cloak class="md:hidden pb-4 space-y-1">
                <a href="{{ route('pemohon.dashboard') }}"
                    class="block rounded-xl px-3 py-2 text-sm hover:bg-white/10">Dashboard</a>
                <a href="{{ route('pemohon.permohonan.index') }}"
                    class="block rounded-xl px-3 py-2 text-sm hover:bg-white/10">Permohonan</a>
                <a href="{{ route('pemohon.keberatan.index') }}"
                    class="block rounded-xl px-3 py-2 text-sm hover:bg-white/10">Keberatan</a>
                <a href="{{ route('pemohon.profil.edit') }}"
                    class="block rounded-xl px-3 py-2 text-sm hover:bg-white/10">Profil</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="block w-full rounded-xl bg-red-500/20 px-3 py-2 text-left text-sm font-semibold text-red-100">Logout</button>
                </form>
            </div>
        </nav>
    </header>

    @if(session('success') || session('warning') || session('error'))
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded" role="alert">
            {{ session('success') }}</div>
        @endif
        @if(session('warning'))
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded" role="alert">
            {{ session('warning') }}</div>
        @endif
        @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded" role="alert">{{ session('error') }}
        </div>
        @endif
    </div>
    @endif

    <main id="main-content" class="flex-1 max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    @include('components.accessibility-widget')
</body>

</html>