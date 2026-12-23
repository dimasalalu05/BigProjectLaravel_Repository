@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
    <div class="max-w-6xl mx-auto px-4 py-8">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Keranjang Belanja</h1>
            <p class="text-gray-500 text-sm mt-1">
                Periksa produk dan paket bundling sebelum checkout.
            </p>
        </div>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-5">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-5">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if ($items->isEmpty())
            <div class="bg-white rounded-xl shadow-sm p-10 text-center">
                <h2 class="text-lg font-semibold text-gray-700">
                    Keranjang masih kosong
                </h2>

                <p class="text-gray-500 mt-2">
                    Silakan pilih produk atau paket bundling terlebih dahulu.
                </p>

                <a href="{{ route('home') }}"
                    class="inline-block mt-5 bg-green-700 text-white px-5 py-2 rounded-lg hover:bg-green-800">
                    Mulai Belanja
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <div class="lg:col-span-2 space-y-4">

                    {{-- Item dapat berupa produk atau paket; nama/tipe sudah disiapkan controller. --}}
                    @foreach ($items as $item)
                        <div class="bg-white rounded-xl shadow-sm p-5">

                            <div class="flex justify-between gap-4">

                                <div>
                                    <h3 class="font-semibold text-gray-800">
                                        {{ $item->display_name }}
                                    </h3>

                                    <p class="text-sm text-gray-500 mt-1">
                                        {{ $item->item_type === 'product' ? 'Produk' : 'Paket Bundling' }}
                                    </p>

                                    {{-- Harga satuan tersimpan ketika item dimasukkan ke keranjang. --}}
                                    <p class="text-green-700 font-semibold mt-2">
                                        Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                                    </p>
                                </div>

                                <form action="{{ route('cart.destroy', $item->id) }}" method="POST"
                                    onsubmit="return confirm('Hapus barang dari keranjang?')">

                                    @csrf
                                    @method('DELETE')

                                    <button class="text-red-600 text-sm hover:underline">
                                        Hapus
                                    </button>
                                </form>

                            </div>

                            <div class="flex justify-between items-center mt-5">

                                <form action="{{ route('cart.update', $item->id) }}" method="POST"
                                    class="flex items-center gap-2">

                                    @csrf
                                    @method('PUT')

                                    <label class="text-sm text-gray-600">
                                        Jumlah:
                                    </label>

                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1"
                                        class="w-20 border-gray-300 rounded-lg text-sm border">

                                    <button class="text-sm bg-gray-100 px-3 py-2 rounded-lg hover:bg-gray-200">
                                        Ubah
                                    </button>
                                </form>

                                <p class="font-semibold text-gray-800">
                                    Rp {{ number_format($item->display_subtotal, 0, ',', '.') }}
                                </p>

                            </div>

                        </div>
                    @endforeach

                </div>

                <div>
                    <div class="bg-white rounded-xl shadow-sm p-5 sticky top-5">

                        <h2 class="font-semibold text-lg text-gray-800">
                            Ringkasan Belanja
                        </h2>

                        <div class="flex justify-between mt-5 text-gray-600">
                            <span>Total Belanja</span>
                            <span>
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="border-t mt-4 pt-4 flex justify-between font-bold text-gray-800">
                            <span>Total</span>
                            <span class="text-green-700">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </span>
                        </div>

                        <a href="{{ route('checkout.index') }}"
                            class="block text-center bg-green-700 text-white rounded-lg py-3 mt-5 hover:bg-green-800">
                            Lanjut Checkout
                        </a>

                        {{-- 
                        <button type="button" disabled
                            class="w-full bg-gray-400 text-white py-2 rounded-md cursor-not-allowed">
                            Checkout Segera Tersedia
                        </button> --}}

                    </div>
                </div>

            </div>

        @endif

    </div>
@endsection
