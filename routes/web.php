<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\User\UserController;
use Illuminate\Support\Facades\Route;



Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');


    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
});


Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        Route::get('/kelola-buku', [AdminController::class, 'kelolaBuku'])->name('kelola-buku');
        Route::put('/kelola-buku/{book}', [AdminController::class, 'updateBuku'])->name('buku.update');
        Route::post('/kelola-buku/create', [AdminController::class, 'createBuku'])->name('buku.create');

        Route::get('/kelola-pengguna', [AdminController::class, 'kelolaPengguna'])->name('kelola-pengguna');
        Route::patch('/kelola-pengguna/{user}/toggle-status', [AdminController::class, 'toggleStatusPengguna'])->name('pengguna.toggle-status');

        Route::get('/kelola-peminjaman', [AdminController::class, 'kelolaPeminjaman'])->name('kelola-peminjaman');
        Route::patch('/kelola-peminjaman/{peminjaman}/konfirmasi', [AdminController::class, 'konfirmasiPeminjaman'])->name('peminjaman.konfirmasi');
        Route::patch('/kelola-peminjaman/{peminjaman}/tolak',  [AdminController::class, 'tolakPeminjaman'])->name('peminjaman.tolak');

        Route::get('/profil', [AdminController::class, 'profil'])->name('profil');


    });

Route::middleware(['auth', 'role:user'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {
        Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');

        Route::get('/daftar-buku', [UserController::class, 'daftarBuku'])->name('daftar-buku');
        Route::post('/daftar-buku/{book}/pinjam', [UserController::class, 'pinjamBuku'])->name('buku.pinjam');

        Route::get('/peminjaman', [UserController::class, 'peminjaman'])->name('peminjaman');
        Route::delete('peminjaman/{peminjaman}/batalkan', [UserController::class, 'batalkanPeminjaman'])->name('peminjaman.batalkan');

        Route::get('/profil', [UserController::class, 'profil'])->name('profil');
    });