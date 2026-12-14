<?php

namespace App\Http\Controllers;

use App\Models\Bundle;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BundleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)

    {
        $search = $request->input('search');
        $kategori = $request->input('kategori');

        $bundles = Bundle::with('products')
            ->when($search, function ($query, $search) {
                return $query->where('nama_bundle', 'like', "%{$search}%")
                    ->orWhere('kode_bundle', 'like', "%{$search}%");
            })
            ->when($kategori, function ($query, $kategori) {
                return $query->where('kategori_kematangan', $kategori);
            })
            ->latest()
            ->paginate(10);

        return view('bundles.index', compact('bundles', 'search', 'kategori'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::all();
        return view('bundles.create', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'kode_bundle' => 'required|unique:bundles,kode_bundle',
            'nama_bundle' => 'required|string|max:255',
            'kategori_kematangan' => 'required|in:mentah,setengah_matang,matang,campuran',
            'deskripsi' => 'nullable|string',
            'harga_bundle' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|max:2048',
            'products' => 'required|array',
            'products.*.id' => 'required|exists:products,id',
            'products.*.qty' => 'required|integer|min:1',
        ]);

        if ($request->hasFile('gambar')) {
            $validatedData['gambar'] = $request->file('gambar')->store('bundles', 'public');
        }

        // $bundle = Bundle::create($validated);
        $bundle = Bundle::create($validatedData);

        $syncData = [];
        foreach ($validatedData['products'] as $product) {
            $syncData[$product['id']] = ['qty' => $product['qty']];
        }
        $bundle->products()->sync($syncData);

        return redirect()->route('bundles.index')->with('success', 'Paket bundling berhasil ditambahkan!.');
    }

    public function show(Bundle $bundle)
    {
        $bundle->load('products');
        return view('bundles.show', compact('bundle'));
    }

    public function edit(Bundle $bundle)
    {
        $products = Product::all();
        $bundle->load('products');
        return view('bundles.edit', compact('bundle', 'products'));
    }

    /**
     * Display the specified resource.
     */
    public function update(Request $request, Bundle $bundle)
    {
        $validated = $request->validate([
            'kode_bundle' => 'required|unique:bundles,kode_bundle,' . $bundle->id,
            'nama_bundle' => 'required|string|max:255',
            'kategori_kematangan' => 'required|in:mentah,setengah_matang,matang,campuran',
            'deskripsi' => 'nullable|string',
            'harga_bundle' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|max:2048',
            'products' => 'required|array',
            'products.*.id' => 'required|exists:products,id',
            'products.*.qty' => 'required|integer|min:1',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('bundles', 'public');
        }

        $bundle->update($validated);

        $syncData = [];
        foreach ($validated['products'] as $product) {
            $syncData[$product['id']] = ['qty' => $product['qty']];
        }
        $bundle->products()->sync($syncData);

        return redirect()->route('bundles.index')->with('success', 'Paket bundling berhasil diperbarui!.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function destroy(Bundle $bundle)
    {
        if ($bundle->gambar) {
            Storage::disk('public')->delete($bundle->gambar);
        }

        $bundle->products()->detach();
        $bundle->delete();

        return redirect()->route('bundles.index')->with('success', 'Paket bundling berhasil dihapus!.');
    }
}
