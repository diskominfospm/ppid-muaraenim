@extends('layouts.pemohon')
@section('title', 'Ajukan Permohonan Informasi')

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">Ajukan Permohonan Informasi</h1>

<div class="bg-white rounded-xl shadow-md p-6">
    <form method="POST" action="{{ route('pemohon.permohonan.store') }}">
        @csrf

        <div class="mb-4">
            <label for="rincian_informasi" class="block text-sm font-medium text-gray-700 mb-1">Rincian Informasi yang
                Diminta <span class="text-red-500">*</span></label>
            <textarea id="rincian_informasi" name="rincian_informasi" rows="4" required
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('rincian_informasi') }}</textarea>
            @error('rincian_informasi') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label for="tujuan_penggunaan" class="block text-sm font-medium text-gray-700 mb-1">Tujuan Penggunaan
                Informasi <span class="text-red-500">*</span></label>
            <textarea id="tujuan_penggunaan" name="tujuan_penggunaan" rows="3" required
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('tujuan_penggunaan') }}</textarea>
            @error('tujuan_penggunaan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
            <div>
                <label for="cara_memperoleh" class="block text-sm font-medium text-gray-700 mb-1">Cara Memperoleh <span
                        class="text-red-500">*</span></label>
                <select id="cara_memperoleh" name="cara_memperoleh" required
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">— Pilih —</option>
                    <option value="melihat" {{ old('cara_memperoleh') == 'melihat' ? 'selected' : '' }}>Melihat/Membaca
                    </option>
                    <option value="salinan_hardcopy"
                        {{ old('cara_memperoleh') == 'salinan_hardcopy' ? 'selected' : '' }}>Salinan Hardcopy</option>
                    <option value="salinan_softcopy"
                        {{ old('cara_memperoleh') == 'salinan_softcopy' ? 'selected' : '' }}>Salinan Softcopy</option>
                </select>
                @error('cara_memperoleh') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="cara_mengirim" class="block text-sm font-medium text-gray-700 mb-1">Cara Pengiriman <span
                        class="text-red-500">*</span></label>
                <select id="cara_mengirim" name="cara_mengirim" required
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">— Pilih —</option>
                    <option value="ambil_langsung" {{ old('cara_mengirim') == 'ambil_langsung' ? 'selected' : '' }}>
                        Ambil Langsung</option>
                    <option value="email" {{ old('cara_mengirim') == 'email' ? 'selected' : '' }}>Email</option>
                    <option value="pos" {{ old('cara_mengirim') == 'pos' ? 'selected' : '' }}>Pos</option>
                    <option value="kurir" {{ old('cara_mengirim') == 'kurir' ? 'selected' : '' }}>Kurir</option>
                </select>
                @error('cara_mengirim') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="opd_tujuan_id" class="block text-sm font-medium text-gray-700 mb-1">OPD Tujuan
                    (opsional)</label>
                <select id="opd_tujuan_id" name="opd_tujuan_id"
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">— Tidak ditentukan —</option>
                    @foreach($opds as $opd)
                    <option value="{{ $opd->id }}" {{ old('opd_tujuan_id') == $opd->id ? 'selected' : '' }}>
                        {{ $opd->nama }}</option>
                    @endforeach
                </select>
                @error('opd_tujuan_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex gap-3 mt-6">
            <button type="submit"
                class="px-6 py-2.5 bg-blue-700 text-white rounded-lg font-semibold hover:bg-blue-600 transition">
                Kirim Permohonan
            </button>
            <a href="{{ route('pemohon.permohonan.index') }}"
                class="px-6 py-2.5 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">Batal</a>
        </div>
    </form>
</div>
@endsection