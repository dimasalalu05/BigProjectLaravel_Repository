@extends('layouts.app')

@section('title', 'Edit Mitra')

@section('content')

    <div class="max-w-2xl mx-auto bg-white border border-gray-200 rounded p-6">

        <h2 class="text-xl font-semibold mb-1">Edit Mitra</h2>
        <p class="text-sm text-gray-500 mb-6">
            Perbarui informasi mitra.
        </p>

        <form action="{{ route('mitras.update', $mitra->id) }}" method="POST" enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Pemilik Akun</label>

                <select name="user_id" class="w-full border border-gray-300 rounded px-3 py-2">
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}"
                            {{ old('user_id', $mitra->user_id) == $user->id ? 'selected' : '' }}>
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>

                @error('user_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Nama Toko</label>

                <input type="text" name="nama_toko" value="{{ old('nama_toko', $mitra->nama_toko) }}"
                    class="w-full border border-gray-300 rounded px-3 py-2">

                @error('nama_toko')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Alamat</label>

                <input type="text" name="alamat" value="{{ old('alamat', $mitra->alamat) }}"
                    class="w-full border border-gray-300 rounded px-3 py-2">

                @error('alamat')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Deskripsi</label>

                <textarea name="deskripsi" rows="4" class="w-full border border-gray-300 rounded px-3 py-2">{{ old('deskripsi', $mitra->deskripsi) }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Foto Saat Ini</label>

                @if ($mitra->foto)
                    <img src="{{ asset('storage/' . $mitra->foto) }}" class="w-24 h-24 object-cover rounded mb-2"
                        alt="Foto toko">
                @else
                    <p class="text-sm text-gray-500">Belum ada foto.</p>
                @endif
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium mb-2">Ganti Foto</label>

                <input type="file" name="foto" class="w-full border border-gray-300 rounded px-3 py-2">

                @error('foto')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-2">
                <button type="submit" class="bg-green-700 text-white px-4 py-2 rounded hover:bg-green-800">
                    Perbarui
                </button>

                <a href="{{ route('mitras.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded">
                    Kembali
                </a>
            </div>

        </form>

    </div>

@endsection
