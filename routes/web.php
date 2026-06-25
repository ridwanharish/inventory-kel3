<?php

use App\Http\Controllers\AktivitasController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HakAksesController;
use App\Http\Controllers\JenisBarangController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root ke dashboard atau login
Route::get('/', fn() => redirect()->route('dashboard'));

// =============================================
// Route yang dilindungi auth
// =============================================
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Data Master — Barang
    Route::resource('barang', BarangController::class)->only(['index', 'store', 'update', 'destroy']);

    // Data Master — Jenis Barang
    // Catatan: singular form 'jeni' digunakan Laravel untuk resource 'jenis'
    Route::get('/jenis', [JenisBarangController::class, 'index'])->name('jenis.index');
    Route::post('/jenis', [JenisBarangController::class, 'store'])->name('jenis.store');
    Route::put('/jenis/{jeni}', [JenisBarangController::class, 'update'])->name('jenis.update');
    Route::delete('/jenis/{jeni}', [JenisBarangController::class, 'destroy'])->name('jenis.destroy');

    // Data Master — Satuan
    Route::resource('satuan', SatuanController::class)->only(['index', 'store', 'update', 'destroy']);

    // Perusahaan — Supplier
    Route::resource('supplier', SupplierController::class)->only(['index', 'store', 'update', 'destroy']);

    // Perusahaan — Customer
    Route::resource('customer', CustomerController::class)->only(['index', 'store', 'update', 'destroy']);

    // Transaksi — Barang Masuk
    Route::prefix('barang-masuk')->name('barang-masuk.')->group(function () {
        Route::get('/', [BarangMasukController::class, 'index'])->name('index');
        Route::post('/', [BarangMasukController::class, 'store'])->name('store');
        Route::delete('/{barangMasuk}', [BarangMasukController::class, 'destroy'])->name('destroy');
    });

    // Transaksi — Barang Keluar
    Route::prefix('barang-keluar')->name('barang-keluar.')->group(function () {
        Route::get('/', [BarangKeluarController::class, 'index'])->name('index');
        Route::post('/', [BarangKeluarController::class, 'store'])->name('store');
        Route::delete('/{barangKeluar}', [BarangKeluarController::class, 'destroy'])->name('destroy');
    });

    // Laporan Stok (kedua role bisa akses)
    Route::get('/stok', [StokController::class, 'index'])->name('stok.index');
    Route::get('/stok/cetak', [StokController::class, 'cetak'])->name('stok.cetak');

    // =============================================
    // Route khusus Pemilik Toko
    // =============================================
    Route::middleware('role:pemiliktoko')->group(function () {

        // Manajemen Pengguna
        Route::prefix('pengguna')->name('pengguna.')->group(function () {
            Route::get('/', [PenggunaController::class, 'index'])->name('index');
            Route::post('/', [PenggunaController::class, 'store'])->name('store');
            Route::put('/{pengguna}', [PenggunaController::class, 'update'])->name('update');
            Route::delete('/{pengguna}', [PenggunaController::class, 'destroy'])->name('destroy');
        });

        // Hak Akses / Role
        Route::prefix('hak-akses')->name('hak-akses.')->group(function () {
            Route::get('/', [HakAksesController::class, 'index'])->name('index');
            Route::post('/', [HakAksesController::class, 'store'])->name('store');
            Route::put('/{hakAkse}', [HakAksesController::class, 'update'])->name('update');
            Route::delete('/{hakAkse}', [HakAksesController::class, 'destroy'])->name('destroy');
        });

        // Log Aktivitas User
        Route::get('/aktivitas', [AktivitasController::class, 'index'])->name('aktivitas.index');
    });
});

// Auth routes dari Breeze
require __DIR__ . '/auth.php';
