@extends('layouts.admin')
@section('title', 'Audit Log')
@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">Audit Log</h1>

<form method="GET" class="bg-white rounded-xl shadow-sm p-4 mb-6 flex flex-wrap gap-3 items-end">
    <div><label class="block text-xs text-gray-600 mb-1">Model</label><input type="text" name="model_type"
            value="{{ request('model_type') }}" placeholder="e.g. Permohonan"
            class="rounded-lg border-gray-300 text-sm"></div>
    <div><label class="block text-xs text-gray-600 mb-1">Dari</label><input type="date" name="dari"
            value="{{ request('dari') }}" class="rounded-lg border-gray-300 text-sm"></div>
    <div><label class="block text-xs text-gray-600 mb-1">Sampai</label><input type="date" name="sampai"
            value="{{ request('sampai') }}" class="rounded-lg border-gray-300 text-sm"></div>
    <button type="submit"
        class="px-4 py-2 bg-blue-700 text-white rounded-lg text-sm font-semibold hover:bg-blue-600">Filter</button>
    <a href="{{ route('admin.audit.index') }}"
        class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm hover:bg-gray-300">Reset</a>
</form>

<div class="bg-white rounded-xl shadow-sm overflow-x-auto">
    <table class="w-full text-xs">
        <thead class="bg-gray-50 text-left">
            <tr>
                <th class="px-3 py-2">Waktu</th>
                <th class="px-3 py-2">User</th>
                <th class="px-3 py-2">Action</th>
                <th class="px-3 py-2">Model</th>
                <th class="px-3 py-2">ID</th>
                <th class="px-3 py-2">IP</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($audits as $a)
            <tr>
                <td class="px-3 py-2">{{ $a->created_at->format('d/m/Y H:i') }}</td>
                <td class="px-3 py-2">{{ $a->user?->nama_lengkap ?? 'System' }}</td>
                <td class="px-3 py-2"><span class="px-1.5 py-0.5 rounded text-xs font-semibold
                    {{ $a->action == 'created' ? 'bg-green-100 text-green-700' : '' }}
                    {{ $a->action == 'updated' ? 'bg-yellow-100 text-yellow-700' : '' }}
                    {{ $a->action == 'deleted' ? 'bg-red-100 text-red-700' : '' }}">{{ $a->action }}</span></td>
                <td class="px-3 py-2 font-mono">{{ class_basename($a->model_type) }}</td>
                <td class="px-3 py-2">{{ $a->model_id }}</td>
                <td class="px-3 py-2 font-mono">{{ $a->ip_address }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-3 py-8 text-center text-gray-500">Tidak ada log.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $audits->links() }}</div>
@endsection