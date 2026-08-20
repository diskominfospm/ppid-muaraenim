@extends('layouts.admin')
@section('title', 'Laporan Monev')
@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">Laporan Monitoring & Evaluasi</h1>

<form method="GET" class="bg-white rounded-xl shadow-sm p-4 mb-6 flex flex-wrap gap-3 items-end">
    <div><label class="block text-xs font-medium text-gray-600 mb-1">Dari</label><input type="date" name="dari"
            value="{{ $periodeAwal }}" class="rounded-lg border-gray-300 text-sm"></div>
    <div><label class="block text-xs font-medium text-gray-600 mb-1">Sampai</label><input type="date" name="sampai"
            value="{{ $periodeAkhir }}" class="rounded-lg border-gray-300 text-sm"></div>
    <div><label class="block text-xs font-medium text-gray-600 mb-1">OPD</label><select name="opd_id"
            class="rounded-lg border-gray-300 text-sm">
            <option value="">Semua</option>@foreach($opds as $o)<option value="{{ $o->id }}"
                {{ request('opd_id') == $o->id ? 'selected' : '' }}>{{ $o->kode }}</option>@endforeach
        </select></div>
    <button type="submit"
        class="px-4 py-2 bg-blue-700 text-white rounded-lg text-sm font-semibold hover:bg-blue-600">Filter</button>
    <a href="{{ route('admin.laporan.export.excel', request()->query()) }}"
        class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-semibold hover:bg-green-500">Export CSV</a>
    <a href="{{ route('admin.laporan.export.pdf', request()->query()) }}"
        class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-semibold hover:bg-red-500">Export PDF</a>
</form>

<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow-sm p-4 text-center">
        <div class="text-2xl font-bold text-blue-700">{{ $total }}</div>
        <p class="text-xs text-gray-600">Total</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-4 text-center">
        <div class="text-2xl font-bold text-green-600">{{ $dikabulkan }}</div>
        <p class="text-xs text-gray-600">Dikabulkan</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-4 text-center">
        <div class="text-2xl font-bold text-blue-600">{{ $dikabulkanSebagian }}</div>
        <p class="text-xs text-gray-600">Sebagian</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-4 text-center">
        <div class="text-2xl font-bold text-red-600">{{ $ditolak }}</div>
        <p class="text-xs text-gray-600">Ditolak</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-4 text-center">
        <div class="text-2xl font-bold text-yellow-600">{{ $diproses }}</div>
        <p class="text-xs text-gray-600">Diproses</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-4 text-center">
        <div class="text-2xl font-bold text-purple-600">{{ $selesai }}</div>
        <p class="text-xs text-gray-600">Selesai</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow-sm p-5"><span class="text-gray-500 text-sm">Rata-rata Penyelesaian</span>
        <p class="text-2xl font-bold">{{ $avgHari ? round($avgHari, 1) : '-' }} hari</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-5"><span class="text-gray-500 text-sm">Kepatuhan SLA</span>
        <p class="text-2xl font-bold {{ $slaPercent >= 80 ? 'text-green-600' : 'text-red-600' }}">{{ $slaPercent }}%</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-5"><span class="text-gray-500 text-sm">Keberatan</span>
        <p class="text-lg font-bold">{{ $keberatanAktif }} aktif / {{ $keberatanDitanggapi }} ditanggapi</p>
    </div>
</div>

{{-- Breakdown OPD --}}
@if($opdBreakdown->count())
<div class="bg-white rounded-xl shadow-sm p-5 mb-6">
    <h3 class="font-semibold text-gray-800 mb-3">Breakdown per OPD</h3>
    <table class="w-full text-sm">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-3 py-2 text-left">OPD</th>
                <th class="px-3 py-2">Total</th>
                <th class="px-3 py-2">Dikabulkan</th>
                <th class="px-3 py-2">Ditolak</th>
                <th class="px-3 py-2">Diproses</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @foreach($opdBreakdown as $b)
            <tr>
                <td class="px-3 py-2">{{ $b->opdDisposisi?->nama ?? 'N/A' }}</td>
                <td class="px-3 py-2 text-center">{{ $b->total }}</td>
                <td class="px-3 py-2 text-center">{{ $b->dikabulkan }}</td>
                <td class="px-3 py-2 text-center">{{ $b->ditolak }}</td>
                <td class="px-3 py-2 text-center">{{ $b->diproses }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

{{-- Trend chart --}}
<div class="bg-white rounded-xl shadow-sm p-5">
    <h3 class="font-semibold text-gray-800 mb-3">Trend Permohonan 12 Bulan Terakhir</h3>
    <canvas id="trendChart" height="100"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('trendChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($trend->keys()) !!},
            datasets: [{
                label: 'Permohonan',
                data: {!! json_encode($trend->values()) !!},
                backgroundColor: 'rgba(59, 130, 246, 0.7)',
                borderRadius: 4
            }]
        },
        options: { responsive: true, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
    });
</script>
@endsection