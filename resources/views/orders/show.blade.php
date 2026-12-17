<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - Jajanan Daerah</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen">

    <div class="max-w-4xl mx-auto px-4 py-10">

        <a href="{{ route('orders.index') }}" class="text-green-700 hover:underline text-sm">
            ← Kembali ke Riwayat Pesanan
        </a>

        <h1 class="text-3xl font-bold text-gray-800 mt-5 mb-6">
            Detail Pesanan
        </h1>

        {{-- Informasi Pesanan --}}
        <div class="bg-white rounded-xl shadow-sm p-6 mb-5">

            <div class="flex justify-between flex-wrap gap-3 mb-5">

                <div>
                    <p class="text-sm text-gray-500">Nomor Pesanan</p>
                    <p class="font-bold text-gray-800">
                        {{ $order->order_number }}
                    </p>
                </div>

                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm h-fit">
                    {{ ucwords(str_replace('_', ' ', $order->status)) }}
                </span>

            </div>

            <hr class="mb-5">

            <h2 class="font-semibold text-gray-800 mb-3">
                Informasi Penerima
            </h2>

            <div class="space-y-2 text-sm text-gray-600">
                <p>
                    Nama: {{ $order->recipient_name }}
                </p>

                <p>
                    Nomor Telepon: {{ $order->phone_number }}
                </p>

                <p>
                    Alamat: {{ $order->shipping_address }}
                </p>

                @if ($order->notes)
                    <p>
                        Catatan: {{ $order->notes }}
                    </p>
                @endif
            </div>

        </div>

        {{-- Barang Pesanan --}}
        <div class="bg-white rounded-xl shadow-sm p-6 mb-5">

            <h2 class="font-semibold text-gray-800 mb-5">
                Barang yang Dipesan
            </h2>

            <div class="space-y-4">

                @foreach ($order->items as $item)
                    <div class="flex justify-between gap-4 border-b pb-4">

                        <div>
                            <p class="font-medium text-gray-800">
                                {{ $item->item_name }}
                            </p>

                            <p class="text-sm text-gray-500">
                                {{ $item->quantity }} ×
                                Rp{{ number_format($item->unit_price, 0, ',', '.') }}
                            </p>
                        </div>

                        <p class="font-semibold text-gray-700">
                            Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                        </p>

                    </div>
                @endforeach

            </div>

            <div class="space-y-3 mt-5 text-sm">

                <div class="flex justify-between">
                    <span class="text-gray-500">Subtotal</span>
                    <span>
                        Rp{{ number_format($order->subtotal, 0, ',', '.') }}
                    </span>
                </div>

                <div class="flex justify-between">
                    <span class="text-gray-500">Ongkos Kirim</span>
                    <span>
                        Rp{{ number_format($order->shipping_cost, 0, ',', '.') }}
                    </span>
                </div>

                <hr>

                <div class="flex justify-between font-bold text-lg">
                    <span>Total</span>
                    <span class="text-green-700">
                        Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                    </span>
                </div>

            </div>

        </div>

        {{-- Informasi Pembayaran --}}
        <div class="bg-white rounded-xl shadow-sm p-6">

            <h2 class="font-semibold text-gray-800 mb-4">
                Informasi Pembayaran
            </h2>

            @if ($order->payment)

                <div class="space-y-3 text-sm">

                    <div class="flex justify-between gap-3">
                        <span class="text-gray-500">Metode Pembayaran</span>
                        <span class="font-medium">
                            {{ strtoupper(str_replace('_', ' ', $order->payment->payment_method)) }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-3">
                        <span class="text-gray-500">Kode Transaksi</span>
                        <span class="font-medium">
                            {{ $order->payment->transaction_code }}
                        </span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-gray-500">Status Pembayaran</span>
                        <span
                            class="font-semibold
                        {{ $order->payment->payment_status === 'berhasil' ? 'text-green-600' : 'text-orange-600' }}">
                            {{ ucwords(str_replace('_', ' ', $order->payment->payment_status)) }}
                        </span>
                    </div>

                    @if ($order->payment->paid_at)
                        <div class="flex justify-between">
                            <span class="text-gray-500">Waktu Pembayaran</span>
                            <span>
                                {{ $order->payment->paid_at->format('d M Y, H:i') }}
                            </span>
                        </div>
                    @endif

                </div>
            @else
                <p class="text-gray-500 text-sm">
                    Pesanan ini belum memiliki data pembayaran.
                </p>

                <a href="{{ route('payment.index', $order->id) }}"
                    class="inline-block mt-4 bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg">
                    Lakukan Pembayaran
                </a>

            @endif

        </div>

    </div>

</body>

</html>
