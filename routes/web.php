<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\ViewController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ViewController::class, 'index'])->name('home');
Route::get('/contact', [ViewController::class, 'contact'])->name('contact');
Route::get('/booking', [ViewController::class, 'booking'])->name('booking');
Route::get('/about', [ViewController::class, 'aboutUs'])->name('aboutUs');
Route::get('/museum', [ViewController::class, 'museum'])->name('museum');

Route::prefix('shop')->name('shop.')->group(function () {
    Route::get('/', [ShopController::class, 'index'])->name('index');
    Route::get('/{slug}', [ShopController::class, 'show'])->name('show');
});

Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add/{product}', [CartController::class, 'add'])->name('add');
    Route::patch('/item/{item}', [CartController::class, 'update'])->name('update');
    Route::delete('/item/{item}', [CartController::class, 'destroy'])->name('destroy');
});

Route::prefix('checkout')->name('checkout.')->group(function () {
    Route::get('/', [CheckoutController::class, 'show'])->name('show');
    Route::post('/', [CheckoutController::class, 'store'])->name('store');
    Route::get('/confirmacion/{order}', [CheckoutController::class, 'confirmation'])->name('confirmation');
});

Route::middleware('guest')->group(function () {
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::prefix('cuenta')->name('account.')->group(function () {
        Route::get('/', [AccountController::class, 'edit'])->name('edit');
        Route::patch('/', [AccountController::class, 'update'])->name('update');
        Route::patch('/password', [AccountController::class, 'updatePassword'])->name('password');
        Route::delete('/', [AccountController::class, 'destroy'])->name('destroy');
        Route::get('/pedidos', [AccountController::class, 'orders'])->name('orders');
    });
});

Route::prefix('track')->name('track.')->group(function () {
    Route::post('/event', [TrackingController::class, 'store'])->name('event');
    Route::post('/heartbeat', [TrackingController::class, 'heartbeat'])->name('heartbeat');
});

Route::get('/usuario/login', [ViewController::class, 'usuarioLogin'])->name('usuario.login');
