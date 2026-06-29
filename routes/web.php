<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DonasiController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\DonaturController;
use App\Http\Controllers\TestimoniController;
use App\Http\Controllers\Auth\DonaturAuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;

// Frontend
Route::get('/', [FrontendController::class, 'home']);
Route::get('/about', [FrontendController::class, 'about']);
Route::get('/causes', [FrontendController::class, 'causes']);
Route::get('/service', [FrontendController::class, 'service']);
Route::get('/team', [FrontendController::class, 'team']);
Route::get('/testimonial', [FrontendController::class, 'testimonial'])->name('testimonial');
Route::get('/contact', [FrontendController::class, 'contact']);
Route::get('/kegiatan/{id}', [FrontendController::class, 'kegiatanDetail']);

Route::get('/transparansi', [FrontendController::class, 'transparansi'])->name('transparansi');

// [SECURITY FIX] Cek status dipindah ke dalam middleware 'auth'
// agar hanya donatur yang login yg bisa melihat data donasi mereka sendiri.

// Donasi
Route::get('/donate', [FrontendController::class, 'donateIndex'])->name('donate.index');
Route::get('/donate/uang', [FrontendController::class, 'donateUang'])->name('donate.uang');
Route::post('/donate/uang', [DonasiController::class, 'store'])->name('donasi.store');
Route::post('/donate/uang/selesai', [DonasiController::class, 'selesai'])->name('donasi.selesai');

Route::get('/donate/barang', [FrontendController::class, 'donateBarang'])->name('donate.barang');
Route::post('/donate/barang', [DonasiController::class, 'storeBarang'])->name('donate.barang.store');

Route::get('/donate/plp', [FrontendController::class, 'donatePlp'])->name('donate.plp');
Route::post('/donate/plp', [DonasiController::class, 'storePlp'])->name('donate.plp.store');

// Auth Donatur
Route::middleware('guest')->group(function () {
    Route::get('/login', [DonaturAuthController::class, 'showLogin'])->name('login');
    // [SECURITY FIX] Throttle: maks 5 percobaan login per menit per IP
    Route::post('/login', [DonaturAuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.post');
    Route::get('/register', [DonaturAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [DonaturAuthController::class, 'register'])->name('register.post');

    // Lupa Password
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])->name('password.forgot');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetToken'])
        ->middleware('throttle:3,1')
        ->name('password.forgot.send');
    Route::get('/reset-password', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset.form');
    Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('password.reset');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [DonaturAuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DonaturController::class, 'dashboard'])->name('donatur.dashboard');
    Route::get('/profile', [DonaturController::class, 'profile'])->name('donatur.profile');
    Route::put('/profile', [DonaturController::class, 'updateProfile'])->name('donatur.profile.update');
    Route::post('/testimoni', [TestimoniController::class, 'store'])->name('testimoni.store');
    // [SECURITY FIX] Cek status hanya bisa diakses donatur yang sudah login
    Route::get('/cek-status', [FrontendController::class, 'cekStatus'])->name('cek.status');
});

Route::get('/404', fn() => view('errors.404'));