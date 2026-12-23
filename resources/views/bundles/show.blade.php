<x-app-layout>
    <div class="max-w-3xl mx-auto py-8 px-4">
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-800">Detail Paket Bundling</h1>
            <a href="{{ route('bundles.index') }}" class="text-sm text-gray-600 hover:underline">&larr; Kembali</a>
        </div>

        {{-- Ringkasan satu paket: gambar, atribut, isi produk, harga, dan stok. --}}
        <div class="bg-white shadow rounded-lg overflow-hidden">
            @if($bundle->gambar)
                <img src="{{ asset('storage/' . $bundle->gambar) }}" alt="{{ $bundle->nama_bundle }}" class="w-full h-64 object-cover">
            @endif

            <div class="p-6 space-y-4">
                <div class="flex justify-between items-start">
                    <div>
                        <span class="text-xs font-mono bg-gray-100 px-2 py-1 rounded text-gray-600">{{ $bundle->kode_bundle }}</span>
                        <h2 class="text-xl font-bold text-gray-900 mt-1">{{ $bundle->nama_bundle }}</h2>
                    </div>
                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-800">
                        {{ str_replace('_', ' ', ucfirst($bundle->kategori_kematangan)) }}
                    </span>
                </div>

                <p class="text-gray-600 text-sm">{{ $bundle->deskripsi ?? 'Tidak ada deskripsi tambahan.' }}</p>

                <div class="border-t pt-4">
                    <h3 class="font-semibold text-gray-800 mb-2">Daftar Isi Jajanan:</h3>
                    {{-- qty berasal dari kolom pivot bundle_product, bukan stok produk. --}}
                    <ul class="divide-y divide-gray-200 text-sm">
                        @foreach($bundle->products as $prod)
                            <li class="py-2 flex justify-between">
                                <span>{{ $prod->nama_produk }} <span class="text-gray-500">({{ $prod->tingkat_kematangan }})</span></span>
                                <span class="font-medium">{{ $prod->pivot->qty }} pcs</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="border-t pt-4 flex justify-between items-center">
                    <div>
                        <p class="text-xs text-gray-500">Harga Paket</p>
                        <p class="text-2xl font-bold text-amber-600">Rp {{ number_format($bundle->harga_bundle, 0, ',', '.') }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-500">Sisa Stok</p>
                        <p class="text-lg font-semibold text-gray-800">{{ $bundle->stok }} paket</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>