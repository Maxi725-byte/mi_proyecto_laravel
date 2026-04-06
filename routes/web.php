<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;

// 1. RUTA PÚBLICA: El buscador de facturas (Home)
Route::get('/', [OrderController::class, 'searchForm'])->name('home');
Route::get('/search', [OrderController::class, 'search'])->name('order.search');

// 2. RUTA TEMPORAL: Para entrar como Admin sin formulario de Login
// Entra a: localhost/mi_proyecto_laravel/public/login-admin
Route::get('/login-admin', function () {
    Auth::loginUsingId(1); // Loguea al usuario que creamos con el Seeder
    return redirect()->route('dashboard');
});

// 3. RUTAS PROTEGIDAS: Solo para usuarios registrados
Route::middleware(['auth'])->group(function () {
    
    // Vista principal del Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Gestión de Usuarios
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');

    // Gestión de Órdenes
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    
    // Borrado Lógico y Archivo
    Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');
    Route::get('/archived-orders', [OrderController::class, 'archived'])->name('orders.archived');
    Route::post('/orders/{id}/restore', [OrderController::class, 'restore'])->name('orders.restore');

    // Cerrar Sesión
    Route::post('/logout', function () {
        Auth::logout();
        return redirect('/');
    })->name('logout');
});