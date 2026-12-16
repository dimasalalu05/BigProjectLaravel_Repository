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

    private function getItemName($item, string $type): string
    {
        return $type === 'product'
            ? $item->nama_produk
            : $item->nama_bundle;
    }

    private function getItemPrice($item, string $type): int
    {
        return $type === 'product'
            ? $item->harga
            : $item->harga_bundle;
    }

    public function index()
    {
        $cart = Cart::firstOrCreate([
            'user_id' => Auth::id(),
        ], [
            'status' => 'aktif',
        ]);

        $items = $cart->items;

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

        $total = $items->sum('display_subtotal');

        return view('cart.index', compact(
            'cart',
            'items',
            'total'
        ));
    }

    public function store(Request $request)
    {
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

            $cart = Cart::firstOrCreate([
                'user_id' => Auth::id(),
            ], [
                'status' => 'aktif',
            ]);

            $cartItem = CartItem::where('cart_id', $cart->id)
                ->where('item_type', $validated['item_type'])
                ->where('item_id', $validated['item_id'])
                ->lockForUpdate()
                ->first();

            $newQuantity = $validated['quantity']
                + ($cartItem?->quantity ?? 0);

            if ($newQuantity > $item->stok) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'quantity' => 'Stok barang tidak mencukupi.',
                ]);
            }

            if ($item->mitra_id === null) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'item_id' => 'Barang ini belum terhubung dengan Mitra.',
                ]);
            }

            if ($cartItem) {
                $cartItem->update([
                    'quantity' => $newQuantity,
                    'unit_price' => $this->getItemPrice(
                        $item,
                        $validated['item_type']
                    ),
                ]);
            } else {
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
            ->with('success', 'Barang berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Cart::where('user_id', Auth::id())->firstOrFail();

        abort_unless($cartItem->cart_id === $cart->id, 403);

        $item = $this->resolveItem(
            $cartItem->item_type,
            $cartItem->item_id
        );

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

    public function destroy(CartItem $cartItem)
    {
        $cart = Cart::where('user_id', Auth::id())->firstOrFail();

        abort_unless($cartItem->cart_id === $cart->id, 403);

        $cartItem->delete();

        return back()->with('success', 'Barang berhasil dihapus dari keranjang.');
    }
}
