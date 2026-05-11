@extends('karyawan.layout')

@section('title', 'Akun Belum Terdaftar')

@push('styles')
<style>
    .not-registered-card {
        max-width: 560px;
        margin: 40px auto;
        background: var(--card-bg);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-md);
        padding: 40px 32px;
        text-align: center;
    }
    .not-registered-icon {
        width: 80px; height: 80px;
        margin: 0 auto 20px;
        background: #fef3c7;
        color: #b45309;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 38px;
    }
    .not-registered-title {
        font-size: 20px;
        font-weight: 800;
        color: var(--text-primary);
        margin-bottom: 10px;
    }
    .not-registered-desc {
        font-size: 14px;
        color: var(--text-secondary);
        line-height: 1.6;
        margin-bottom: 24px;
    }
    .info-box {
        background: #f8fafc;
        border-left: 4px solid var(--accent);
        border-radius: 8px;
        padding: 14px 16px;
        text-align: left;
        margin-bottom: 24px;
        font-size: 13px;
        color: var(--text-secondary);
    }
    .info-box strong { color: var(--text-primary); }
</style>
@endpush

@section('content')
<div class="not-registered-card">
    <div class="not-registered-icon">
        <i class="bi bi-exclamation-triangle"></i>
    </div>
    <h1 class="not-registered-title">Akun Belum Terdaftar</h1>
    <p class="not-registered-desc">
        Login Anda berhasil, namun data pegawai belum terdaftar di sistem SDI.
        Silakan hubungi admin untuk mendaftarkan data Anda agar dapat mengakses fitur karyawan.
    </p>

    <div class="info-box">
        <strong><i class="bi bi-info-circle"></i> Yang perlu Anda siapkan:</strong>
        <ul style="margin:8px 0 0 18px; padding:0">
            <li>Username Keycloak (yang Anda gunakan untuk login)</li>
            <li>Nama lengkap & NIK</li>
            <li>Unit kerja & jabatan</li>
        </ul>
    </div>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn-outline-modern">
            <i class="bi bi-box-arrow-left"></i> Kembali ke Halaman Login
        </button>
    </form>
</div>
@endsection
