<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ---- Publik ---------------------------------------------------------
Route::get('/', [LandingController::class, 'index'])->name('beranda');
Route::get('/sitemap.xml', [LandingController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [LandingController::class, 'robots'])->name('robots');

Route::get('/login', [AuthController::class, 'form'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.kirim');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ---- Kasir dan admin ------------------------------------------------
Route::middleware('masuk')->group(function () {
    Route::get('/kasir', [CashierController::class, 'index'])->name('kasir');
    Route::post('/kasir/bayar', [CashierController::class, 'store'])->name('kasir.bayar');

    Route::get('/transaksi', [TransactionController::class, 'today'])->name('transaksi');
    Route::get('/riwayat', [TransactionController::class, 'index'])->name('riwayat');
    Route::whereUuid('id')->group(function () {
        Route::get('/transaksi/{id}', [TransactionController::class, 'show'])->name('transaksi.detail');
        Route::get('/transaksi/{id}/struk', [TransactionController::class, 'receipt'])->name('transaksi.struk');
        Route::post('/transaksi/{id}/verifikasi', [TransactionController::class, 'confirm'])->name('transaksi.verifikasi');
        Route::post('/transaksi/{id}/batal', [TransactionController::class, 'cancel'])->name('transaksi.batal');
    });
});

// ---- Khusus admin ---------------------------------------------------
Route::middleware('masuk:admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/laporan', [ReportController::class, 'index'])->name('laporan');
    Route::get('/laporan/csv', [ReportController::class, 'csv'])->name('laporan.csv');

    Route::get('/produk', [ProductController::class, 'index'])->name('produk');
    Route::post('/produk', [ProductController::class, 'store'])->name('produk.tambah');
    Route::get('/kategori', [CategoryController::class, 'index'])->name('kategori');
    Route::post('/kategori', [CategoryController::class, 'store'])->name('kategori.tambah');
    Route::get('/stok', [InventoryController::class, 'index'])->name('stok');
    Route::post('/stok', [InventoryController::class, 'store'])->name('stok.ubah');
    Route::get('/pengguna', [UserController::class, 'index'])->name('pengguna');
    Route::post('/pengguna', [UserController::class, 'store'])->name('pengguna.tambah');
    Route::get('/pengaturan', [SettingController::class, 'index'])->name('pengaturan');
    Route::put('/pengaturan', [SettingController::class, 'update'])->name('pengaturan.simpan');

    Route::whereUuid('id')->group(function () {
        Route::put('/produk/{id}', [ProductController::class, 'update'])->name('produk.ubah');
        Route::patch('/produk/{id}/tersedia', [ProductController::class, 'toggle'])->name('produk.tersedia');
        Route::delete('/produk/{id}', [ProductController::class, 'destroy'])->name('produk.hapus');
        Route::put('/kategori/{id}', [CategoryController::class, 'update'])->name('kategori.ubah');
        Route::delete('/kategori/{id}', [CategoryController::class, 'destroy'])->name('kategori.hapus');
        Route::put('/pengguna/{id}', [UserController::class, 'update'])->name('pengguna.ubah');
    });
});
