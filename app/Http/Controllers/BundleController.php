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
    /**
     * Display a listing of the resource.
     */

    public function index(Request $request)
    {
        $mitra = Auth::user()->mitra;

        if (!$mitra) {
            return redirect()->route('mitra.register');
        }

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



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        // $products = Product::all();
        // return view('bundles.create', compact('products'));

        $mitra = Auth::user()->mitra;

        if (!$mitra) {
            return redirect()->route('mitra.register');
        }

        $products = $mitra->products()->get();

        return view('bundles.create', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $mitra = Auth::user()->mitra;

        if (!$mitra) {
            return redirect()->route('mitra.register');
        }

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

        if ($request->hasFile('gambar')) {
            $validatedData['gambar'] = $request->file('gambar')->store('bundles', 'public');
        }

        // Pisahkan data produk dari data bundle
        $products = $validatedData['products'];
        unset($validatedData['products']);

        // Simpan bundle sebagai milik mitra yang login
        $bundle = $mitra->bundles()->create($validatedData);

        // Hubungkan produk dengan bundle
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

    public function show(Bundle $bundle)
    {
        $bundle->load('products');
        return view('bundles.show', compact('bundle'));
    }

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

        $bundle = $mitra->bundles()->with('products')->findOrFail($id);

        $products = $mitra->products()->get();

        return view('bundles.edit', compact('bundle', 'products'));
    }

    /**
     * Display the specified resource.
     */
    public function update(Request $request, $id)
    {

        $mitra = Auth::user()->mitra;

        if (!$mitra) {
            return redirect()->route('mitra.register');
        }

        // Pastikan bundle merupakan milik mitra yang login
        $bundle = $mitra->bundles()->findOrFail($id);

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

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('bundles', 'public');
        }

        $products = $validated['products'];
        unset($validated['products']);

        $bundle->update($validated);

        $syncData = [];

        // foreach ($validated['products'] as $product) {
        //     $syncData[$product['id']] = ['qty' => $product['qty']];
        // }

        foreach ($products as $product) {
            $syncData[$product['id']] = [
                'qty' => $product['qty']
            ];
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
