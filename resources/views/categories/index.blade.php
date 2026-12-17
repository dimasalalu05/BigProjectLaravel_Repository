@extends('layouts.app')

@section('title', 'Kategori Produk')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-8">

        {{-- Judul halaman --}}
        <div class="flex flex-col sm:flex-row sm:items-center
                    sm:justify-between gap-4 mb-8">

            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    Kategori Produk
                </h1>

                <p class="text-sm text-gray-500 mt-1">
                    Kelola jenis kategori jajanan daerah.
                </p>
            </div>

            <a href="{{ route('categories.create') }}"
                class="inline-block bg-green-600 hover:bg-green-700
                      text-white px-5 py-2.5 rounded-lg text-sm
                      font-medium transition">
                + Tambah Kategori
            </a>

        </div>

        {{-- Pesan berhasil --}}
        @if (session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-3
                        rounded-lg mb-5">
                {{ session('success') }}
            </div>
        @endif

        {{-- Pesan error --}}
        @if (session('error'))
            <div class="bg-red-100 text-red-700 px-4 py-3
                        rounded-lg mb-5">
                {{ session('error') }}
            </div>
        @endif

        {{-- Daftar kategori --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200
                    overflow-hidden">

            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="font-semibold text-gray-800">
                    Daftar Kategori
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Total {{ $categories->count() }} kategori tersedia.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">

                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-6 py-4">No.</th>
                            <th class="px-6 py-4">Nama Kategori</th>
                            <th class="px-6 py-4">Deskripsi</th>
                            <th class="px-6 py-4 text-center">
                                Jumlah Produk
                            </th>
                            <th class="px-6 py-4 text-center">
                                Aksi
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse ($categories as $category)
                            <tr class="hover:bg-gray-50">

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-6 py-4 font-medium text-gray-800">
                                    {{ $category->nama_kategori }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $category->deskripsi ?? '-' }}
                                </td>

                                <td class="px-6 py-4 text-center">
                                    <span
                                        class="bg-green-100 text-green-700
                                                 px-3 py-1 rounded-full text-xs">
                                        {{ $category->products_count }} produk
                                    </span>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex justify-center gap-3">

                                        <a href="{{ route('categories.edit', $category) }}"
                                            class="text-blue-600 hover:text-blue-800
                                                  font-medium">
                                            Edit
                                        </a>

                                        <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="text-red-600 hover:text-red-800
                                                           font-medium">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-500">

                                    Belum ada kategori produk.

                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>

    </div>
@endsection
