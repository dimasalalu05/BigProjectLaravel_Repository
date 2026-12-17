@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')

    {{-- Judul halaman --}}
    <div class="mb-6">
        <h2 class="text-2xl font-bold">Edit Produk</h2>
        <p class="text-gray-600">Perbarui informasi produk Anda.</p>
    </div>

    {{-- Form untuk mengubah data produk --}}
    <div class="bg-white border rounded-lg p-6 max-w-2xl">

        <form action="{{ route('produk-mitra.update', $product->id) }}" method="POST" enctype="multipart/form-data">

            @csrf
            @method('PUT')

            {{-- Nama produk --}}
            <div class="mb-4">
                <label class="block font-medium mb-2">Nama Produk</label>
                <input type="text" name="nama_produk" value="{{ old('nama_produk', $product->nama_produk) }}"
                    class="w-full border rounded px-3 py-2" required>

                @error('nama_produk')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>

            {{-- Pilihan kategori produk --}}
            <div class="mb-4">
                <label class="block font-medium mb-2">Kategori Produk</label>

                <select name="category_id" class="w-full border rounded px-3 py-2" required>
                    <option value="">Pilih kategori produk</option>

                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->nama_kategori }}
                        </option>
                    @endforeach
                </select>

                @error('category_id')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>

            {{-- Pilihan tingkat kematangan --}}
            <div class="mb-4">
                <label class="block font-medium mb-2">Tingkat Kematangan</label>

                <select name="tingkat_kematangan" class="w-full border rounded px-3 py-2" required>
                    <option value="mentah"
                        {{ old('tingkat_kematangan', $product->tingkat_kematangan) == 'mentah' ? 'selected' : '' }}>
                        Mentah
                    </option>

                    <option value="setengah_matang"
                        {{ old('tingkat_kematangan', $product->tingkat_kematangan) == 'setengah_matang' ? 'selected' : '' }}>
                        Setengah Matang
                    </option>

                    <option value="matang"
                        {{ old('tingkat_kematangan', $product->tingkat_kematangan) == 'matang' ? 'selected' : '' }}>
                        Matang
                    </option>
                </select>

                @error('tingkat_kematangan')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>

            {{-- Masa simpan produk --}}
            <div class="mb-4">
                <label class="block font-medium mb-2">Masa Simpan</label>
                <input type="text" name="masa_simpan" value="{{ old('masa_simpan', $product->masa_simpan) }}"
                    class="w-full border rounded px-3 py-2">

                @error('masa_simpan')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>

            {{-- Harga produk --}}
            <div class="mb-4">
                <label class="block font-medium mb-2">Harga (Rp)</label>
                <input type="number" name="harga" value="{{ old('harga', $product->harga) }}" min="0"
                    class="w-full border rounded px-3 py-2" required>

                @error('harga')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>

            {{-- Jumlah stok produk --}}
            <div class="mb-4">
                <label class="block font-medium mb-2">Stok</label>
                <input type="number" name="stok" value="{{ old('stok', $product->stok) }}" min="0"
                    class="w-full border rounded px-3 py-2" required>

                @error('stok')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>

            {{-- Gambar produk yang sedang digunakan --}}
            <div class="mb-6">
                <label class="block font-medium mb-2">Gambar Produk</label>

                @if ($product->gambar)
                    <img src="{{ asset('storage/' . $product->gambar) }}" class="w-32 h-32 object-cover rounded mb-3"
                        alt="Gambar produk">
                @endif

                {{-- Upload gambar baru jika ingin mengganti gambar lama --}}
                <input type="file" name="gambar" accept=".jpg,.jpeg,.png" class="w-full border rounded px-3 py-2">

                <p class="text-sm text-gray-500 mt-1">
                    Kosongkan jika tidak ingin mengganti gambar.
                </p>

                @error('gambar')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol simpan perubahan dan kembali --}}
            <div class="flex gap-3">
                <button type="submit" class="bg-green-600 text-white px-5 py-2 rounded hover:bg-green-700">
                    Simpan Perubahan
                </button>

                <a href="{{ route('produk-mitra.index') }}" class="bg-gray-200 px-5 py-2 rounded hover:bg-gray-300">
                    Kembali
                </a>
            </div>

        </form>
    </div>

@endsection
