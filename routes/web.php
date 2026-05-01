<?php

use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store']);
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/buildings', [DashboardController::class, 'buildings'])->name('buildings.index');
    Route::get('/flats', [DashboardController::class, 'flats'])->name('flats.index');
    Route::get('/tenants', [DashboardController::class, 'tenants'])->name('tenants.index');
    Route::get('/bills', [DashboardController::class, 'bills'])->name('bills.index');
    Route::get('/payments', [DashboardController::class, 'payments'])->name('payments.index');
});
