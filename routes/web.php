<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PeminjamController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BukuController;

/*
|--------------------------------------------------------------------------
| Web Routes - Perpustakaan Arcadia Drive-Thru
|--------------------------------------------------------------------------
*/

// Landing Page
Route::get('/', [AuthController::class, 'index'])->name('landing');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Peminjam Routes (dilindungi authentication)
Route::middleware(['auth:peminjam'])->prefix('peminjam')->name('peminjam.')->group(function () {
    // Dashboard - Daftar Peminjaman
    Route::get('/dashboard', [PeminjamController::class, 'dashboard'])->name('dashboard');
    
    // Pemesanan Peminjaman Baru
    Route::get('/peminjaman/create', [PeminjamController::class, 'createPeminjaman'])->name('peminjaman.create');
    Route::post('/peminjaman/store', [PeminjamController::class, 'storePeminjaman'])->name('peminjaman.store');
    
    // Detail Peminjaman
    Route::get('/peminjaman/{kode_pinjam}', [PeminjamController::class, 'detailPeminjaman'])->name('peminjaman.detail');
});

// Admin Routes (dilindungi authentication)
Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard - Daftar Semua Peminjaman
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Detail & Manajemen Peminjaman
    Route::get('/peminjaman/{kode_pinjam}', [AdminController::class, 'detailPeminjaman'])->name('peminjaman.detail');
    Route::post('/peminjaman/{kode_pinjam}/hapus-buku', [AdminController::class, 'hapusBukuPeminjaman'])->name('peminjaman.hapus-buku');
    Route::post('/peminjaman/{kode_pinjam}/setujui', [AdminController::class, 'setujuiPeminjaman'])->name('peminjaman.setujui');
    Route::post('/peminjaman/{kode_pinjam}/tolak', [AdminController::class, 'tolakPeminjaman'])->name('peminjaman.tolak');
    Route::post('/peminjaman/{kode_pinjam}/konfirmasi-pengembalian', [AdminController::class, 'konfirmasiPengembalian'])->name('peminjaman.konfirmasi-pengembalian');
    
    // Manajemen Buku (CRUD)
    Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');
    Route::get('/buku/create', [BukuController::class, 'create'])->name('buku.create');
    Route::post('/buku/store', [BukuController::class, 'store'])->name('buku.store');
    Route::get('/buku/{id}/edit', [BukuController::class, 'edit'])->name('buku.edit');
    Route::put('/buku/{id}', [BukuController::class, 'update'])->name('buku.update');
    Route::delete('/buku/{id}', [BukuController::class, 'destroy'])->name('buku.destroy');
});