<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — PPID Muara Enim</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-100 text-gray-800" x-data="{ sidebarOpen: false }">
    <a href="#main-content"
        class="sr-only focus:not-sr-only focus:absolute focus:top-0 focus:left-0 focus:z-50 focus:bg-blue-700 focus:text-white focus:px-4 focus:py-2">
        Langsung ke konten utama
    </a>

    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside
            class="fixed inset-y-0 left-0 z-30 w-64 bg-blue-900 text-white transform transition-transform duration-200 ease-in-out"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
            <div class="flex items-center justify-between h-16 px-4 bg-blue-950">
                <a href="{{ route('admin.dashboard') }}" class="font-bold text-lg">PPID Admin</a>
                <button @click="sidebarOpen = false" class="lg:hidden p-1 rounded hover:bg-blue-800"
                    aria-label="Tutup sidebar">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <nav class="mt-4 px-2 space-y-1" aria-label="Navigasi admin">
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-2 px-3 py-2 rounded-md text-sm hover:bg-blue-800 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-800' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('admin.permohonan.index') }}"
                    class="flex items-center gap-2 px-3 py-2 rounded-md text-sm hover:bg-blue-800 {{ request()->routeIs('admin.permohonan.*') ? 'bg-blue-800' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Permohonan
                </a>

                <a href="{{ route('admin.keberatan.index') }}"
                    class="flex items-center gap-2 px-3 py-2 rounded-md text-sm hover:bg-blue-800 {{ request()->routeIs('admin.keberatan.*') ? 'bg-blue-800' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Keberatan
                </a>

                <a href="{{ route('admin.dip.index') }}"
                    class="flex items-center gap-2 px-3 py-2 rounded-md text-sm hover:bg-blue-800 {{ request()->routeIs('admin.dip.*') ? 'bg-blue-800' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                    </svg>
                    DIP
                </a>

                @if(auth()->user()->hasRole('admin'))
                <a href="{{ route('admin.konten.index') }}"
                    class="flex items-center gap-2 px-3 py-2 rounded-md text-sm hover:bg-blue-800 {{ request()->routeIs('admin.konten.*') ? 'bg-blue-800' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                    </svg>
                    Konten
                </a>

                <a href="{{ route('admin.opd.index') }}"
                    class="flex items-center gap-2 px-3 py-2 rounded-md text-sm hover:bg-blue-800 {{ request()->routeIs('admin.opd.*') ? 'bg-blue-800' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    OPD
                </a>

                <a href="{{ route('admin.user.index') }}"
                    class="flex items-center gap-2 px-3 py-2 rounded-md text-sm hover:bg-blue-800 {{ request()->routeIs('admin.user.*') ? 'bg-blue-800' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    User
                </a>

                <a href="{{ route('admin.libur.index') }}"
                    class="flex items-center gap-2 px-3 py-2 rounded-md text-sm hover:bg-blue-800 {{ request()->routeIs('admin.libur.*') ? 'bg-blue-800' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Libur Nasional
                </a>
                @endif

                @if(auth()->user()->hasAnyRole(['admin', 'ppid_utama', 'atasan_ppid']))
                <a href="{{ route('admin.laporan.index') }}"
                    class="flex items-center gap-2 px-3 py-2 rounded-md text-sm hover:bg-blue-800 {{ request()->routeIs('admin.laporan.*') ? 'bg-blue-800' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    Laporan
                </a>
                @endif

                @if(auth()->user()->hasRole('admin'))
                <a href="{{ route('admin.audit.index') }}"
                    class="flex items-center gap-2 px-3 py-2 rounded-md text-sm hover:bg-blue-800 {{ request()->routeIs('admin.audit.*') ? 'bg-blue-800' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    Audit Log
                </a>
                @endif
            </nav>
        </aside>

        {{-- Main area --}}
        <div class="flex-1 lg:ml-64 flex flex-col">
            {{-- Top bar --}}
            <header class="bg-white shadow-sm h-16 flex items-center justify-between px-4 lg:px-8">
                <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-md hover:bg-gray-100"
                    aria-label="Buka sidebar">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <div class="flex items-center gap-4 ml-auto">
                    <span class="text-sm text-gray-600">{{ auth()->user()->nama_lengkap }}</span>
                    <span
                        class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">{{ auth()->user()->roles->first()?->name ?? '-' }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-red-600 hover:text-red-800 transition">Logout</button>
                    </form>
                </div>
            </header>

            {{-- Flash messages --}}
            @if(session('success') || session('warning') || session('error'))
            <div class="px-4 lg:px-8 mt-4">
                @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded" role="alert">
                    {{ session('success') }}</div>
                @endif
                @if(session('warning'))
                <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded" role="alert">
                    {{ session('warning') }}</div>
                @endif
                @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded" role="alert">
                    {{ session('error') }}</div>
                @endif
            </div>
            @endif

            {{-- Page content --}}
            <main id="main-content" class="flex-1 px-4 lg:px-8 py-6">
                @yield('content')
            </main>
        </div>
    </div>

    {{-- Sidebar overlay --}}
    <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-black/50 z-20 lg:hidden" x-cloak>
    </div>

    @include('components.accessibility-widget')
</body>

</html>