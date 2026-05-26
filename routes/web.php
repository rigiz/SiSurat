<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SuratMasukController;
use App\Http\Controllers\SuratKeluarController;
use App\Http\Controllers\RekapController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PencarianController;
use App\Http\Controllers\ProfilController;

// ── Auth ──────────────────────────────────────────
Route::get('/',       [AuthController::class, 'showLogin'])->name('login');
Route::get('/login',  [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Surat Masuk
    Route::resource('surat-masuk', SuratMasukController::class);
    Route::get(
        'surat-masuk/{suratMasuk}/download',
        [SuratMasukController::class, 'download']
    )->name('surat-masuk.download');

    // Surat Keluar
    Route::resource('surat-keluar', SuratKeluarController::class);
    Route::get(
        'surat-keluar/{suratKeluar}/download',
        [SuratKeluarController::class, 'download']
    )->name('surat-keluar.download');

    // Rekap
    Route::get('/rekap',        [RekapController::class, 'index'])->name('rekap.index');
    Route::get('/rekap/export', [RekapController::class, 'exportPdf'])->name('rekap.export');

    // Manajemen User (Admin only)
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });

    // Pencarian
    Route::get('/pencarian', [PencarianController::class, 'index'])->name('pencarian.index');

    // Profil
    Route::get('/profil',           [ProfilController::class, 'index'])->name('profil.index');
    Route::put('/profil',           [ProfilController::class, 'updateProfil'])->name('profil.update');
    Route::put('/profil/password',  [ProfilController::class, 'updatePassword'])->name('profil.password');
});
