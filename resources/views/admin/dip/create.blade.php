@extends('layouts.admin')
@section('title', 'Tambah DIP')

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">Tambah DIP</h1>
<div class="bg-white rounded-xl shadow-md p-6">
    <form method="POST" action="{{ route('admin.dip.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.dip._form')
        <button type="submit"
            class="mt-4 px-6 py-2.5 bg-blue-700 text-white rounded-lg font-semibold hover:bg-blue-600">Simpan</button>
    </form>
</div>
@endsection