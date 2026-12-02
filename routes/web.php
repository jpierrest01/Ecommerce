<?php

use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Tienda pública (storefront)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/producto/{product:slug}', [ProductController::class, 'show'])->name('products.show');

/*
|--------------------------------------------------------------------------
| Carrito de compras (basado en sesión, no requiere autenticación)
|--------------------------------------------------------------------------
*/

Route::get('/carrito', [CartController::class, 'index'])->name('cart.index');
Route::post('/carrito/{product}', [CartController::class, 'store'])->name('cart.store');
Route::patch('/carrito/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/carrito/{product}', [CartController::class, 'destroy'])->name('cart.destroy');

/*
|--------------------------------------------------------------------------
| Checkout, registro automático y pagos con Stripe (Test/Dev)
|--------------------------------------------------------------------------
*/

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

Route::get('/pago/exito', [PaymentController::class, 'success'])->name('pago.exito');
Route::get('/pago/cancelado/{order}', [PaymentController::class, 'cancelled'])->name('pago.cancelado');

Route::middleware('auth')->get('/gracias/{order}', [OrderController::class, 'receipt'])->name('gracias');

/*
|--------------------------------------------------------------------------
| Autenticación (sesiones propias de Laravel)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store']);
});

Route::middleware('auth')->post('/logout', [AuthController::class, 'destroy'])->name('logout');

/*
|--------------------------------------------------------------------------
| Panel de administración
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/productos', [AdminProductController::class, 'index'])->name('productos.index');
    Route::get('/productos/crear', [AdminProductController::class, 'create'])->name('productos.create');
    Route::post('/productos', [AdminProductController::class, 'store'])->name('productos.store');
    Route::get('/productos/{product}/editar', [AdminProductController::class, 'edit'])->name('productos.edit');
    Route::put('/productos/{product}', [AdminProductController::class, 'update'])->name('productos.update');
    Route::delete('/productos/{product}', [AdminProductController::class, 'destroy'])->name('productos.destroy');

    Route::get('/ordenes', [AdminOrderController::class, 'index'])->name('ordenes.index');
    Route::get('/ordenes/{order}', [AdminOrderController::class, 'show'])->name('ordenes.show');
    Route::put('/ordenes/{order}', [AdminOrderController::class, 'update'])->name('ordenes.update');
});
