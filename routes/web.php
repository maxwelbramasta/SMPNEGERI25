<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\InventoryLoanController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('inventory.index'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function (): void {
    // Tampilkan Data (Pemisahan Mutlak KIB A-F & Sarana/Prasarana) — Semua Role
    Route::get('/inventaris', [InventoryController::class, 'index'])->name('inventory.index');

    // Kelola Data, Import Excel & Update Kondisi per Unit — TU & Guru
    Route::middleware('role:developer,admin,tu,guru')->group(function (): void {
        Route::get('/inventaris/tambah', [InventoryController::class, 'create'])->name('inventory.create');
        Route::post('/inventaris', [InventoryController::class, 'store'])->name('inventory.store');
        Route::get('/inventaris/template-excel', [InventoryController::class, 'downloadTemplate'])->name('inventory.template');
        Route::post('/inventaris/import-excel', [InventoryController::class, 'importExcel'])->name('inventory.import');
        Route::get('/inventaris/{inventory}/edit', [InventoryController::class, 'edit'])->name('inventory.edit');
        Route::put('/inventaris/{inventory}', [InventoryController::class, 'update'])->name('inventory.update');
        Route::put('/inventaris/unit/{unit}', [InventoryController::class, 'updateUnit'])->name('inventory.unit.update');
    });

    // Hapus Data Inventaris — Khusus Tenaga TU / Admin
    Route::delete('/inventaris/{inventory}', [InventoryController::class, 'destroy'])
        ->middleware('role:developer,admin,tu')
        ->name('inventory.destroy');

    // Peminjaman, Pengembalian & Laporan Peminjaman Unit Aset
    Route::get('/peminjaman', [InventoryLoanController::class, 'index'])->name('loans.index');
    Route::get('/peminjaman/laporan/pdf', [InventoryLoanController::class, 'pdf'])->name('loans.pdf');
    Route::get('/peminjaman/laporan/excel', [InventoryLoanController::class, 'excel'])->name('loans.excel');

    Route::middleware('role:developer,admin,tu,guru')->group(function (): void {
        Route::post('/peminjaman', [InventoryLoanController::class, 'store'])->name('loans.store');
        Route::put('/peminjaman/{loan}/kembali', [InventoryLoanController::class, 'returnUnit'])->name('loans.return');
    });

    // Cetak Laporan PDF & Export Excel Format Resmi Sekolah — Semua Role
    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/pdf/{kib}', [ReportController::class, 'pdf'])->name('reports.pdf');
    Route::get('/laporan/excel/{kib?}', [ReportController::class, 'excel'])->name('reports.excel');

    // Pengaturan Identitas & Penandatangan Laporan — Khusus Tenaga TU / Admin
    Route::post('/laporan/pengaturan-sekolah', [ReportController::class, 'updateSettings'])
        ->middleware('role:developer,admin,tu')
        ->name('reports.settings.update');

    // Manajemen User — Khusus Tenaga TU / Admin
    Route::middleware('role:developer,admin,tu')->group(function (): void {
        Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
        Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [UserManagementController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');
    });
});