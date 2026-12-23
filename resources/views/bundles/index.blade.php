<x-app-layout>
    <div class="max-w-7xl mx-auto py-8 px-4">

        {{-- Judul dan Tombol --}}
        <div class="flex justify-between items-center mb-6">

            <div>
                <a href="{{ route('mitra.dashboard') }}"
                    class="text-sm text-gray-500 hover:text-green-700 mb-2 inline-block">
                    &larr; Kembali ke Dashboard Mitra
                </a>

                <h1 class="text-2xl font-bold text-gray-800">
                    Manajemen Paket Bundling Jajanan
                </h1>
            </div>

            <a href="{{ route('bundles.create') }}"
                class="bg-green-700 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium">
                + Tambah Paket Bundling
            </a>

        </div>

        {{-- Pesan Berhasil --}}
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        {{-- Pencarian nama/kode dan filter kategori kematangan dikirim sebagai query string. --}}
        <form method="GET" action="{{ route('bundles.index') }}" class="flex flex-wrap gap-3 mb-6">

            <input type="text" name="search" value="{{ $search }}" placeholder="Cari kode atau nama paket..."
                class="border border-gray-300 rounded-lg px-4 py-2 w-full md:w-72">

            <select name="kategori" class="border border-gray-300 rounded-lg px-4 py-2">
                <option value="">Semua Tingkat Kematangan</option>
                <option value="mentah" {{ $kategori == 'mentah' ? 'selected' : '' }}>Mentah</option>
                <option value="setengah_matang" {{ $kategori == 'setengah_matang' ? 'selected' : '' }}>Setengah Matang
                </option>
                <option value="matang" {{ $kategori == 'matang' ? 'selected' : '' }}>Matang</option>
                <option value="campuran" {{ $kategori == 'campuran' ? 'selected' : '' }}>Campuran</option>
            </select>

            <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-gray-900">
                Cari
            </button>

            @if ($search || $kategori)
                <a href="{{ route('bundles.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg">
                    Reset
                </a>
            @endif

        </form>

        {{-- Tabel merangkum identitas, isi pivot, harga, stok, dan aksi CRUD tiap paket. --}}
        <div class="bg-white shadow rounded-lg overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">

                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Kode</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Nama Paket</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Kematangan</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Isi Jajanan</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Harga</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Stok</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200 text-sm">
                    @forelse ($bundles as $bundle)
                        <tr>
                            <td class="px-4 py-3 font-mono text-gray-700">
                                {{ $bundle->kode_bundle }}
                            </td>

                            <td class="px-4 py-3 font-semibold text-gray-900">
                                {{ $bundle->nama_bundle }}
                            </td>

                            <td class="px-4 py-3">
                                <span class="px-2 py-1 text-xs rounded-full bg-amber-100 text-amber-800">
                                    {{ str_replace('_', ' ', ucfirst($bundle->kategori_kematangan)) }}
                                </span>
                            </td>

                            <td class="px-4 py-3 text-gray-600">
                                <ul class="list-disc list-inside">
                                    @foreach ($bundle->products as $prod)
                                        <li>{{ $prod->nama_produk }} ({{ $prod->pivot->qty }}x)</li>
                                    @endforeach
                                </ul>
                            </td>

                            <td class="px-4 py-3 font-medium">
                                Rp {{ number_format($bundle->harga_bundle, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $bundle->stok }}
                            </td>

                            <td class="px-4 py-3 text-right space-x-2">
                                <a href="{{ route('bundles.show', $bundle) }}"
                                    class="text-blue-600 hover:underline">Detail</a>

                                <a href="{{ route('bundles.edit', $bundle) }}"
                                    class="text-amber-600 hover:underline">Edit</a>

                                <form action="{{ route('bundles.destroy', $bundle) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Hapus paket ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="text-red-600 hover:underline">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                Belum ada data paket bundling.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- Tautan halaman berikutnya dibuat oleh paginator dari controller. --}}
        <div class="mt-4">
            {{ $bundles->links() }}
        </div>

    </div>
</x-app-layout>
