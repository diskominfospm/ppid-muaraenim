<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PPID Kabupaten Muara Enim')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex flex-col ppid-page-bg text-slate-800 antialiased">
    {{-- Skip to content —— accessibility --}}
    <a href="#main-content"
        class="sr-only focus:not-sr-only focus:absolute focus:top-0 focus:left-0 focus:z-50 focus:bg-blue-700 focus:text-white focus:px-4 focus:py-2">
        Langsung ke konten utama
    </a>

    {{-- Navbar --}}
    <header
        class="sticky top-0 z-40 border-b border-blue-300/20 bg-gradient-to-r from-[#003d8f]/95 via-[#005baa]/95 to-[#008fd3]/95 text-white shadow-[0_18px_50px_rgba(0,91,170,0.24)] backdrop-blur-xl"
        x-data="{ mobileOpen: false, profilOpen: false, profilMobileOpen: false }">
        @php
        $profilMenu = [
            ['slug' => 'profil-ppid', 'label' => 'Seputar PPID'],
            ['slug' => 'tugas-fungsi', 'label' => 'Tugas dan Fungsi PPID'],
            ['slug' => 'struktur-organisasi', 'label' => 'Struktur Organisasi PPID'],
            ['slug' => 'visi-misi', 'label' => 'Visi Misi PPID'],
            ['slug' => 'maklumat', 'label' => 'Maklumat Pelayanan Informasi Publik'],
            ['slug' => 'standar-biaya-salinan', 'label' => 'Standar Biaya Salinan'],
            ['slug' => 'sop', 'label' => 'SOP'],
            ['slug' => 'sk-ppid', 'label' => 'SK PPID'],
        ];
        $isProfilActive = request()->routeIs('profil') && in_array(request()->route('slug'), array_column($profilMenu, 'slug'));
        @endphp
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" aria-label="Navigasi utama">
            <div class="flex items-center justify-between h-18 py-3">
                <div class="flex items-center gap-3">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                        <span
                            class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white text-[#005baa] shadow-lg shadow-blue-950/15 ring-1 ring-white/30">
                            <img src="{{ asset('mekab-logo.webp') }}" alt="Logo Kabupaten Muara Enim"
                                class="h-8 w-8 object-contain">
                        </span>
                        <span class="leading-tight">
                            <span class="block text-base font-black tracking-tight">PPID Muara Enim</span>
                            <span
                                class="hidden text-[11px] font-medium uppercase tracking-[0.18em] text-blue-100/85 sm:block">Informasi
                                Publik Resmi</span>
                        </span>
                    </a>
                </div>

                {{-- Desktop nav --}}
                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('home') }}"
                        class="ppid-nav-link px-3.5 py-2 text-sm font-semibold {{ request()->routeIs('home') ? 'bg-white/16 text-white' : '' }}">Beranda</a>

                    {{-- Profil PPID dropdown --}}
                    <div class="relative" @mouseenter="profilOpen = true" @mouseleave="profilOpen = false">
                        <button type="button" @click="profilOpen = !profilOpen"
                            class="ppid-nav-link inline-flex items-center gap-1 px-3.5 py-2 text-sm font-semibold {{ $isProfilActive ? 'bg-white/16 text-white' : '' }}"
                            :aria-expanded="profilOpen.toString()" aria-haspopup="true">
                            Profil PPID
                            <svg class="h-4 w-4 transition-transform" :class="profilOpen ? 'rotate-180' : ''" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="profilOpen" x-cloak x-transition
                            class="absolute left-0 top-full z-50 mt-1 w-72 rounded-2xl border border-slate-200 bg-white py-2 text-slate-700 shadow-2xl shadow-black/20">
                            @foreach($profilMenu as $item)
                            <a href="{{ route('profil', $item['slug']) }}"
                                class="block px-4 py-2 text-sm font-medium hover:bg-blue-50 hover:text-blue-700 {{ request()->routeIs('profil') && request()->route('slug') === $item['slug'] ? 'bg-blue-50 text-blue-700' : '' }}">{{ $item['label'] }}</a>
                            @endforeach
                        </div>
                    </div>

                    <a href="{{ route('dip.index') }}"
                        class="ppid-nav-link px-3.5 py-2 text-sm font-semibold {{ request()->routeIs('dip.*') ? 'bg-white/16 text-white' : '' }}">Daftar
                        Informasi</a>
                    <a href="{{ route('alur-layanan') }}"
                        class="ppid-nav-link px-3.5 py-2 text-sm font-semibold {{ request()->routeIs('alur-layanan') ? 'bg-white/16 text-white' : '' }}">Alur
                        Layanan</a>
                    <a href="{{ route('profil', 'regulasi') }}"
                        class="ppid-nav-link px-3.5 py-2 text-sm font-semibold {{ request()->routeIs('profil') && request()->route('slug') === 'regulasi' ? 'bg-white/16 text-white' : '' }}">Regulasi</a>
                    <a href="{{ route('tracking') }}"
                        class="ppid-nav-link px-3.5 py-2 text-sm font-semibold {{ request()->routeIs('tracking') ? 'bg-white/16 text-white' : '' }}">Tracking</a>
                    <a href="{{ route('skm') }}"
                        class="ppid-nav-link px-3.5 py-2 text-sm font-semibold {{ request()->routeIs('skm') ? 'bg-white/16 text-white' : '' }}">SKM</a>
                    <a href="{{ route('kontak') }}"
                        class="ppid-nav-link px-3.5 py-2 text-sm font-semibold {{ request()->routeIs('kontak') ? 'bg-white/16 text-white' : '' }}">Kontak</a>

                    @guest
                    <a href="{{ route('login') }}"
                        class="ml-3 rounded-full bg-white px-5 py-2.5 text-sm font800 font-bold text-slate-950 shadow-lg shadow-black/10 transition hover:-translate-y-0.5 hover:bg-amber-100">Login</a>
                    @else
                    <a href="{{ auth()->user()->hasRole('pemohon') ? route('pemohon.dashboard') : route('admin.dashboard') }}"
                        class="ml-3 rounded-full bg-cyan-300 px-5 py-2.5 text-sm font-bold text-slate-950 shadow-lg shadow-cyan-900/20 transition hover:-translate-y-0.5 hover:bg-cyan-200">Dashboard</a>
                    @endguest
                </div>

                {{-- Mobile hamburger --}}
                <button @click="mobileOpen = !mobileOpen" class="md:hidden p-2 rounded-xl bg-white/10 hover:bg-white/20"
                    aria-label="Toggle menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>

            {{-- Mobile menu --}}
            <div x-show="mobileOpen" x-cloak class="md:hidden pb-4 space-y-1">
                <a href="{{ route('home') }}" class="block rounded-xl px-3 py-2 text-sm hover:bg-white/10">Beranda</a>

                {{-- Profil PPID (mobile collapsible) --}}
                <button type="button" @click="profilMobileOpen = !profilMobileOpen"
                    class="flex w-full items-center justify-between rounded-xl px-3 py-2 text-sm hover:bg-white/10"
                    :aria-expanded="profilMobileOpen.toString()">
                    <span>Profil PPID</span>
                    <svg class="h-4 w-4 transition-transform" :class="profilMobileOpen ? 'rotate-180' : ''" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="profilMobileOpen" x-cloak class="ml-3 space-y-1 border-l border-white/15 pl-2">
                    @foreach($profilMenu as $item)
                    <a href="{{ route('profil', $item['slug']) }}"
                        class="block rounded-xl px-3 py-2 text-sm text-blue-50 hover:bg-white/10">{{ $item['label'] }}</a>
                    @endforeach
                </div>

                <a href="{{ route('dip.index') }}" class="block rounded-xl px-3 py-2 text-sm hover:bg-white/10">Daftar
                    Informasi</a>
                <a href="{{ route('alur-layanan') }}" class="block rounded-xl px-3 py-2 text-sm hover:bg-white/10">Alur
                    Layanan</a>
                <a href="{{ route('profil', 'regulasi') }}"
                    class="block rounded-xl px-3 py-2 text-sm hover:bg-white/10">Regulasi</a>
                <a href="{{ route('tracking') }}"
                    class="block rounded-xl px-3 py-2 text-sm hover:bg-white/10">Tracking</a>
                <a href="{{ route('skm') }}"
                    class="block rounded-xl px-3 py-2 text-sm hover:bg-white/10">SKM</a>
                <a href="{{ route('kontak') }}" class="block rounded-xl px-3 py-2 text-sm hover:bg-white/10">Kontak</a>
                @guest
                <a href="{{ route('login') }}"
                    class="block rounded-xl bg-white px-3 py-2 text-sm font-bold text-slate-950">Login</a>
                @else
                <a href="{{ auth()->user()->hasRole('pemohon') ? route('pemohon.dashboard') : route('admin.dashboard') }}"
                    class="block rounded-xl bg-cyan-300 px-3 py-2 text-sm font-bold text-slate-950">Dashboard</a>
                @endguest
            </div>
        </nav>
    </header>

    {{-- Flash messages --}}
    @if(session('success') || session('warning') || session('error'))
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            {{ session('success') }}</div>
        @endif
        @if(session('warning'))
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative" role="alert">
            {{ session('warning') }}</div>
        @endif
        @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            {{ session('error') }}</div>
        @endif
    </div>
    @endif

    {{-- Main content --}}
    <main id="main-content" class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="mt-16 border-t border-white/10 bg-slate-950 text-slate-300 ppid-pattern">
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-white font-black text-lg mb-3">PPID Kabupaten Muara Enim</h3>
                    <p class="text-sm leading-6 text-slate-400">Ruang layanan informasi publik yang tertib, transparan,
                        dan mudah ditelusuri oleh masyarakat.</p>
                </div>
                <div>
                    <h3 class="text-white font-semibold mb-3">Tautan Penting</h3>
                    <ul class="space-y-1 text-sm">
                        <li><a href="{{ route('profil', 'profil-ppid') }}" class="hover:text-white transition">Profil
                                PPID</a></li>
                        <li><a href="{{ route('profil', 'regulasi') }}" class="hover:text-white transition">Regulasi</a>
                        </li>
                        <li><a href="{{ route('profil', 'sop') }}" class="hover:text-white transition">SOP</a></li>
                        <li><a href="{{ route('skm') }}" class="hover:text-white transition">SKM</a></li>
                        <li><a href="{{ route('profil', 'maklumat') }}" class="hover:text-white transition">Maklumat</a>
                        </li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-white font-semibold mb-3">Kontak Layanan</h3>
                    <p class="text-sm">Jl. Ahmad Yani No.16, Ps. II Muara Enim, <br>Kec. Muara Enim, Kabupaten Muara
                        Enim,<br>Sumatera Selatan</p>
                    <p class="text-sm mt-1">Email: ppid@muaraenimkab.go.id</p>
                </div>
            </div>

            {{-- Visitor Statistics Widget --}}
            <div class="mt-8 pt-6 border-t border-white/10">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="text-xs font-semibold uppercase tracking-wider text-slate-400 flex items-center gap-2">
                        <span class="relative flex h-2.5 w-2.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                        </span>
                        Statistik Pengunjung
                    </h4>
                    <span class="text-[11px] text-slate-500">Pengunjung</span>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div class="bg-white/5 backdrop-blur-md rounded-xl p-3 border border-white/10 flex items-center gap-3 hover:border-white/20 transition">
                        <div>
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-500/20 text-emerald-400 font-bold text-xs">Hari Ini</div>
                            <div class="text-base font-bold text-white">{{ number_format($visitorStats['today'] ?? 0) }}</div>
                        </div>
                    </div>
                    <div class="bg-white/5 backdrop-blur-md rounded-xl p-3 border border-white/10 flex items-center gap-3 hover:border-white/20 transition">
                        <div>
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-500/20 text-blue-400 font-bold text-xs">Bulan Ini</div>
                            <div class="text-base font-bold text-white">{{ number_format($visitorStats['month'] ?? 0) }}</div>
                        </div>
                    </div>
                    <div class="bg-white/5 backdrop-blur-md rounded-xl p-3 border border-white/10 flex items-center gap-3 hover:border-white/20 transition">
                        <div>
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-purple-500/20 text-purple-400 font-bold text-xs">Tahun Ini</div>
                            <div class="text-base font-bold text-white">{{ number_format($visitorStats['year'] ?? 0) }}</div>
                        </div>
                    </div>
                    <div class="bg-white/5 backdrop-blur-md rounded-xl p-3 border border-white/10 flex items-center gap-3 hover:border-white/20 transition">
                        <div>
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-amber-500/20 text-amber-400 font-bold text-xs">Total</div>
                            <div class="text-base font-bold text-white">{{ number_format($visitorStats['total'] ?? 0) }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t border-white/10 mt-6 pt-5 text-center text-xs text-slate-500">
                &copy; {{ date('Y') }} PPID Kabupaten Muara Enim. Hak cipta dilindungi.
            </div>
        </div>
    </footer>

    {{-- Accessibility Widget --}}
    @include('components.accessibility-widget')
</body>

</html>