<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\Bundle;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    // Menampilkan halaman checkout
    public function index()
    {
        $cart = Cart::with('items')
            ->where('user_id', Auth::id())
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')
                ->withErrors('Keranjang belanja masih kosong.');
        }

        $items = $cart->items;
        $total = 0;

        // item_type membedakan pencarian produk dan paket sebelum checkout.
        foreach ($items as $item) {
            if ($item->item_type === 'product') {
                $catalogItem = Product::find($item->item_id);
            } else {
                $catalogItem = Bundle::find($item->item_id);
            }

            if (!$catalogItem) {
                return redirect()->route('cart.index')
                    ->withErrors('Ada barang yang sudah tidak tersedia.');
            }

            $item->display_name = $item->item_type === 'product'
                ? $catalogItem->nama_produk
                : $catalogItem->nama_bundle;

            $item->current_price = $item->item_type === 'product'
                ? $catalogItem->harga
                : $catalogItem->harga_bundle;

            $item->available_stock = $catalogItem->stok;

            if ($item->quantity > $catalogItem->stok) {
                return redirect()->route('cart.index')
                    ->withErrors("Stok {$item->display_name} tidak mencukupi.");
            }

            $total += $item->quantity * $item->current_price;
        }

        return view('checkout.index', compact('cart', 'items', 'total'));
    }

    // Membuat pesanan dari keranjang belanja
    public function store(Request $request)
    {
        // Validasi data penerima
        $validated = $request->validate([
            'recipient_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $order = DB::transaction(function () use ($validated) {

            // Ambil keranjang milik pengguna yang sedang login
            $cart = Cart::where('user_id', Auth::id())
                ->lockForUpdate()
                ->first();

            if (!$cart) {
                throw ValidationException::withMessages([
                    'cart' => 'Keranjang belanja tidak ditemukan.',
                ]);
            }

            $cartItems = $cart->items()->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Keranjang belanja masih kosong.',
                ]);
            }

            // Membuat nomor invoice
            $invoice = 'INV-' . now()->format('Ymd') . '-' .
                strtoupper(Str::random(8));

            $subtotal = 0;
            $orderDetails = [];

            // Kunci record katalog dan cek ulang stok untuk menghindari overselling.
            foreach ($cartItems as $cartItem) {

                if ($cartItem->item_type === 'product') {
                    $catalogItem = Product::whereKey($cartItem->item_id)
                        ->lockForUpdate()
                        ->first();
                } elseif ($cartItem->item_type === 'bundle') {
                    $catalogItem = Bundle::whereKey($cartItem->item_id)
                        ->lockForUpdate()
                        ->first();
                } else {
                    $catalogItem = null;
                }

                if (!$catalogItem) {
                    throw ValidationException::withMessages([
                        'cart' => 'Ada barang yang sudah tidak tersedia.',
                    ]);
                }

                if ($cartItem->quantity > $catalogItem->stok) {
                    $namaBarang = $cartItem->item_type === 'product'
                        ? $catalogItem->nama_produk
                        : $catalogItem->nama_bundle;

                    throw ValidationException::withMessages([
                        'cart' => "Stok {$namaBarang} tidak mencukupi.",
                    ]);
                }

                $name = $cartItem->item_type === 'product'
                    ? $catalogItem->nama_produk
                    : $catalogItem->nama_bundle;

                $price = $cartItem->item_type === 'product'
                    ? $catalogItem->harga
                    : $catalogItem->harga_bundle;

                $itemSubtotal = $cartItem->quantity * $price;

                $subtotal += $itemSubtotal;

                $orderDetails[] = [
                    'item_type' => $cartItem->item_type,
                    'item_id' => $catalogItem->id,
                    'item_name' => $name,
                    'quantity' => $cartItem->quantity,
                    'unit_price' => $price,
                    'subtotal' => $itemSubtotal,
                    'mitra_id' => $catalogItem->mitra_id,
                ];

                // Pembelian paket mengurangi stok paket sebagai satu barang jual.
                $catalogItem->decrement('stok', $cartItem->quantity);
            }

            // Ongkos kirim sementara Rp0
            $shippingCost = 0;

            // Simpan pesanan utama
            $order = Order::create([
                'kode_invoice' => $invoice,
                'order_number' => $invoice,
                'user_id' => Auth::id(),

                'nama_pembeli' => $validated['recipient_name'],
                'no_hp' => $validated['phone_number'],
                'alamat_pengiriman' => $validated['shipping_address'],

                'recipient_name' => $validated['recipient_name'],
                'phone_number' => $validated['phone_number'],
                'shipping_address' => $validated['shipping_address'],

                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'total_amount' => $subtotal + $shippingCost,
                'total_harga' => $subtotal + $shippingCost,

                'notes' => $validated['notes'] ?? null,
                'status' => 'pending',
            ]);

            // Simpan detail bertipe product/bundle beserta snapshot harga dan nama.
            foreach ($orderDetails as $detail) {
                $order->items()->create($detail);
            }

            // Kosongkan keranjang
            $cart->items()->delete();

            return $order;
        });

        // return redirect()->route('home')->with(
        //     'success',
        //     'Pesanan berhasil dibuat. Nomor invoice: ' . $order->kode_invoice
        // );

        return redirect()->route('payment.index', $order->id)
            ->with('success', 'Pesanan berhasil dibuat. Silakan lakukan pembayaran.');
    }
}
