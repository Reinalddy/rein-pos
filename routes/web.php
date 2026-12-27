<?php

use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');
Route::inertia('dashboard', 'Dashboard')->name('dashboard');
Route::inertia('barang-stok', 'BarangStok')->name('barang-stok');
Route::inertia('riwayat-transaksi', 'RiwayatTransaksi')->name('riwayat-transaksi');

require __DIR__.'/settings.php';
