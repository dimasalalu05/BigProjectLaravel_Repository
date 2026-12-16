<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Jajanan Daerah</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen">

    <div class="max-w-3xl mx-auto px-4 py-10">

        <div class="mb-8">
            <a href="{{ route('checkout.index') }}"
               class="text-sm text-gray-500 hover:text-gray-800">
                ← Kembali
            </a>

            <h1 class="text-3xl font-bold text-gray-800 mt-3">
                Pembayaran
            </h1>

            <p class="text-gray-500 mt-1">
                Selesaikan pembayaran pesanan jajanan daerahmu.
            </p>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-5">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- Informasi Pesanan --}}
        <div class="bg-white rounded-xl shadow-sm p-6 mb-6">

            <h2 class="text-lg font-semibold text-gray-800 mb-4">
                Ringkasan Pesanan
            </h2>

            <div class="space-y-3 text-sm text-gray-600">

                <div class="flex justify-between">
                    <span>Nomor Pesanan</span>
                    <span class="font-medium text-gray-800">
                        {{ $order->order_number }}
                    </span>
                </div>

                <div class="flex justify-between">
                    <span>Nama Penerima</span>
                    <span class="font-medium text-gray-800">
                        {{ $order->recipient_name }}
                    </span>
                </div>

                <div class="flex justify-between">
                    <span>Total Pesanan</span>
                    <span class="font-bold text-green-700 text-lg">
                        Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                    </span>
                </div>

            </div>

            <hr class="my-5">

            <h3 class="font-semibold text-gray-800 mb-3">
                Barang yang Dipesan
            </h3>

            <div class="space-y-3">
                @foreach($order->items as $item)
                    <div class="flex justify-between text-sm">
                        <div>
                            <p class="font-medium text-gray-800">
                                {{ $item->item_name }}
                            </p>
                            <p class="text-gray-500">
                                {{ $item->quantity }} ×
                                Rp{{ number_format($item->unit_price, 0, ',', '.') }}
                            </p>
                        </div>

                        <p class="font-medium text-gray-700">
                            Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                        </p>
                    </div>
                @endforeach
            </div>

        </div>

        {{-- Status Pembayaran --}}
        @if($order->payment && $order->payment->payment_status === 'berhasil')

            <div class="bg-white rounded-xl shadow-sm p-6 text-center">

                <div class="text-5xl mb-4">✓</div>

                <h2 class="text-xl font-bold text-green-700">
                    Pembayaran Berhasil!
                </h2>

                <p class="text-gray-500 mt-2">
                    Pesanan kamu sudah berhasil dibayar.
                </p>

                <div class="bg-gray-50 rounded-lg p-4 mt-5 text-left text-sm space-y-2">

                    <div class="flex justify-between">
                        <span class="text-gray-500">Metode Pembayaran</span>
                        <span class="font-medium">
                            {{ strtoupper(str_replace('_', ' ', $order->payment->payment_method)) }}
                        </span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-gray-500">Kode Transaksi</span>
                        <span class="font-medium">
                            {{ $order->payment->transaction_code }}
                        </span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-gray-500">Status</span>
                        <span class="font-semibold text-green-700">
                            Berhasil
                        </span>
                    </div>

                </div>

                <a href="{{ route('orders.show', $order->id) }}"
                   class="block w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-lg mt-6">
                    Lihat Detail Pesanan
                </a>

            </div>

        @else

            {{-- Pilihan Metode Pembayaran --}}
            <div class="bg-white rounded-xl shadow-sm p-6">

                <h2 class="text-lg font-semibold text-gray-800 mb-2">
                    Pilih Metode Pembayaran
                </h2>

                <p class="text-sm text-gray-500 mb-5">
                    Pilih salah satu metode pembayaran berikut.
                </p>

                <form action="{{ route('payment.pay', $order->id) }}"
                      method="POST">

                    @csrf

                    <div class="space-y-3">

                        <label class="flex items-center border rounded-lg p-4 cursor-pointer hover:border-green-500">
                            <input type="radio"
                                   name="payment_method"
                                   value="qris"
                                   class="mr-3"
                                   {{ old('payment_method') == 'qris' ? 'checked' : '' }}
                                   required>

                            <div>
                                <p class="font-semibold text-gray-800">
                                    QRIS
                                </p>
                                <p class="text-sm text-gray-500">
                                    Simulasi pembayaran menggunakan QRIS.
                                </p>
                            </div>
                        </label>

                        <label class="flex items-center border rounded-lg p-4 cursor-pointer hover:border-green-500">
                            <input type="radio"
                                   name="payment_method"
                                   value="transfer_bank"
                                   class="mr-3"
                                   {{ old('payment_method') == 'transfer_bank' ? 'checked' : '' }}>

                            <div>
                                <p class="font-semibold text-gray-800">
                                    Transfer Bank
                                </p>
                                <p class="text-sm text-gray-500">
                                    Simulasi pembayaran melalui transfer bank.
                                </p>
                            </div>
                        </label>

                        <label class="flex items-center border rounded-lg p-4 cursor-pointer hover:border-green-500">
                            <input type="radio"
                                   name="payment_method"
                                   value="e_wallet"
                                   class="mr-3"
                                   {{ old('payment_method') == 'e_wallet' ? 'checked' : '' }}>

                            <div>
                                <p class="font-semibold text-gray-800">
                                    E-Wallet
                                </p>
                                <p class="text-sm text-gray-500">
                                    Simulasi pembayaran menggunakan dompet digital.
                                </p>
                            </div>
                        </label>

                    </div>

                    <div class="border-t mt-6 pt-5">

                        <div class="flex justify-between mb-5">
                            <span class="font-semibold text-gray-700">
                                Total Pembayaran
                            </span>

                            <span class="text-xl font-bold text-green-700">
                                Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                            </span>
                        </div>

                        <button type="submit"
                                class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-lg transition">
                            Bayar Sekarang
                        </button>

                    </div>

                </form>

            </div>

        @endif

        <p class="text-center text-xs text-gray-400 mt-6">
            Jajanan Daerah &copy; {{ date('Y') }}
        </p>

    </div>

</body>
</html>
