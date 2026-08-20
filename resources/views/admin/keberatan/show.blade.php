@extends('layouts.admin')
@section('title', 'Detail Keberatan')

@section('content')
<a href="{{ route('admin.keberatan.index') }}" class="text-sm text-blue-600 hover:underline mb-4 inline-block">&larr;
    Kembali</a>

<div class="bg-white rounded-xl shadow-md p-6 mb-6">
    <h1 class="text-xl font-bold text-gray-800 mb-4">{{ $keberatan->nomor_keberatan }}</h1>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm mb-4">
        <div><span class="text-gray-500">Pemohon</span>
            <p class="font-medium">{{ $keberatan->user?->nama_lengkap }}</p>
        </div>
        <div><span class="text-gray-500">No. Permohonan</span>
            <p class="font-medium">{{ $keberatan->permohonan?->nomor_registrasi }}</p>
        </div>
        <div><span class="text-gray-500">Alasan</span>
            <p class="font-medium">{{ ucfirst(str_replace('_', ' ', $keberatan->alasan_kasus)) }}</p>
        </div>
        <div><span class="text-gray-500">Status</span>
            <p><span
                    class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $keberatan->status == 'ditanggapi' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">{{ ucfirst($keberatan->status) }}</span>
            </p>
        </div>
        <div><span class="text-gray-500">Tanggal Ajukan</span>
            <p>{{ $keberatan->tanggal_ajukan->translatedFormat('d F Y') }}</p>
        </div>
        <div><span class="text-gray-500">Jatuh Tempo</span>
            <p>{{ $keberatan->tanggal_jatuh_tempo->translatedFormat('d F Y') }}</p>
        </div>
    </div>
    <div class="mb-4">
        <h3 class="text-sm text-gray-500 mb-1">Uraian Keberatan</h3>
        <p>{{ $keberatan->uraian_keberatan }}</p>
    </div>

    @if($keberatan->tanggapan)
    <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
        <h3 class="text-sm font-semibold text-green-700 mb-1">Tanggapan</h3>
        <p class="text-sm">{{ $keberatan->tanggapan }}</p>
        <p class="text-xs text-gray-500 mt-1">Oleh: {{ $keberatan->ditanganiOleh?->nama_lengkap }}</p>
    </div>
    @endif
</div>

@if($keberatan->status !== 'ditanggapi' && auth()->user()->hasAnyRole(['admin', 'atasan_ppid']))
<div class="bg-white rounded-xl shadow-md p-6">
    <h3 class="font-semibold text-gray-800 mb-3">Tanggapi Keberatan</h3>
    <form method="POST" action="{{ route('admin.keberatan.tanggapi', $keberatan->id) }}">
        @csrf
        <textarea name="tanggapan" rows="4" required placeholder="Isi tanggapan..."
            class="w-full rounded-lg border-gray-300 text-sm mb-3"></textarea>
        <button type="submit"
            class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-semibold hover:bg-green-500">Kirim
            Tanggapan</button>
    </form>
</div>
@endif
@endsection