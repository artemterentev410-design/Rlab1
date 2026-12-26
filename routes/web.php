<?php

use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/orders');
Route::get('/orders/{order}/attachment', [OrderController::class, 'attachment'])->name('orders.attachment');
Route::resource('orders', OrderController::class);
