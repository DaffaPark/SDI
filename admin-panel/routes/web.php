<?php

use App\Http\Controllers\Auth\KeycloakController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\Auth\ManualAuthController;
// ... import controller lainnya

Route::get('/', fn() => redirect('/dashboard'));

Route::get('/auth/redirect', [KeycloakController::class, 'redirect'])->name('login');
Route::get('/auth/callback', [KeycloakController::class, 'callback']);
Route::get('/login', [ManualAuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [ManualAuthController::class, 'login']);
Route::post('/logout', [KeycloakController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Pegawai
    Route::resource('pegawai', PegawaiController::class);
    
    // Master Data
    Route::resource('unit', UnitController::class);
    Route::resource('jabatan', JabatanController::class);
    Route::resource('bidang', BidangController::class);
    Route::resource('departemen', DepartemenController::class);
    Route::resource('status-kerja', StatusKerjaController::class);
    
    // Shift & Jadwal
    Route::resource('shift', ShiftController::class);
    Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
    Route::post('/jadwal/batch', [JadwalController::class, 'batch'])->name('jadwal.batch');
    
    // Cuti
    Route::get('/cuti', [CutiController::class, 'index'])->name('cuti.index');
    Route::put('/cuti/approval/{id}/setujui', [CutiController::class, 'setujui'])->name('cuti.setujui');
    Route::put('/cuti/approval/{id}/tolak', [CutiController::class, 'tolak'])->name('cuti.tolak');
    Route::resource('kategori-cuti', KategoriCutiController::class);
    
    // Penggajian
    Route::get('/kompensasi', [KompensasiController::class, 'index'])->name('kompensasi.index');
    Route::post('/kompensasi', [KompensasiController::class, 'store'])->name('kompensasi.store');
    Route::get('/slip', [SlipController::class, 'index'])->name('slip.index');
    Route::post('/slip/batch', [SlipController::class, 'batch'])->name('slip.batch');
});