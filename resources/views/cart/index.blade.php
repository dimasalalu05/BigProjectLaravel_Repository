<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Jajanan Daerah</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 min-h-screen flex flex-col">

    <!-- NAVBAR -->
    <nav class="bg-white shadow-sm border-b border-gray-100">
        <div class="max-w-6xl mx-auto px-5 py-4 flex justify-between items-center">
            <a href="/" class="text-2xl font-bold text-green-700">
                Jajanan Daerah
            </a>

            <span class="text-sm md:text-base font-medium text-gray-600">
                Keranjang Belanja
            </span>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="max-w-6xl w-full mx-auto px-5 py-10 flex-1">

        <!-- JUDUL -->
        <div class="mb-8">
            <p class="text-sm text-green-700 font-semibold mb-2">
                BELANJAAN KAMU
            </p>

            <h1 class="text-3xl font-bold text-gray-800">
                Keranjang Belanja
            </h1>

            <p class="text-gray-500 mt-2">
                Periksa kembali jajanan pilihanmu sebelum melanjutkan checkout.
            </p>
        </div>

        <!-- NOTIFIKASI -->
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-xl mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-xl mb-6">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-xl mb-6">
                <p class="font-semibold mb-2">Terjadi kesalahan:</p>
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-7">

            <!-- DAFTAR BARANG -->
            <section class="lg:col-span-2">

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

                    <div class="flex justify-between items-center border-b pb-5 mb-2">
                        <h2 class="text-lg font-bold text-gray-800">
                            Barang Pilihanmu
                        </h2>

                        <span class="text-sm text-gray-500">
                            {{ $items->sum('quantity') }} barang
                        </span>
                    </div>

                    @forelse($items as $item)

                        <div class="py-6 border-b border-gray-100 last:border-0">

                            <div class="flex flex-col sm:flex-row sm:justify-between gap-5">

                                <!-- INFORMASI BARANG -->
                                <div class="flex-1">

                                    <span class="inline-block text-xs font-semibold px-3 py-1 rounded-full
                                        {{ $item->item_type === 'bundle'
                                            ? 'bg-orange-100 text-orange-700'
                                            : 'bg-green-100 text-green-700' }}">

                                        {{ $item->item_type === 'bundle' ? 'Bundling' : 'Produk' }}

                                    </span>

                                    <h3 class="font-bold text-gray-800 mt-3">
                                        {{ $item->display_name }}
                                    </h3>

                                    <p class="text-sm text-gray-500 mt-2">
                                        Harga satuan
                                    </p>

                                    <p class="text-green-700 font-semibold">
                                        Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                                    </p>

                                    <p class="text-sm text-gray-600 mt-3">
                                        Subtotal:

                                        <span class="font-bold text-gray-800">
                                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                        </span>
                                    </p>

                                </div>

                                <!-- FORM UPDATE DAN DELETE -->
                                <div class="flex flex-wrap sm:flex-col items-center sm:items-end gap-3">

                                    <!-- UPDATE JUMLAH -->
                                    <form
                                        action="{{ route('cart.update', $item->id) }}"
                                        method="POST"
                                        class="flex items-center gap-2">

                                        @csrf
                                        @method('PUT')

                                        <input
                                            type="number"
                                            name="quantity"
                                            value="{{ $item->quantity }}"
                                            min="1"
                                            required
                                            aria-label="Jumlah barang"
                                            class="w-20 border border-gray-300 rounded-lg px-3 py-2 text-center focus:ring-2 focus:ring-green-500 focus:outline-none">

                                        <button
                                            type="submit"
                                            class="bg-green-700 hover:bg-green-800 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                                            Update
                                        </button>

                                    </form>

                                    <!-- HAPUS BARANG -->
                                    <form
                                        action="{{ route('cart.destroy', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus barang ini dari keranjang?')">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="text-red-600 hover:bg-red-50 border border-red-200 px-4 py-2 rounded-lg text-sm font-semibold transition">
                                            Hapus Barang
                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>

                    @empty

                        <!-- KERANJANG KOSONG -->
                        <div class="text-center py-16">

                            <div class="text-6xl mb-5">
                                🛒
                            </div>

                            <h3 class="text-xl font-bold text-gray-800">
                                Keranjangmu Masih Kosong
                            </h3>

                            <p class="text-gray-500 mt-3 max-w-sm mx-auto">
                                Sepertinya kamu belum memilih jajanan apa pun.
                                Yuk, temukan jajanan daerah favoritmu!
                            </p>

                            <a
                                href="/"
                                class="inline-block mt-7 bg-green-700 hover:bg-green-800 text-white px-7 py-3 rounded-xl font-semibold transition">
                                Mulai Belanja
                            </a>

                        </div>

                    @endforelse

                </div>

                <!-- KEMBALI BELANJA -->
                <a
                    href="/"
                    class="inline-flex items-center gap-2 text-green-700 hover:text-green-900 font-semibold mt-6">
                    ← Lanjut Belanja
                </a>

            </section>

            <!-- RINGKASAN BELANJA -->
            <aside>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-6">

                    <h2 class="text-xl font-bold text-gray-800 mb-6">
                        Ringkasan Belanja
                    </h2>

                    <!-- TOTAL BARANG -->
                    <div class="flex justify-between items-center mb-4 text-gray-600">
                        <span>Total Barang</span>

                        <span class="font-semibold text-gray-800">
                            {{ $items->sum('quantity') }}
                        </span>
                    </div>

                    <!-- JENIS BARANG -->
                    <div class="flex justify-between items-center mb-5 text-gray-600">
                        <span>Jenis Barang</span>

                        <span class="font-semibold text-gray-800">
                            {{ $items->count() }}
                        </span>
                    </div>

                    <!-- TOTAL HARGA -->
                    <div class="border-t border-gray-200 pt-5 mb-6">

                        <div class="flex justify-between items-center gap-3">
                            <span class="font-bold text-gray-800">
                                Total Harga
                            </span>

                            <span class="font-bold text-green-700 text-xl text-right">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </span>
                        </div>

                        <p class="text-xs text-gray-400 mt-2">
                            Total sementara berdasarkan barang di keranjang.
                        </p>

                    </div>

                    <!-- TOMBOL CHECKOUT -->
                    @if($items->isNotEmpty())

                        <a
                            href="{{ route('checkout.index') }}"
                            class="block text-center w-full bg-green-700 hover:bg-green-800 text-white py-3 rounded-xl font-bold transition">
                            Checkout Sekarang
                        </a>

                    @else

                        <button
                            disabled
                            class="w-full bg-gray-300 text-gray-500 py-3 rounded-xl font-semibold cursor-not-allowed">
                            Checkout Sekarang
                        </button>

                    @endif

                    <div class="mt-5 text-center">
                        <p class="text-xs text-gray-400">
                            Pastikan jumlah dan barang pilihanmu sudah benar.
                        </p>
                    </div>

                </div>

            </aside>

        </div>

    </main>

    <!-- FOOTER -->
    <footer class="bg-green-900 text-white mt-12">
        <div class="max-w-6xl mx-auto px-5 py-6 text-center">
            <p class="text-sm">
                © 2026 Jajanan Daerah. Semua Hak Dilindungi.
            </p>
        </div>
    </footer>

</body>
</html>
