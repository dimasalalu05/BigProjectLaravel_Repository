@extends('layouts.app')

@section('title', 'Daftar Mitra')

@section('content')

    <div class="bg-white rounded border border-gray-200 p-6">

        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-xl font-semibold">Daftar Mitra</h2>
                <p class="text-sm text-gray-500 mt-1">
                    Kelola data mitra marketplace.
                </p>
            </div>

            <a href="{{ route('mitras.create') }}"
                class="bg-green-700 hover:bg-green-800 text-white px-4 py-2 rounded text-sm">
                + Tambah Mitra
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="p-3">No</th>
                        <th class="p-3">Foto</th>
                        <th class="p-3">Nama Toko</th>
                        <th class="p-3">Pemilik</th>
                        <th class="p-3">Alamat</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($mitras as $mitra)
                        <tr class="border-b border-gray-200">
                            <td class="p-3">{{ $loop->iteration }}</td>

                            <td class="p-3">
                                @if ($mitra->foto)
                                    <img src="{{ asset('storage/' . $mitra->foto) }}" class="w-14 h-14 object-cover rounded"
                                        alt="Foto toko">
                                @else
                                    -
                                @endif
                            </td>

                            <td class="p-3 font-medium">
                                {{ $mitra->nama_toko }}
                            </td>

                            <td class="p-3">
                                {{ $mitra->user->name }}
                            </td>

                            <td class="p-3">
                                {{ $mitra->alamat }}
                            </td>

                            <td class="p-3 whitespace-nowrap">
                                <a href="{{ route('mitras.edit', $mitra->id) }}"
                                    class="bg-yellow-500 text-white px-3 py-1.5 rounded">
                                    Edit
                                </a>

                                <form action="{{ route('mitras.destroy', $mitra->id) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Yakin ingin menghapus mitra ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="bg-red-600 text-white px-3 py-1.5 rounded">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-gray-500">
                                Belum ada data mitra.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

@endsection
