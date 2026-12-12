<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
    Route::get('/rekap', [AbsensiController::class, 'rekap'])->name('rekap');
    Route::get('/rekap/pdf', [AbsensiController::class, 'rekapPdf'])->name('rekap.pdf');
    Route::get('/absensi/{kelas}', [AbsensiController::class, 'show'])->name('absensi.show');
    Route::post('/absensi/{kelas}', [AbsensiController::class, 'store'])->name('absensi.store');
    Route::get('/siswa/export-filtered', [SiswaController::class, 'exportFiltered'])->name('siswa.export.filtered');
    Route::get('/siswa/export-all', [SiswaController::class, 'exportAll'])->name('siswa.export.all');
    Route::resource('siswa', SiswaController::class)->except('show')->parameters(['siswa' => 'siswa']);
    Route::resource('kelas', KelasController::class)->only(['index', 'store', 'update', 'destroy'])->parameters(['kelas' => 'kelas']);
    Route::resource('jadwal', JadwalController::class)->only(['index', 'store', 'destroy'])->parameters(['jadwal' => 'jadwal']);
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
