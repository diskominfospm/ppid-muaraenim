@extends('layouts.admin')
@section('title', 'Detail Permohonan')

@section('content')
<a href="{{ route('admin.permohonan.index') }}" class="text-sm text-blue-600 hover:underline mb-4 inline-block">&larr;
    Kembali</a>

{{-- Info permohonan --}}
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

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 text-sm mb-4">
        <div><span class="text-gray-500">Pemohon</span>
            <p class="font-medium">{{ $permohonan->user?->nama_lengkap }}</p>
        </div>
        <div><span class="text-gray-500">Email</span>
            <p class="font-medium">{{ $permohonan->user?->email }}</p>
        </div>
        <div><span class="text-gray-500">NIK</span>
            <p class="font-medium">{{ $permohonan->user?->nik ?? '-' }}</p>
        </div>
        <div><span class="text-gray-500">Tanggal Ajukan</span>
            <p class="font-medium">{{ $permohonan->tanggal_ajukan->translatedFormat('d F Y') }}</p>
        </div>
        <div><span class="text-gray-500">Jatuh Tempo</span>
            <p class="font-medium {{ $permohonan->isJatuhTempo() ? 'text-red-600' : '' }}">
                {{ ($permohonan->tanggal_perpanjangan ?? $permohonan->tanggal_jatuh_tempo)->translatedFormat('d F Y') }}
            </p>
        </div>
        <div><span class="text-gray-500">Sisa Hari</span>
            <p class="font-medium {{ $permohonan->sisaHari() < 0 ? 'text-red-600' : '' }}">{{ $permohonan->sisaHari() }}
                hari</p>
        </div>
        <div><span class="text-gray-500">Cara Memperoleh</span>
            <p class="font-medium">{{ ucfirst(str_replace('_', ' ', $permohonan->cara_memperoleh)) }}</p>
        </div>
        <div><span class="text-gray-500">Cara Mengirim</span>
            <p class="font-medium">{{ ucfirst(str_replace('_', ' ', $permohonan->cara_mengirim)) }}</p>
        </div>
        <div><span class="text-gray-500">OPD Disposisi</span>
            <p class="font-medium">{{ $permohonan->opdDisposisi?->nama ?? '-' }}</p>
        </div>
    </div>

    <div class="mb-3">
        <h3 class="text-sm font-medium text-gray-500">Rincian Informasi</h3>
        <p>{{ $permohonan->rincian_informasi }}</p>
    </div>
    <div>
        <h3 class="text-sm font-medium text-gray-500">Tujuan Penggunaan</h3>
        <p>{{ $permohonan->tujuan_penggunaan }}</p>
    </div>

    @if($permohonan->file_jawaban_path)
    <div class="mt-4 bg-green-50 border border-green-200 rounded-lg p-4">
        <h3 class="text-sm font-semibold text-green-700 mb-2">File Jawaban</h3>
        <a href="{{ route('admin.permohonan.download-jawaban', $permohonan->id) }}"
            class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-semibold hover:bg-green-500 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
            </svg>
            Unduh {{ $permohonan->file_jawaban_nama_asli }}
        </a>
    </div>
    @endif
</div>

{{-- Action forms --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    {{-- Verifikasi --}}
    @can('verifikasi', $permohonan)
    <div class="bg-white rounded-xl shadow-sm p-5">
        <h3 class="font-semibold text-gray-800 mb-3">Verifikasi</h3>
        <form method="POST" action="{{ route('admin.permohonan.verifikasi', $permohonan->id) }}">
            @csrf
            <textarea name="catatan" placeholder="Catatan (opsional)" rows="2"
                class="w-full rounded-lg border-gray-300 text-sm mb-3"></textarea>
            <button type="submit"
                class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-semibold hover:bg-green-500">Verifikasi</button>
        </form>
    </div>
    @endcan

    {{-- Disposisi --}}
    @can('disposisi', $permohonan)
    <div class="bg-white rounded-xl shadow-sm p-5">
        <h3 class="font-semibold text-gray-800 mb-3">Disposisi ke OPD</h3>
        <form method="POST" action="{{ route('admin.permohonan.disposisi', $permohonan->id) }}">
            @csrf
            <select name="opd_disposisi_id" required class="w-full rounded-lg border-gray-300 text-sm mb-3">
                <option value="">— Pilih OPD —</option>
                @foreach($opds as $opd)
                <option value="{{ $opd->id }}">{{ $opd->nama }}</option>
                @endforeach
            </select>
            <textarea name="catatan" placeholder="Catatan (opsional)" rows="2"
                class="w-full rounded-lg border-gray-300 text-sm mb-3"></textarea>
            <button type="submit"
                class="px-4 py-2 bg-purple-600 text-white rounded-lg text-sm font-semibold hover:bg-purple-500">Disposisi</button>
        </form>
    </div>
    @endcan

    {{-- Uji Konsekuensi --}}
    @can('ujiKonsekuensi', $permohonan)
    <div class="bg-white rounded-xl shadow-sm p-5">
        <h3 class="font-semibold text-gray-800 mb-3">Uji Konsekuensi</h3>
        @if($permohonan->ujiKonsekuensi)
        <div class="bg-blue-50 rounded-lg p-3 text-sm mb-3">
            <p><strong>Kategori:</strong>
                {{ ucfirst(str_replace('_', ' ', $permohonan->ujiKonsekuensi->kategori_informasi)) }}</p>
            <p><strong>Kesimpulan:</strong> {{ $permohonan->ujiKonsekuensi->kesimpulan }}</p>
            @if($permohonan->ujiKonsekuensi->dasar_hukum_pengecualian)
            <p><strong>Dasar Hukum:</strong> {{ $permohonan->ujiKonsekuensi->dasar_hukum_pengecualian }}</p>
            @endif
        </div>
        @endif
        <form method="POST" action="{{ route('admin.permohonan.uji-konsekuensi', $permohonan->id) }}">
            @csrf
            <select name="kategori_informasi" required class="w-full rounded-lg border-gray-300 text-sm mb-2">
                <option value="">— Kategori —</option>
                <option value="terbuka">Terbuka</option>
                <option value="dikecualikan">Dikecualikan</option>
                <option value="sebagian_dikecualikan">Sebagian Dikecualikan</option>
            </select>
            <textarea name="dasar_hukum_pengecualian" placeholder="Dasar hukum pengecualian (wajib jika dikecualikan)"
                rows="2" class="w-full rounded-lg border-gray-300 text-sm mb-2"></textarea>
            <input type="text" name="jangka_waktu_pengecualian" placeholder="Jangka waktu pengecualian"
                class="w-full rounded-lg border-gray-300 text-sm mb-2">
            <textarea name="kesimpulan" placeholder="Kesimpulan *" rows="2" required
                class="w-full rounded-lg border-gray-300 text-sm mb-3"></textarea>
            <button type="submit"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-500">Simpan Uji
                Konsekuensi</button>
        </form>
    </div>
    @endcan

    {{-- Jawab --}}
    @can('jawab', $permohonan)
    <div class="bg-white rounded-xl shadow-sm p-5">
        <h3 class="font-semibold text-gray-800 mb-3">Jawab Permohonan</h3>
        <form method="POST" action="{{ route('admin.permohonan.jawab', $permohonan->id) }}"
            enctype="multipart/form-data">
            @csrf
            <select name="status_jawaban" required class="w-full rounded-lg border-gray-300 text-sm mb-2">
                <option value="dikabulkan">Dikabulkan</option>
                <option value="dikabulkan_sebagian">Dikabulkan Sebagian</option>
            </select>
            <input type="file" name="file_jawaban" required accept=".pdf,.docx,.zip"
                class="w-full text-sm mb-2 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700">
            <textarea name="catatan" placeholder="Catatan" rows="2"
                class="w-full rounded-lg border-gray-300 text-sm mb-3"></textarea>
            <button type="submit"
                class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-semibold hover:bg-green-500">Kirim
                Jawaban</button>
        </form>
    </div>
    @endcan

    {{-- Tolak --}}
    @can('tolak', $permohonan)
    <div class="bg-white rounded-xl shadow-sm p-5">
        <h3 class="font-semibold text-gray-800 mb-3">Tolak Permohonan</h3>
        <form method="POST" action="{{ route('admin.permohonan.tolak', $permohonan->id) }}">
            @csrf
            <textarea name="alasan_penolakan" placeholder="Alasan penolakan *" rows="3" required
                class="w-full rounded-lg border-gray-300 text-sm mb-3"></textarea>
            <button type="submit"
                class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-semibold hover:bg-red-500"
                onclick="return confirm('Yakin ingin menolak?')">Tolak</button>
        </form>
    </div>
    @endcan

    {{-- Perpanjang --}}
    @can('perpanjang', $permohonan)
    <div class="bg-white rounded-xl shadow-sm p-5">
        <h3 class="font-semibold text-gray-800 mb-3">Perpanjang Waktu (+7 hari kerja)</h3>
        <form method="POST" action="{{ route('admin.permohonan.perpanjang', $permohonan->id) }}">
            @csrf
            <textarea name="alasan_perpanjangan" placeholder="Alasan perpanjangan *" rows="2" required
                class="w-full rounded-lg border-gray-300 text-sm mb-3"></textarea>
            <button type="submit"
                class="px-4 py-2 bg-yellow-600 text-white rounded-lg text-sm font-semibold hover:bg-yellow-500">Perpanjang</button>
        </form>
    </div>
    @endcan
</div>

{{-- Timeline --}}
<div class="bg-white rounded-xl shadow-md p-6">
    <h2 class="text-lg font-semibold text-gray-800 mb-4">Timeline</h2>
    @foreach($permohonan->logPermohonans as $log)
    <div class="flex gap-3 mb-3">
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
@endsection