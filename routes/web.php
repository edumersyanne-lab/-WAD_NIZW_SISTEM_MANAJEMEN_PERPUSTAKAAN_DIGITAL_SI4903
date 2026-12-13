<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanRuanganController;
use App\Http\Controllers\PenerbitController;
use App\Http\Controllers\RuanganController;
use Illuminate\Support\Facades\Route;

// Hanya untuk yang belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Admin & pengunjung: dashboard, lihat katalog dan detail buku
Route::middleware(['auth', 'role:admin,pengunjung'])->group(function () {
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');
    Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');
    Route::get('/buku/{buku}', [BukuController::class, 'show'])->whereNumber('buku')->name('buku.show');
    Route::get('/ruangan', [RuanganController::class, 'index'])->name('ruangan.index');
    Route::get('/ruangan/{ruangan}', [RuanganController::class, 'show'])->whereNumber('ruangan')->name('ruangan.show');
});

// Khusus admin: anggota dan pengelolaan buku
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [AnggotaController::class, 'index'])->name('anggota.index');
    Route::get('/anggota/tambah', [AnggotaController::class, 'create'])->name('anggota.create');
    Route::post('/anggota/tambah', [AnggotaController::class, 'store'])->name('anggota.store');
    Route::get('/anggota/{anggota}/edit', [AnggotaController::class, 'edit'])->name('anggota.edit');
    Route::put('/anggota/{anggota}', [AnggotaController::class, 'update'])->name('anggota.update');
    Route::get('/anggota/{anggota}/kartu', [AnggotaController::class, 'kartu'])->name('anggota.kartu');
    Route::delete('/anggota/{anggota}', [AnggotaController::class, 'destroy'])->name('anggota.destroy');

    Route::get('/buku/tambah', [BukuController::class, 'create'])->name('buku.create');
    Route::post('/buku', [BukuController::class, 'store'])->name('buku.store');
    Route::get('/buku/{buku}/edit', [BukuController::class, 'edit'])->whereNumber('buku')->name('buku.edit');
    Route::put('/buku/{buku}', [BukuController::class, 'update'])->whereNumber('buku')->name('buku.update');
    Route::delete('/buku/{buku}', [BukuController::class, 'destroy'])->whereNumber('buku')->name('buku.destroy');

    Route::get('/penerbit', [PenerbitController::class, 'index'])->name('penerbit.index');
    Route::get('/penerbit/tambah', [PenerbitController::class, 'create'])->name('penerbit.create');
    Route::post('/penerbit', [PenerbitController::class, 'store'])->name('penerbit.store');
    Route::get('/penerbit/{penerbit}/edit', [PenerbitController::class, 'edit'])->whereNumber('penerbit')->name('penerbit.edit');
    Route::put('/penerbit/{penerbit}', [PenerbitController::class, 'update'])->whereNumber('penerbit')->name('penerbit.update');
    Route::delete('/penerbit/{penerbit}', [PenerbitController::class, 'destroy'])->whereNumber('penerbit')->name('penerbit.destroy');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/ruangan/tambah', [RuanganController::class, 'create'])->name('ruangan.create');
    Route::post('/ruangan', [RuanganController::class, 'store'])->name('ruangan.store');
    Route::get('/ruangan/{ruangan}/edit', [RuanganController::class, 'edit'])->whereNumber('ruangan')->name('ruangan.edit');
    Route::put('/ruangan/{ruangan}', [RuanganController::class, 'update'])->whereNumber('ruangan')->name('ruangan.update');
    Route::delete('/ruangan/{ruangan}', [RuanganController::class, 'destroy'])->whereNumber('ruangan')->name('ruangan.destroy');
});

Route::middleware(['auth', 'role:pengunjung'])->group(function () {
    Route::get('/peminjaman-ruangan', [PeminjamanRuanganController::class, 'index'])->name('peminjaman-ruangan.index');
    Route::get('/ruangan/{ruangan}/pinjam', [PeminjamanRuanganController::class, 'create'])->whereNumber('ruangan')->name('peminjaman-ruangan.create');
    Route::post('/ruangan/{ruangan}/pinjam', [PeminjamanRuanganController::class, 'store'])->whereNumber('ruangan')->name('peminjaman-ruangan.store');
    Route::patch('/peminjaman-ruangan/{peminjaman}/batal', [PeminjamanRuanganController::class, 'cancel'])->name('peminjaman-ruangan.cancel');
});

// Endpoint API tanpa login
Route::get('/api/anggota', function () {
    return \App\Models\Anggota::all();
});