@extends('layouts.app')

{{-- Judul halaman --}}
@section('title', 'Produk Saya')

@section('content')

    {{-- HEADER HALAMAN --}}
    {{-- Menampilkan judul halaman dan tombol navigasi --}}
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold">Produk Saya</h2>
            <p class="text-gray-600">Daftar produk toko Anda.</p>
        </div>

        {{-- Tombol kembali ke dashboard dan menuju form tambah produk --}}
        <div class="flex items-center gap-2">
            <a href="{{ route('mitra.dashboard') }}"
                class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-50 transition">
                &larr; Lihat Dashboard
            </a>

            <a href="{{ route('produk-mitra.create') }}"
                class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                Tambah Produk
            </a>
        </div>
    </div>


    {{-- TABEL DAFTAR PRODUK --}}
    {{-- Menampilkan seluruh produk yang dimiliki oleh Mitra --}}
    <div class="bg-white border rounded-lg overflow-x-auto">
        <table class="w-full text-left">

            {{-- Judul setiap kolom tabel --}}
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3">Nama Produk</th>
                    <th class="p-3">Kategori</th>
                    <th class="p-3">Harga</th>
                    <th class="p-3">Stok</th>
                    <th class="p-3">Kematangan</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>

            <tbody>

                {{-- Menampilkan data produk satu per satu --}}
                @forelse ($products as $product)
                    <tr class="border-t">

                        {{-- Nama produk --}}
                        <td class="p-3">{{ $product->nama_produk }}</td>

                        {{-- Kategori produk --}}
                        <td class="p-3">
                            {{ $product->category->nama_kategori ?? '-' }}
                        </td>

                        {{-- Harga produk dalam format Rupiah --}}
                        <td class="p-3">
                            Rp{{ number_format($product->harga, 0, ',', '.') }}
                        </td>

                        {{-- Jumlah stok produk --}}
                        <td class="p-3">{{ $product->stok }}</td>

                        {{-- Tingkat kematangan produk --}}
                        <td class="p-3">
                            {{ str_replace('_', ' ', ucfirst($product->tingkat_kematangan)) }}
                        </td>

                        {{-- Tombol untuk mengubah atau menghapus produk --}}
                        <td class="p-3">
                            <div class="flex gap-2">

                                {{-- Menu edit produk --}}
                                <a href="{{ route('produk-mitra.edit', $product->id) }}"
                                    class="text-blue-600 hover:underline">
                                    Edit
                                </a>

                                {{-- Form untuk menghapus produk --}}
                                <form action="{{ route('produk-mitra.destroy', $product->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="text-red-600 hover:underline">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty

                    {{-- Pesan jika Mitra belum memiliki produk --}}
                    <tr>
                        <td colspan="6" class="p-4 text-center text-gray-500">
                            Belum ada produk.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>


    {{-- PAGINATION --}}
    {{-- Menampilkan navigasi halaman jika jumlah produk melebihi batas pagination --}}
    <div class="mt-4">
        {{ $products->links() }}
    </div>

@endsection
