<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaporanController;

// Halaman Utama / Beranda
// Karena kamu sebelumnya pakai view('welcome'), pastikan method index() di PengaduanController juga return view('welcome')
Route::get('/', [PengaduanController::class, 'index'])->name('home');

// Akses Auth (Hanya bagi yang BELUM login)
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'processRegister']);
    
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'processLogin']);
});

// Akses yang butuh Login (Hanya bagi yang SUDAH login)
// Semua fitur yang berhubungan dengan bikin laporan wajib dilindungi middleware 'auth'
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Fitur cegat: Kalau belum login klik tombol ini, otomatis mental ke /login
    Route::get('/buat-laporan', function () {
        return view('laporan'); // Pastikan kamu bikin file resources/views/laporan.blade.php
    })->name('laporan.create');

    // Memproses kiriman form pengaduan (juga wajib login supaya tahu siapa yang lapor)
    Route::post('/pengaduan', [PengaduanController::class, 'store'])->name('pengaduan.store');
});