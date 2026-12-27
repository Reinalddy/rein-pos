<?php

use App\Http\Controllers\InventoryController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');

    Route::get('barang-stok', [InventoryController::class, 'index'])->name('barang-stok');
    Route::post('barang-stok', [InventoryController::class, 'store'])->name('barang-stok.store');
    Route::put('barang-stok/{product}', [InventoryController::class, 'update'])->name('barang-stok.update');
    Route::delete('barang-stok/{product}', [InventoryController::class, 'destroy'])->name('barang-stok.destroy');

    Route::inertia('riwayat-transaksi', 'RiwayatTransaksi')->name('riwayat-transaksi');
    Route::inertia('laporan', 'Laporan')->name('laporan');
    Route::inertia('pengeluaran', 'Pengeluaran')->name('pengeluaran');
    Route::inertia('pengaturan', 'Pengaturan')->name('pengaturan');
});

require __DIR__.'/settings.php';
