<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan Mitra - Jajanan Daerah</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

<div class="max-w-4xl mx-auto px-4 py-8">

    @php
        $statusLabels = [
            'menunggu_diproses' => 'Menunggu Diproses',
            'diproses' => 'Diproses',
            'dikirim' => 'Dikirim',
            'selesai' => 'Selesai',
        ];

        $statusColors = [
            'menunggu_diproses' => 'bg-yellow-100 text-yellow-700',
            'diproses' => 'bg-blue-100 text-blue-700',
            'dikirim' => 'bg-purple-100 text-purple-700',
            'selesai' => 'bg-green-100 text-green-700',
        ];

        $status = $order->order_status;
        $payment = $order->payment;
    @endphp

    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            Detail Pesanan
        </h1>

        <p class="text-gray-500 mt-1">
            Informasi lengkap pesanan konsumen.
        </p>
    </div>

    <!-- Notifikasi -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-200 text-green-700 p-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-200 text-red-700 p-3 rounded-lg mb-4">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 border border-red-200 text-red-700 p-3 rounded-lg mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Informasi Pesanan -->
    <div class="bg-white rounded-xl shadow-sm p-6 mb-5">

        <div class="flex flex-wrap justify-between items-start gap-3 mb-5">
            <h2 class="font-bold text-lg text-gray-800">
                Informasi Pesanan
            </h2>

            <span class="px-3 py-1 rounded-full text-xs font-semibold
                {{ $statusColors[$status] ?? 'bg-gray-100 text-gray-700' }}">
                {{ $statusLabels[$status] ?? ucfirst(str_replace('_', ' ', $status)) }}
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">

            <div>
                <p class="text-gray-500 mb-1">Nomor Pesanan</p>
                <p class="font-semibold text-gray-800">
                    {{ $order->order_number }}
                </p>
            </div>

            <div>
                <p class="text-gray-500 mb-1">Tanggal Pesanan</p>
                <p class="font-medium text-gray-800">
                    {{ $order->created_at->format('d-m-Y H:i') }}
                </p>
            </div>

            <div>
                <p class="text-gray-500 mb-1">Status Pembayaran</p>
                <p class="font-medium text-gray-800">
                    {{ $payment->payment_status ?? 'Belum dibayar' }}
                </p>
            </div>

            <div>
                <p class="text-gray-500 mb-1">Metode Pembayaran</p>
                <p class="font-medium text-gray-800">
                    @php
                        $paymentMethods = [
                            'qris' => 'QRIS',
                            'transfer_bank' => 'Transfer Bank',
                            'e_wallet' => 'E-Wallet',
                        ];
                    @endphp

                    {{ $paymentMethods[$payment->payment_method ?? ''] ?? '-' }}
                </p>
            </div>

        </div>
    </div>

    <!-- Informasi Konsumen -->
    <div class="bg-white rounded-xl shadow-sm p-6 mb-5">

        <h2 class="font-bold text-lg text-gray-800 mb-4">
            Informasi Konsumen
        </h2>

        <div class="space-y-4 text-sm">

            <div>
                <p class="text-gray-500 mb-1">Nama Penerima</p>
                <p class="font-medium text-gray-800">
                    {{ $order->recipient_name }}
                </p>
            </div>

            <div>
                <p class="text-gray-500 mb-1">Nomor Telepon</p>
                <p class="font-medium text-gray-800">
                    {{ $order->phone_number }}
                </p>
            </div>

            <div>
                <p class="text-gray-500 mb-1">Alamat Pengiriman</p>
                <p class="font-medium text-gray-800">
                    {{ $order->shipping_address }}
                </p>
            </div>

            <div>
                <p class="text-gray-500 mb-1">Catatan Konsumen</p>
                <p class="font-medium text-gray-800">
                    {{ $order->notes ?: '-' }}
                </p>
            </div>

        </div>
    </div>

    <!-- Barang yang Dipesan -->
    <div class="bg-white rounded-xl shadow-sm p-6 mb-5">

        <h2 class="font-bold text-lg text-gray-800 mb-4">
            Barang yang Dipesan
        </h2>

        @if($order->items->isEmpty())

            <p class="text-gray-500 text-sm">
                Tidak ada barang milik toko ini dalam pesanan.
            </p>

        @else

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="p-3">Nama Barang</th>
                            <th class="p-3">Jumlah</th>
                            <th class="p-3">Harga</th>
                            <th class="p-3">Subtotal</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @foreach($order->items as $item)

                            <tr>
                                <td class="p-3 font-medium text-gray-800">
                                    {{ $item->item_name }}
                                </td>

                                <td class="p-3">
                                    {{ $item->quantity }}
                                </td>

                                <td class="p-3 whitespace-nowrap">
                                    Rp{{ number_format((float) $item->unit_price, 0, ',', '.') }}
                                </td>

                                <td class="p-3 font-medium whitespace-nowrap">
                                    Rp{{ number_format((float) $item->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @endif

        <!-- Ringkasan Pembayaran -->
        <div class="border-t mt-5 pt-4 space-y-3 text-sm">

            <div class="flex justify-between">
                <span class="text-gray-500">Subtotal pesanan</span>
                <span>
                    Rp{{ number_format((float) $order->subtotal, 0, ',', '.') }}
                </span>
            </div>

            <div class="flex justify-between">
                <span class="text-gray-500">Ongkos kirim</span>
                <span>
                    Rp{{ number_format((float) $order->shipping_cost, 0, ',', '.') }}
                </span>
            </div>

            <div class="flex justify-between border-t pt-3 text-base font-bold text-gray-800">
                <span>Total Pembayaran</span>
                <span>
                    Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}
                </span>
            </div>

        </div>

    </div>

    <!-- Perbarui Status -->
    <div class="bg-white rounded-xl shadow-sm p-6 mb-5">

        <h2 class="font-bold text-lg text-gray-800 mb-2">
            Perbarui Status Pesanan
        </h2>

        <p class="text-sm text-gray-500 mb-5">
            Perbarui perkembangan pesanan sesuai proses pengiriman.
        </p>

        @if($status === 'selesai')

            <div class="bg-green-50 border border-green-200 text-green-700 rounded-lg p-4 text-sm">
                Pesanan ini sudah selesai.
            </div>

        @else

            <form
                action="{{ route('mitra.orders.updateStatus', $order->id) }}"
                method="POST"
            >

                @csrf
                @method('PATCH')

                <label
                    for="order_status"
                    class="block text-sm font-medium text-gray-700 mb-2"
                >
                    Pilih Status Pesanan
                </label>

                <select
                    name="order_status"
                    id="order_status"
                    class="w-full border border-gray-300 rounded-lg p-3 mb-4 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    required
                >

                    <option value="menunggu_diproses"
                        @selected(old('order_status', $status) === 'menunggu_diproses')>
                        Menunggu Diproses
                    </option>

                    <option value="diproses"
                        @selected(old('order_status', $status) === 'diproses')>
                        Diproses
                    </option>

                    <option value="dikirim"
                        @selected(old('order_status', $status) === 'dikirim')>
                        Dikirim
                    </option>

                    <option value="selesai"
                        @selected(old('order_status', $status) === 'selesai')>
                        Selesai
                    </option>

                </select>

                <button
                    type="submit"
                    class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-lg transition"
                >
                    Simpan Perubahan Status
                </button>

            </form>

        @endif

    </div>

    <!-- Kembali -->
    <a
        href="{{ route('mitra.orders.index') }}"
        class="inline-block text-gray-600 hover:text-blue-600 hover:underline"
    >
        ← Kembali ke Daftar Pesanan
    </a>

</div>

</body>
</html>
