<?php

use App\Http\Controllers\Auth\ManualAuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\CutiController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\KompensasiController;
use App\Http\Controllers\DepartemenController;
use App\Http\Controllers\StatusKerjaController;
use App\Http\Controllers\BidangController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\KategoriCutiController;
use App\Http\Controllers\SlipController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\SyncController;
use App\Http\Controllers\KeycloakUserController;
use App\Http\Controllers\TukarDinasController;
use App\Http\Controllers\PengajuanAbsenController;

// Default redirect
Route::get('/', fn() => redirect('/login'));

// Login/logout (satu pintu untuk semua)
Route::get('/login', [ManualAuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [ManualAuthController::class, 'login']);
Route::post('/logout', [ManualAuthController::class, 'logout'])->name('logout');

// ========== Rute Karyawan (semua user yang sudah login, minimal level 1) ==========
Route::middleware(['auth', 'level:1'])->group(function () {
    Route::get('/karyawan/dashboard', [KaryawanController::class, 'dashboard'])->name('karyawan.dashboard');
    Route::post('/karyawan/absen/masuk', [KaryawanController::class, 'absenMasuk'])->name('karyawan.absen.masuk');
    Route::post('/karyawan/absen/pulang', [KaryawanController::class, 'absenPulang'])->name('karyawan.absen.pulang');
    Route::get('/karyawan/cuti', [KaryawanController::class, 'cuti'])->name('karyawan.cuti');
    Route::post('/karyawan/cuti', [KaryawanController::class, 'ajukanCuti'])->name('karyawan.cuti.ajukan');
    Route::get('/karyawan/slip', [KaryawanController::class, 'slipGaji'])->name('karyawan.slip');
    Route::get('/karyawan/tukar-dinas', [KaryawanController::class, 'tukarDinas'])->name('karyawan.tukar-dinas');
    Route::post('/karyawan/tukar-dinas', [KaryawanController::class, 'ajukanTukarDinas'])->name('karyawan.tukar-dinas.ajukan');
    Route::get('/karyawan/pengajuan-absen', [KaryawanController::class, 'pengajuanAbsen'])->name('karyawan.pengajuan-absen');
    Route::post('/karyawan/pengajuan-absen', [KaryawanController::class, 'ajukanPerbaikanAbsen'])->name('karyawan.pengajuan-absen.ajukan');
});

// ========== Rute Admin (level >= 50) ==========
Route::middleware(['auth', 'level:50'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('pegawai', PegawaiController::class);
    Route::resource('unit', UnitController::class);
    Route::resource('jabatan', JabatanController::class);
    Route::resource('bidang', BidangController::class);
    Route::resource('departemen', DepartemenController::class);
    Route::resource('status-kerja', StatusKerjaController::class);
    Route::resource('shift', ShiftController::class);
    Route::resource('kompensasi', KompensasiController::class);
    Route::resource('kategori-cuti', KategoriCutiController::class);

    // Keycloak Users Management
    Route::get('/keycloak-users', [KeycloakUserController::class, 'index'])->name('keycloak-users.index');
    Route::get('/keycloak-users/create', [KeycloakUserController::class, 'create'])->name('keycloak-users.create');
    Route::post('/keycloak-users', [KeycloakUserController::class, 'store'])->name('keycloak-users.store');
    Route::get('/keycloak-users/{id}/edit', [KeycloakUserController::class, 'edit'])->name('keycloak-users.edit');
    Route::post('/keycloak-users/{id}/update', [KeycloakUserController::class, 'update'])->name('keycloak-users.update');
    Route::delete('/keycloak-users/{id}', [KeycloakUserController::class, 'destroy'])->name('keycloak-users.destroy');

    // Jadwal
    Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
    Route::get('/jadwal/create', [JadwalController::class, 'create'])->name('jadwal.create');
    Route::post('/jadwal/single', [JadwalController::class, 'storeSingle'])->name('jadwal.store');
    Route::post('/jadwal/batch', [JadwalController::class, 'batch'])->name('jadwal.batch');
    Route::delete('/jadwal', [JadwalController::class, 'destroy'])->name('jadwal.destroy');

    // Cuti
    Route::get('/cuti', [CutiController::class, 'index'])->name('cuti.index');
    // Approval Cuti (admin langsung ubah status pengajuan)
Route::put('/cuti/pengajuan/{id}/setujui', [CutiController::class, 'setujui'])->name('cuti.setujui');
Route::put('/cuti/pengajuan/{id}/tolak', [CutiController::class, 'tolak'])->name('cuti.tolak');

    // Kompensasi & Slip
    Route::get('/kompensasi', [KompensasiController::class, 'index'])->name('kompensasi.index');
    Route::post('/kompensasi', [KompensasiController::class, 'store'])->name('kompensasi.store');
    Route::get('/slip', [SlipController::class, 'index'])->name('slip.index');
    Route::post('/slip', [SlipController::class, 'store'])->name('slip.store');
    Route::post('/slip/batch', [SlipController::class, 'batch'])->name('slip.batch');

    Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
    Route::post('/absensi', [AbsensiController::class, 'store'])->name('absensi.store');
    Route::put('/absensi/{id}', [AbsensiController::class, 'update'])->name('absensi.update');
    Route::delete('/absensi/{id}', [AbsensiController::class, 'destroy'])->name('absensi.destroy');

    Route::get('/sync', [SyncController::class, 'index'])->name('sync.index');
    Route::post('/sync/keycloak', [SyncController::class, 'syncKeycloak'])->name('sync.keycloak');

    Route::get('/tukar-dinas', [TukarDinasController::class, 'index'])->name('tukar-dinas.index');
    Route::put('/tukar-dinas/{id}', [TukarDinasController::class, 'updateStatus'])->name('tukar-dinas.update');

    Route::get('/pengajuan-absen', [PengajuanAbsenController::class, 'index'])->name('pengajuan-absen.index');
    Route::put('/pengajuan-absen/{id}', [PengajuanAbsenController::class, 'updateStatus'])->name('pengajuan-absen.update');
});

Route::prefix('jadwal')->name('jadwal.')->group(function () {
    Route::get('/', [JadwalController::class, 'index'])->name('index');
    Route::post('/', [JadwalController::class, 'storeSingle'])->name('store');
    Route::post('/import', [JadwalController::class, 'import'])->name('import');
    Route::get('/template', [JadwalController::class, 'downloadTemplate'])->name('template');
    Route::delete('/', [JadwalController::class, 'destroy'])->name('destroy');
});

Route::get('/admin/cuti', [PengajuanCutiController::class, 'index'])->name('cuti.index');
Route::put('/admin/cuti/{id}/setujui', [PengajuanCutiController::class, 'setujui'])->name('cuti.setujui');
Route::put('/admin/cuti/{id}/tolak', [PengajuanCutiController::class, 'tolak'])->name('cuti.tolak');

Route::post('admin/pengajuan-absen/bulk', [PengajuanAbsenController::class, 'bulkAction'])
       ->name('pengajuan-absen.bulk');

Route::prefix('jadwal')->name('jadwal.')->group(function () {
    Route::get('/', [JadwalController::class, 'index'])->name('index');
    Route::post('/', [JadwalController::class, 'storeSingle'])->name('store');
    Route::put('/', [JadwalController::class, 'updateSingle'])->name('update');  // ← BARU
    Route::post('/import', [JadwalController::class, 'import'])->name('import');
    Route::get('/template', [JadwalController::class, 'downloadTemplate'])->name('template');
    Route::delete('/', [JadwalController::class, 'destroy'])->name('destroy');
});
