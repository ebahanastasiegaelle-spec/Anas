<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 🏠 Home
Route::get('/', function () {
    return view('welcome');
});

// 🔐 AUTH GROUP (PROPRE)
Route::middleware(['auth'])->group(function () {

    // 📊 Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // 👤 Profile
    Route::get('/profile', function () {
        return view('profile.edit');
    })->name('profile.edit');

    // 📦 Produits
    Route::resource('products', ProductController::class);

    // 📦 Stock In
    Route::post('/stock/in/{id}', [StockController::class, 'stockIn'])
        ->name('stock.in');

    // 📦 Stock Out
    Route::post('/stock/out/{id}', [StockController::class, 'stockOut'])
        ->name('stock.out');

    // 📊 Report
    Route::get('/report', [ReportController::class, 'index'])
        ->name('report');

});

// 🔐 Auth Breeze
require __DIR__.'/auth.php';