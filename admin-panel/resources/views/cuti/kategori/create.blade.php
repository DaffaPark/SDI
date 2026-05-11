@extends('layouts.admin')

@section('title', 'Tambah Kategori')

@push('styles')
<style>
    .page-head {
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .back-btn {
        width: 38px; height: 38px;
        border-radius: 8px;
        background: #f1f5f9;
        color: #475569;
        display: flex; align-items: center; justify-content: center;
        text-decoration: none;
        transition: all 0.15s;
        flex-shrink: 0;
    }
    .back-btn:hover { background: #e2e8f0; color: #0f172a; }
    .page-head h1 {
        font-size: 22px;
        font-weight: 800;
        margin: 0;
        color: #0f172a;
        display: flex; align-items: center; gap: 10px;
    }
    .page-head h1 i { color: #2563eb; }
    .page-head .sub {
        font-size: 13px;
        color: #64748b;
        margin-top: 2px;
    }

    .form-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 26px 28px;
        max-width: 600px;
    }

    .form-group { margin-bottom: 18px; }
    .form-group label {
        display: block;
        font-size: 12.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #475569;
        margin-bottom: 6px;
    }
    .form-group label .req { color: #dc2626; }
    .form-control,
    .form-select {
        display: block;
        width: 100%;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 10px 14px;
        font-size: 14px;
        background: #fff;
        transition: border-color 0.15s, box-shadow 0.15s;
    }
    .form-control:focus,
    .form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.15);
        outline: none;
    }
    .form-help {
        font-size: 12px;
        color: #94a3b8;
        margin-top: 4px;
    }

    /* Pilihan jenis sebagai radio card */
    .jenis-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
    }
    .jenis-card {
        position: relative;
        padding: 14px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        cursor: pointer;
        text-align: center;
        transition: all 0.15s;
        background: #fff;
    }
    .jenis-card:hover { border-color: #cbd5e1; background: #f8fafc; }
    .jenis-card input { position: absolute; opacity: 0; pointer-events: none; }
    .jenis-card .ico {
        width: 36px; height: 36px;
        border-radius: 8px;
        margin: 0 auto 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: 18px;
    }
    .jenis-card .nm { font-size: 13px; font-weight: 700; color: #0f172a; }
    .jenis-card.selected {
        border-color: #2563eb;
        background: #eff6ff;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.12);
    }
    .jenis-card.cuti  .ico { background: #dbeafe; color: #1e40af; }
    .jenis-card.izin  .ico { background: #fef3c7; color: #92400e; }
    .jenis-card.sakit .ico { background: #ede9fe; color: #6d28d9; }

    .form-actions {
        display: flex;
        gap: 10px;
        padding-top: 18px;
        border-top: 1px solid #e2e8f0;
        margin-top: 24px;
    }
    .btn-submit {
        background: linear-gradient(135deg, #16a34a, #15803d);
        color: #fff;
        border: none;
        padding: 10px 22px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 4px 12px rgba(22,163,74,0.25);
        transition: transform 0.15s, box-shadow 0.15s;
    }
    .btn-submit:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(22,163,74,0.35);
    }
    .btn-cancel {
        background: #f1f5f9;
        color: #475569;
        border: none;
        padding: 10px 22px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .btn-cancel:hover { background: #e2e8f0; color: #0f172a; }

    .alert-modern {
        padding: 12px 16px;
        border-radius: 10px;
        font-size: 13px;
        margin-bottom: 16px;
        display: flex;
        align-items: flex-start;
        gap: 8px;
    }
    .alert-modern.danger { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
    .alert-modern ul { margin: 4px 0 0 0; padding-left: 18px; }

    @media (max-width: 575.98px) {
        .form-card { padding: 18px; }
        .jenis-grid { grid-template-columns: 1fr; }
        .form-actions { flex-direction: column; }
        .form-actions .btn-submit, .form-actions .btn-cancel { width: 100%; justify-content: center; }
    }
</style>
@endpush

@section('content')

<div class="page-head">
    <a href="{{ route('kategori-cuti.index') }}" class="back-btn" title="Kembali">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h1><i class="bi bi-plus-square-fill"></i> Tambah Kategori</h1>
        <div class="sub">Tambahkan kategori baru untuk pengajuan cuti, izin, atau sakit</div>
    </div>
</div>

@if($errors->any())
    <div class="alert-modern danger">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div>
            <strong>Periksa kembali isian Anda:</strong>
            <ul>
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

<div class="form-card">
    <form action="{{ route('kategori-cuti.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Nama Kategori <span class="req">*</span></label>
            <input type="text" name="nama"
                   class="form-control"
                   value="{{ old('nama') }}"
                   placeholder="Contoh: Cuti Tahunan, Izin Sakit, Cuti Melahirkan"
                   maxlength="50"
                   autofocus required>
            <div class="form-help">Maksimal 50 karakter. Nama akan tampil pada form pengajuan karyawan.</div>
        </div>

        <div class="form-group">
            <label>Jenis <span class="req">*</span></label>
            <div class="jenis-grid">
                @php $oldJenis = (int) old('jenis', 1); @endphp
                <label class="jenis-card cuti {{ $oldJenis === 1 ? 'selected' : '' }}">
                    <input type="radio" name="jenis" value="1" {{ $oldJenis === 1 ? 'checked' : '' }}>
                    <div class="ico"><i class="bi bi-airplane"></i></div>
                    <div class="nm">Cuti</div>
                </label>
                <label class="jenis-card izin {{ $oldJenis === 2 ? 'selected' : '' }}">
                    <input type="radio" name="jenis" value="2" {{ $oldJenis === 2 ? 'checked' : '' }}>
                    <div class="ico"><i class="bi bi-envelope-paper"></i></div>
                    <div class="nm">Izin</div>
                </label>
                <label class="jenis-card sakit {{ $oldJenis === 3 ? 'selected' : '' }}">
                    <input type="radio" name="jenis" value="3" {{ $oldJenis === 3 ? 'checked' : '' }}>
                    <div class="ico"><i class="bi bi-thermometer-half"></i></div>
                    <div class="nm">Sakit</div>
                </label>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-submit">
                <i class="bi bi-check-lg"></i> Simpan Kategori
            </button>
            <a href="{{ route('kategori-cuti.index') }}" class="btn-cancel">
                <i class="bi bi-x-lg"></i> Batal
            </a>
        </div>
    </form>
</div>

@endsection

@push('scripts')
<script>
(function() {
    'use strict';
    const cards = document.querySelectorAll('.jenis-card');
    cards.forEach(card => {
        card.addEventListener('click', () => {
            cards.forEach(c => c.classList.remove('selected'));
            card.classList.add('selected');
            card.querySelector('input').checked = true;
        });
    });
})();
</script>
@endpush
