@extends('layouts.admin')
@section('title', 'Edit OPD')
@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">Edit OPD</h1>
<div class="bg-white rounded-xl shadow-md p-6">
    <form method="POST" action="{{ route('admin.opd.update', $opd->id) }}">@csrf @method('PUT')
        @include('admin.opd._form', ['opd' => $opd])
        <button type="submit"
            class="mt-4 px-6 py-2.5 bg-blue-700 text-white rounded-lg font-semibold hover:bg-blue-600">Perbarui</button>
    </form>
</div>
@endsection