<?php

use App\Http\Controllers\BranchController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StoreSettingController;
use App\Http\Controllers\TransactionHistoryController;
use App\Http\Controllers\UserRbacController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('branches/switch', [BranchController::class, 'switch'])->name('branches.switch');

    Route::middleware('permission:pos.access')->group(function () {
        Route::get('dashboard', [PosController::class, 'index'])->name('dashboard');
        Route::post('dashboard/checkout', [PosController::class, 'store'])->name('pos.checkout');
    });

    Route::middleware('permission:inventory.manage')->group(function () {
        Route::get('barang-stok', [InventoryController::class, 'index'])->name('barang-stok');
        Route::post('barang-stok', [InventoryController::class, 'store'])->name('barang-stok.store');
        Route::put('barang-stok/{product}', [InventoryController::class, 'update'])->name('barang-stok.update');
        Route::delete('barang-stok/{product}', [InventoryController::class, 'destroy'])->name('barang-stok.destroy');
    });

    Route::middleware('permission:transactions.view')->group(function () {
        Route::get('riwayat-transaksi', [TransactionHistoryController::class, 'index'])->name('riwayat-transaksi');
    });

    Route::middleware('permission:reports.view')->group(function () {
        Route::get('laporan', [ReportController::class, 'index'])->name('laporan');
    });

    Route::middleware('permission:expenses.manage')->group(function () {
        Route::get('pengeluaran', [ExpenseController::class, 'index'])->name('pengeluaran');
        Route::post('pengeluaran', [ExpenseController::class, 'store'])->name('pengeluaran.store');
        Route::put('pengeluaran/{expense}', [ExpenseController::class, 'update'])->name('pengeluaran.update');
        Route::delete('pengeluaran/{expense}', [ExpenseController::class, 'destroy'])->name('pengeluaran.destroy');
    });

    Route::middleware('permission:settings.manage')->group(function () {
        Route::get('pengaturan', [StoreSettingController::class, 'index'])->name('pengaturan');
        Route::put('pengaturan/profile', [StoreSettingController::class, 'updateProfile'])->name('pengaturan.profile');
        Route::put('pengaturan/tax', [StoreSettingController::class, 'updateTax'])->name('pengaturan.tax');
        Route::put('pengaturan/document', [StoreSettingController::class, 'updateDocument'])->name('pengaturan.document');
        Route::put('pengaturan/printer', [StoreSettingController::class, 'updatePrinter'])->name('pengaturan.printer');
        Route::post('pengaturan/branches', [BranchController::class, 'store'])->name('pengaturan.branches.store');
        Route::put('pengaturan/branches/{branch}', [BranchController::class, 'update'])->name('pengaturan.branches.update');
        Route::delete('pengaturan/branches/{branch}', [BranchController::class, 'destroy'])->name('pengaturan.branches.destroy');
    });

    Route::middleware('permission:users.manage')->group(function () {
        Route::post('pengaturan/users', [UserRbacController::class, 'storeUser'])->name('pengaturan.users.store');
        Route::put('pengaturan/users/{user}', [UserRbacController::class, 'updateUser'])->name('pengaturan.users.update');
        Route::delete('pengaturan/users/{user}', [UserRbacController::class, 'destroyUser'])->name('pengaturan.users.destroy');
        Route::post('pengaturan/roles', [UserRbacController::class, 'storeRole'])->name('pengaturan.roles.store');
        Route::put('pengaturan/roles/{role}', [UserRbacController::class, 'updateRole'])->name('pengaturan.roles.update');
        Route::delete('pengaturan/roles/{role}', [UserRbacController::class, 'destroyRole'])->name('pengaturan.roles.destroy');
        Route::put('pengaturan/roles/{role}/permissions', [UserRbacController::class, 'updateRolePermissions'])->name('pengaturan.roles.permissions');
    });
});

require __DIR__.'/settings.php';
