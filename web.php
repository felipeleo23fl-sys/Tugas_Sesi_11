<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContohController;
use App\Http\Controllers\ProductsController;

Route::get('/', function () {
    return 'ini route utama';
});

Route::get('/products', function () {
    return 'ini route products';
});


Route::get('/cart', function () {
    return 'ini route cart';
});


Route::get('/checkout', function () {
    return 'ini route checkout';
});

Route::get('/contoh', [ContohController:: class, 'index']);
Route::resource('products-resource', ProductsController::class);