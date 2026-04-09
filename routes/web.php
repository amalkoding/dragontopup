<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\TopupPackageController;
use App\Http\Controllers\TopupHistoryController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\DuitkuController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::get('/', [GuestController::class, 'index'])->name('home');
Route::get('/topup', [GuestController::class, 'topup'])->name('topup');
Route::post('/topup', [GuestController::class, 'storeTopup'])->name('topup.store');
Route::get('/status', [GuestController::class, 'status'])->name('status');
Route::post('callback/payment', [DuitkuController::class, 'paymentCallback']);

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('/users', UserController::class)->except(['show']);
    Route::resource('topup-packages', TopupPackageController::class);
    Route::resource('topup-histories', TopupHistoryController::class);
});
