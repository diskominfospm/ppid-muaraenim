@extends('layouts.admin')
@section('title', 'Tambah Libur')
@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">Tambah Hari Libur</h1>
<div class="bg-white rounded-xl shadow-md p-6">
    <form method="POST" action="{{ route('admin.libur.store') }}">@csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Tanggal *</label><input type="date"
                    name="tanggal" value="{{ old('tanggal') }}" required
                    class="w-full rounded-lg border-gray-300 text-sm">@error('tanggal') <p class="text-sm text-red-600">
                    {{ $message }}</p> @enderror</div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Keterangan *</label><input type="text"
                    name="keterangan" value="{{ old('keterangan') }}" required
                    class="w-full rounded-lg border-gray-300 text-sm">@error('keterangan') <p
                    class="text-sm text-red-600">{{ $message }}</p> @enderror</div>
        </div>
        <button type="submit"
            class="mt-4 px-6 py-2.5 bg-blue-700 text-white rounded-lg font-semibold hover:bg-blue-600">Simpan</button>
    </form>
</div>
@endsection