<?php

use App\Http\Controllers\Product\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
})->name('home');

// Resource route for products (create all CRUD routes)
Route::resource('products', ProductController::class);
