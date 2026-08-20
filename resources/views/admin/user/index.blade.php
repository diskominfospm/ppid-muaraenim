@extends('layouts.admin')
@section('title', 'Kelola User')
@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Kelola User</h1>
    <a href="{{ route('admin.user.create') }}"
        class="px-4 py-2 bg-blue-700 text-white rounded-lg text-sm font-semibold hover:bg-blue-600">+ Tambah</a>
</div>
<form method="GET" class="bg-white rounded-xl shadow-sm p-4 mb-6 flex flex-wrap gap-3 items-end">
    <div class="flex-1 min-w-[180px]"><input type="text" name="search" value="{{ request('search') }}"
            placeholder="Cari nama..." class="w-full rounded-lg border-gray-300 text-sm"></div>
    <select name="role" class="rounded-lg border-gray-300 text-sm">
        <option value="">Semua Role</option>@foreach($roles as $r)<option value="{{ $r->name }}"
            {{ request('role') == $r->name ? 'selected' : '' }}>{{ $r->name }}</option>@endforeach
    </select>
    <button type="submit"
        class="px-4 py-2 bg-blue-700 text-white rounded-lg text-sm font-semibold hover:bg-blue-600">Filter</button>
</form>
<div class="bg-white rounded-xl shadow-sm overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left">
            <tr>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Role</th>
                <th class="px-4 py-3">OPD</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($users as $u)
            <tr>
                <td class="px-4 py-3">{{ $u->nama_lengkap }}</td>
                <td class="px-4 py-3 text-xs">{{ $u->email }}</td>
                <td class="px-4 py-3"><span
                        class="px-2 py-0.5 bg-blue-100 text-blue-700 rounded-full text-xs">{{ $u->roles->first()?->name }}</span>
                </td>
                <td class="px-4 py-3 text-xs">{{ $u->opd?->kode ?? '-' }}</td>
                <td class="px-4 py-3"><span
                        class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $u->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                </td>
                <td class="px-4 py-3 text-right space-x-2">
                    <a href="{{ route('admin.user.edit', $u->id) }}"
                        class="text-blue-600 hover:underline text-xs">Edit</a>
                    @if($u->id !== auth()->id())<form method="POST" action="{{ route('admin.user.destroy', $u->id) }}"
                        class="inline" onsubmit="return confirm('Hapus user?')">@csrf @method('DELETE')<button
                            class="text-red-600 hover:underline text-xs">Hapus</button></form>@endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-4 py-8 text-center text-gray-500">Tidak ada data.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $users->links() }}</div>
@endsection