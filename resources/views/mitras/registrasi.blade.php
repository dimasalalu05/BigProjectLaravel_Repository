@extends('layouts.app')

@section('title', 'Dashboard Mitra')

@section('content')

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            Dashboard Mitra
        </h1>

        <p class="text-gray-500 mt-1">
            Selamat datang di halaman pengelolaan toko Anda.
        </p>
    </div>

    {{-- Informasi Toko --}}
    <div class="bg-white border rounded-lg p-6 mb-6">

        <h2 class="text-lg font-semibold mb-4">
            Informasi Toko
        </h2>

        <div class="flex flex-col md:flex-row gap-5">

            @if ($mitra->foto)
                <img src="{{ asset('storage/' . $mitra->foto) }}" alt="Foto Toko" class="w-32 h-32 object-cover rounded-md">
            @endif

            <div>
                <h3 class="text-xl font-bold text-gray-800">
                    {{ $mitra->nama_toko }}
                </h3>

                <p class="text-gray-600 mt-2">
                    {{ $mitra->alamat }}
                </p>

                <p class="text-gray-500 mt-2">
                    {{ $mitra->deskripsi ?? 'Belum ada deskripsi toko.' }}
                </p>
            </div>

        </div>

    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">

        <div class="bg-white border rounded-lg p-6">
            <p class="text-gray-500 text-sm">
                Jumlah Produk
            </p>

            <h2 class="text-3xl font-bold text-green-700 mt-2">
                {{ $jumlahProduk }}
            </h2>
        </div>

        <div class="bg-white border rounded-lg p-6">
            <p class="text-gray-500 text-sm">
                Jumlah Paket Bundling
            </p>

            <h2 class="text-3xl font-bold text-green-700 mt-2">
                {{ $jumlahBundle }}
            </h2>
        </div>

    </div>

    {{-- Menu Pengelolaan --}}
    <div class="bg-white border rounded-lg p-6">

        <h2 class="text-lg font-semibold mb-4">
            Pengelolaan Toko
        </h2>

        <p class="text-gray-600 mb-4">
            Kelola produk dan paket bundling yang dijual di toko Anda.
        </p>

        <div class="flex flex-wrap gap-3">

            <span class="bg-gray-100 text-gray-700 px-4 py-2 rounded-md">
                Pengelolaan Produk
            </span>

            <span class="bg-gray-100 text-gray-700 px-4 py-2 rounded-md">
                Pengelolaan Bundling
            </span>

        </div>

    </div>

@endsection
