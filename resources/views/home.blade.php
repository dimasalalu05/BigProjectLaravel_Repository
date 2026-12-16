@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

    {{-- Bagian Sambutan --}}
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


    {{-- Daftar Produk --}}
    <section id="produk" class="mb-14">

        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800">
                Produk Jajanan
            </h2>

            <p class="text-gray-500 text-sm mt-1 mb-5">
                Cari jajanan favorit berdasarkan nama produk dan kabupaten asal.
            </p>

            {{-- Form Pencarian --}}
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

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

            @forelse ($products as $product)
                <div class="bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-md transition">

                    @if ($product->gambar)
                        <img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama_produk }}"
                            class="w-full h-44 object-cover">
                    @else
                        <div class="w-full h-44 bg-gray-100 flex items-center justify-center">
                            <span class="text-gray-400 text-sm">
                                Tidak ada gambar
                            </span>
                        </div>
                    @endif

                    <div class="p-4">

                        <div class="mb-2">
                            <span class="inline-block bg-green-50 text-green-700 text-xs px-2 py-1 rounded mb-2">
                                {{ $product->category->nama_kategori ?? 'Tanpa Kategori' }}
                            </span>

                            <h3 class="font-semibold text-gray-800 text-lg">
                                {{ $product->nama_produk }}
                            </h3>
                        </div>

                        <p class="text-sm text-gray-500 mb-3">
                            {{ $product->mitra->nama_toko ?? 'Mitra Jajanan Daerah' }}
                        </p>

                        <p class="text-green-700 font-bold">
                            Rp {{ number_format($product->harga, 0, ',', '.') }}
                        </p>

                        <div class="flex justify-between items-center mt-3 text-xs text-gray-500">
                            <span>
                                Stok: {{ $product->stok }}
                            </span>

                            <span class="bg-green-50 text-green-700 px-2 py-1 rounded">
                                {{ str_replace('_', ' ', ucfirst($product->tingkat_kematangan)) }}
                            </span>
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


    {{-- Daftar Paket Bundling --}}
    <section id="bundling" class="mb-10">

        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800">
                Paket Bundling
            </h2>

            <p class="text-gray-500 text-sm mt-1">
                Pilihan paket jajanan dengan berbagai kombinasi menarik.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

            @forelse ($bundles as $bundle)

                <div class="bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-md transition">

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

                    <div class="p-5">

                        <div class="flex justify-between items-start gap-2 mb-2">
                            <h3 class="font-semibold text-gray-800 text-lg">
                                {{ $bundle->nama_bundle }}
                            </h3>

                            <span class="bg-green-50 text-green-700 text-xs px-2 py-1 rounded whitespace-nowrap">
                                Bundling
                            </span>
                        </div>

                        <p class="text-sm text-gray-500 mb-3">
                            {{ $bundle->mitra->nama_toko ?? 'Mitra Jajanan Daerah' }}
                        </p>

                        <div class="border-t border-gray-100 pt-3 mb-3">
                            <p class="text-sm font-medium text-gray-700 mb-2">
                                Isi Paket:
                            </p>

                            <ul class="text-sm text-gray-500 space-y-1">
                                @foreach ($bundle->products as $product)
                                    <li>
                                        • {{ $product->nama_produk }}
                                        ({{ $product->pivot->qty }}x)
                                    </li>
                                @endforeach
                            </ul>
                        </div>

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
