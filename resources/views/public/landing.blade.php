@extends('layouts.public')
@section('title', 'PPID Kabupaten Muara Enim — Keterbukaan Informasi Publik')

@section('content')
{{-- Hero --}}
<section class="relative overflow-hidden bg-slate-950 text-white">
    <img src="{{ asset('hero_ppid.png') }}" alt="Selamat datang di Portal Resmi PPID Muara Enim"
        class="h-[260px] w-full object-cover object-center sm:h-[360px] lg:h-[520px]" fetchpriority="high">
    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/92 via-slate-950/18 to-transparent"></div>
</section>

{{-- Quick links --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-18 md:py-20">
    <div class="mx-auto mb-10 max-w-2xl text-center">
        <span class="ppid-section-kicker">Pilih layanan</span>
        <h2 class="mt-4 text-3xl font-black tracking-tight text-slate-900 md:text-4xl">Mulai dari kebutuhan paling umum
        </h2>
        <p class="mt-3 text-slate-600">Akses cepat untuk membaca informasi, mengajukan permohonan, atau memantau progres
            layanan.</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6">
        <a href="{{ route('dip.index') }}" class="ppid-card ppid-card-hover rounded-3xl p-6 group">
            <div
                class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-blue-200 transition">
                <svg class="w-6 h-6 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                </svg>
            </div>
            <h3 class="font-semibold text-gray-800 mb-1">Daftar Informasi Publik</h3>
            <p class="text-sm text-gray-600">Akses informasi berkala, serta merta, dan setiap saat.</p>
        </a>

        <a href="{{ route('register') }}" class="ppid-card ppid-card-hover rounded-3xl p-6 group">
            <div
                class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-green-200 transition">
                <svg class="w-6 h-6 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <h3 class="font-semibold text-gray-800 mb-1">Ajukan Permohonan</h3>
            <p class="text-sm text-gray-600">Daftar dan ajukan permohonan informasi secara online.</p>
        </a>

        <a href="{{ route('tracking') }}" class="ppid-card ppid-card-hover rounded-3xl p-6 group">
            <div
                class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-yellow-200 transition">
                <svg class="w-6 h-6 text-yellow-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <h3 class="font-semibold text-gray-800 mb-1">Tracking Permohonan</h3>
            <p class="text-sm text-gray-600">Lacak status permohonan dengan nomor registrasi.</p>
        </a>

        <a href="{{ route('alur-layanan') }}" class="ppid-card ppid-card-hover rounded-3xl p-6 group">
            <div
                class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-purple-200 transition">
                <svg class="w-6 h-6 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                </svg>
            </div>
            <h3 class="font-semibold text-gray-800 mb-1">Alur Layanan</h3>
            <p class="text-sm text-gray-600">Pelajari alur pelayanan informasi publik.</p>
        </a>

        <a href="{{ route('skm') }}" class="ppid-card ppid-card-hover rounded-3xl p-6 group">
            <div
                class="w-12 h-12 bg-amber-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-amber-200 transition">
                <svg class="w-6 h-6 text-amber-700" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
            </div>
            <h3 class="font-semibold text-gray-800 mb-1">Survei Kepuasan (SKM)</h3>
            <p class="text-sm text-gray-600">Bantu evaluasi dan tingkatkan mutu pelayanan kami.</p>
        </a>
    </div>
</section>

{{-- Dasar hukum --}}
<section class="bg-white/60 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8">
            <span class="ppid-section-kicker">Landasan</span>
            <h2 class="mt-4 text-3xl font-black text-slate-900">Layanan berbasis regulasi</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl mx-auto">
            <div class="ppid-card rounded-3xl p-6">
                <h3 class="font-semibold text-blue-800">UU No. 14 Tahun 2008</h3>
                <p class="text-sm text-gray-600 mt-1">Tentang Keterbukaan Informasi Publik</p>
            </div>
            <div class="ppid-card rounded-3xl p-6">
                <h3 class="font-semibold text-blue-800">Perki KI No. 1 Tahun 2021</h3>
                <p class="text-sm text-gray-600 mt-1">Tentang Standar Layanan Informasi Publik</p>
            </div>
        </div>
    </div>
</section>
@endsection