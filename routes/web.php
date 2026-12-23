<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BundleController;
// use App\Http\Controllers\MitraController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MitraRegistrationController;
use App\Http\Controllers\DashboardMitraController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\OrderController;

use App\Models\Bundle;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

// Halaman utama menampilkan produk, kategori, dan paket bundling
Route::get('/', function (Request $request) {
    $products = Product::with(['mitra', 'category'])
        ->when($request->filled('cari'), function ($query) use ($request) {
            $query->where('nama_produk', 'like', '%' . $request->cari . '%');
        })
        ->when($request->filled('kategori'), function ($query) use ($request) {
            $query->where('category_id', $request->kategori);
        })
        ->latest()
        ->get();

    $categories = Category::orderBy('nama_kategori')->get();

    $bundles = Bundle::with(['products', 'mitra'])
        ->latest()
        ->get();

    return view('home', compact('products', 'categories', 'bundles'));
})->name('home');

// CRUD data Mitra
// Route::resource('mitras', MitraController::class);

// Registrasi akun
Route::get('/register', [AuthController::class, 'register'])
    ->name('register');

Route::post('/register', [AuthController::class, 'storeRegister'])
    ->name('register.store');

// Login akun
Route::get('/login', [AuthController::class, 'login'])
    ->name('login');

Route::post('/login', [AuthController::class, 'storeLogin'])
    ->name('login.store');

// Logout akun
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// Route yang hanya bisa diakses setelah login
Route::middleware('auth')->group(function () {

    // Halaman daftar, detail, tambah, ubah, dan hapus paket milik Mitra login.
    Route::resource('bundles', BundleController::class);

    // Pendaftaran Mitra
    Route::get('/daftar-mitra', [MitraRegistrationController::class, 'create'])
        ->name('mitra.register');

    Route::post('/daftar-mitra', [MitraRegistrationController::class, 'store'])
        ->name('mitra.register.store');

    // Dashboard Mitra
    Route::get('/dashboard-mitra', [DashboardMitraController::class, 'index'])
        ->name('mitra.dashboard');

    // CRUD produk milik Mitra
    Route::resource('produk-mitra', ProductController::class)
        ->except(['show']);

    // CRUD kategori produk
    Route::resource('categories', CategoryController::class)
        ->except(['show']);

    // Mengelola keranjang belanja
    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang', [CartController::class, 'store'])->name('cart.store');
    Route::put('/keranjang/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/{cartItem}', [CartController::class, 'destroy'])->name('cart.destroy');

    // Proses checkout dan membuat pesanan
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // Halaman dan proses pembayaran
    Route::get('/pesanan/{id}/pembayaran', [PaymentController::class, 'index'])
        ->name('payment.index');

    Route::post('/pesanan/{id}/pembayaran', [PaymentController::class, 'pay'])
        ->name('payment.pay');

    // Melihat daftar dan detail pesanan
    Route::get('/pesanan', [OrderController::class, 'index'])
        ->name('orders.index');

    Route::get('/pesanan/{id}', [OrderController::class, 'show'])
        ->name('orders.show');
});
