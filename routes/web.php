<?php

use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
    Route::inertia('barang-stok', 'BarangStok')->name('barang-stok');
    Route::inertia('riwayat-transaksi', 'RiwayatTransaksi')->name('riwayat-transaksi');
    Route::inertia('laporan', 'Laporan')->name('laporan');
    Route::inertia('pengeluaran', 'Pengeluaran')->name('pengeluaran');
    Route::inertia('pengaturan', 'Pengaturan')->name('pengaturan');
});

require __DIR__.'/settings.php';
