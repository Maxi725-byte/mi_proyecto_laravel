<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

// 1. Buscador Público
Route::get('/', [OrderController::class, 'searchForm'])->name('login');
Route::get('/search', [OrderController::class, 'search'])->name('order.search');

// 2. El Dashboard (La pieza que faltaba)
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// 3. Gestión de Órdenes
Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::post('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');