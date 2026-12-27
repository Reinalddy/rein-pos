<?php

use App\Http\Controllers\InventoryController;
use App\Http\Controllers\PosController;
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
    Route::inertia('laporan', 'Laporan')->name('laporan');
    Route::inertia('pengeluaran', 'Pengeluaran')->name('pengeluaran');
    Route::inertia('pengaturan', 'Pengaturan')->name('pengaturan');
});

require __DIR__.'/settings.php';
