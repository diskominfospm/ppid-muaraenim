@extends('layouts.admin')
@section('title', 'Kelola Konten')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Kelola Konten Statis</h1>
    <a href="{{ route('admin.konten.create') }}"
        class="px-4 py-2 bg-blue-700 text-white rounded-lg text-sm font-semibold hover:bg-blue-600">+ Tambah</a>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left">
            <tr>
                <th class="px-4 py-3 font-medium text-gray-600">Judul</th>
                <th class="px-4 py-3 font-medium text-gray-600">Slug</th>
                <th class="px-4 py-3 font-medium text-gray-600">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($kontens as $k)
            <tr>
                <td class="px-4 py-3">{{ $k->judul }}</td>
                <td class="px-4 py-3 font-mono text-xs">{{ $k->slug }}</td>
                <td class="px-4 py-3"><span
                        class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $k->is_published ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">{{ $k->is_published ? 'Published' : 'Draft' }}</span>
                </td>
                <td class="px-4 py-3 text-right space-x-2">
                    <a href="{{ route('admin.konten.edit', $k->id) }}"
                        class="text-blue-600 hover:underline text-xs">Edit</a>
                    <form method="POST" action="{{ route('admin.konten.destroy', $k->id) }}" class="inline"
                        onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button
                            class="text-red-600 hover:underline text-xs">Hapus</button></form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $kontens->links() }}</div>
@endsection