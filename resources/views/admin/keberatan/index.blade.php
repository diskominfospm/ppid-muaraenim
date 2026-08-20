@extends('layouts.admin')
@section('title', 'Kelola Keberatan')

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">Kelola Keberatan</h1>

<div class="bg-white rounded-xl shadow-sm overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left">
            <tr>
                <th class="px-4 py-3 font-medium text-gray-600">No. Keberatan</th>
                <th class="px-4 py-3 font-medium text-gray-600">Pemohon</th>
                <th class="px-4 py-3 font-medium text-gray-600">No. Permohonan</th>
                <th class="px-4 py-3 font-medium text-gray-600">Tanggal</th>
                <th class="px-4 py-3 font-medium text-gray-600">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($keberatans as $k)
            <tr>
                <td class="px-4 py-3 font-mono text-xs">{{ $k->nomor_keberatan }}</td>
                <td class="px-4 py-3 text-xs">{{ $k->user?->nama_lengkap }}</td>
                <td class="px-4 py-3 font-mono text-xs">{{ $k->permohonan?->nomor_registrasi }}</td>
                <td class="px-4 py-3 text-xs">{{ $k->tanggal_ajukan->format('d/m/Y') }}</td>
                <td class="px-4 py-3">
                    <span
                        class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold {{ $k->status == 'ditanggapi' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">{{ ucfirst($k->status) }}</span>
                </td>
                <td class="px-4 py-3 text-right">
                    <a href="{{ route('admin.keberatan.show', $k->id) }}"
                        class="text-blue-600 hover:underline text-xs">Detail</a>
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
<div class="mt-4">{{ $keberatans->links() }}</div>
@endsection