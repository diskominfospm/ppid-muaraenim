@extends('layouts.public')
@section('title', $konten->judul . ' — PPID Muara Enim')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <article class="bg-white rounded-xl shadow-md p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">{{ $konten->judul }}</h1>
        <div class="prose prose-blue max-w-none">
            {!! clean($konten->isi) !!}
        </div>
        <p class="text-xs text-gray-400 mt-6">Terakhir diperbarui: {{ $konten->updated_at->translatedFormat('d F Y') }}
        </p>
    </article>
</div>
@endsection