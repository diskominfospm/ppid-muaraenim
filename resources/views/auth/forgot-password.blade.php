@extends('layouts.public')
@section('title', 'Lupa Password — PPID Muara Enim')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full bg-white rounded-xl shadow-md p-8">
        <h1 class="text-2xl font-bold text-center text-gray-800 mb-4">Lupa Password</h1>
        <p class="text-sm text-gray-600 text-center mb-6">Masukkan email Anda untuk menerima link reset password.</p>

        @if(session('status'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('status') }}
        </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <button type="submit"
                class="w-full bg-blue-700 text-white py-2.5 px-4 rounded-lg font-semibold hover:bg-blue-600 transition">
                Kirim Link Reset
            </button>
        </form>

        <p class="mt-4 text-center text-sm">
            <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Kembali ke login</a>
        </p>
    </div>
</div>
@endsection