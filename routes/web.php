<?php
// routes/web.php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;

// ─── Auth (SOAL 03) ──────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
     ->name('logout')
     ->middleware('auth');

// ─── Protected routes ─────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // ── Layanan Laundry (SOAL 01 + SOAL 04) ─────────────────────────────────
    Route::get('/layanan/trash',                [LayananController::class, 'trash'])->name('layanan.trash');
    Route::patch('/layanan/{id}/restore',       [LayananController::class, 'restore'])->name('layanan.restore');
    Route::delete('/layanan/{id}/force-delete', [LayananController::class, 'forceDelete'])->name('layanan.force-delete');
    Route::get('/layanan/pdf',                  [LayananController::class, 'pdf'])->name('layanan.pdf'); // SOAL 04
    Route::resource('layanan', LayananController::class)->except(['show']);

    // ── Pelanggan (SOAL 01) ──────────────────────────────────────────────────
    Route::get('/pelanggan/trash',                [PelangganController::class, 'trash'])->name('pelanggan.trash');
    Route::patch('/pelanggan/{id}/restore',       [PelangganController::class, 'restore'])->name('pelanggan.restore');
    Route::delete('/pelanggan/{id}/force-delete', [PelangganController::class, 'forceDelete'])->name('pelanggan.force-delete');
    Route::resource('pelanggan', PelangganController::class)->except(['show']);

    // ── Cart / Keranjang (SOAL 05) ───────────────────────────────────────────
    Route::get('/cart',              [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/insert',      [CartController::class, 'insert'])->name('cart.insert');    // insert()
    Route::patch('/cart/{id}',       [CartController::class, 'update'])->name('cart.update');    // update()
    Route::delete('/cart/{id}',      [CartController::class, 'remove'])->name('cart.remove');    // remove()
    Route::delete('/cart',           [CartController::class, 'destroy'])->name('cart.destroy');  // destroy()
    Route::get('/cart/total',        [CartController::class, 'total'])->name('cart.total');      // total()
});
