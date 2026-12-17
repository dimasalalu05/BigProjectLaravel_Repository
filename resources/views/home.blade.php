@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

    {{-- BAGIAN SAMBUTAN --}}
    <section class="bg-green-50 rounded-xl p-8 md:p-12 mb-12">
        <div class="max-w-2xl">

            <p class="text-green-700 font-semibold mb-2">
                Selamat Datang di Jajanan Daerah
            </p>

            <h1 class="text-3xl md:text-4xl font-bold text-gray-800 leading-tight mb-4">
                Temukan Berbagai Jajanan Khas Daerah
            </h1>

            <p class="text-gray-600 leading-relaxed mb-6">
                Nikmati beragam jajanan tradisional dari berbagai daerah.
                Temukan produk pilihan dan paket bundling menarik dari Mitra kami.
            </p>

            <div class="flex flex-wrap gap-3">
                <a href="#produk" class="bg-green-700 text-white px-5 py-2.5 rounded-md hover:bg-green-800">
                    Lihat Produk
                </a>

                <a href="#bundling" class="border border-green-700 text-green-700 px-5 py-2.5 rounded-md hover:bg-green-100">
                    Lihat Paket Bundling
                </a>
            </div>

        </div>
    </section>


    {{-- DAFTAR PRODUK --}}
    <section id="produk" class="mb-14">

        <div class="mb-6">

            <h2 class="text-2xl font-bold text-gray-800">
                Produk Jajanan
            </h2>

            <p class="text-gray-500 text-sm mt-1 mb-5">
                Cari jajanan favorit berdasarkan nama produk dan kabupaten asal.
            </p>

            {{-- FORM PENCARIAN --}}
            <form action="{{ route('home') }}#produk" method="GET"
                class="bg-white border border-gray-200 rounded-lg p-4 mb-5">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Cari Nama Produk
                        </label>

                        <input type="text" name="cari" value="{{ request('cari') }}"
                            placeholder="Contoh: Rengginang, Geblek, Getuk..."
                            class="w-full border border-gray-300 rounded-md px-4 py-2.5 focus:ring-green-600 focus:border-green-600">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Kabupaten Asal
                        </label>

                        <select name="kategori"
                            class="w-full border border-gray-300 rounded-md px-3 py-2.5 focus:ring-green-600 focus:border-green-600">

                            <option value="">Semua Kabupaten</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ request('kategori') == $category->id ? 'selected' : '' }}>
                                    {{ $category->nama_kategori }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                </div>

                <div class="flex flex-wrap gap-2 mt-4">

                    <button type="submit" class="bg-green-700 text-white px-5 py-2 rounded-md hover:bg-green-800">
                        Cari Produk
                    </button>

                    <a href="{{ route('home') }}#produk"
                        class="border border-gray-300 text-gray-600 px-5 py-2 rounded-md hover:bg-gray-50">
                        Reset
                    </a>

                </div>
            </form>

            @if (request('cari') || request('kategori'))
                <p class="text-sm text-gray-500 mb-4">
                    Menampilkan {{ $products->count() }} produk berdasarkan pencarian.
                </p>
            @endif

        </div>


        {{-- GRID PRODUK --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

            @forelse ($products as $product)
                <div
                    class="bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-md transition flex flex-col h-full">

                    {{-- GAMBAR PRODUK --}}
                    @if ($product->gambar)
                        <img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama_produk }}"
                            class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gray-100 flex items-center justify-center">
                            <span class="text-gray-400 text-sm">
                                Tidak ada gambar
                            </span>
                        </div>
                    @endif


                    {{-- INFORMASI PRODUK --}}
                    <div class="p-4 flex flex-col flex-1">

                        <div class="mb-2">

                            <span class="inline-block bg-green-50 text-green-700 text-xs px-2 py-1 rounded mb-2">
                                {{ $product->category->nama_kategori ?? 'Tanpa Kategori' }}
                            </span>

                            <h3 class="font-semibold text-gray-800 text-lg leading-7 line-clamp-2 min-h-[3.5rem]">
                                {{ $product->nama_produk }}
                            </h3>

                        </div>

                        <p class="text-sm text-gray-500 mb-3 truncate">
                            {{ $product->mitra->nama_toko ?? 'Mitra Jajanan Daerah' }}
                        </p>

                        <p class="text-green-700 font-bold">
                            Rp {{ number_format($product->harga, 0, ',', '.') }}
                        </p>


                        {{-- STOK DAN KEMATANGAN --}}
                        <div class="flex justify-between items-center mt-3 text-xs text-gray-500 gap-2">

                            <span>
                                Stok: {{ $product->stok }}
                            </span>

                            <span class="bg-green-50 text-green-700 px-2 py-1 rounded">
                                {{ str_replace('_', ' ', ucfirst($product->tingkat_kematangan)) }}
                            </span>

                        </div>


                        {{-- TOMBOL KERANJANG --}}
                        <div class="mt-auto pt-4">

                            @auth
                                <form action="{{ route('cart.store') }}" method="POST">
                                    @csrf

                                    <input type="hidden" name="item_type" value="product">
                                    <input type="hidden" name="item_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">

                                    <button type="submit" @disabled($product->stok < 1)
                                        class="w-full bg-green-700 text-white py-2 rounded-md hover:bg-green-800 disabled:bg-gray-400 disabled:cursor-not-allowed">

                                        {{ $product->stok > 0 ? 'Tambah ke Keranjang' : 'Stok Habis' }}

                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}"
                                    class="block text-center w-full bg-green-700 text-white py-2 rounded-md hover:bg-green-800">
                                    Login untuk Membeli
                                </a>
                            @endauth

                        </div>

                    </div>
                </div>

            @empty

                <div class="col-span-full bg-white border border-gray-200 rounded-lg p-8 text-center">
                    <p class="text-gray-500">
                        Belum ada produk yang tersedia.
                    </p>
                </div>
            @endforelse

        </div>
    </section>



    {{-- DAFTAR PAKET BUNDLING --}}
    <section id="bundling" class="mb-10">

        <div class="mb-6">

            <h2 class="text-2xl font-bold text-gray-800">
                Paket Bundling
            </h2>

            <p class="text-gray-500 text-sm mt-1">
                Pilihan paket jajanan dengan berbagai kombinasi menarik.
            </p>

        </div>


        {{-- GRID BUNDLING --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

            @forelse ($bundles as $bundle)

                <div
                    class="bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-md transition flex flex-col h-full">

                    {{-- GAMBAR BUNDLING --}}
                    @if ($bundle->gambar)
                        <img src="{{ asset('storage/' . $bundle->gambar) }}" alt="{{ $bundle->nama_bundle }}"
                            class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gray-100 flex items-center justify-center">
                            <span class="text-gray-400 text-sm">
                                Tidak ada gambar
                            </span>
                        </div>
                    @endif


                    {{-- INFORMASI BUNDLING --}}
                    <div class="p-5 flex flex-col flex-1">

                        {{-- NAMA PAKET --}}
                        <div class="flex justify-between items-start gap-2 mb-2">

                            <h3 class="font-semibold text-gray-800 text-lg leading-7 line-clamp-2 min-h-[3.5rem]">
                                {{ $bundle->nama_bundle }}
                            </h3>

                            <span class="bg-green-50 text-green-700 text-xs px-2 py-1 rounded whitespace-nowrap">
                                Bundling
                            </span>

                        </div>

                        {{-- NAMA TOKO --}}
                        <p class="text-sm text-gray-500 mb-3 truncate">
                            {{ $bundle->mitra->nama_toko ?? 'Mitra Jajanan Daerah' }}
                        </p>


                        {{-- ISI PAKET --}}
                        <div class="border-t border-gray-100 pt-3 mb-3">

                            <p class="text-sm font-medium text-gray-700 mb-2">
                                Isi Paket:
                            </p>

                            <ul class="text-sm text-gray-500 space-y-1 h-20 overflow-hidden">

                                @forelse ($bundle->products->take(3) as $product)
                                    <li class="truncate">
                                        • {{ $product->nama_produk }}
                                        ({{ $product->pivot->qty }}x)
                                    </li>

                                @empty

                                    <li class="text-gray-400">
                                        Belum ada produk dalam paket.
                                    </li>
                                @endforelse

                                @if ($bundle->products->count() > 3)
                                    <li class="text-green-700 font-medium">
                                        + {{ $bundle->products->count() - 3 }} produk lainnya
                                    </li>
                                @endif

                            </ul>

                        </div>


                        {{-- HARGA DAN STOK --}}
                        <div class="flex justify-between items-center border-t border-gray-100 pt-3">

                            <div>
                                <p class="text-xs text-gray-500">
                                    Harga Paket
                                </p>

                                <p class="text-green-700 font-bold text-lg">
                                    Rp {{ number_format($bundle->harga_bundle, 0, ',', '.') }}
                                </p>
                            </div>

                            <span class="text-sm text-gray-500">
                                Stok: {{ $bundle->stok }}
                            </span>

                        </div>


                        {{-- TOMBOL KERANJANG --}}
                        <div class="mt-auto pt-4">

                            @auth
                                <form action="{{ route('cart.store') }}" method="POST">
                                    @csrf

                                    <input type="hidden" name="item_type" value="bundle">
                                    <input type="hidden" name="item_id" value="{{ $bundle->id }}">
                                    <input type="hidden" name="quantity" value="1">

                                    <button type="submit" @disabled($bundle->stok < 1)
                                        class="w-full bg-green-700 text-white py-2 rounded-md hover:bg-green-800 disabled:bg-gray-400 disabled:cursor-not-allowed">

                                        {{ $bundle->stok > 0 ? 'Tambah ke Keranjang' : 'Stok Habis' }}

                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}"
                                    class="block text-center w-full bg-green-700 text-white py-2 rounded-md hover:bg-green-800">
                                    Login untuk Membeli
                                </a>
                            @endauth

                        </div>

                    </div>
                </div>

            @empty

                <div class="col-span-full bg-white border border-gray-200 rounded-lg p-8 text-center">
                    <p class="text-gray-500">
                        Belum ada paket bundling yang tersedia.
                    </p>
                </div>
            @endforelse

        </div>
    </section>

@endsection
