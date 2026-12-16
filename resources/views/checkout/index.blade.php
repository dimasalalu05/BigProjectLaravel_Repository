<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Jajanan Daerah</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 min-h-screen flex flex-col">

    <!-- NAVBAR -->
    <nav class="bg-white shadow-sm border-b border-gray-100">
        <div class="max-w-6xl mx-auto px-5 py-4">
            <a href="/" class="text-2xl font-bold text-green-700">
                Jajanan Daerah
            </a>
        </div>
    </nav>

    <!-- KONTEN UTAMA -->
    <main class="max-w-6xl w-full mx-auto px-5 py-10 flex-1">

        <!-- JUDUL -->
        <div class="mb-8">
            <p class="text-sm text-green-700 font-semibold mb-2">
                SELESAIKAN PESANANMU
            </p>

            <h1 class="text-3xl font-bold text-gray-800">
                Checkout
            </h1>

            <p class="text-gray-500 mt-2">
                Lengkapi informasi pengiriman sebelum membuat pesanan.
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
                <p class="font-semibold mb-2">
                    Periksa kembali data yang kamu masukkan:
                </p>

                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- FORM CHECKOUT -->
        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-7">

                <!-- INFORMASI PENERIMA DAN BARANG -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- INFORMASI PENERIMA -->
                    <section class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

                        <h2 class="text-xl font-bold text-gray-800 mb-6">
                            Informasi Penerima
                        </h2>

                        <div class="space-y-5">

                            <!-- NAMA PENERIMA -->
                            <div>
                                <label for="recipient_name"
                                    class="block text-sm font-semibold text-gray-700 mb-2">
                                    Nama Penerima
                                </label>

                                <input
                                    type="text"
                                    id="recipient_name"
                                    name="recipient_name"
                                    value="{{ old('recipient_name') }}"
                                    placeholder="Masukkan nama penerima"
                                    maxlength="255"
                                    required
                                    class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                            </div>

                            <!-- NOMOR TELEPON -->
                            <div>
                                <label for="phone_number"
                                    class="block text-sm font-semibold text-gray-700 mb-2">
                                    Nomor Telepon
                                </label>

                                <input
                                    type="tel"
                                    id="phone_number"
                                    name="phone_number"
                                    value="{{ old('phone_number') }}"
                                    placeholder="Contoh: 081234567890"
                                    maxlength="20"
                                    required
                                    class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                            </div>

                            <!-- ALAMAT -->
                            <div>
                                <label for="shipping_address"
                                    class="block text-sm font-semibold text-gray-700 mb-2">
                                    Alamat Pengiriman
                                </label>

                                <textarea
                                    id="shipping_address"
                                    name="shipping_address"
                                    rows="4"
                                    maxlength="1000"
                                    placeholder="Masukkan alamat lengkap, kecamatan, kota, dan kode pos"
                                    required
                                    class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">{{ old('shipping_address') }}</textarea>
                            </div>

                            <!-- CATATAN -->
                            <div>
                                <label for="notes"
                                    class="block text-sm font-semibold text-gray-700 mb-2">
                                    Catatan Pesanan
                                    <span class="text-gray-400 font-normal">(Opsional)</span>
                                </label>

                                <textarea
                                    id="notes"
                                    name="notes"
                                    rows="3"
                                    maxlength="1000"
                                    placeholder="Tambahkan catatan jika diperlukan"
                                    class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">{{ old('notes') }}</textarea>
                            </div>

                        </div>
                    </section>

                    <!-- BARANG YANG DIBELI -->
                    <section class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

                        <h2 class="text-xl font-bold text-gray-800 mb-5">
                            Barang yang Dibeli
                        </h2>

                        @foreach($items as $item)

                            <div class="flex justify-between items-start gap-4 py-5 border-b border-gray-100 last:border-0">

                                <div class="flex-1">

                                    <span class="inline-block text-xs font-semibold px-3 py-1 rounded-full
                                        {{ $item->item_type === 'bundle'
                                            ? 'bg-orange-100 text-orange-700'
                                            : 'bg-green-100 text-green-700' }}">

                                        {{ $item->item_type === 'bundle'
                                            ? 'Bundling'
                                            : 'Produk' }}

                                    </span>

                                    <h3 class="font-semibold text-gray-800 mt-3">
                                        {{ $item->display_name }}
                                    </h3>

                                    <p class="text-sm text-gray-500 mt-2">
                                        {{ $item->quantity }} barang ×
                                        Rp {{ number_format($item->display_price, 0, ',', '.') }}
                                    </p>

                                </div>

                                <div class="text-right">
                                    <p class="font-bold text-green-700">
                                        Rp {{ number_format($item->display_subtotal, 0, ',', '.') }}
                                    </p>
                                </div>

                            </div>

                        @endforeach

                    </section>

                </div>

                <!-- RINGKASAN PESANAN -->
                <aside>

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-6">

                        <h2 class="text-xl font-bold text-gray-800 mb-6">
                            Ringkasan Pesanan
                        </h2>

                        <!-- SUBTOTAL -->
                        <div class="flex justify-between items-center mb-4 gap-3 text-gray-600">
                            <span>Subtotal</span>

                            <span class="font-medium text-gray-800">
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </span>
                        </div>

                        <!-- ONGKOS KIRIM -->
                        <div class="flex justify-between items-center mb-5 gap-3 text-gray-600">
                            <span>Ongkos Kirim</span>

                            <span class="font-medium text-gray-800">
                                Rp {{ number_format($shippingCost, 0, ',', '.') }}
                            </span>
                        </div>

                        <!-- TOTAL -->
                        <div class="border-t border-gray-200 pt-5 mb-6">

                            <div class="flex justify-between items-center gap-3">
                                <span class="font-bold text-gray-800">
                                    Total Pembayaran
                                </span>

                                <span class="font-bold text-green-700 text-xl text-right">
                                    Rp {{ number_format($total, 0, ',', '.') }}
                                </span>
                            </div>

                            <p class="text-xs text-gray-400 mt-2">
                                Total pembayaran berdasarkan barang dan ongkos kirim.
                            </p>

                        </div>

                        <!-- TOMBOL BUAT PESANAN -->
                        <button
                            type="submit"
                            class="w-full bg-green-700 hover:bg-green-800 text-white py-3 rounded-xl font-bold transition">
                            Buat Pesanan
                        </button>

                        <!-- KEMBALI KE KERANJANG -->
                        <a
                            href="{{ route('cart.index') }}"
                            class="block text-center text-green-700 hover:text-green-900 font-semibold mt-5">
                            ← Kembali ke Keranjang
                        </a>

                    </div>

                </aside>

            </div>

        </form>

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
