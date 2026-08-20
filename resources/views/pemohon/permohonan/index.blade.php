@extends('layouts.pemohon')
@section('title', 'Daftar Permohonan')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Daftar Permohonan Saya</h1>
    <a href="{{ route('pemohon.permohonan.create') }}"
        class="px-4 py-2 bg-blue-700 text-white rounded-lg text-sm font-semibold hover:bg-blue-600 transition">+ Ajukan
        Baru</a>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left">
            <tr>
                <th class="px-4 py-3 font-medium text-gray-600">No. Registrasi</th>
                <th class="px-4 py-3 font-medium text-gray-600 hidden sm:table-cell">OPD Tujuan</th>
                <th class="px-4 py-3 font-medium text-gray-600">Tanggal</th>
                <th class="px-4 py-3 font-medium text-gray-600">Status</th>
                <th class="px-4 py-3 font-medium text-gray-600"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($permohonans as $p)
            <tr>
                <td class="px-4 py-3 font-mono text-xs">{{ $p->nomor_registrasi }}</td>
                <td class="px-4 py-3 hidden sm:table-cell text-xs">{{ $p->opdTujuan?->nama ?? '-' }}</td>
                <td class="px-4 py-3">{{ $p->tanggal_ajukan->translatedFormat('d M Y') }}</td>
                <td class="px-4 py-3">
                    <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold
                        {{ in_array($p->status, ['dikabulkan', 'selesai']) ? 'bg-green-100 text-green-700' : '' }}
                        {{ $p->status == 'ditolak' ? 'bg-red-100 text-red-700' : '' }}
                        {{ in_array($p->status, ['diajukan', 'diverifikasi', 'didisposisi', 'diproses']) ? 'bg-yellow-100 text-yellow-700' : '' }}
                        {{ $p->status == 'dikabulkan_sebagian' ? 'bg-blue-100 text-blue-700' : '' }}">
                        {{ ucfirst(str_replace('_', ' ', $p->status)) }}
                    </span>
                </td>
                <td class="px-4 py-3 text-right">
                    <a href="{{ route('pemohon.permohonan.show', $p->id) }}"
                        class="text-blue-600 hover:underline text-xs">Detail</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-4 py-8 text-center text-gray-500">Belum ada permohonan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $permohonans->links() }}</div>
@endsection