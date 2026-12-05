<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductAdminController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\MemberAuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Toko Parfum "Tomorrow Parfum"
| TR Kelompok 06 - Pemrograman Web E
|--------------------------------------------------------------------------
*/

// ===================== PUBLIC ROUTES =====================
Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/produk/{id}', [ProductController::class, 'show'])->name('produk.show');
Route::get('/penawaran', [ProductController::class, 'penawaran'])->name('penawaran');
Route::get('/penawaran2', [ProductController::class, 'penawaran2'])->name('penawaran2');
Route::get('/kebijakan-privasi', [ProductController::class, 'kebijakan'])->name('kebijakan');
Route::get('/syarat-ketentuan', [ProductController::class, 'syarat'])->name('syarat');

// ===================== MEMBER AUTH =====================
Route::prefix('member')->name('member.')->group(function () {
    Route::get('/login', [MemberAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [MemberAuthController::class, 'login'])->middleware('throttle:6,1')->name('login.post');
    Route::get('/register', [MemberAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [MemberAuthController::class, 'register'])->middleware('throttle:6,1')->name('register.post');
    Route::post('/logout', [MemberAuthController::class, 'logout'])->name('logout');

    Route::middleware('member.auth')->group(function () {
        Route::get('/profil', [MemberAuthController::class, 'showProfile'])->name('profil');
        Route::put('/profil', [MemberAuthController::class, 'updateProfile'])->name('profil.update');
        Route::put('/password', [MemberAuthController::class, 'updatePassword'])->name('password.update');
    });
});

// ===================== MEMBER SHOPPING =====================
Route::middleware('member.auth')->group(function () {
    Route::prefix('keranjang')->name('keranjang.')->group(function () {
        Route::get('/', [CartController::class, 'index'])->name('index');
        Route::post('/tambah', [CartController::class, 'tambah'])->name('tambah');
        Route::post('/update', [CartController::class, 'update'])->name('update');
        Route::post('/kosongkan', [CartController::class, 'kosongkan'])->name('kosongkan');
        Route::post('/hapus/{id}', [CartController::class, 'hapus'])->name('hapus');
    });

    Route::prefix('checkout')->name('checkout.')->group(function () {
        Route::get('/', [CheckoutController::class, 'index'])->name('index');
        Route::post('/proses', [CheckoutController::class, 'proses'])->name('proses');
        Route::get('/struk', [CheckoutController::class, 'struk'])->name('struk');
    });
});

// ===================== ADMIN AUTH & PANEL =====================
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware('admin.auth')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('dashboard');
        Route::put('/transaksi/{id}/status', [AdminController::class, 'updateStatusTransaksi'])->name('transaksi.status');
        Route::resource('produk', ProductAdminController::class)->except(['show']);
    });
});
