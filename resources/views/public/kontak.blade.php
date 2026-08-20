@extends('layouts.public')
@section('title', 'Kontak — PPID Muara Enim')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-bold text-gray-800 mb-8 text-center">Kontak PPID</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="font-semibold text-gray-800 text-lg mb-4">Alamat Kantor</h2>
            <div class="space-y-3 text-sm text-gray-600">
                <p><strong>PPID Kabupaten Muara Enim</strong></p>
                <p>Dinas Komunikasi, Informatika, Statistik dan Persandian</p>
                <p>Jl. Jend. Sudirman, Muara Enim<br>Kabupaten Muara Enim, Sumatera Selatan</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="font-semibold text-gray-800 text-lg mb-4">Informasi Kontak</h2>
            <div class="space-y-3 text-sm text-gray-600">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <span>ppid@muaraenimkab.go.id</span>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    <span>(0734) 421XXX</span>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Senin – Jumat, 08:00 – 16:00 WIB</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection