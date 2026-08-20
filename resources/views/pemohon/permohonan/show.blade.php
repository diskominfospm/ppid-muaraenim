@extends('layouts.pemohon')
@section('title', 'Detail Permohonan')

@section('content')
<a href="{{ route('pemohon.permohonan.index') }}" class="text-sm text-blue-600 hover:underline mb-4 inline-block">&larr;
    Kembali</a>

<div class="bg-white rounded-xl shadow-md p-6 mb-6">
    <div class="flex justify-between items-start mb-4">
        <h1 class="text-xl font-bold text-gray-800">{{ $permohonan->nomor_registrasi }}</h1>
        <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold
            {{ in_array($permohonan->status, ['dikabulkan', 'selesai']) ? 'bg-green-100 text-green-700' : '' }}
            {{ $permohonan->status == 'ditolak' ? 'bg-red-100 text-red-700' : '' }}
            {{ in_array($permohonan->status, ['diajukan', 'diverifikasi', 'didisposisi', 'diproses']) ? 'bg-yellow-100 text-yellow-700' : '' }}
            {{ $permohonan->status == 'dikabulkan_sebagian' ? 'bg-blue-100 text-blue-700' : '' }}">
            {{ ucfirst(str_replace('_', ' ', $permohonan->status)) }}
        </span>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm mb-6">
        <div>
            <span class="text-gray-500">Tanggal Pengajuan</span>
            <p class="font-medium">{{ $permohonan->tanggal_ajukan->translatedFormat('d F Y') }}</p>
        </div>
        <div>
            <span class="text-gray-500">Jatuh Tempo</span>
            <p class="font-medium {{ $permohonan->isJatuhTempo() ? 'text-red-600' : '' }}">
                {{ ($permohonan->tanggal_perpanjangan ?? $permohonan->tanggal_jatuh_tempo)->translatedFormat('d F Y') }}
                @if($permohonan->isJatuhTempo()) <span class="text-red-600 font-bold">(LEWAT JATUH TEMPO)</span> @endif
            </p>
        </div>
        <div>
            <span class="text-gray-500">Cara Memperoleh</span>
            <p class="font-medium">{{ ucfirst(str_replace('_', ' ', $permohonan->cara_memperoleh)) }}</p>
        </div>
        <div>
            <span class="text-gray-500">Cara Pengiriman</span>
            <p class="font-medium">{{ ucfirst(str_replace('_', ' ', $permohonan->cara_mengirim)) }}</p>
        </div>
        @if($permohonan->opdTujuan)
        <div>
            <span class="text-gray-500">OPD Tujuan</span>
            <p class="font-medium">{{ $permohonan->opdTujuan->nama }}</p>
        </div>
        @endif
        @if($permohonan->opdDisposisi)
        <div>
            <span class="text-gray-500">Didisposisikan ke</span>
            <p class="font-medium">{{ $permohonan->opdDisposisi->nama }}</p>
        </div>
        @endif
    </div>

    <div class="mb-4">
        <h3 class="text-sm font-medium text-gray-500 mb-1">Rincian Informasi</h3>
        <p class="text-gray-800">{{ $permohonan->rincian_informasi }}</p>
    </div>
    <div class="mb-4">
        <h3 class="text-sm font-medium text-gray-500 mb-1">Tujuan Penggunaan</h3>
        <p class="text-gray-800">{{ $permohonan->tujuan_penggunaan }}</p>
    </div>

    @if($permohonan->alasan_penolakan)
    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
        <h3 class="text-sm font-semibold text-red-700 mb-1">Alasan Penolakan</h3>
        <p class="text-red-600 text-sm">{{ $permohonan->alasan_penolakan }}</p>
    </div>
    @endif

    @if($permohonan->file_jawaban_path)
    <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
        <h3 class="text-sm font-semibold text-green-700 mb-2">File Jawaban</h3>
        <a href="{{ route('pemohon.permohonan.download-jawaban', $permohonan->id) }}"
            class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-semibold hover:bg-green-500 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
            </svg>
            Unduh {{ $permohonan->file_jawaban_nama_asli }}
        </a>
    </div>
    @endif

    {{-- Keberatan link --}}
    @if(in_array($permohonan->status, ['ditolak', 'dikabulkan_sebagian', 'selesai']))
    <div class="mt-4">
        <a href="{{ route('pemohon.keberatan.create', $permohonan->id) }}"
            class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-semibold hover:bg-red-500 transition">
            Ajukan Keberatan
        </a>
    </div>
    @endif
</div>

{{-- Timeline --}}
<div class="bg-white rounded-xl shadow-md p-6">
    <h2 class="text-lg font-semibold text-gray-800 mb-4">Timeline</h2>
    @if($permohonan->logPermohonans->count())
    <div class="space-y-4">
        @foreach($permohonan->logPermohonans as $log)
        <div class="flex gap-3">
            <div class="w-3 h-3 mt-1.5 rounded-full bg-blue-500 shrink-0"></div>
            <div>
                <p class="text-sm font-medium text-gray-800">{{ $log->aksi }}</p>
                @if($log->catatan) <p class="text-sm text-gray-600">{{ $log->catatan }}</p> @endif
                <p class="text-xs text-gray-400">{{ $log->created_at->translatedFormat('d M Y H:i') }} —
                    {{ $log->user?->nama_lengkap ?? 'System' }}</p>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <p class="text-sm text-gray-500">Belum ada aktivitas.</p>
    @endif
</div>
@endsection