<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\CompanyProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Halaman Public Multi-Page
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [HomeController::class, 'profil'])->name('public.profil');
Route::get('/produk', [HomeController::class, 'produk'])->name('public.produk');
Route::get('/berita', [HomeController::class, 'berita'])->name('public.berita');
Route::get('/galeri', [HomeController::class, 'galeri'])->name('public.galeri');

// Authentication Manual
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Backend Admin (Dilindungi Middleware)
Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('profile', CompanyProfileController::class)->except(['show']);

    Route::get('products/export-pdf', [ProductController::class, 'exportPdf'])->name('products.pdf');
    Route::resource('products', ProductController::class)->except(['show']);

    Route::resource('articles', ArticleController::class)->except(['show']);
    Route::resource('galleries', GalleryController::class)->except(['show']);
});