<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BundleController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', function () {
    return redirect()->route('bundles.index');

});

Route::resource('bundles', BundleController::class);

