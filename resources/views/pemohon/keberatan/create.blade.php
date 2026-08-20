@extends('layouts.pemohon')
@section('title', 'Ajukan Keberatan')

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">Ajukan Keberatan</h1>
<p class="text-sm text-gray-600 mb-4">Untuk permohonan: <strong>{{ $permohonan->nomor_registrasi }}</strong></p>

<div class="bg-white rounded-xl shadow-md p-6">
    <form method="POST" action="{{ route('pemohon.keberatan.store', $permohonan->id) }}">
        @csrf

        <div class="mb-4">
            <label for="alasan_kasus" class="block text-sm font-medium text-gray-700 mb-1">Alasan Keberatan <span
                    class="text-red-500">*</span></label>
            <select id="alasan_kasus" name="alasan_kasus" required
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="">— Pilih —</option>
                <option value="tidak_ditanggapi" {{ old('alasan_kasus') == 'tidak_ditanggapi' ? 'selected' : '' }}>
                    Permohonan tidak ditanggapi</option>
                <option value="ditolak_alasan" {{ old('alasan_kasus') == 'ditolak_alasan' ? 'selected' : '' }}>
                    Permohonan ditolak</option>
                <option value="tidak_sesuai" {{ old('alasan_kasus') == 'tidak_sesuai' ? 'selected' : '' }}>Informasi
                    tidak sesuai</option>
                <option value="biaya_tidak_wajar" {{ old('alasan_kasus') == 'biaya_tidak_wajar' ? 'selected' : '' }}>
                    Biaya tidak wajar</option>
                <option value="penyampaian_melampaui_waktu"
                    {{ old('alasan_kasus') == 'penyampaian_melampaui_waktu' ? 'selected' : '' }}>Penyampaian melampaui
                    waktu</option>
                <option value="tidak_memenuhi_permintaan"
                    {{ old('alasan_kasus') == 'tidak_memenuhi_permintaan' ? 'selected' : '' }}>Tidak memenuhi permintaan
                </option>
            </select>
            @error('alasan_kasus') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label for="uraian_keberatan" class="block text-sm font-medium text-gray-700 mb-1">Uraian Keberatan <span
                    class="text-red-500">*</span></label>
            <textarea id="uraian_keberatan" name="uraian_keberatan" rows="5" required
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('uraian_keberatan') }}</textarea>
            @error('uraian_keberatan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-3">
            <button type="submit"
                class="px-6 py-2.5 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-500 transition">Kirim
                Keberatan</button>
            <a href="{{ route('pemohon.permohonan.show', $permohonan->id) }}"
                class="px-6 py-2.5 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">Batal</a>
        </div>
    </form>
</div>
@endsection