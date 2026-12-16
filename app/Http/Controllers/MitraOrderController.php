<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MitraOrderController extends Controller
{
    /**
     * Menampilkan daftar pesanan yang memiliki item milik mitra login.
     */
    public function index(Request $request): View|RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $mitra = $user->mitra;

        if (!$mitra) {
            return redirect()
                ->route('mitra.register')
                ->with('error', 'Silakan daftar menjadi mitra terlebih dahulu.');
        }

        $orders = Order::whereHas('items', function ($query) use ($mitra) {
                $query->where('mitra_id', $mitra->id);
            })
            ->with([
                'user',
                'payment',
                'items' => function ($query) use ($mitra) {
                    $query->where('mitra_id', $mitra->id);
                },
            ])
            ->latest()
            ->paginate(10);

        return view('mitra.orders.index', compact('orders'));
    }

    /**
     * Menampilkan detail pesanan milik mitra.
     */
    public function show(Request $request, int $id): View|RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $mitra = $user->mitra;

        if (!$mitra) {
            return redirect()
                ->route('mitra.register')
                ->with('error', 'Silakan daftar menjadi mitra terlebih dahulu.');
        }

        $order = Order::whereHas('items', function ($query) use ($mitra) {
                $query->where('mitra_id', $mitra->id);
            })
            ->with([
                'user',
                'payment',
                'items' => function ($query) use ($mitra) {
                    $query->where('mitra_id', $mitra->id);
                },
            ])
            ->findOrFail($id);

        return view('mitra.orders.show', compact('order'));
    }

    /**
     * Memperbarui status pesanan milik mitra.
     */
    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $mitra = $user->mitra;

        if (!$mitra) {
            return redirect()
                ->route('mitra.register')
                ->with('error', 'Silakan daftar menjadi mitra terlebih dahulu.');
        }

        $validated = $request->validate([
            'order_status' => [
                'required',
                Rule::in([
                    'menunggu_diproses',
                    'diproses',
                    'dikirim',
                    'selesai',
                ]),
            ],
        ], [
            'order_status.required' => 'Status pesanan wajib dipilih.',
            'order_status.in' => 'Status pesanan tidak valid.',
        ]);

        DB::transaction(function () use ($id, $mitra, $validated) {

            // Pastikan pesanan memiliki item milik mitra yang sedang login.
            $order = Order::whereHas('items', function ($query) use ($mitra) {
                    $query->where('mitra_id', $mitra->id);
                })
                ->lockForUpdate()
                ->findOrFail($id);

            $order->update([
                'order_status' => $validated['order_status'],
            ]);
        });

        return redirect()
            ->route('mitra.orders.show', $id)
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
