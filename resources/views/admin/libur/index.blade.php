@extends('layouts.admin')
@section('title', 'Hari Libur Nasional')
@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Hari Libur Nasional</h1>
    <a href="{{ route('admin.libur.create') }}"
        class="px-4 py-2 bg-blue-700 text-white rounded-lg text-sm font-semibold hover:bg-blue-600">+ Tambah</a>
</div>
<div class="bg-white rounded-xl shadow-sm overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left">
            <tr>
                <th class="px-4 py-3">Tanggal</th>
                <th class="px-4 py-3">Keterangan</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($liburs as $l)
            <tr>
                <td class="px-4 py-3">{{ $l->tanggal->format('d/m/Y') }}</td>
                <td class="px-4 py-3">{{ $l->keterangan }}</td>
                <td class="px-4 py-3 text-right space-x-2">
                    <a href="{{ route('admin.libur.edit', $l->id) }}"
                        class="text-blue-600 hover:underline text-xs">Edit</a>
                    <form method="POST" action="{{ route('admin.libur.destroy', $l->id) }}" class="inline"
                        onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button
                            class="text-red-600 hover:underline text-xs">Hapus</button></form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $liburs->links() }}</div>
@endsection