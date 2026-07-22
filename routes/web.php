<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Route untuk semua user yang login (Admin & User)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Bisa diakses Admin dan User
    Route::resource('sales', SaleController::class);

});

/*
|--------------------------------------------------------------------------
| Route khusus Admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->group(function () {

    Route::resource('categories', CategoryController::class);

    Route::resource('suppliers', SupplierController::class);

    Route::resource('products', ProductController::class);

    Route::resource('purchases', PurchaseController::class);
    Route::resource('users', App\Http\Controllers\UserController::class);

    Route::get('/laporan/pembelian', [ReportController::class, 'pembelian'])
        ->name('laporan.pembelian');

    Route::get('/laporan/penjualan', [ReportController::class, 'penjualan'])
        ->name('laporan.penjualan');

    Route::get('/laporan/pembelian/pdf', [ReportController::class, 'pembelianPdf'])
        ->name('laporan.pembelian.pdf');

    Route::get('/laporan/penjualan/pdf', [ReportController::class, 'penjualanPdf'])
        ->name('laporan.penjualan.pdf');

});

require __DIR__.'/auth.php';
