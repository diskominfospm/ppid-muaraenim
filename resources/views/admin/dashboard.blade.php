@extends('layouts.admin')
@section('title', 'Dashboard Admin')

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">Dashboard</h1>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-5">
        <div class="text-3xl font-extrabold text-blue-700">{{ $totalPermohonan }}</div>
        <p class="text-gray-600 text-sm mt-1">Total Permohonan</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-5">
        <div class="text-3xl font-extrabold text-yellow-600">{{ $diajukan }}</div>
        <p class="text-gray-600 text-sm mt-1">Baru / Diajukan</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-5">
        <div class="text-3xl font-extrabold text-purple-600">{{ $diproses }}</div>
        <p class="text-gray-600 text-sm mt-1">Sedang Diproses</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-5">
        <div class="text-3xl font-extrabold text-red-600">{{ $jatuhTempo }}</div>
        <p class="text-gray-600 text-sm mt-1">Lewat Jatuh Tempo</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-5">
        <div class="text-2xl font-extrabold text-green-600">{{ $selesai }}</div>
        <p class="text-gray-600 text-sm mt-1">Selesai</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-5">
        <div class="text-2xl font-extrabold text-orange-600">{{ $totalKeberatan }}</div>
        <p class="text-gray-600 text-sm mt-1">Keberatan Aktif</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-5">
        <div class="text-2xl font-extrabold text-indigo-600">{{ $totalDip }}</div>
        <p class="text-gray-600 text-sm mt-1">Total DIP</p>
    </div>
</div>

<h2 class="text-lg font-semibold text-gray-800 mb-4">Permohonan Terbaru</h2>
<div class="bg-white rounded-xl shadow-sm overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left">
            <tr>
                <th class="px-4 py-3 font-medium text-gray-600">No. Registrasi</th>
                <th class="px-4 py-3 font-medium text-gray-600">Pemohon</th>
                <th class="px-4 py-3 font-medium text-gray-600">Tanggal</th>
                <th class="px-4 py-3 font-medium text-gray-600">Status</th>
                <th class="px-4 py-3 font-medium text-gray-600"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($recentPermohonan as $p)
            <tr>
                <td class="px-4 py-3 font-mono text-xs">{{ $p->nomor_registrasi }}</td>
                <td class="px-4 py-3 text-xs">{{ $p->user?->nama_lengkap }}</td>
                <td class="px-4 py-3 text-xs">{{ $p->tanggal_ajukan->format('d/m/Y') }}</td>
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
                    <a href="{{ route('admin.permohonan.show', $p->id) }}"
                        class="text-blue-600 hover:underline text-xs">Detail</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection