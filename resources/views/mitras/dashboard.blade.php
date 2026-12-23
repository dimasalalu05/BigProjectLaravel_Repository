@extends('layouts.app')

@section('title', 'Dashboard Mitra')

@section('content')

    <div class="space-y-7">

        {{-- Header dashboard --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-sm font-medium text-green-700 mb-1">
                    HALO, MITRA!
                </p>

                <h2 class="text-2xl md:text-3xl font-bold text-gray-800">
                    Dashboard Mitra
                </h2>

                <p class="text-gray-500 mt-1">
                    Selamat datang di halaman pengelolaan toko Anda.
                </p>
            </div>

            {{-- Tombol kembali ke halaman utama --}}
            <a href="{{ route('home') }}"
                class="inline-flex items-center justify-center gap-2 bg-white border border-gray-300 text-gray-700 px-4 py-2.5 rounded-lg hover:bg-gray-50 transition">
                <span>&larr;</span>
                Lihat Beranda
            </a>
        </div>

        {{-- Statistik jumlah produk dan bundling --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

            {{-- Jumlah produk milik Mitra --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">
                            Jumlah Produk
                        </p>

                        <h3 class="text-3xl font-bold text-gray-800 mt-2">
                            {{ $jumlahProduk }}
                        </h3>

                        <p class="text-xs text-gray-400 mt-1">
                            Produk yang Anda jual
                        </p>
                    </div>

                    <div class="w-12 h-12 bg-green-50 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Angka ini berasal dari jumlah relasi bundles milik Mitra yang login. --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">
                            Jumlah Paket Bundling
                        </p>

                        <h3 class="text-3xl font-bold text-gray-800 mt-2">
                            {{ $jumlahBundle }}
                        </h3>

                        <p class="text-xs text-gray-400 mt-1">
                            Paket bundling yang Anda jual
                        </p>
                    </div>

                    <div class="w-12 h-12 bg-amber-50 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                </div>
            </div>

        </div>

        {{-- Informasi toko Mitra --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">

            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="font-bold text-gray-800 text-lg">
                    Informasi Toko
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Informasi mengenai toko yang Anda kelola.
                </p>
            </div>

            <div class="p-6 flex flex-col sm:flex-row gap-6">

                {{-- Menampilkan foto toko atau inisial nama toko --}}
                <div class="shrink-0">
                    @if ($mitra->foto)
                        <img src="{{ asset('storage/' . $mitra->foto) }}" alt="Foto {{ $mitra->nama_toko }}"
                            class="w-28 h-28 object-cover rounded-xl border border-gray-200">
                    @else
                        <div class="w-28 h-28 bg-green-50 rounded-xl flex items-center justify-center">
                            <span class="text-green-700 text-3xl font-bold">
                                {{ strtoupper(substr($mitra->nama_toko, 0, 1)) }}
                            </span>
                        </div>
                    @endif
                </div>

                {{-- Detail informasi toko --}}
                <div class="flex-1 space-y-3">

                    <div>
                        <p class="text-xs text-gray-400">Nama Toko</p>
                        <p class="font-semibold text-gray-800">
                            {{ $mitra->nama_toko }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-400">Alamat Toko</p>
                        <p class="text-gray-700">
                            {{ $mitra->alamat }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-400">Deskripsi</p>
                        <p class="text-gray-700 leading-relaxed">
                            {{ $mitra->deskripsi ?? 'Belum ada deskripsi toko.' }}
                        </p>
                    </div>

                </div>
            </div>
        </div>

        {{-- Menu pengelolaan toko --}}
        <div>
            <div class="mb-4">
                <h3 class="text-xl font-bold text-gray-800">
                    Pengelolaan Toko
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Kelola produk dan paket bundling yang Anda tawarkan.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

                {{-- Menu pengelolaan produk --}}
                <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm hover:shadow-md transition">
                    <div class="w-11 h-11 bg-green-50 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>

                    <h4 class="font-bold text-gray-800 text-lg">
                        Kelola Produk
                    </h4>

                    <p class="text-sm text-gray-500 mt-2 mb-5 leading-relaxed">
                        Tambahkan produk jajanan, ubah informasi produk,
                        atur harga, stok, dan gambar produk.
                    </p>

                    <a href="{{ route('produk-mitra.index') }}"
                        class="inline-flex items-center gap-2 bg-green-700 text-white px-4 py-2.5 rounded-lg text-sm hover:bg-green-800 transition">
                        Kelola Produk
                        <span>&rarr;</span>
                    </a>
                </div>

                {{-- Akses ke daftar untuk membuat, melihat, mengubah, dan menghapus paket. --}}
                <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm hover:shadow-md transition">
                    <div class="w-11 h-11 bg-amber-50 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>

                    <h4 class="font-bold text-gray-800 text-lg">
                        Kelola Paket Bundling
                    </h4>

                    <p class="text-sm text-gray-500 mt-2 mb-5 leading-relaxed">
                        Buat paket bundling dari beberapa produk,
                        tentukan harga paket, dan atur stok bundling.
                    </p>

                    <a href="{{ route('bundles.index') }}"
                        class="inline-flex items-center gap-2 bg-green-700 text-white px-4 py-2.5 rounded-lg text-sm hover:bg-green-800 transition">
                        Kelola Bundle
                        <span>&rarr;</span>
                    </a>
                </div>

                {{-- Menu pengelolaan kategori --}}
                <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm hover:shadow-md transition">
                    <div class="w-11 h-11 bg-blue-50 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </div>

                    <h4 class="font-bold text-gray-800 text-lg">
                        Kelola Kategori
                    </h4>

                    <p class="text-sm text-gray-500 mt-2 mb-5 leading-relaxed">
                        Tambahkan, edit, dan hapus kategori produk
                        yang digunakan oleh seluruh Mitra.
                    </p>

                    <a href="{{ route('categories.index') }}"
                        class="inline-flex items-center gap-2 bg-green-700 text-white px-4 py-2.5 rounded-lg text-sm hover:bg-green-800 transition">
                        Kelola Kategori
                        <span>&rarr;</span>
                    </a>
                </div>

            </div>
        </div>

    </div>

@endsection
