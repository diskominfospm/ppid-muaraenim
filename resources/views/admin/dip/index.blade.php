@extends('layouts.admin')
@section('title', 'Kelola DIP')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Daftar Informasi Publik</h1>
    <a href="{{ route('admin.dip.create') }}"
        class="px-4 py-2 bg-blue-700 text-white rounded-lg text-sm font-semibold hover:bg-blue-600">+ Tambah DIP</a>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left">
            <tr>
                <th class="px-4 py-3 font-medium text-gray-600">Judul</th>
                <th class="px-4 py-3 font-medium text-gray-600">Kategori</th>
                <th class="px-4 py-3 font-medium text-gray-600">OPD</th>
                <th class="px-4 py-3 font-medium text-gray-600">Tahun</th>
                <th class="px-4 py-3 font-medium text-gray-600">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($dips as $dip)
            <tr>
                <td class="px-4 py-3">{{ Str::limit($dip->judul, 50) }}</td>
                <td class="px-4 py-3 text-xs">{{ ucfirst(str_replace('_', ' ', $dip->kategori)) }}</td>
                <td class="px-4 py-3 text-xs">{{ $dip->opd?->kode }}</td>
                <td class="px-4 py-3">{{ $dip->tahun }}</td>
                <td class="px-4 py-3"><span
                        class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $dip->is_published ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">{{ $dip->is_published ? 'Published' : 'Draft' }}</span>
                </td>
                <td class="px-4 py-3 text-right space-x-2">
                    <a href="{{ route('admin.dip.edit', $dip->id) }}"
                        class="text-blue-600 hover:underline text-xs">Edit</a>
                    <form method="POST" action="{{ route('admin.dip.destroy', $dip->id) }}" class="inline"
                        onsubmit="return confirm('Hapus DIP ini?')">@csrf @method('DELETE')<button
                            class="text-red-600 hover:underline text-xs">Hapus</button></form>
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
<div class="mt-4">{{ $dips->links() }}</div>
@endsection