@extends('layouts.public')
@section('title', 'Tracking Permohonan — PPID Muara Enim')

@section('content')
<div class="mx-auto max-w-5xl px-4 py-14 sm:px-6 lg:px-8">
    <div class="mx-auto mb-8 max-w-2xl text-center">
        <span class="ppid-section-kicker">Pantau proses</span>
        <h1 class="mt-4 text-3xl font-black tracking-tight text-slate-950 md:text-4xl">Tracking Permohonan</h1>
        <p class="mt-3 text-slate-600">Masukkan nomor registrasi untuk melihat status dan riwayat proses layanan tanpa
            perlu login.</p>
    </div>

    <form method="POST" action="{{ route('tracking.search') }}" class="ppid-card rounded-[2rem] p-5 md:p-6 mb-8">
        @csrf
        <label for="nomor_registrasi" class="block text-sm font-bold text-slate-700 mb-2">Nomor Registrasi</label>
        <div class="flex flex-col gap-3 sm:flex-row">
            <input type="text" id="nomor_registrasi" name="nomor_registrasi"
                value="{{ $nomor_registrasi ?? old('nomor_registrasi') }}" placeholder="PPID/2026/MME/00001" required
                class="flex-1 rounded-2xl border-slate-200 bg-slate-50/70 px-4 py-3 font-mono text-sm shadow-sm focus:border-blue-500 focus:bg-white focus:ring-blue-500">
            <button type="submit"
                class="rounded-full bg-blue-700 px-7 py-3 font-bold text-white shadow-lg shadow-blue-700/20 transition hover:-translate-y-0.5 hover:bg-blue-600">
                Lacak
            </button>
        </div>
        @error('nomor_registrasi') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </form>

    @isset($permohonan)
    @if($permohonan)
    <div class="ppid-card rounded-[2rem] p-6">
        <div class="mb-5 flex items-start justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Hasil Pencarian</p>
                <h2 class="mt-1 text-2xl font-black text-slate-950">{{ $permohonan->nomor_registrasi }}</h2>
            </div>
            <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold
                                {{ in_array($permohonan->status, ['dikabulkan', 'selesai']) ? 'bg-green-100 text-green-700' : '' }}
                                {{ $permohonan->status == 'ditolak' ? 'bg-red-100 text-red-700' : '' }}
                                {{ in_array($permohonan->status, ['diajukan', 'diverifikasi', 'didisposisi', 'diproses']) ? 'bg-yellow-100 text-yellow-700' : '' }}
                                {{ $permohonan->status == 'dikabulkan_sebagian' ? 'bg-blue-100 text-blue-700' : '' }}">
                {{ ucfirst(str_replace('_', ' ', $permohonan->status)) }}
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
            <div>
                <span class="text-xs text-gray-500">Nomor Registrasi</span>
                <p class="font-semibold">{{ $permohonan->nomor_registrasi }}</p>
            </div>
            <div><span class="text-xs text-gray-500">Status</span>
                <p class="font-semibold">{{ ucfirst(str_replace('_', ' ', $permohonan->status)) }}</p>
            </div>
            <div>
                <span class="text-xs text-gray-500">Tanggal Pengajuan</span>
                <p>{{ $permohonan->tanggal_ajukan->translatedFormat('d F Y') }}</p>
            </div>
            <div>
                <span class="text-xs text-gray-500">Jatuh Tempo</span>
                <p>{{ ($permohonan->tanggal_perpanjangan ?? $permohonan->tanggal_jatuh_tempo)->translatedFormat('d F Y') }}
                </p>
            </div>
            @if($permohonan->opdTujuan)
            <div class="sm:col-span-2">
                <span class="text-xs text-gray-500">OPD Tujuan</span>
                <p>{{ $permohonan->opdTujuan->nama }}</p>
            </div>
            @endif
        </div>

        {{-- Timeline --}}
        <h3 class="font-black text-slate-900 mb-4">Timeline Layanan</h3>
        @if($permohonan->logPermohonans->count())
        <div class="space-y-3">
            @foreach($permohonan->logPermohonans as $log)
            <div class="flex gap-3 rounded-2xl border border-slate-100 bg-white/70 p-3">
                <div class="w-3 h-3 mt-1.5 rounded-full bg-blue-500 shrink-0 shadow-sm shadow-blue-500/40"></div>
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $log->aksi }}</p>
                    @if($log->catatan)
                    <p class="text-sm text-gray-600">{{ $log->catatan }}</p>
                    @endif
                    <p class="text-xs text-gray-400">{{ $log->created_at->translatedFormat('d M Y H:i') }}</p>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-sm text-gray-500">Belum ada aktivitas.</p>
        @endif
    </div>
    @else
    <div class="ppid-card rounded-[2rem] px-6 py-8 text-center">
        <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-amber-700">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 8v4m0 4h.01M21 12A9 9 0 113 12a9 9 0 0118 0z" />
            </svg>
        </div>
        <p class="text-slate-700">Permohonan dengan nomor <strong>{{ $nomor_registrasi }}</strong> tidak ditemukan.</p>
    </div>
    @endif
    @endisset
</div>
@endsection