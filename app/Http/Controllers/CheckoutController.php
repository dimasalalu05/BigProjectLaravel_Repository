<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    /**
     * Menampilkan halaman checkout.
     */
    public function index(Request $request): View|RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $cart = Cart::where('user_id', $user->getKey())
            ->where('status', 'aktif')
            ->with('items')
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        $items = $cart->items;
        $subtotal = 0;

        foreach ($items as $item) {
            $modelClass = $this->resolveItemModel(
                $item->item_type
            );

            $product = $modelClass::query()
                ->findOrFail($item->item_id);

            $currentPrice = $this->getItemPrice($product);

            $item->display_name = $this->getItemName($product);
            $item->display_price = $currentPrice;
            $item->display_subtotal = $item->quantity * $currentPrice;

            $subtotal += $item->display_subtotal;
        }

        $shippingCost = 0;
        $total = $subtotal + $shippingCost;

        return view('checkout.index', compact(
            'cart',
            'items',
            'subtotal',
            'shippingCost',
            'total'
        ));
    }

    /**
     * Memproses checkout dan membuat pesanan.
     */
    public function store(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'recipient_name' => 'required|string|max:255',
            'shipping_address' => 'required|string|max:1000',
            'phone_number' => 'required|string|max:20',
            'notes' => 'nullable|string|max:1000',
        ]);

        $order = DB::transaction(function () use ($validated, $user) {

            $cart = Cart::where('user_id', $user->getKey())
                ->where('status', 'aktif')
                ->lockForUpdate()
                ->firstOrFail();

            $items = $cart->items()
                ->lockForUpdate()
                ->get();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Keranjang belanja masih kosong.',
                ]);
            }

            $preparedItems = [];
            $mitraIds = [];
            $subtotal = 0;

            foreach ($items as $cartItem) {
                $modelClass = $this->resolveItemModel(
                    $cartItem->item_type
                );

                $product = $modelClass::query()
                    ->findOrFail($cartItem->item_id);

                $currentPrice = $this->getItemPrice($product);
                $currentStock = $this->getItemStock($product);

                if ($currentStock < $cartItem->quantity) {
                    throw ValidationException::withMessages([
                        'cart' => 'Stok '
                            . $this->getItemName($product)
                            . ' tidak mencukupi.',
                    ]);
                }

                $mitraId = $this->getMitraId($product);

                if (!$mitraId) {
                    throw ValidationException::withMessages([
                        'cart' => 'Identitas mitra barang tidak ditemukan.',
                    ]);
                }

                $mitraIds[] = $mitraId;

                $itemSubtotal = $cartItem->quantity * $currentPrice;
                $subtotal += $itemSubtotal;

                $preparedItems[] = [
                    'item_type' => $cartItem->item_type,
                    'item_id' => $cartItem->item_id,
                    'item_name' => $this->getItemName($product),
                    'quantity' => $cartItem->quantity,
                    'unit_price' => $currentPrice,
                    'subtotal' => $itemSubtotal,
                    'mitra_id' => $mitraId,
                ];
            }

            // Satu checkout hanya boleh dari satu mitra.
            if (count(array_unique($mitraIds)) > 1) {
                throw ValidationException::withMessages([
                    'cart' => 'Checkout hanya dapat dilakukan untuk barang dari satu mitra.',
                ]);
            }

            $shippingCost = 0;
            $total = $subtotal + $shippingCost;

            $order = Order::create([
                'order_number' => 'ORD-' . Str::upper(Str::random(10)),
                'user_id' => $user->getKey(),
                'recipient_name' => $validated['recipient_name'],
                'shipping_address' => $validated['shipping_address'],
                'phone_number' => $validated['phone_number'],
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'total_amount' => $total,
                'order_status' => 'menunggu_diproses',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($preparedItems as $item) {
                $order->items()->create($item);
            }

            // Mengosongkan keranjang setelah pesanan tersimpan.
            $cart->items()->delete();

            return $order;
        });

        return redirect()
            ->route('payment.index', $order->getKey())
            ->with(
                'success',
                'Pesanan berhasil dibuat. Silakan lakukan pembayaran.'
            );
    }

    /**
     * Menentukan model berdasarkan jenis barang.
     *
     * @return class-string<Model>
     */
    private function resolveItemModel(string $type): string
    {
        $models = [
            'product' => \App\Models\Product::class,
            'bundle' => \App\Models\Bundle::class,
        ];

        if (!isset($models[$type]) || !class_exists($models[$type])) {
            throw ValidationException::withMessages([
                'cart' => 'Jenis barang tidak tersedia.',
            ]);
        }

        return $models[$type];
    }

    /**
     * Mengambil harga barang.
     */
    private function getItemPrice(Model $item): float
    {
        $price = $item->price ?? null;

        if (
            $price === null ||
            !is_numeric($price) ||
            $price <= 0
        ) {
            throw ValidationException::withMessages([
                'cart' => 'Harga barang tidak valid.',
            ]);
        }

        return (float) $price;
    }

    /**
     * Mengambil stok barang.
     */
    private function getItemStock(Model $item): int
    {
        if (!isset($item->stock)) {
            throw ValidationException::withMessages([
                'cart' => 'Data stok barang belum tersedia.',
            ]);
        }

        return (int) $item->stock;
    }

    /**
     * Mengambil nama barang.
     */
    private function getItemName(Model $item): string
    {
        return $item->name ?? 'Barang #' . $item->getKey();
    }

    /**
     * Mengambil ID mitra.
     */
    private function getMitraId(Model $item): ?int
    {
        if (!empty($item->mitra_id)) {
            return (int) $item->mitra_id;
        }

        if (method_exists($item, 'mitra')) {
            $mitra = $item->mitra;

            if ($mitra) {
                return (int) $mitra->getKey();
            }
        }

        return null;
    }
}
