@extends('layouts.app')

{{-- Judul halaman --}}
@section('title', 'Daftar Akun')

@section('content')

    {{-- KARTU PENDAFTARAN --}}
    <div class="max-w-md mx-auto mt-10 bg-white p-6 rounded-lg shadow-sm border">

        {{-- Judul dan keterangan halaman --}}
        <h1 class="text-2xl font-bold text-gray-800 mb-2">
            Daftar Akun
        </h1>

        <p class="text-gray-500 mb-6">
            Buat akun untuk mulai bergabung sebagai mitra.
        </p>

        {{-- FORM PENDAFTARAN --}}
        {{-- Data akun dikirim ke route register.store --}}
        <form action="{{ route('register.store') }}" method="POST">
            @csrf

            {{-- Input nama lengkap pengguna --}}
            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">
                    Nama Lengkap
                </label>

                <input type="text" name="name" value="{{ old('name') }}"
                    class="w-full border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">

                {{-- Menampilkan kesalahan validasi nama --}}
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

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

            {{-- Input password akun --}}
            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">
                    Password
                </label>

                <input type="password" name="password"
                    class="w-full border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">

                {{-- Menampilkan kesalahan validasi password --}}
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Input untuk memastikan password yang dimasukkan sesuai --}}
            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">
                    Konfirmasi Password
                </label>

                <input type="password" name="password_confirmation"
                    class="w-full border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
            </div>

            {{-- Tombol untuk mengirim data pendaftaran --}}
            <button type="submit" class="w-full bg-green-600 text-white py-2 rounded-md hover:bg-green-700">
                Daftar
            </button>
        </form>

        {{-- Link menuju halaman login jika sudah memiliki akun --}}
        <p class="text-center text-sm text-gray-600 mt-5">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-green-600 font-medium">
                Login
            </a>
        </p>

    </div>

@endsection
