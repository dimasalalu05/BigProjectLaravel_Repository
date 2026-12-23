<?php

namespace App\Http\Controllers;

use App\Models\Bundle;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class BundleController extends Controller
{
    // Menampilkan daftar paket bundling milik Mitra
    public function index(Request $request)
    {
        $mitra = Auth::user()->mitra;

        if (!$mitra) {
            return redirect()->route('mitra.register');
        }

        // Batasi daftar paket ke Mitra login, lalu izinkan pencarian dan filter.
        $search = $request->input('search');
        $kategori = $request->input('kategori');

        $bundles = $mitra->bundles()
            ->with('products')
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('nama_bundle', 'like', "%{$search}%")
                        ->orWhere('kode_bundle', 'like', "%{$search}%");
                });
            })
            ->when($kategori, function ($query, $kategori) {
                return $query->where('kategori_kematangan', $kategori);
            })
            ->latest()
            ->paginate(10);

        return view('bundles.index', compact('bundles', 'search', 'kategori'));
    }

    // Menampilkan form untuk menambahkan paket bundling
    public function create()
    {
        // $products = Product::all();
        // return view('bundles.create', compact('products'));

        $mitra = Auth::user()->mitra;

        if (!$mitra) {
            return redirect()->route('mitra.register');
        }

        // Pilihan isi paket hanya boleh berasal dari produk Mitra yang login.
        $products = $mitra->products()->get();

        return view('bundles.create', compact('products'));
    }

    // Menyimpan paket bundling baru
    public function store(Request $request)
    {
        $mitra = Auth::user()->mitra;

        if (!$mitra) {
            return redirect()->route('mitra.register');
        }

        // Validasi juga memastikan setiap produk milik Mitra dan qty minimal satu.
        $validatedData = $request->validate([
            'kode_bundle' => 'required|unique:bundles,kode_bundle',
            'nama_bundle' => 'required|string|max:255',
            'kategori_kematangan' => 'required|in:mentah,setengah_matang,matang,campuran',
            'deskripsi' => 'nullable|string',
            'harga_bundle' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|max:2048',

            'products' => 'required|array|min:1',
            'products.*.id' => [
                'required',
                'distinct',
                Rule::exists('products', 'id')
                    ->where('mitra_id', $mitra->id),
            ],
            'products.*.qty' => 'required|integer|min:1',
        ]);

        // Menyimpan gambar jika ada
        if ($request->hasFile('gambar')) {
            $validatedData['gambar'] = $request->file('gambar')->store('bundles', 'public');
        }

        // Data produk disimpan pada tabel pivot, bukan sebagai kolom tabel bundles.
        $products = $validatedData['products'];
        unset($validatedData['products']);

        // Menyimpan bundle sebagai milik Mitra yang login
        $bundle = $mitra->bundles()->create($validatedData);

        // Bentuk data pivot: ID produk menjadi kunci dan qty menjadi atributnya.
        $syncData = [];

        foreach ($products as $product) {
            $syncData[$product['id']] = [
                'qty' => $product['qty']
            ];
        }

        $bundle->products()->sync($syncData);

        return redirect()->route('bundles.index')
            ->with('success', 'Paket bundling berhasil ditambahkan!');
    }

    // Menampilkan detail paket bundling
    public function show(Bundle $bundle)
    {
        $bundle->load('products');

        return view('bundles.show', compact('bundle'));
    }

    // Menampilkan form untuk mengedit paket bundling
    // public function edit(Bundle $bundle)
    // {
    //     $products = Product::all();
    //     $bundle->load('products');
    //     return view('bundles.edit', compact('bundle', 'products'));
    // }

    public function edit($id)
    {
        $mitra = Auth::user()->mitra;

        if (!$mitra) {
            return redirect()->route('mitra.register');
        }

        // Scope ke relasi Mitra agar paket milik Mitra lain tidak dapat diedit.
        $bundle = $mitra->bundles()->with('products')->findOrFail($id);

        // Mengambil produk milik Mitra yang sedang login
        $products = $mitra->products()->get();

        return view('bundles.edit', compact('bundle', 'products'));
    }

    // Memperbarui data paket bundling
    public function update(Request $request, $id)
    {
        $mitra = Auth::user()->mitra;

        if (!$mitra) {
            return redirect()->route('mitra.register');
        }

        // Cari paket melalui relasi Mitra untuk membatasi hak ubah pemiliknya.
        $bundle = $mitra->bundles()->findOrFail($id);

        // Memeriksa data yang akan diperbarui
        $validated = $request->validate([
            'kode_bundle' => 'required|unique:bundles,kode_bundle,' . $bundle->id,
            'nama_bundle' => 'required|string|max:255',
            'kategori_kematangan' => 'required|in:mentah,setengah_matang,matang,campuran',
            'deskripsi' => 'nullable|string',
            'harga_bundle' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|max:2048',
            // 'products' => 'required|array',
            // 'products.*.id' => 'required|exists:products,id',
            // 'products.*.qty' => 'required|integer|min:1',
            'products' => 'required|array|min:1',
            'products.*.id' => [
                'required',
                'distinct',
                Rule::exists('products', 'id')
                    ->where('mitra_id', $mitra->id),
            ],
            'products.*.qty' => 'required|integer|min:1',
        ]);

        // Gambar lama dipertahankan jika form tidak mengirim gambar pengganti.
        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('bundles', 'public');
        }

        // Memisahkan data produk dari data bundle
        $products = $validated['products'];
        unset($validated['products']);

        // Memperbarui data bundle
        $bundle->update($validated);

        $syncData = [];

        // foreach ($validated['products'] as $product) {
        //     $syncData[$product['id']] = ['qty' => $product['qty']];
        // }

        // sync mengganti isi paket agar sesuai seluruh pilihan terbaru dari form.
        foreach ($products as $product) {
            $syncData[$product['id']] = [
                'qty' => $product['qty']
            ];
        }

        $bundle->products()->sync($syncData);

        return redirect()->route('bundles.index')->with('success', 'Paket bundling berhasil diperbarui!.');
    }

    // Menghapus paket bundling
    public function destroy(Bundle $bundle)
    {
        // Hapus file gambar agar tidak tertinggal setelah record paket dihapus.
        if ($bundle->gambar) {
            Storage::disk('public')->delete($bundle->gambar);
        }

        // Lepas baris pivot terlebih dahulu, lalu hapus data paketnya.
        $bundle->products()->detach();

        // Menghapus data bundle
        $bundle->delete();

        return redirect()->route('bundles.index')->with('success', 'Paket bundling berhasil dihapus!.');
    }
}
