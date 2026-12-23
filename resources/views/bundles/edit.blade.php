<x-app-layout>
    <div id="bundle-edit-app" class="max-w-4xl mx-auto py-8 px-4">
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-800">Edit Paket Bundling: {{ $bundle->nama_bundle }}</h1>
            <a href="{{ route('bundles.index') }}" class="text-sm text-gray-600 hover:underline">&larr; Kembali ke Daftar</a>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form mengirim perubahan atribut paket dan seluruh relasi produk terpilih. --}}
        <form action="{{ route('bundles.update', $bundle) }}" method="POST" enctype="multipart/form-data" class="bg-white shadow rounded-lg p-6 space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kode Paket</label>
                    <input type="text" name="kode_bundle" value="{{ old('kode_bundle', $bundle->kode_bundle) }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Paket Bundling</label>
                    <input type="text" name="nama_bundle" value="{{ old('nama_bundle', $bundle->nama_bundle) }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori Kematangan</label>
                    <select name="kategori_kematangan" required class="w-full border border-gray-300 rounded-lg px-3 py-2">
                        @foreach(['mentah' => 'Mentah', 'setengah_matang' => 'Setengah Matang', 'matang' => 'Matang', 'campuran' => 'Campuran'] as $val => $label)
                            <option value="{{ $val }}" {{ old('kategori_kematangan', $bundle->kategori_kematangan) == $val ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga Paket (Rp)</label>
                    <input type="number" name="harga_bundle" v-model.number="hargaBundle" min="0" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Stok Paket</label>
                    <input type="number" name="stok" value="{{ old('stok', $bundle->stok) }}" min="0" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi & Saran Penyajian</label>
                <textarea name="deskripsi" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2">{{ old('deskripsi', $bundle->deskripsi) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Ganti Foto Paket (Opsional)</label>
                @if($bundle->gambar)
                    <img src="{{ asset('storage/' . $bundle->gambar) }}" alt="{{ $bundle->nama_bundle }}" class="h-24 w-24 object-cover rounded mb-2 border">
                @endif
                <input type="file" name="gambar" accept="image/*" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            </div>

            <!-- Vue memuat isi pivot saat ini dan mengizinkan daftar produk/qty diubah. -->
            <div class="border-t pt-5">
                <div class="flex justify-between items-center mb-3">
                    <h2 class="text-lg font-semibold text-gray-800">Isi Jajanan dalam Paket</h2>
                    <button type="button" @click="addItem" class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-3 py-1.5 rounded-lg">
                        + Tambah Jajanan
                    </button>
                </div>

                <div v-for="(item, index) in items" :key="index" class="flex flex-wrap md:flex-nowrap gap-3 items-center mb-3 bg-gray-50 p-3 rounded-lg">
                    <div class="w-full md:w-2/3">
                        <select :name="`products[${index}][id]`" v-model="item.id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            <option value="" disabled>-- Pilih Produk Jajanan --</option>
                            <option v-for="prod in allProducts" :key="prod.id" :value="prod.id">
                                @{{ prod.nama_produk }} (@{{ prod.tingkat_kematangan }}) - Rp @{{ formatRupiah(prod.harga) }}
                            </option>
                        </select>
                    </div>

                    <div class="w-1/2 md:w-1/4">
                        <input type="number" :name="`products[${index}][qty]`" v-model.number="item.qty" min="1" required
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    </div>

                    <button type="button" @click="removeItem(index)" v-if="items.length > 1"
                            class="text-red-600 hover:text-red-800 text-sm font-medium px-2">
                        Hapus
                    </button>
                </div>

                <div class="mt-4 p-4 bg-amber-50 border border-amber-200 rounded-lg text-sm space-y-1">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Total Harga Satuan Normal:</span>
                        <span class="font-semibold">Rp @{{ formatRupiah(totalNormal) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Harga Paket Bundling:</span>
                        <span class="font-semibold text-amber-700">Rp @{{ formatRupiah(hargaBundle) }}</span>
                    </div>
                    <div class="flex justify-between border-t border-amber-200 pt-1">
                        <span class="font-medium text-gray-700">Pembeli Hemat:</span>
                        <span class="font-bold" :class="selisihHemat >= 0 ? 'text-green-600' : 'text-red-600'">
                            Rp @{{ formatRupiah(selisihHemat) }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="pt-4 flex justify-end gap-3">
                <a href="{{ route('bundles.index') }}" class="bg-gray-200 text-gray-700 px-5 py-2 rounded-lg">Batal</a>
                <button type="submit" class="bg-amber-600 hover:bg-amber-700 text-white px-6 py-2 rounded-lg font-medium">
                    Update Paket Bundling
                </button>
            </div>
        </form>
    </div>

    <script src="https://unpkg.com/vue@3/dist/vue.global.prod.js"></script>
    <script>
        const { createApp } = Vue;

        createApp({
            data() {
                return {
                    // Data awal mempertahankan produk dan qty yang sudah tersimpan.
                    allProducts: @json($products),
                    hargaBundle: {{ old('harga_bundle', $bundle->harga_bundle) }},
                    items: @json($bundle->products->map(fn($p) => ['id' => $p->id, 'qty' => $p->pivot->qty])->values())
                }
            },
            mounted() {
                if (this.items.length === 0) {
                    this.items.push({ id: '', qty: 1 });
                }
            },
            computed: {
                // Hitung pembanding harga dari produk yang dipilih, bukan harga paket.
                totalNormal() {
                    return this.items.reduce((sum, item) => {
                        const found = this.allProducts.find(p => p.id === item.id);
                        return sum + (found ? found.harga * (item.qty || 0) : 0);
                    }, 0);
                },
                selisihHemat() {
                    return this.totalNormal - (this.hargaBundle || 0);
                }
            },
            methods: {
                addItem() {
                    this.items.push({ id: '', qty: 1 });
                },
                removeItem(index) {
                    this.items.splice(index, 1);
                },
                formatRupiah(angka) {
                    return new Intl.NumberFormat('id-ID').format(angka || 0);
                }
            }
        }).mount('#bundle-edit-app');
    </script>
</x-app-layout>