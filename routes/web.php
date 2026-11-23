<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('inventory.index'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function (): void {
    // Tampilkan Data (Pemisahan Mutlak KIB A-F) & Global Search — Semua Role (Kepala Sekolah, TU, Guru)
    Route::get('/inventaris', [InventoryController::class, 'index'])->name('inventory.index');

    // Kelola Data (Tambah & Edit) — Khusus Tenaga TU & Guru Penanggung Jawab Aset
    Route::middleware('role:developer,admin,tu,guru')->group(function (): void {
        Route::get('/inventaris/tambah', [InventoryController::class, 'create'])->name('inventory.create');
        Route::post('/inventaris', [InventoryController::class, 'store'])->name('inventory.store');
        Route::get('/inventaris/{inventory}/edit', [InventoryController::class, 'edit'])->name('inventory.edit');
        Route::put('/inventaris/{inventory}', [InventoryController::class, 'update'])->name('inventory.update');
    });

    // Hapus Data Inventaris — Khusus Tenaga TU / Admin
    Route::delete('/inventaris/{inventory}', [InventoryController::class, 'destroy'])
        ->middleware('role:developer,admin,tu')
        ->name('inventory.destroy');

    // Cetak Laporan Resmi Dinas Pendidikan (DomPDF Landscape per KIB) — Semua Role
    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/pdf/{kib}', [ReportController::class, 'pdf'])->name('reports.pdf');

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