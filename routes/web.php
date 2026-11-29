<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Redirect root ke dashboard jika login, atau ke login page jika guest
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Autentikasi (Guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Sistem UKS (Harus Login)
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Export Data Siswa
    Route::get('/siswas/export-excel', [SiswaController::class, 'exportExcel'])->name('siswas.export-excel');
    // CRUD Siswa
    Route::resource('siswas', SiswaController::class);

    // Export Data Obat
    Route::get('/obats/export-excel', [ObatController::class, 'exportExcel'])->name('obats.export-excel');
    // CRUD Obat
    Route::resource('obats', ObatController::class);

    // Export & Cetak PDF Kunjungan
    Route::get('/kunjungans/{kunjungan}/cetak-pdf', [KunjunganController::class, 'cetakPdf'])->name('kunjungans.cetak-pdf');
    Route::get('/kunjungans/export-excel', [KunjunganController::class, 'exportExcel'])->name('kunjungans.export-excel');
    // CRUD Kunjungan
    Route::resource('kunjungans', KunjunganController::class);

    // Laporan & Rekapitulasi
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export-pdf', [LaporanController::class, 'exportPdf'])->name('laporan.export-pdf');
    Route::get('/laporan/export-excel', [LaporanController::class, 'exportExcel'])->name('laporan.export-excel');

    // Manajemen Pengguna (Khusus Admin)
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });
});
