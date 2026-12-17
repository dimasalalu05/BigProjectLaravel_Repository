<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - Jajanan Daerah</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen">

    <div class="max-w-5xl mx-auto px-4 py-10">

        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">
                Riwayat Pesanan
            </h1>
            <p class="text-gray-500 mt-2">
                Lihat semua pesanan yang pernah kamu buat.
            </p>
        </div>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-5">
                {{ session('success') }}
            </div>
        @endif

        @forelse($orders as $order)
            <div class="bg-white rounded-xl shadow-sm p-6 mb-5">

                <div class="flex flex-wrap justify-between gap-3 border-b pb-4 mb-4">

                    <div>
                        <p class="text-sm text-gray-500">Nomor Pesanan</p>
                        <p class="font-semibold text-gray-800">
                            {{ $order->order_number }}
                        </p>

                        <p class="text-sm text-gray-500 mt-2">
                            {{ $order->created_at->format('d M Y, H:i') }}
                        </p>
                    </div>

                    <div class="text-right">
                        <span class="inline-block px-3 py-1 rounded-full text-sm bg-yellow-100 text-yellow-700">
                            {{ ucwords(str_replace('_', ' ', $order->status)) }}
                        </span>

                        @if ($order->payment)
                            <p
                                class="text-sm mt-2
                            {{ $order->payment->payment_status === 'berhasil' ? 'text-green-600' : 'text-orange-600' }}">
                                Pembayaran:
                                {{ ucwords(str_replace('_', ' ', $order->payment->payment_status)) }}
                            </p>
                        @else
                            <p class="text-sm text-orange-600 mt-2">
                                Belum ada pembayaran
                            </p>
                        @endif
                    </div>

                </div>

                <div class="flex flex-wrap justify-between items-center gap-4">

                    <div>
                        <p class="text-sm text-gray-500">Total Pesanan</p>
                        <p class="text-xl font-bold text-green-700">
                            Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                        </p>
                    </div>

                    <a href="{{ route('orders.show', $order->id) }}"
                        class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg">
                        Lihat Detail
                    </a>

                </div>

            </div>

        @empty

            <div class="bg-white rounded-xl p-10 text-center shadow-sm">
                <div class="text-5xl mb-4">📦</div>

                <h2 class="text-xl font-semibold text-gray-800">
                    Belum Ada Pesanan
                </h2>

                <p class="text-gray-500 mt-2">
                    Pesanan yang kamu buat akan muncul di sini.
                </p>
            </div>
        @endforelse

        <div class="mt-6">
            {{ $orders->links() }}
        </div>

        <a href="{{ route('cart.index') }}" class="inline-block mt-5 text-green-700 hover:underline">
            ← Kembali ke Keranjang
        </a>

    </div>

</body>

</html>
