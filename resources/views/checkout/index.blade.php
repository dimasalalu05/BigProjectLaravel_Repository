@extends('layouts.app')

@section('title', 'Checkout')

@section('content')

    <div class="max-w-6xl mx-auto px-4 py-8">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                Checkout Pesanan
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Lengkapi informasi penerima dan periksa pesananmu.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- FORM DATA PENERIMA --}}
            <div class="lg:col-span-2">

                <div class="bg-white rounded-xl shadow-sm p-6">

                    <h2 class="text-lg font-semibold text-gray-800 mb-5">
                        Informasi Pengiriman
                    </h2>

                    <form action="{{ route('checkout.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Penerima
                            </label>

                            <input type="text" name="recipient_name"
                                value="{{ old('recipient_name', Auth::user()->name) }}" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-green-600 focus:border-green-600">

                            @error('recipient_name')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Nomor HP
                            </label>

                            <input type="text" name="phone_number" value="{{ old('phone_number') }}" required
                                placeholder="Contoh: 081234567890"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2.5">

                            @error('phone_number')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Alamat Pengiriman
                            </label>

                            <textarea name="shipping_address" rows="4" required placeholder="Masukkan alamat lengkap..."
                                class="w-full border border-gray-300 rounded-lg px-4 py-2.5">{{ old('shipping_address') }}</textarea>

                            @error('shipping_address')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-5">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Catatan Pesanan (Opsional)
                            </label>

                            <textarea name="notes" rows="3" placeholder="Catatan tambahan untuk pesanan..."
                                class="w-full border border-gray-300 rounded-lg px-4 py-2.5">{{ old('notes') }}</textarea>
                        </div>

                        <button type="submit"
                            class="w-full bg-green-700 text-white py-3 rounded-lg hover:bg-green-800 font-medium">
                            Buat Pesanan
                        </button>

                    </form>

                </div>
            </div>


            {{-- RINGKASAN PESANAN --}}
            <div>

                <div class="bg-white rounded-xl shadow-sm p-5 sticky top-5">

                    <h2 class="font-semibold text-lg text-gray-800 mb-4">
                        Ringkasan Pesanan
                    </h2>

                    <div class="space-y-4">

                        @foreach ($items as $item)
                            <div class="border-b border-gray-100 pb-3">

                                <p class="font-medium text-gray-800">
                                    {{ $item->display_name }}
                                </p>

                                <p class="text-sm text-gray-500 mt-1">
                                    {{ $item->quantity }} x
                                    Rp {{ number_format($item->current_price, 0, ',', '.') }}
                                </p>

                                <p class="text-sm font-semibold text-green-700 mt-1">
                                    Rp {{ number_format($item->quantity * $item->current_price, 0, ',', '.') }}
                                </p>

                            </div>
                        @endforeach

                    </div>

                    <div class="border-t mt-4 pt-4 flex justify-between">
                        <span class="text-gray-600">Subtotal</span>

                        <span class="font-semibold">
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex justify-between mt-3">
                        <span class="text-gray-600">Ongkos Kirim</span>
                        <span class="text-gray-500">Dihitung kemudian</span>
                    </div>

                    <div class="border-t mt-4 pt-4 flex justify-between font-bold">
                        <span>Total Sementara</span>

                        <span class="text-green-700">
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </span>
                    </div>

                    <a href="{{ route('cart.index') }}"
                        class="block text-center text-sm text-gray-500 hover:text-green-700 mt-5">
                        Kembali ke Keranjang
                    </a>

                </div>

            </div>

        </div>

    </div>

@endsection
