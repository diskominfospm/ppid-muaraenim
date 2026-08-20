@extends('layouts.admin')
@section('title', 'Kelola Permohonan')

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">Kelola Permohonan</h1>

<form method="GET" class="bg-white rounded-xl shadow-sm p-4 mb-6 flex flex-wrap gap-3 items-end">
    <div class="flex-1 min-w-[180px]">
        <label class="block text-xs font-medium text-gray-600 mb-1">Cari</label>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Nomor / Nama pemohon"
            class="w-full rounded-lg border-gray-300 text-sm">
    </div>
    <div>
        <label class="block text-xs font-medium text-gray-600 mb-1">Status</label>
        <select name="status" class="rounded-lg border-gray-300 text-sm">
            <option value="">Semua</option>
            @foreach(['diajukan','diverifikasi','didisposisi','diproses','dikabulkan','dikabulkan_sebagian','ditolak','selesai']
            as $s)
            <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>
                {{ ucfirst(str_replace('_',' ',$s)) }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-medium text-gray-600 mb-1">OPD</label>
        <select name="opd_id" class="rounded-lg border-gray-300 text-sm">
            <option value="">Semua</option>
            @foreach($opds as $opd)
            <option value="{{ $opd->id }}" {{ request('opd_id') == $opd->id ? 'selected' : '' }}>{{ $opd->kode }}
            </option>
            @endforeach
        </select>
    </div>
    <button type="submit"
        class="px-4 py-2 bg-blue-700 text-white rounded-lg text-sm font-semibold hover:bg-blue-600">Filter</button>
    <a href="{{ route('admin.permohonan.index') }}"
        class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm hover:bg-gray-300">Reset</a>
</form>

<div class="bg-white rounded-xl shadow-sm overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left">
            <tr>
                <th class="px-4 py-3 font-medium text-gray-600">No. Registrasi</th>
                <th class="px-4 py-3 font-medium text-gray-600">Pemohon</th>
                <th class="px-4 py-3 font-medium text-gray-600">OPD</th>
                <th class="px-4 py-3 font-medium text-gray-600">Tanggal</th>
                <th class="px-4 py-3 font-medium text-gray-600">Status</th>
                <th class="px-4 py-3 font-medium text-gray-600">SLA</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($permohonans as $p)
            <tr>
                <td class="px-4 py-3 font-mono text-xs">{{ $p->nomor_registrasi }}</td>
                <td class="px-4 py-3 text-xs">{{ $p->user?->nama_lengkap }}</td>
                <td class="px-4 py-3 text-xs">{{ $p->opdDisposisi?->kode ?? $p->opdTujuan?->kode ?? '-' }}</td>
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
                <td class="px-4 py-3 text-xs {{ $p->isJatuhTempo() ? 'text-red-600 font-bold' : '' }}">
                    {{ $p->sisaHari() }} hari
                </td>
                <td class="px-4 py-3 text-right">
                    <a href="{{ route('admin.permohonan.show', $p->id) }}"
                        class="text-blue-600 hover:underline text-xs">Detail</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-4 py-8 text-center text-gray-500">Tidak ada data.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $permohonans->links() }}</div>
@endsection