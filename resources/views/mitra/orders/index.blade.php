<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Mitra - Jajanan Daerah</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <div class="max-w-6xl mx-auto px-4 py-8">

        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                Pesanan Toko Saya
            </h1>

            <p class="text-gray-500 mt-1">
                Kelola pesanan yang berisi produk dari toko kamu.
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

        <!-- Ringkasan -->
        <div class="bg-white rounded-xl shadow-sm p-5 mb-6">
            <p class="text-sm text-gray-500">Total pesanan pada halaman ini</p>

            <h2 class="text-2xl font-bold text-gray-800 mt-1">
                {{ $orders->total() }} Pesanan
            </h2>
        </div>

        <!-- Daftar Pesanan -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">

            @if($orders->isEmpty())

                <div class="text-center py-14 px-4">
                    <div class="text-5xl mb-4">📦</div>

                    <h2 class="text-lg font-semibold text-gray-700">
                        Belum Ada Pesanan
                    </h2>

                    <p class="text-gray-500 mt-2">
                        Pesanan dari konsumen akan muncul di sini.
                    </p>
                </div>

            @else

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">

                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="p-4">No.</th>
                                <th class="p-4">Nomor Pesanan</th>
                                <th class="p-4">Konsumen</th>
                                <th class="p-4">Tanggal</th>
                                <th class="p-4">Total</th>
                                <th class="p-4">Status</th>
                                <th class="p-4">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @foreach($orders as $order)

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
                                @endphp

                                <tr class="hover:bg-gray-50">

                                    <td class="p-4">
                                        {{ $loop->iteration + ($orders->currentPage() - 1) * $orders->perPage() }}
                                    </td>

                                    <td class="p-4 font-medium text-gray-800">
                                        {{ $order->order_number }}
                                    </td>

                                    <td class="p-4 text-gray-700">
                                        {{ $order->user->name ?? 'Konsumen' }}
                                    </td>

                                    <td class="p-4 text-gray-600 whitespace-nowrap">
                                        {{ $order->created_at->format('d-m-Y') }}
                                    </td>

                                    <td class="p-4 font-medium text-gray-800 whitespace-nowrap">
                                        Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}
                                    </td>

                                    <td class="p-4 whitespace-nowrap">
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                                            {{ $statusColors[$status] ?? 'bg-gray-100 text-gray-700' }}">
                                            {{ $statusLabels[$status] ?? ucfirst(str_replace('_', ' ', $status)) }}
                                        </span>
                                    </td>

                                    <td class="p-4">
                                        <a
                                            href="{{ route('mitra.orders.show', $order->id) }}"
                                            class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg text-xs font-medium transition"
                                        >
                                            Detail
                                        </a>
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="p-4 border-t border-gray-100">
                    {{ $orders->links() }}
                </div>

            @endif

        </div>

        <!-- Kembali -->
        <a
            href="{{ url('/') }}"
            class="inline-block mt-5 text-gray-600 hover:text-blue-600 hover:underline"
        >
            ← Kembali ke Beranda
        </a>

    </div>

</body>
</html>
