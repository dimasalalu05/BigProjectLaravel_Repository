@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
    <div class="max-w-3xl mx-auto px-4 py-8">

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

            <h1 class="text-2xl font-bold text-gray-800 mb-2">
                Tambah Kategori
            </h1>

            <p class="text-sm text-gray-500 mb-6">
                Tambahkan jenis kategori jajanan daerah.
            </p>

            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
                    <ul class="list-disc ml-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('categories.store') }}" method="POST">
                @csrf

                <div class="mb-5">
                    <label class="block font-medium text-gray-700 mb-2">
                        Nama Kategori
                    </label>

                    <input type="text" name="nama_kategori" value="{{ old('nama_kategori') }}"
                        placeholder="Contoh: Keripik"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-green-500 focus:outline-none"
                        required>
                </div>

                <div class="mb-6">
                    <label class="block font-medium text-gray-700 mb-2">
                        Deskripsi
                    </label>

                    <textarea name="deskripsi" rows="4" placeholder="Masukkan deskripsi kategori"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-green-500 focus:outline-none">{{ old('deskripsi') }}</textarea>
                </div>

                <div class="flex gap-3">
                    <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-lg font-medium transition">
                        Simpan Kategori
                    </button>

                    <a href="{{ route('categories.index') }}"
                        class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-5 py-2.5 rounded-lg transition">
                        Kembali
                    </a>
                </div>

            </form>
        </div>
    </div>
@endsection
