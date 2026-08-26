@extends('layouts.public')
@section('title', $dip->judul . ' — PPID Muara Enim')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <a href="{{ route('dip.index') }}" class="text-sm text-blue-600 hover:underline mb-4 inline-block">&larr; Kembali ke
        daftar</a>

    <article class="bg-white rounded-xl shadow-md p-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">{{ $dip->judul }}</h1>

        <div class="flex flex-wrap gap-3 mb-6">
            <span
                class="text-sm bg-blue-100 text-blue-700 px-3 py-1 rounded-full">{{ ucfirst(str_replace('_', ' ', $dip->kategori)) }}</span>
            <span class="text-sm bg-gray-100 text-gray-600 px-3 py-1 rounded-full">{{ $dip->opd?->nama ?? '-' }}</span>
            <span class="text-sm text-gray-400">Tahun {{ $dip->tahun }}</span>
            <span class="text-sm text-gray-400">{{ number_format($dip->jumlah_diakses) }}x diakses</span>
        </div>

        <div class="trix-content prose max-w-none text-slate-700 leading-relaxed mb-6">
            {!! clean($dip->ringkasan) !!}
        </div>

        <div class="flex gap-3">
            @if($dip->file_path)
            <a href="{{ route('dip.download', $dip->id) }}"
                class="px-5 py-2.5 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-500 transition">
                Download File
            </a>
            @endif
            @if($dip->url_eksternal)
            <a href="{{ $dip->url_eksternal }}" target="_blank" rel="noopener noreferrer"
                class="px-5 py-2.5 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-500 transition">
                Link Eksternal
            </a>
            @endif
        </div>
    </article>
</div>
@endsection