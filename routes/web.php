<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\AdminKeuanganController;
use App\Http\Controllers\KasController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\FakturPdfController;
use App\Http\Controllers\ProductController;

Route::redirect('/', '/dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Penjualan
    Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualans.index');
    Route::post('/penjualan', [PenjualanController::class, 'store'])->name('penjualans.store');
    Route::post('/penjualan/{penjualan}/lunasi', [PenjualanController::class, 'lunasi'])->name('penjualans.lunasi');
    Route::delete('/penjualan/{penjualan}', [PenjualanController::class, 'destroy'])->name('penjualans.destroy');
    Route::get('/penjualan/{penjualan}/pdf', FakturPdfController::class)->name('penjualans.pdf');

    // Administrasi Keuangan (invoice + kas satu halaman)
    Route::get('/admin-keuangan', [AdminKeuanganController::class, 'index'])->name('admin-keuangan.index');
    Route::post('/admin-keuangan/{penjualan}/bukti', [AdminKeuanganController::class, 'uploadBukti'])->name('admin-keuangan.upload');
    Route::get('/admin-keuangan/kas/pdf', [AdminKeuanganController::class, 'kasPdf'])->name('admin-keuangan.kas-pdf');

    // Kas
    Route::post('/kas/tambah-dana', [KasController::class, 'tambahDana'])->name('kas.tambah-dana');
    Route::post('/kas/pengeluaran', [KasController::class, 'pengeluaran'])->name('kas.pengeluaran');
    Route::delete('/kas/{kas}', [KasController::class, 'destroy'])->name('kas.destroy');

    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])->name('laporan.pdf');

    // Produk
    Route::resource('products', ProductController::class)->except(['show']);

});

// Auth routes
Auth::routes(['register' => false, 'reset' => false, 'verify' => false]);
