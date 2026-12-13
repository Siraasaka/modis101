<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\PeminjamanController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Kendaraan
Route::resource('kendaraan', KendaraanController::class)->except(['show', 'create', 'edit']);

// eksport
Route::get('/kendaraan/export/{format}', [KendaraanController::class, 'export'])->name('kendaraan.export');
Route::get('/peminjaman/export/{format}', [PeminjamanController::class, 'export'])->name('peminjaman.export');

// Peminjaman
Route::get('peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
Route::post('peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
Route::put('/peminjaman/selesai/{id}', [PeminjamanController::class, 'selesaikan'])->name('peminjaman.selesai');
