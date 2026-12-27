<?php

use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StoreSettingController;
use App\Http\Controllers\TransactionHistoryController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [PosController::class, 'index'])->name('dashboard');
    Route::post('dashboard/checkout', [PosController::class, 'store'])->name('pos.checkout');

    Route::get('barang-stok', [InventoryController::class, 'index'])->name('barang-stok');
    Route::post('barang-stok', [InventoryController::class, 'store'])->name('barang-stok.store');
    Route::put('barang-stok/{product}', [InventoryController::class, 'update'])->name('barang-stok.update');
    Route::delete('barang-stok/{product}', [InventoryController::class, 'destroy'])->name('barang-stok.destroy');

    Route::get('riwayat-transaksi', [TransactionHistoryController::class, 'index'])->name('riwayat-transaksi');

    Route::get('laporan', [ReportController::class, 'index'])->name('laporan');

    Route::get('pengeluaran', [ExpenseController::class, 'index'])->name('pengeluaran');
    Route::post('pengeluaran', [ExpenseController::class, 'store'])->name('pengeluaran.store');
    Route::put('pengeluaran/{expense}', [ExpenseController::class, 'update'])->name('pengeluaran.update');
    Route::delete('pengeluaran/{expense}', [ExpenseController::class, 'destroy'])->name('pengeluaran.destroy');

    Route::get('pengaturan', [StoreSettingController::class, 'index'])->name('pengaturan');
    Route::put('pengaturan/profile', [StoreSettingController::class, 'updateProfile'])->name('pengaturan.profile');
    Route::put('pengaturan/tax', [StoreSettingController::class, 'updateTax'])->name('pengaturan.tax');
    Route::put('pengaturan/document', [StoreSettingController::class, 'updateDocument'])->name('pengaturan.document');
    Route::put('pengaturan/printer', [StoreSettingController::class, 'updatePrinter'])->name('pengaturan.printer');
});

require __DIR__.'/settings.php';
