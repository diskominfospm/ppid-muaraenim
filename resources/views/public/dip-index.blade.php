@extends('layouts.public')
@section('title', 'Daftar Informasi Publik — PPID Muara Enim')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Daftar Informasi Publik</h1>

    {{-- Filter --}}
    <form method="GET" action="{{ route('dip.index') }}"
        class="bg-white rounded-xl shadow-sm p-4 mb-6 flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-[200px]">
            <label for="search" class="block text-xs font-medium text-gray-600 mb-1">Cari</label>
            <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Kata kunci..."
                class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
        </div>
        <div>
            <label for="kategori" class="block text-xs font-medium text-gray-600 mb-1">Kategori</label>
            <select id="kategori" name="kategori"
                class="rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="">Semua</option>
                <option value="berkala" {{ request('kategori') == 'berkala' ? 'selected' : '' }}>Berkala</option>
                <option value="serta_merta" {{ request('kategori') == 'serta_merta' ? 'selected' : '' }}>Serta Merta
                </option>
                <option value="setiap_saat" {{ request('kategori') == 'setiap_saat' ? 'selected' : '' }}>Setiap Saat
                </option>
                <option value="dikecualikan" {{ request('kategori') == 'dikecualikan' ? 'selected' : '' }}>Dikecualikan
                </option>
            </select>
        </div>
        <div>
            <label for="tahun" class="block text-xs font-medium text-gray-600 mb-1">Tahun</label>
            <input type="number" id="tahun" name="tahun" value="{{ request('tahun') }}" placeholder="2026" min="2020"
                max="2030" class="w-24 rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
        </div>
        <button type="submit"
            class="px-4 py-2 bg-blue-700 text-white rounded-lg text-sm font-semibold hover:bg-blue-600 transition">Filter</button>
        <a href="{{ route('dip.index') }}"
            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm hover:bg-gray-300 transition">Reset</a>
    </form>

    {{-- Results --}}
    @if($dips->isEmpty())
    <div class="bg-white rounded-xl shadow-sm p-8 text-center text-gray-500">
        Tidak ada informasi ditemukan.
    </div>
    @else
    <div class="space-y-4">
        @foreach($dips as $dip)
        <article class="bg-white rounded-xl shadow-sm p-5 hover:shadow-md transition">
            <div class="flex items-start justify-between gap-4">
                <div class="flex-1">
                    <a href="{{ route('dip.show', $dip->id) }}"
                        class="text-lg font-semibold text-blue-700 hover:underline">{{ $dip->judul }}</a>
                    <p class="text-sm text-gray-600 mt-1 line-clamp-2">{{ Str::limit(strip_tags($dip->ringkasan), 150) }}</p>
                    <div class="flex flex-wrap gap-2 mt-2">
                        <span
                            class="text-xs bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full">{{ ucfirst(str_replace('_', ' ', $dip->kategori)) }}</span>
                        <span
                            class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full">{{ $dip->opd?->nama ?? '-' }}</span>
                        <span class="text-xs text-gray-400">{{ $dip->tahun }} ·
                            {{ number_format($dip->jumlah_diakses) }}x diakses</span>
                    </div>
                </div>
                @if($dip->file_path)
                <a href="{{ route('dip.download', $dip->id) }}"
                    class="shrink-0 px-3 py-2 bg-green-600 text-white text-xs rounded-lg hover:bg-green-500 transition"
                    aria-label="Download {{ $dip->judul }}">
                    Download
                </a>
                @endif
            </div>
        </article>
        @endforeach
    </div>

    <div class="mt-6">{{ $dips->links() }}</div>
    @endif
</div>
@endsection