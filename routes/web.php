<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

use App\Http\Controllers\ProductController;
use App\Http\Controllers\PaymentController;
// use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class,'index'])->name('home');
Route::get('/product/{id}', [ProductController::class,'show'])->name('product.show');

Route::post('/checkout/{id}', [PaymentController::class,'checkout'])->name('checkout');
Route::post('/verify', [PaymentController::class,'verifyTransaction'])->name('verify.transaction');
