<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Admin\AboutController as AdminAboutController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\HomeController as AdminHomeController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\UmkmController as AdminUmkmController;
use App\Http\Controllers\Umkm\DashboardController as UmkmDashboardController;
use App\Http\Controllers\Umkm\ProductController as UmkmProductController;
use App\Http\Controllers\Umkm\ProfileController as UmkmProfileController;

Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/umkm', [PublicController::class, 'umkm'])->name('public.umkm');
Route::get('/produk', [PublicController::class, 'produk'])->name('public.produk');
Route::get('/produk/{id}', [PublicController::class, 'detailProduk'])->name('public.produk.show');
Route::get('/tentang', [PublicController::class, 'tentang'])->name('public.tentang');
Route::get('/kontak', [PublicController::class, 'kontak'])->name('public.kontak');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');

Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role.admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/home', [AdminHomeController::class, 'index'])->name('home');
    Route::post('/home', [AdminHomeController::class, 'update'])->name('home.update');

    Route::get('/umkm', [AdminUmkmController::class, 'index'])->name('umkm');
    Route::post('/umkm/{id}/toggle', [AdminUmkmController::class, 'toggle'])->name('umkm.toggle');
    Route::delete('/umkm/{id}', [AdminUmkmController::class, 'destroy'])->name('umkm.destroy');

    Route::get('/produk', [AdminProductController::class, 'index'])->name('produk');
    Route::post('/produk/{id}/toggle', [AdminProductController::class, 'toggle'])->name('produk.toggle');
    Route::delete('/produk/{id}', [AdminProductController::class, 'destroy'])->name('produk.destroy');

    Route::get('/tentang', [AdminAboutController::class, 'index'])->name('tentang');
    Route::post('/tentang', [AdminAboutController::class, 'update'])->name('tentang.update');

    Route::get('/kontak', [AdminContactController::class, 'index'])->name('kontak');
    Route::post('/kontak', [AdminContactController::class, 'update'])->name('kontak.update');
});

Route::middleware(['auth', 'role.umkm'])->prefix('umkm')->name('umkm.')->group(function () {
    Route::get('/dashboard', [UmkmDashboardController::class, 'index'])->name('dashboard');

    Route::get('/profil', [UmkmProfileController::class, 'edit'])->name('profil');
    Route::post('/profil', [UmkmProfileController::class, 'update'])->name('profil.update');

    Route::get('/produk', [UmkmProductController::class, 'index'])->name('produk');
    Route::get('/produk/create', [UmkmProductController::class, 'create'])->name('produk.create');
    Route::post('/produk/store', [UmkmProductController::class, 'store'])->name('produk.store');
    Route::get('/produk/{id}/edit', [UmkmProductController::class, 'edit'])->name('produk.edit');
    Route::post('/produk/{id}/update', [UmkmProductController::class, 'update'])->name('produk.update');
    Route::post('/produk/{id}/delete', [UmkmProductController::class, 'delete'])->name('produk.delete');
});
