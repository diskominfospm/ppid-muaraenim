@extends('layouts.admin')
@section('title', 'Edit Konten')

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Konten</h1>
<div class="bg-white rounded-xl shadow-md p-6">
    <form method="POST" action="{{ route('admin.konten.update', $konten->id) }}">
        @csrf @method('PUT')
        @include('admin.konten._form', ['konten' => $konten])
        <button type="submit"
            class="mt-4 px-6 py-2.5 bg-blue-700 text-white rounded-lg font-semibold hover:bg-blue-600">Perbarui</button>
    </form>
</div>
@endsection