@extends('layouts.app')

@section('title', 'Daftar Mitra')

@section('content')

    {{-- Form pendaftaran toko untuk menjadi Mitra --}}
    <div class="max-w-xl mx-auto bg-white border rounded-lg p-6 shadow-sm">

        {{-- Judul halaman --}}
        <h2 class="text-2xl font-bold text-gray-800 mb-2">
            Daftar Menjadi Mitra
        </h2>

        <p class="text-gray-500 mb-6">
            Lengkapi informasi toko untuk mulai berjualan.
        </p>

        <form action="{{ route('mitra.register.store') }}" method="POST" enctype="multipart/form-data">

            @csrf

            {{-- Nama toko --}}
            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">
                    Nama Toko
                </label>

                <input type="text" name="nama_toko" value="{{ old('nama_toko') }}"
                    class="w-full border rounded-md px-3 py-2">

                @error('nama_toko')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Alamat toko --}}
            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">
                    Alamat Toko
                </label>

                <textarea name="alamat" rows="3" class="w-full border rounded-md px-3 py-2">{{ old('alamat') }}</textarea>

                @error('alamat')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Deskripsi toko --}}
            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">
                    Deskripsi Toko
                </label>

                <textarea name="deskripsi" rows="4" class="w-full border rounded-md px-3 py-2">{{ old('deskripsi') }}</textarea>

                @error('deskripsi')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Upload foto toko --}}
            <div class="mb-6">
                <label class="block text-sm font-medium mb-2">
                    Foto Toko
                </label>

                <input type="file" name="foto" accept=".jpg,.jpeg,.png" class="w-full border rounded-md px-3 py-2">

                @error('foto')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol untuk mengirim pendaftaran --}}
            <button type="submit" class="bg-green-600 text-white px-5 py-2 rounded-md hover:bg-green-700">
                Daftarkan Toko
            </button>

        </form>

    </div>

@endsection
