<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PublicDashboardController;
use App\Http\Controllers\Admin\GameController;
use App\Http\Controllers\Admin\PaymentMethodController;
use App\Http\Controllers\Admin\TopupController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\PurchaseController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicDashboardController::class, 'index'])->name('public.index');
Route::get('/game/{slug}', [PublicDashboardController::class, 'showGame'])->name('public.game');
Route::get('/buy/{topupId}', [PublicDashboardController::class, 'buy'])->name('public.buy');

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Dashboard (Admin & User)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    // Games
    Route::get('/games', [GameController::class, 'index'])->name('games.index');
    Route::get('/games/create', [GameController::class, 'create'])->name('games.create');
    Route::post('/games/store', [GameController::class, 'store'])->name('games.store');
    Route::get('/games/{game}/edit', [GameController::class, 'edit'])->name('games.edit');
    Route::put('/games/{game}', [GameController::class, 'update'])->name('games.update');
    Route::delete('/games/{game}', [GameController::class, 'destroy'])->name('games.destroy');

    // Topups
    Route::get('/topups', [TopupController::class, 'index'])->name('topups.index');
    Route::get('/topups/create', [TopupController::class, 'create'])->name('topups.create');
    Route::post('/topups/store', [TopupController::class, 'store'])->name('topups.store');
    Route::get('/topups/{topup}/edit', [TopupController::class, 'edit'])->name('topups.edit');
    Route::put('/topups/{topup}', [TopupController::class, 'update'])->name('topups.update');
    Route::delete('/topups/{topup}', [TopupController::class, 'destroy'])->name('topups.destroy');

    // Payment Methods
    Route::get('/payment-methods', [PaymentMethodController::class, 'index'])->name('payment-methods.index');
    Route::get('/payment-methods/create', [PaymentMethodController::class, 'create'])->name('payment-methods.create');
    Route::post('/payment-methods/store', [PaymentMethodController::class, 'store'])->name('payment-methods.store');
    Route::get('/payment-methods/{paymentMethod}/edit', [PaymentMethodController::class, 'edit'])->name('payment-methods.edit');
    Route::put('/payment-methods/{paymentMethod}', [PaymentMethodController::class, 'update'])->name('payment-methods.update');
    Route::delete('/payment-methods/{paymentMethod}', [PaymentMethodController::class, 'destroy'])->name('payment-methods.destroy');

    // Transactions
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
});

/*
|--------------------------------------------------------------------------
| User Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'user'])->prefix('user')->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('user.profile.show');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('user.profile.update');

    // Purchase
    Route::get('/purchase/{game}', [PurchaseController::class, 'showForm'])->name('user.purchase.form');
    Route::post('/purchase/{game}/process', [PurchaseController::class, 'process'])->name('user.purchase.process');
    Route::get('/history', [PurchaseController::class, 'history'])->name('user.history');
});
