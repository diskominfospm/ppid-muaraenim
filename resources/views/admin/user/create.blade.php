@extends('layouts.admin')
@section('title', 'Tambah User')
@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">Tambah User</h1>
<div class="bg-white rounded-xl shadow-md p-6">
    <form method="POST" action="{{ route('admin.user.store') }}">@csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap *</label><input type="text"
                    name="nama_lengkap" value="{{ old('nama_lengkap') }}" required
                    class="w-full rounded-lg border-gray-300 text-sm">@error('nama_lengkap') <p
                    class="text-sm text-red-600">{{ $message }}</p> @enderror</div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Email *</label><input type="email"
                    name="email" value="{{ old('email') }}" required
                    class="w-full rounded-lg border-gray-300 text-sm">@error('email') <p class="text-sm text-red-600">
                    {{ $message }}</p> @enderror</div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Password * (min 10)</label><input
                    type="password" name="password" required
                    class="w-full rounded-lg border-gray-300 text-sm">@error('password') <p
                    class="text-sm text-red-600">{{ $message }}</p> @enderror</div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Role *</label><select name="role" required
                    class="w-full rounded-lg border-gray-300 text-sm">@foreach($roles as $r)<option
                        value="{{ $r->name }}">{{ $r->name }}</option>@endforeach</select></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">OPD (untuk ppid_pelaksana)</label><select
                    name="opd_id" class="w-full rounded-lg border-gray-300 text-sm">
                    <option value="">— Tidak ada —</option>@foreach($opds as $o)<option value="{{ $o->id }}">
                        {{ $o->nama }}</option>@endforeach
                </select></div>
            <label class="flex items-center gap-2 text-sm mt-6"><input type="checkbox" name="is_active" value="1"
                    checked class="rounded border-gray-300 text-blue-600"> Aktif</label>
        </div>
        <button type="submit"
            class="mt-4 px-6 py-2.5 bg-blue-700 text-white rounded-lg font-semibold hover:bg-blue-600">Simpan</button>
    </form>
</div>
@endsection