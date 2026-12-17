@extends('layouts.app')

{{-- Judul halaman --}}
@section('title', 'Login')

@section('content')

    {{-- KARTU LOGIN --}}
    <div class="max-w-md mx-auto mt-10 bg-white p-6 rounded-lg shadow-sm border">

        {{-- Judul dan keterangan halaman --}}
        <h1 class="text-2xl font-bold text-gray-800 mb-2">
            Login
        </h1>

        <p class="text-gray-500 mb-6">
            Masuk ke akun Anda untuk melanjutkan.
        </p>

        {{-- Menampilkan pesan kesalahan jika login gagal --}}
        @if ($errors->any())
            <div class="bg-red-50 text-red-600 p-3 rounded-md mb-4 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- FORM LOGIN --}}
        {{-- Data email dan password dikirim ke route login.store --}}
        <form action="{{ route('login.store') }}" method="POST">
            @csrf

            {{-- Input email pengguna --}}
            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">
                    Email
                </label>

                <input type="email" name="email" value="{{ old('email') }}"
                    class="w-full border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">

                {{-- Menampilkan kesalahan validasi email --}}
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Input password pengguna --}}
            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">
                    Password
                </label>

                <input type="password" name="password"
                    class="w-full border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
            </div>

            {{-- Tombol untuk mengirim data login --}}
            <button type="submit" class="w-full bg-green-600 text-white py-2 rounded-md hover:bg-green-700">
                Masuk
            </button>
        </form>

        {{-- Link menuju halaman pendaftaran jika belum memiliki akun --}}
        <p class="text-center text-sm text-gray-600 mt-5">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-green-600 font-medium">
                Daftar
            </a>
        </p>

    </div>

@endsection
