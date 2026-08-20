@extends('layouts.admin')
@section('title', 'Edit Libur')
@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Hari Libur</h1>
<div class="bg-white rounded-xl shadow-md p-6">
    <form method="POST" action="{{ route('admin.libur.update', $libur->id) }}">@csrf @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Tanggal *</label><input type="date"
                    name="tanggal" value="{{ old('tanggal', $libur->tanggal->format('Y-m-d')) }}" required
                    class="w-full rounded-lg border-gray-300 text-sm"></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Keterangan *</label><input type="text"
                    name="keterangan" value="{{ old('keterangan', $libur->keterangan) }}" required
                    class="w-full rounded-lg border-gray-300 text-sm"></div>
        </div>
        <button type="submit"
            class="mt-4 px-6 py-2.5 bg-blue-700 text-white rounded-lg font-semibold hover:bg-blue-600">Perbarui</button>
    </form>
</div>
@endsection