<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaboratoriumController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PersetujuanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/peminjaman/ajukan', [PeminjamanController::class, 'create'])->name('peminjaman.create');
Route::post('/peminjaman/ajukan', [PeminjamanController::class, 'store'])->name('peminjaman.store');
Route::get('/peminjaman/cek-jadwal', [PeminjamanController::class, 'cekJadwal'])->name('peminjaman.cek');

Route::resource('laboratoriums', LaboratoriumController::class);

Route::get('/persetujuan', [PersetujuanController::class, 'index'])->name('persetujuan.index');
Route::get('/persetujuan/{peminjaman}', [PersetujuanController::class, 'show'])->name('persetujuan.show');
Route::patch('/persetujuan/{peminjaman}', [PersetujuanController::class, 'proses'])->name('persetujuan.proses');
