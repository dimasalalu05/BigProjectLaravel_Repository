@extends('layouts.app')

@section('title', 'Produk Saya')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold">Produk Saya</h2>
            <p class="text-gray-600">Daftar produk toko Anda.</p>
        </div>


        <div class="flex items-center gap-2">
            <a href="{{ route('mitra.dashboard') }}"
                class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-50 transition">
                <span>&larr;</span>
                Lihat Dashboard
            </a>

            <a href="{{ route('produk-mitra.create') }}"
                class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                Tambah Produk
            </a>
        </div>
    </div>


    <div class="bg-white border rounded-lg overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3">Nama Produk</th>
                    <th class="p-3">Harga</th>
                    <th class="p-3">Stok</th>
                    <th class="p-3">Kematangan</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($products as $product)
                    <tr class="border-t">
                        <td class="p-3">{{ $product->nama_produk }}</td>
                        <td class="p-3">
                            Rp{{ number_format($product->harga, 0, ',', '.') }}
                        </td>
                        <td class="p-3">{{ $product->stok }}</td>
                        <td class="p-3">{{ $product->tingkat_kematangan }}</td>
                        <td class="p-3">
                            <div class="flex gap-2">
                                <a href="{{ route('produk-mitra.edit', $product->id) }}"
                                    class="text-blue-600 hover:underline">
                                    Edit
                                </a>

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
                    <tr>
                        <td colspan="4" class="p-4 text-center text-gray-500">
                            Belum ada produk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
@endsection
