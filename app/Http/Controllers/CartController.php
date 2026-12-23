<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\Bundle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    // Keranjang menyimpan item_type/item_id, jadi tipe menentukan tabel pencarian.
    private function resolveItem(string $type, int $id)
    {
        if ($type === 'product') {
            return Product::findOrFail($id);
        }

        if ($type === 'bundle') {
            return Bundle::findOrFail($id);
        }

        abort(404);
    }

    // Seragamkan nama produk dan paket untuk ditampilkan di keranjang.
    private function getItemName($item, string $type): string
    {
        return $type === 'product'
            ? $item->nama_produk
            : $item->nama_bundle;
    }

    // Ambil harga dari kolom yang sesuai dengan tipe item di katalog.
    private function getItemPrice($item, string $type): int
    {
        return $type === 'product'
            ? $item->harga
            : $item->harga_bundle;
    }

    // Menampilkan isi keranjang pengguna
    public function index()
    {
        // Membuat keranjang jika pengguna belum memilikinya
        $cart = Cart::firstOrCreate([
            'user_id' => Auth::id(),
        ], [
            'status' => 'aktif',
        ]);

        $items = $cart->items;

        // Lengkapi setiap baris keranjang dengan data tampilan dari katalog.
        foreach ($items as $cartItem) {
            $catalogItem = $this->resolveItem(
                $cartItem->item_type,
                $cartItem->item_id
            );

            $cartItem->display_name = $this->getItemName(
                $catalogItem,
                $cartItem->item_type
            );

            $cartItem->display_price = $this->getItemPrice(
                $catalogItem,
                $cartItem->item_type
            );

            $cartItem->display_subtotal =
                $cartItem->quantity * $cartItem->unit_price;
        }

        // Menghitung total belanja
        $total = $items->sum('display_subtotal');

        return view('cart.index', compact(
            'cart',
            'items',
            'total'
        ));
    }

    // Menambahkan barang ke keranjang
    public function store(Request $request)
    {
        // Memeriksa data barang yang dikirim
        $validated = $request->validate([
            'item_type' => 'required|in:product,bundle',
            'item_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($validated) {

            $item = $this->resolveItem(
                $validated['item_type'],
                $validated['item_id']
            );

            // Mengambil atau membuat keranjang pengguna
            $cart = Cart::firstOrCreate([
                'user_id' => Auth::id(),
            ], [
                'status' => 'aktif',
            ]);

            // Memeriksa apakah barang sudah ada di keranjang
            $cartItem = CartItem::where('cart_id', $cart->id)
                ->where('item_type', $validated['item_type'])
                ->where('item_id', $validated['item_id'])
                ->lockForUpdate()
                ->first();

            // Menghitung jumlah barang setelah ditambahkan
            $newQuantity = $validated['quantity']
                + ($cartItem?->quantity ?? 0);

            // Stok paket diperiksa dari stok bundle, bukan stok tiap komponennya.
            if ($newQuantity > $item->stok) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'quantity' => 'Stok barang tidak mencukupi.',
                ]);
            }

            // Memastikan barang sudah terhubung dengan Mitra
            if ($item->mitra_id === null) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'item_id' => 'Barang ini belum terhubung dengan Mitra.',
                ]);
            }

            // Memperbarui jumlah barang jika sudah ada
            if ($cartItem) {
                $cartItem->update([
                    'quantity' => $newQuantity,
                    'unit_price' => $this->getItemPrice(
                        $item,
                        $validated['item_type']
                    ),
                ]);
            } else {
                // Menambahkan barang baru ke keranjang
                $cart->items()->create([
                    'item_type' => $validated['item_type'],
                    'item_id' => $item->id,
                    'quantity' => $validated['quantity'],
                    'unit_price' => $this->getItemPrice(
                        $item,
                        $validated['item_type']
                    ),
                ]);
            }
        });

        return redirect()
            ->route('cart.index')
            ->with('success', 'Barang berhasil ditambahkan ke keranjangh.');
    }

    // Mengubah jumlah barang di keranjang
    public function update(Request $request, CartItem $cartItem)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        // Memastikan keranjang milik pengguna yang login
        $cart = Cart::where('user_id', Auth::id())->firstOrFail();

        abort_unless($cartItem->cart_id === $cart->id, 403);

        $item = $this->resolveItem(
            $cartItem->item_type,
            $cartItem->item_id
        );

        // Memeriksa apakah stok masih mencukupi
        if ($validated['quantity'] > $item->stok) {
            return back()->withErrors([
                'quantity' => 'Stok barang tidak mencukupi.',
            ]);
        }

        $cartItem->update([
            'quantity' => $validated['quantity'],
        ]);

        return back()->with('success', 'Jumlah barang berhasil diperbarui.');
    }

    // Menghapus barang dari keranjang
    public function destroy(CartItem $cartItem)
    {
        // Memastikan keranjang milik pengguna yang login
        $cart = Cart::where('user_id', Auth::id())->firstOrFail();

        abort_unless($cartItem->cart_id === $cart->id, 403);

        $cartItem->delete();

        return back()->with('success', 'Barang berhasil dihapus dari keranjang.');
    }
}
