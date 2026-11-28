<?php
use App\Http\Controllers\{AuthController, CategoryController, KasirController, LaporanController, ProductController, PromoController};
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => auth()->check() ? redirect()->route('promo.index') : redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.proses');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    // 1. Data produk
    Route::resource('produk', ProductController::class)->parameters(['produk' => 'product'])->except('show');
    Route::resource('kategori', CategoryController::class)->only(['store', 'destroy']);

    // 2-5. Diskon, promo per kategori, periode, status aktif
    Route::resource('promo', PromoController::class)->except('show');
    Route::patch('promo/{promo}/toggle', [PromoController::class, 'toggle'])->name('promo.toggle');

    // Kasir sederhana (bukti promo terpakai)
    Route::get('kasir', [KasirController::class, 'index'])->name('kasir');
    Route::post('kasir', [KasirController::class, 'store'])->name('kasir.simpan');

    // 6. Laporan penggunaan promo
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan');
});
