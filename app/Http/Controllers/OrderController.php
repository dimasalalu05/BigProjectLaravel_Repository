<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Menampilkan riwayat pesanan konsumen.
     */
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        $orders = Order::where('user_id', $user->getKey())
            ->with('payment')
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    /**
     * Menampilkan detail pesanan konsumen.
     */
    public function show(Request $request, int $id): View
    {
        /** @var User $user */
        $user = $request->user();

        $order = Order::where('user_id', $user->getKey())
            ->with(['items', 'payment'])
            ->findOrFail($id);

        return view('orders.show', compact('order'));
    }
}

