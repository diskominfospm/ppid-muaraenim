@extends('layouts.public')
@section('title', 'Login — PPID Muara Enim')

@section('content')
<div class="relative overflow-hidden px-4 py-14 sm:px-6 lg:px-8">
    <div class="absolute inset-x-0 top-0 -z-10 h-72 bg-gradient-to-b from-blue-100/70 to-transparent"></div>
    <div class="mx-auto grid max-w-6xl items-center gap-10 lg:grid-cols-[0.95fr_1.05fr]">
        <section class="hidden lg:block">
            <span class="ppid-section-kicker">Akses aman</span>
            <h1 class="mt-5 text-4xl font-black tracking-tight text-slate-950">Masuk ke ruang layanan PPID.</h1>
            <p class="mt-4 max-w-lg text-base leading-8 text-slate-600">
                Gunakan akun pemohon untuk mengajukan dan memantau permohonan, atau akun internal untuk mengelola
                layanan informasi publik.
            </p>
            <div class="mt-8 grid max-w-lg grid-cols-2 gap-4">
                <div class="ppid-card rounded-3xl p-5">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Session</p>
                    <p class="mt-2 text-sm font-semibold text-slate-800">Regenerate otomatis saat login</p>
                </div>
                <div class="ppid-card rounded-3xl p-5">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Security</p>
                    <p class="mt-2 text-sm font-semibold text-slate-800">Rate limit & lockout aktif</p>
                </div>
            </div>
        </section>

        <div class="ppid-card mx-auto w-full max-w-md rounded-[2rem] p-8">
            <div class="mb-7 text-center">
                <div
                    class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-700 to-slate-950 text-white shadow-xl shadow-blue-900/20">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 11c0-1.105.895-2 2-2s2 .895 2 2-.895 2-2 2-2-.895-2-2zm-4 8a4 4 0 018 0M5 21h14a2 2 0 002-2v-6a9 9 0 10-18 0v6a2 2 0 002 2z" />
                    </svg>
                </div>
                <h1 class="text-2xl font-black text-slate-950">Selamat datang</h1>
                <p class="mt-2 text-sm leading-6 text-slate-600">Masuk untuk melanjutkan layanan informasi publik.</p>
            </div>

            @if(session('status'))
            <div class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                {{ session('status') }}
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-4">
                    <label for="email" class="block text-sm font-bold text-slate-700 mb-1.5">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full rounded-2xl border-slate-200 bg-slate-50/70 px-4 py-3 shadow-sm focus:border-blue-500 focus:bg-white focus:ring-blue-500">
                    @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="block text-sm font-bold text-slate-700 mb-1.5">Password</label>
                    <input type="password" id="password" name="password" required
                        class="w-full rounded-2xl border-slate-200 bg-slate-50/70 px-4 py-3 shadow-sm focus:border-blue-500 focus:bg-white focus:ring-blue-500">
                    @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between mb-6">
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="remember"
                            class="rounded border-slate-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        Ingat saya
                    </label>
                    <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:underline">Lupa
                        password?</a>
                </div>

                <button type="submit"
                    class="w-full rounded-full bg-blue-700 px-4 py-3 font-bold text-white shadow-lg shadow-blue-700/20 transition hover:-translate-y-0.5 hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Masuk
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-gray-600">
                Belum punya akun? <a href="{{ route('register') }}"
                    class="text-blue-600 font-semibold hover:underline">Daftar</a>
            </p>
        </div>
    </div>
</div>
@endsection