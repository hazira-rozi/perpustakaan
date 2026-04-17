<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\TransaksiController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Di sinilah rute aplikasi web Anda didaftarkan.
*/

// Saat web pertama kali dibuka, langsung arahkan ke halaman login
Route::get('/', function () {
    return redirect('/login');
});

// =========================================================================
// RUTE GUEST (Hanya bisa diakses jika BELUM login)
// =========================================================================
Route::middleware('guest')->group(function () {
    // Form & Proses Login
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    // Sesuai tabel fitur: Ada fitur "Daftar" untuk User/Admin
    // Route::get('/daftar', [AuthController::class, 'registerForm'])->name('register');
    // Route::post('/daftar', [AuthController::class, 'register']);
});

// =========================================================================
// RUTE AUTH (Hanya bisa diakses jika SUDAH login)
// =========================================================================
Route::middleware('auth')->group(function () {
    
    // Proses Logout (Bisa diakses Admin & User)
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ---------------------------------------------------------------------
    // GRUP RUTE ADMIN
    // ---------------------------------------------------------------------
    Route::prefix('admin')->group(function () {
        
        // Halaman Dashboard Admin
        Route::get('/dashboard', function () {
            if (Auth::user()->role !== 'admin') return redirect('/user/dashboard');
            return view('admin.dashboard');
        })->name('admin.dashboard');

        // CRUD Data Buku (Otomatis membuat rute index, create, store, edit, update, destroy)
        Route::resource('buku', BukuController::class);

        // CRUD Kelola Anggota
        Route::resource('anggota', AnggotaController::class);

        // Data Transaksi Keseluruhan (Admin)
        Route::get('transaksi', [TransaksiController::class, 'indexAdmin'])->name('admin.transaksi.index');
        
        // Proses Pengembalian Buku oleh Admin (Sesuai Flowmap)
        Route::put('transaksi/{id}/kembali', [TransaksiController::class, 'prosesKembali'])->name('admin.transaksi.kembali');

        // Rute untuk Cetak Laporan PDF
        Route::get('transaksi/cetak-laporan', [TransaksiController::class, 'cetakLaporan'])->name('admin.transaksi.cetak');
    });

    // ---------------------------------------------------------------------
    // GRUP RUTE USER (SISWA)
    // ---------------------------------------------------------------------
    Route::prefix('user')->group(function () {
        
        // Halaman Dashboard Siswa
        Route::get('/dashboard', function () {
            if (Auth::user()->role !== 'user') return redirect('/admin/dashboard');
            return view('user.dashboard');
        })->name('user.dashboard');

        // Halaman Lihat Daftar Buku & Form Peminjaman
        Route::get('peminjaman', [TransaksiController::class, 'indexUser'])->name('user.peminjaman.index');
        
        // Proses Submit Peminjaman Buku
        Route::post('peminjaman', [TransaksiController::class, 'storePeminjaman'])->name('user.peminjaman.store');
    });
});