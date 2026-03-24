<?php

declare(strict_types=1);

use App\Packages\Order\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::post('orders', [OrderController::class, 'store'])->middleware('throttle:orders-store');
Route::get('orders', [OrderController::class, 'index']);
Route::get('orders/{id}', [OrderController::class, 'show'])->where('id', '[0-9]+');
Route::patch('orders/{id}/status', [OrderController::class, 'updateStatus'])->where('id', '[0-9]+');
