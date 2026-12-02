<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaboratoriumController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PersetujuanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Hanya tamu
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.attempt');
});

Route::get('/peminjaman/ajukan', [PeminjamanController::class, 'create'])->name('peminjaman.create');
Route::post('/peminjaman/ajukan', [PeminjamanController::class, 'store'])->name('peminjaman.store');
Route::get('/peminjaman/cek-jadwal', [PeminjamanController::class, 'cekJadwal'])->name('peminjaman.cek');

Route::resource('laboratoriums', LaboratoriumController::class);
// Semua pengguna yang sudah masuk (admin & dosen)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/peminjaman/{peminjaman}', [PeminjamanController::class, 'show'])->name('peminjaman.show');
});

// Khusus admin: manajemen & persetujuan
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('laboratoriums', LaboratoriumController::class);

    Route::get('/persetujuan', [PersetujuanController::class, 'index'])->name('persetujuan.index');
    Route::get('/persetujuan/{peminjaman}', [PersetujuanController::class, 'show'])->name('persetujuan.show');
    Route::patch('/persetujuan/{peminjaman}/proses', [PersetujuanController::class, 'proses'])->name('persetujuan.proses');
    Route::get('/laboratoriums/{laboratorium}/edit', [LaboratoriumController::class, 'edit'])->name('laboratoriums.edit');
    Route::put('/laboratoriums/{laboratorium}', [LaboratoriumController::class, 'update'])->name('laboratoriums.update');
});

