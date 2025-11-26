<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/', fn() => redirect()->route('products.index'));
Route::get('/', function () {
    return view('welcome');
});
