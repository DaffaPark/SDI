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
use App\Http\Controllers\TukarDinasController;
use App\Http\Controllers\PengajuanAbsenController;
use App\Http\Controllers\AkunController;
use App\Http\Controllers\IzinSakitController;

Route::get('/', fn() => redirect('/login'));

Route::get('/login', [ManualAuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [ManualAuthController::class, 'login']);
Route::post('/logout', [ManualAuthController::class, 'logout'])->name('logout');

// ========== KARYAWAN (level >= 1) ==========
Route::middleware(['auth', 'level:>=1'])->group(function () {
    Route::get('/karyawan/dashboard', [KaryawanController::class, 'dashboard'])->name('karyawan.dashboard');
    Route::get('/karyawan/profil', [KaryawanController::class, 'profil'])->name('karyawan.profil');
    Route::put('/karyawan/profil', [KaryawanController::class, 'updateProfil'])->name('karyawan.profil.update');
    Route::post('/karyawan/profil/password', [KaryawanController::class, 'updatePassword'])->name('karyawan.profil.password');
    Route::post('/karyawan/profil/pj', [KaryawanController::class, 'updatePj'])->name('karyawan.profil.pj');
    Route::get('/karyawan/riwayat-presensi', [KaryawanController::class, 'riwayatPresensi'])->name('karyawan.riwayat-presensi');
    Route::post('/karyawan/absen/masuk', [KaryawanController::class, 'absenMasuk'])->name('karyawan.absen.masuk');
    Route::post('/karyawan/absen/pulang', [KaryawanController::class, 'absenPulang'])->name('karyawan.absen.pulang');
    Route::get('/karyawan/slip', [KaryawanController::class, 'slipGaji'])->name('karyawan.slip');
    Route::get('/karyawan/tukar-dinas', [KaryawanController::class, 'tukarDinas'])->name('karyawan.tukar-dinas');
    Route::post('/karyawan/tukar-dinas', [KaryawanController::class, 'ajukanTukarDinas'])->name('karyawan.tukar-dinas.ajukan');
    Route::get('/karyawan/pengajuan-absen', [KaryawanController::class, 'pengajuanAbsen'])->name('karyawan.pengajuan-absen');
    Route::post('/karyawan/pengajuan-absen', [KaryawanController::class, 'ajukanPerbaikanAbsen'])->name('karyawan.pengajuan-absen.ajukan');
    Route::get('/karyawan/daftar-pengajuan', [KaryawanController::class, 'daftarPengajuan'])->name('karyawan.daftar-pengajuan');
    Route::put('/karyawan/daftar-pengajuan/{sumber}/{id}/status', [KaryawanController::class, 'updateStatusDaftarPengajuan'])->name('karyawan.daftar-pengajuan.status');
    Route::get('/karyawan/izin-sakit', [IzinSakitController::class, 'index'])->name('izin-sakit.index');
    Route::post('/karyawan/izin-sakit', [IzinSakitController::class, 'store'])->name('izin-sakit.store');
    Route::get('/karyawan/izin-sakit/{id}/surat', [IzinSakitController::class, 'downloadSurat'])->name('izin-sakit.download');

    // CUTI KARYAWAN (satu pintu)
    Route::prefix('cuti')->name('cuti.')->group(function () {
        Route::get('/', [CutiController::class, 'index'])->name('index');
        Route::get('/form', [CutiController::class, 'index'])->name('form'); // alias
        Route::post('/', [CutiController::class, 'store'])->name('store');
        Route::get('/pengambilan', [CutiController::class, 'pengambilan'])->name('pengambilan');
        Route::post('/pengambilan', [CutiController::class, 'storePengambilan'])->name('pengambilan.store');
    });
});

// ========== APPROVAL (atasan, level >=3) ==========
Route::middleware(['auth', 'level:>=3'])->group(function () {
    Route::get('/cuti/approvals', [CutiController::class, 'myApprovals'])->name('cuti.my-approvals');
    Route::get('/cuti/approval/{id}', [CutiController::class, 'showApprovalForm'])->name('cuti.approval-form');
    Route::put('/cuti/approval/{id}/approve', [CutiController::class, 'approveRequest'])->name('cuti.approve');
    Route::put('/cuti/approval/{id}/reject', [CutiController::class, 'rejectRequest'])->name('cuti.reject');
});

// ========== ADMIN (level 7,8,>=50) untuk fitur umum ==========
Route::middleware(['auth', 'level:7,8,>=50'])->group(function () {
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
    Route::resource('akun', AkunController::class)->except(['show']);
    Route::put('/akun/{id}/toggle-status', [AkunController::class, 'toggleStatus'])->name('akun.toggle-status');
    Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
    Route::get('/jadwal/create', [JadwalController::class, 'create'])->name('jadwal.create');
    Route::post('/jadwal/single', [JadwalController::class, 'storeSingle'])->name('jadwal.store');
    Route::post('/jadwal/batch', [JadwalController::class, 'batch'])->name('jadwal.batch');
    Route::delete('/jadwal', [JadwalController::class, 'destroy'])->name('jadwal.destroy');
    Route::get('/kompensasi', [KompensasiController::class, 'index'])->name('kompensasi.index');
    Route::post('/kompensasi', [KompensasiController::class, 'store'])->name('kompensasi.store');
    Route::get('/slip', [SlipController::class, 'index'])->name('slip.index');
    Route::post('/slip', [SlipController::class, 'store'])->name('slip.store');
    Route::post('/slip/batch', [SlipController::class, 'batch'])->name('slip.batch');
    Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
    Route::post('/absensi', [AbsensiController::class, 'store'])->name('absensi.store');
    Route::put('/absensi/{id}', [AbsensiController::class, 'update'])->name('absensi.update');
    Route::delete('/absensi/{id}', [AbsensiController::class, 'destroy'])->name('absensi.destroy');
    Route::get('/tukar-dinas', [TukarDinasController::class, 'index'])->name('tukar-dinas.index');
    Route::put('/tukar-dinas/{id}', [TukarDinasController::class, 'updateStatus'])->name('tukar-dinas.update');
    Route::get('/pengajuan-absen', [PengajuanAbsenController::class, 'index'])->name('pengajuan-absen.index');
    Route::put('/pengajuan-absen/{id}', [PengajuanAbsenController::class, 'updateStatus'])->name('pengajuan-absen.update');
});

// ========== ADMIN CUTI (khusus lihat semua pengajuan) ==========
Route::middleware(['auth', 'level:7,8,>=50'])->group(function () {
    Route::get('/admin/cuti', [CutiController::class, 'adminIndex'])->name('admin.cuti.index');
    Route::put('/admin/cuti/pengajuan/{id}/setujui', [CutiController::class, 'setujui'])->name('admin.cuti.setujui');
    Route::put('/admin/cuti/pengajuan/{id}/tolak', [CutiController::class, 'tolak'])->name('admin.cuti.tolak');
    Route::get('/admin/izin-sakit', [IzinSakitController::class, 'adminIndex'])->name('admin.izin-sakit.index');
    Route::put('/admin/izin-sakit/{id}', [IzinSakitController::class, 'updateStatus'])->name('admin.izin-sakit.update');
});

// ========== JADWAL PREFIX ==========
Route::prefix('jadwal')->name('jadwal.')->group(function () {
    Route::get('/', [JadwalController::class, 'index'])->name('index');
    Route::get('/{id_pegawai}/edit', [JadwalController::class, 'editByPegawai'])->name('edit');
    Route::post('/', [JadwalController::class, 'storeSingle'])->name('store');
    Route::put('/', [JadwalController::class, 'updateSingle'])->name('update');
    Route::post('/import', [JadwalController::class, 'import'])->name('import');
    Route::get('/template', [JadwalController::class, 'downloadTemplate'])->name('template');
    Route::delete('/', [JadwalController::class, 'destroy'])->name('destroy');
});

// ========== BULK ACTION ==========
Route::post('/admin/pengajuan-absen/bulk', [PengajuanAbsenController::class, 'bulkAction'])
    ->name('pengajuan-absen.bulk')
    ->middleware('auth');
