<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\MitraOrderController;
use App\Http\Controllers\MitraRegistrationController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {

    // Pendaftaran mitra
    Route::get('/daftar-mitra', [MitraRegistrationController::class, 'create'])
        ->name('mitra.register');

    Route::post('/daftar-mitra', [MitraRegistrationController::class, 'store'])
        ->name('mitra.register.store');

    // Keranjang
    Route::get('/keranjang', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/keranjang', [CartController::class, 'store'])
        ->name('cart.store');

    Route::put('/keranjang/{id}', [CartController::class, 'update'])
        ->name('cart.update');

    Route::delete('/keranjang/{id}', [CartController::class, 'destroy'])
        ->name('cart.destroy');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');

    // Pembayaran
    Route::get('/pembayaran/{id}', [PaymentController::class, 'index'])
        ->name('payment.index');

    Route::post('/pembayaran/{id}', [PaymentController::class, 'pay'])
        ->name('payment.pay');

    // Riwayat pesanan konsumen
    Route::get('/riwayat-pesanan', [OrderController::class, 'index'])
        ->name('orders.index');

    Route::get('/riwayat-pesanan/{id}', [OrderController::class, 'show'])
        ->name('orders.show');

    // Pesanan mitra
    Route::get('/mitra/pesanan', [MitraOrderController::class, 'index'])
        ->name('mitra.orders.index');

    Route::get('/mitra/pesanan/{id}', [MitraOrderController::class, 'show'])
        ->name('mitra.orders.show');

    Route::patch('/mitra/pesanan/{id}/status', [MitraOrderController::class, 'updateStatus'])
        ->name('mitra.orders.updateStatus');
});
