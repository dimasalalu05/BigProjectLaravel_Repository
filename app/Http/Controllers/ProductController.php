<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Menampilkan daftar produk milik mitra
    public function index()
    {
        $mitra = Auth::user()->mitra;

        if (!$mitra) {
            return redirect()->route('mitra.register');
        }

        $products = $mitra->products()->latest()->paginate(10);

        return view('mitras.products.index', compact('products'));
    }

    // Menampilkan formulir tambah produk
    public function create()
    {
        $mitra = Auth::user()->mitra;

        if (!$mitra) {
            return redirect()->route('mitra.register');
        }

        $categories = Category::orderBy('nama_kategori')->get();

        return view('mitras.products.create', compact('categories'));
    }

    // Menyimpan produk baru
    public function store(Request $request)
    {
        $mitra = Auth::user()->mitra;

        if (!$mitra) {
            return redirect()->route('mitra.register');
        }

        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'tingkat_kematangan' => 'required|in:mentah,setengah_matang,matang',
            'masa_simpan' => 'nullable|string|max:255',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')
                ->store('products', 'public');
        }

        // Produk otomatis menjadi milik mitra yang login
        $mitra->products()->create($validated);

        return redirect()
            ->route('produk-mitra.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }


    // Menampilkan formulir edit produk
    public function edit($id)
    {
        $mitra = Auth::user()->mitra;

        if (!$mitra) {
            return redirect()->route('mitra.register');
        }

        $product = $mitra->products()->findOrFail($id);

        $categories = Category::orderBy('nama_kategori')->get();

        return view('mitras.products.edit', compact('product', 'categories'));
    }

    // Memperbarui produk
    public function update(Request $request, $id)
    {
        $mitra = Auth::user()->mitra;

        if (!$mitra) {
            return redirect()->route('mitra.register');
        }

        $product = $mitra->products()->findOrFail($id);

        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'tingkat_kematangan' => 'required|in:mentah,setengah_matang,matang',
            'masa_simpan' => 'nullable|string|max:255',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama
            if ($product->gambar) {
                Storage::disk('public')->delete($product->gambar);
            }

            $validated['gambar'] = $request->file('gambar')
                ->store('products', 'public');
        }

        $product->update($validated);

        return redirect()
            ->route('produk-mitra.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    // Menghapus produk
    public function destroy($id)
    {
        $mitra = Auth::user()->mitra;

        if (!$mitra) {
            return redirect()->route('mitra.register');
        }

        $product = $mitra->products()->findOrFail($id);

        if ($product->gambar) {
            Storage::disk('public')->delete($product->gambar);
        }

        // Hapus hubungan dengan bundle
        $product->bundles()->detach();

        $product->delete();

        return redirect()
            ->route('produk-mitra.index')
            ->with('success', 'Produk berhasil dihapus!');
    }
}
