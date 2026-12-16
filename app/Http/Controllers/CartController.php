<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CartController extends Controller
{
    /**
     * Menentukan model produk atau bundling.
     */
    private function resolveItem(string $type, int $id): Model
    {
        $models = [
            'product' => \App\Models\Product::class,
            'bundle' => \App\Models\Bundle::class,
        ];

        if (!isset($models[$type]) || !class_exists($models[$type])) {
            throw ValidationException::withMessages([
                'item_type' => 'Jenis barang tidak tersedia.',
            ]);
        }

        $model = $models[$type];

        return $model::query()->findOrFail($id);
    }

    /**
     * Mengambil harga barang.
     */
    private function getItemPrice(Model $item): float
    {
        $price = $item->price ?? null;

        if ($price === null || !is_numeric($price) || $price <= 0) {
            throw ValidationException::withMessages([
                'item_id' => 'Harga barang tidak valid.',
            ]);
        }

        return (float) $price;
    }

    /**
     * Memeriksa ketersediaan stok.
     */
    private function checkStock(Model $item, int $quantity): void
    {
        if (!isset($item->stock)) {
            throw ValidationException::withMessages([
                'quantity' => 'Data stok barang belum tersedia.',
            ]);
        }

        if ((int) $item->stock < $quantity) {
            throw ValidationException::withMessages([
                'quantity' => 'Stok barang tidak mencukupi.',
            ]);
        }
    }

    /**
     * Menampilkan keranjang.
     */
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        $cart = Cart::firstOrCreate(
            ['user_id' => $user->getKey()],
            ['status' => 'aktif']
        );

        $items = $cart->items;

        foreach ($items as $item) {
            $catalogItem = $this->resolveItem(
                $item->item_type,
                (int) $item->item_id
            );

            $item->setAttribute(
                'display_name',
                $catalogItem->name ?? 'Barang'
            );
        }

        $total = $items->sum(
            fn ($item) => $item->subtotal
        );

        return view('cart.index', compact(
            'cart',
            'items',
            'total'
        ));
    }

    /**
     * Menambahkan produk atau bundling.
     */
    public function store(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'item_type' => 'required|in:product,bundle',
            'item_id' => 'required|integer|min:1',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Cart::firstOrCreate(
            ['user_id' => $user->getKey()],
            ['status' => 'aktif']
        );

        DB::transaction(function () use ($validated, $cart) {
            $item = $this->resolveItem(
                $validated['item_type'],
                (int) $validated['item_id']
            );

            $price = $this->getItemPrice($item);

            $cartItem = $cart->items()
                ->where('item_type', $validated['item_type'])
                ->where('item_id', $validated['item_id'])
                ->lockForUpdate()
                ->first();

            $newQuantity = (int) $validated['quantity']
                + ($cartItem?->quantity ?? 0);

            $this->checkStock($item, $newQuantity);

            if ($cartItem) {
                $cartItem->update([
                    'quantity' => $newQuantity,
                    'unit_price' => $price,
                ]);
            } else {
                $cart->items()->create([
                    'item_type' => $validated['item_type'],
                    'item_id' => $validated['item_id'],
                    'quantity' => $validated['quantity'],
                    'unit_price' => $price,
                ]);
            }
        });

        return redirect()
            ->route('cart.index')
            ->with('success', 'Barang berhasil ditambahkan ke keranjang.');
    }

    /**
     * Mengubah jumlah barang.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($id, $validated, $user) {
            $cart = Cart::where('user_id', $user->getKey())
                ->firstOrFail();

            $cartItem = $cart->items()
                ->lockForUpdate()
                ->findOrFail($id);

            $product = $this->resolveItem(
                $cartItem->item_type,
                (int) $cartItem->item_id
            );

            $this->checkStock(
                $product,
                (int) $validated['quantity']
            );

            $cartItem->update([
                'quantity' => $validated['quantity'],
            ]);
        });

        return redirect()
            ->route('cart.index')
            ->with('success', 'Jumlah barang berhasil diperbarui.');
    }

    /**
     * Menghapus barang dari keranjang.
     */
    public function destroy(Request $request, int $id): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $cart = Cart::where('user_id', $user->getKey())
            ->firstOrFail();

        $item = $cart->items()->findOrFail($id);

        $item->delete();

        return redirect()
            ->route('cart.index')
            ->with('success', 'Barang berhasil dihapus dari keranjang.');
    }
}
