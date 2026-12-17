<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * Menampilkan halaman pembayaran.
     */
    public function index(Request $request, int $id): View
    {
        /** @var User $user */
        $user = $request->user();

        $order = Order::where('user_id', $user->getKey())
            ->with(['items', 'payment'])
            ->findOrFail($id);

        return view('payment.index', compact('order'));
    }

    /**
     * Memproses simulasi pembayaran.
     */
    public function pay(Request $request, int $id): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'payment_method' => [
                'required',
                'in:qris,transfer_bank,e_wallet',
            ],
        ], [
            'payment_method.required' => 'Silakan pilih metode pembayaran.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
        ]);

        $order = Order::where('user_id', $user->getKey())
            ->findOrFail($id);

        $orderId = $order->getKey();
        $paymentMethod = $validated['payment_method'];

        DB::transaction(function () use ($orderId, $paymentMethod) {
            $order = Order::whereKey($orderId)
                ->lockForUpdate()
                ->firstOrFail();

            $payment = Payment::where('order_id', $order->getKey())
                ->lockForUpdate()
                ->first();

            // Mencegah pembayaran ulang.
            if ($payment && $payment->payment_status === 'berhasil') {
                return;
            }

            if (!$payment) {
                $payment = new Payment();
                $payment->order_id = $order->getKey();
            }

            // Simulasi pembayaran langsung berhasil.
            $payment->payment_method = $paymentMethod;
            $payment->amount = $order->total_amount;
            $payment->payment_status = 'berhasil';
            $payment->transaction_code = 'TRX-' . Str::upper(Str::random(12));
            $payment->paid_at = now();

            $payment->save();

            // Ubah status pesanan setelah pembayaran berhasil.
            $order->status = 'diproses';
            $order->save();
        });

        return redirect()
            ->route('orders.show', $orderId)
            ->with('success', 'Pembayaran berhasil disimulasikan!');
    }
}
