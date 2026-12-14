<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BundleController;

Route::get('/', function () {
    return view('welcome');
});


// Bundles routes
Route::middleware(['auth'])->group(function () {
    Route::resource('bundles', BundleController::class);
});