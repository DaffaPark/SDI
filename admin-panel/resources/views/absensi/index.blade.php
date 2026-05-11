@extends('layouts.admin')

@section('title', 'Data Absensi')

@push('styles')
<style>
    /* ── STATS ROW ── */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }

    .stat-card {
        background: var(--card-bg);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        padding: 18px 20px;
        display: flex;
        align-items: center;
        gap: 14px;
        transition: box-shadow var(--transition);
    }

    .stat-card:hover { box-shadow: var(--shadow-md); }

    .stat-icon {
        width: 46px; height: 46px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .stat-info .value { font-size: 22px; font-weight: 800; color: var(--text-primary); line-height: 1; }
    .stat-info .label { font-size: 12px; color: var(--text-secondary); font-weight: 500; margin-top: 3px; }

    /* ── FILTER TOOLBAR ── */
    .filter-bar {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 16px 20px;
        margin-bottom: 20px;
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: flex-end;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 5px;
        flex: 1;
        min-width: 140px;
    }

    .filter-group label {
        font-size: 11.5px;
        font-weight: 600;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .filter-input {
        height: 38px;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 0 12px;
        font-size: 13.5px;
        font-family: inherit;
        color: var(--text-primary);
        background: var(--bg-main);
        transition: border-color var(--transition);
        outline: none;
        width: 100%;
    }

    .filter-input:focus { border-color: var(--accent); background: #fff; }

    .search-wrapper { flex: 2; min-width: 220px; }

    .search-inner { position: relative; }

    .search-inner i {
        position: absolute;
        left: 12px; top: 50%;
        transform: translateY(-50%);
        color: var(--text-secondary);
        font-size: 15px;
        pointer-events: none;
    }

    .search-inner .filter-input { padding-left: 36px; }

    .filter-actions {
        display: flex;
        gap: 8px;
        align-items: flex-end;
        flex-shrink: 0;
    }

    .btn-filter {
        height: 38px;
        padding: 0 16px;
        border-radius: var(--radius-sm);
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        border: none;
        transition: all var(--transition);
        white-space: nowrap;
        text-decoration: none;
    }

    .btn-filter-primary { background: var(--accent); color: #fff; }
    .btn-filter-primary:hover { background: var(--accent-dark); color: #fff; }

    .btn-filter-outline {
        background: transparent;
        color: var(--text-secondary);
        border: 1.5px solid var(--border);
    }
    .btn-filter-outline:hover { border-color: var(--accent); color: var(--accent); background: var(--accent-light); }

    /* ── TABLE ── */
    .table-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        border-bottom: 1px solid var(--border);
        flex-wrap: wrap;
        gap: 10px;
    }

    .table-info { font-size: 13px; color: var(--text-secondary); }
    .table-info strong { color: var(--text-primary); }

    .table-responsive-modern { overflow-x: auto; -webkit-overflow-scrolling: touch; }

    table.modern-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 720px;
    }

    .modern-table thead th {
        background: #f8fafc;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: var(--text-secondary);
        padding: 11px 16px;
        border-bottom: 1px solid var(--border);
        white-space: nowrap;
        text-align: left;
    }

    .modern-table tbody tr {
        transition: background var(--transition);
        border-bottom: 1px solid #f1f5f9;
    }

    .modern-table tbody tr:hover { background: #f8faff; }
    .modern-table tbody tr:last-child { border-bottom: none; }

    .modern-table tbody td {
        padding: 13px 16px;
        font-size: 13.5px;
        color: var(--text-primary);
        vertical-align: middle;
    }

    .name-cell { display: flex; align-items: center; gap: 10px; }
    .name-text .primary { font-weight: 600; font-size: 13.5px; }
    .name-text .secondary { font-size: 11.5px; color: var(--text-secondary); margin-top: 1px; }

    .avatar-cell {
        width: 34px; height: 34px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 13px; font-weight: 700;
        color: #fff;
        flex-shrink: 0;
    }

    /* ── BADGES ── */
    .badge-time {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 10px;
        border-radius: 50px;
        font-size: 11.5px;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }
    .badge-masuk { background: #dcfce7; color: #15803d; }
    .badge-pulang { background: #dbeafe; color: #1d4ed8; }
    .badge-empty { background: #f1f5f9; color: #94a3b8; }

    .badge-status {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 10px;
        border-radius: 50px;
        font-size: 11.5px;
        font-weight: 600;
    }
    .badge-lengkap { background: #dcfce7; color: #15803d; }
    .badge-sebagian { background: #fef3c7; color: #b45309; }
    .badge-tidak { background: #fee2e2; color: #dc2626; }

    /* ── ACTIONS ── */
    .action-group { display: flex; gap: 5px; justify-content: center; }

    .btn-action {
        width: 30px; height: 30px;
        border-radius: 7px;
        border: none;
        display: inline-flex; align-items: center; justify-content: center;
        cursor: pointer;
        font-size: 14px;
        transition: all var(--transition);
        text-decoration: none;
    }

    .btn-action-edit { background: #fefce8; color: #ca8a04; }
    .btn-action-edit:hover { background: #f59e0b; color: #fff; }
    .btn-action-delete { background: #fef2f2; color: #dc2626; }
    .btn-action-delete:hover { background: #ef4444; color: #fff; }

    /* ── EMPTY STATE ── */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: var(--text-secondary);
    }
    .empty-state i { font-size: 48px; margin-bottom: 12px; opacity: 0.3; }
    .empty-state h5 { font-size: 15px; font-weight: 600; margin-bottom: 4px; color: var(--text-primary); }
    .empty-state p { font-size: 13px; }

    /* ── PAGINATION ── */
    .pagination-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 20px;
        border-top: 1px solid var(--border);
        flex-wrap: wrap;
        gap: 10px;
    }

    .pagination-modern {
        display: inline-flex;
        gap: 4px;
        margin: 0;
        padding: 0;
        list-style: none;
        flex-wrap: wrap;
    }
    .pagination-modern .page-link-modern {
        min-width: 34px; height: 34px;
        padding: 0 10px;
        display: inline-flex; align-items: center; justify-content: center;
        border-radius: 7px;
        font-size: 13px; font-weight: 600;
        color: var(--text-secondary);
        background: transparent;
        border: 1px solid var(--border);
        text-decoration: none;
        transition: all var(--transition);
    }
    .pagination-modern .page-link-modern:hover { border-color: var(--accent); color: var(--accent); }
    .pagination-modern .page-link-modern.active { background: var(--accent); color: #fff; border-color: var(--accent); }

    /* ── MOBILE CARD VIEW ── */
    .absen-cards { display: none; }
    .absen-card {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 14px;
        margin-bottom: 10px;
    }
    .absen-card-header {
        display: flex;
        align-items: center;
        gap: 10px;
        padding-bottom: 10px;
        border-bottom: 1px solid #f1f5f9;
        margin-bottom: 10px;
    }
    .absen-card-body {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-bottom: 12px;
    }
    .absen-card-row .label {
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-secondary);
        margin-bottom: 3px;
    }
    .absen-card-row .value { font-size: 13px; font-weight: 600; }
    .absen-card-actions {
        display: flex;
        gap: 8px;
        padding-top: 10px;
        border-top: 1px solid #f1f5f9;
    }
    .absen-card-actions .btn-action { flex: 1; height: 36px; border-radius: 8px; }

    /* ── MODAL ── */
    .modal-modern .modal-dialog {
        max-width: 560px;     /* Default modal lebih lega di desktop */
    }
    .modal-modern .modal-content {
        border-radius: 16px;
        border: none;
        box-shadow: var(--shadow-lg);
        overflow: hidden;
    }
    .modal-modern .modal-header {
        background: linear-gradient(135deg, #1e40af 0%, #2563eb 100%);
        border: none;
        padding: 20px 28px;
    }
    .modal-modern .modal-header.success-header {
        background: linear-gradient(135deg, #15803d 0%, #16a34a 100%);
    }
    .modal-modern .modal-title { color: #fff; font-weight: 700; font-size: 17px; }
    .modal-modern .modal-header .btn-close { filter: invert(1); }
    .modal-modern .modal-body { padding: 26px 28px; }
    .modal-modern .modal-footer {
        border: none;
        padding: 16px 28px 22px;
        background: #f8fafc;
        gap: 8px;
    }

    /* Form group spacing */
    .form-group-modern { margin-bottom: 18px; }
    .form-group-modern:last-child { margin-bottom: 0; }

    .form-label-modern {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-secondary);
        margin-bottom: 7px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .form-label-modern i { font-size: 14px; color: var(--accent); }
    .form-label-modern .required { color: #dc2626; }

    /* Input wrapper untuk icon di dalam input */
    .input-icon-wrapper { position: relative; }
    .input-icon-wrapper > i.input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-secondary);
        font-size: 15px;
        pointer-events: none;
        z-index: 1;
    }
    .input-icon-wrapper > .form-input-modern { padding-left: 40px; }

    .form-input-modern {
        width: 100%;
        height: 44px;
        border: 1.5px solid var(--border);
        border-radius: 10px;
        padding: 0 14px;
        font-size: 14px;
        font-family: inherit;
        color: var(--text-primary);
        background: #fff;
        outline: none;
        transition: all var(--transition);
    }
    .form-input-modern:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }
    .form-input-modern:disabled { background: #f8fafc; color: var(--text-secondary); cursor: not-allowed; }
    .form-input-modern::placeholder { color: #94a3b8; }
    textarea.form-input-modern { height: auto; padding: 12px 14px; resize: vertical; min-height: 80px; line-height: 1.5; }

    .form-helper-text {
        font-size: 11.5px;
        color: var(--text-secondary);
        margin-top: 5px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .form-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }

    .btn-primary-modern {
        background: var(--accent);
        color: #fff;
        border: none;
        height: 40px;
        padding: 0 18px;
        border-radius: var(--radius-sm);
        font-size: 13.5px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .btn-primary-modern:hover { background: var(--accent-dark); color: #fff; }

    .btn-success-modern {
        background: #16a34a;
        color: #fff;
        border: none;
        height: 40px;
        padding: 0 18px;
        border-radius: var(--radius-sm);
        font-size: 13.5px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .btn-success-modern:hover { background: #15803d; color: #fff; }

    .btn-outline-modern {
        background: transparent;
        color: var(--text-secondary);
        border: 1.5px solid var(--border);
        height: 40px;
        padding: 0 18px;
        border-radius: var(--radius-sm);
        font-size: 13.5px;
        font-weight: 600;
        cursor: pointer;
    }

    /* ── ALERT TOAST ── */
    .alert-modern {
        border: none;
        border-radius: var(--radius);
        padding: 14px 18px;
        font-size: 13.5px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 16px;
    }
    .alert-modern.alert-success { background: #dcfce7; color: #15803d; }
    .alert-modern.alert-danger { background: #fee2e2; color: #b91c1c; }

    /* ── RESPONSIVE ── */
    @media (max-width: 991.98px) {
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 767.98px) {
        .filter-group { min-width: 100%; flex: 1 1 100%; }
        .filter-actions { width: 100%; }
        .filter-actions .btn-filter { flex: 1; justify-content: center; }
        .form-row-2 { grid-template-columns: 1fr; gap: 14px; }

        /* Hide table, show cards */
        .table-responsive-modern { display: none; }
        .absen-cards { display: block; padding: 14px; }
        .table-toolbar { padding: 14px; }

        /* Modal full-width di mobile dengan sedikit margin */
        .modal-modern .modal-dialog {
            max-width: none;
            margin: 12px;
        }
        .modal-modern .modal-header { padding: 16px 20px; }
        .modal-modern .modal-title { font-size: 16px; }
        .modal-modern .modal-body { padding: 20px; }
        .modal-modern .modal-footer { padding: 14px 20px 18px; }

        .form-input-modern { height: 46px; font-size: 15px; }    /* Lebih nyaman untuk thumb */
        textarea.form-input-modern { height: auto; min-height: 80px; }

        /* Footer button stack vertical agar mudah di-tap */
        .modal-modern .modal-footer .btn-primary-modern,
        .modal-modern .modal-footer .btn-success-modern,
        .modal-modern .modal-footer .btn-outline-modern {
            flex: 1;
            justify-content: center;
            height: 46px;
        }
    }

    @media (max-width: 480px) {
        .stats-grid { gap: 10px; }
        .stat-card { padding: 14px; }
        .stat-icon { width: 38px; height: 38px; font-size: 17px; }
        .stat-info .value { font-size: 18px; }
        .absen-card-body { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Data Absensi</h1>
        <p class="page-subtitle">Manajemen absensi pegawai per bulan & unit kerja</p>
    </div>
    <button type="button" class="btn-success-modern" data-bs-toggle="modal" data-bs-target="#tambahModal">
        <i class="bi bi-plus-lg"></i> Tambah Absensi
    </button>
</div>

{{-- ── FLASH MESSAGES ── --}}
@if(session('success'))
    <div class="alert-modern alert-success">
        <i class="bi bi-check-circle-fill"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif
@if(session('error'))
    <div class="alert-modern alert-danger">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <span>{{ session('error') }}</span>
    </div>
@endif

{{-- ── STATS ── --}}
@php
    $totalAbsen = is_countable($absensi) ? count($absensi) : 0;
    $totalLengkap = collect($absensi)->filter(fn($a) => !empty($a['jam_masuk']) && !empty($a['jam_pulang']))->count();
    $totalSebagian = collect($absensi)->filter(fn($a) => (!empty($a['jam_masuk']) && empty($a['jam_pulang'])) || (empty($a['jam_masuk']) && !empty($a['jam_pulang'])))->count();
    $totalTidak = $totalAbsen - $totalLengkap - $totalSebagian;
    $namaBulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
@endphp

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background:#dbeafe;color:#2563eb"><i class="bi bi-calendar-check-fill"></i></div>
        <div class="stat-info">
            <div class="value">{{ number_format($totalAbsen) }}</div>
            <div class="label">Total Absensi {{ $namaBulan[(int)$bulan] ?? '' }} {{ $tahun }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#dcfce7;color:#15803d"><i class="bi bi-check2-circle"></i></div>
        <div class="stat-info">
            <div class="value">{{ number_format($totalLengkap) }}</div>
            <div class="label">Absen Lengkap</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fef3c7;color:#b45309"><i class="bi bi-clock-history"></i></div>
        <div class="stat-info">
            <div class="value">{{ number_format($totalSebagian) }}</div>
            <div class="label">Belum Lengkap</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fee2e2;color:#dc2626"><i class="bi bi-x-circle-fill"></i></div>
        <div class="stat-info">
            <div class="value">{{ number_format($totalTidak) }}</div>
            <div class="label">Tidak Hadir</div>
        </div>
    </div>
</div>

{{-- ── FILTER BAR (server-side, single GET form) ── --}}
<form method="GET" action="{{ route('absensi.index') }}" class="filter-bar">
    <div class="filter-group search-wrapper">
        <label>Cari Pegawai</label>
        <div class="search-inner">
            <i class="bi bi-search"></i>
            <input type="text" name="cari" id="searchInput" class="filter-input"
                   placeholder="Nama atau NIK pegawai..."
                   value="{{ $cari ?? '' }}">
        </div>
    </div>

    <div class="filter-group" style="max-width:200px">
        <label>Unit</label>
        <select name="id_unit" class="filter-input">
            <option value="0">Semua Unit</option>
            @foreach($units as $u)
                <option value="{{ $u['id_unit'] }}" {{ (string)$idUnit === (string)$u['id_unit'] ? 'selected' : '' }}>
                    {{ $u['nama_unit'] }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="filter-group" style="max-width:140px">
        <label>Bulan</label>
        <select name="bulan" class="filter-input">
            @for($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}" {{ (int)$bulan === $m ? 'selected' : '' }}>
                    {{ $namaBulan[$m] }}
                </option>
            @endfor
        </select>
    </div>

    <div class="filter-group" style="max-width:120px">
        <label>Tahun</label>
        <input type="number" name="tahun" value="{{ $tahun }}" class="filter-input"
               min="2020" max="{{ date('Y') + 1 }}">
    </div>

    <div class="filter-actions">
        <button type="submit" class="btn-filter btn-filter-primary">
            <i class="bi bi-funnel"></i> Filter
        </button>
        <a href="{{ route('absensi.index') }}" class="btn-filter btn-filter-outline">
            <i class="bi bi-x-circle"></i> Reset
        </a>
    </div>
</form>

{{-- ── TABLE / CARD ── --}}
<div class="card-modern">
    <div class="table-toolbar">
        <div class="table-info">
            Menampilkan <strong>{{ $totalAbsen }}</strong> data absensi
            @if(!empty($cari))
                untuk pencarian "<strong>{{ $cari }}</strong>"
            @endif
        </div>
    </div>

    {{-- Desktop: Table --}}
    <div class="table-responsive-modern">
        <table class="modern-table">
            <thead>
                <tr>
                    <th style="width:35%">Pegawai</th>
                    <th>Tanggal</th>
                    <th>Jam Masuk</th>
                    <th>Jam Pulang</th>
                    <th>Status</th>
                    <th style="text-align:center; width:100px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($absensi as $a)
                @php
                    $name = $a['nama_pegawai'] ?? ('ID: ' . ($a['id_pegawai'] ?? '-'));
                    $initial = strtoupper(substr($name, 0, 1));
                    $colors = ['#2563eb','#7c3aed','#0891b2','#059669','#d97706','#dc2626','#db2777'];
                    $color = $colors[crc32($name) % count($colors)];

                    $jamMasuk = !empty($a['jam_masuk']) ? substr($a['jam_masuk'], 0, 5) : null;
                    $jamPulang = !empty($a['jam_pulang']) ? substr($a['jam_pulang'], 0, 5) : null;

                    if ($jamMasuk && $jamPulang) {
                        $statusLabel = 'Lengkap'; $statusClass = 'badge-lengkap'; $statusIcon = 'check-circle-fill';
                    } elseif ($jamMasuk || $jamPulang) {
                        $statusLabel = 'Sebagian'; $statusClass = 'badge-sebagian'; $statusIcon = 'exclamation-circle-fill';
                    } else {
                        $statusLabel = 'Tidak Absen'; $statusClass = 'badge-tidak'; $statusIcon = 'x-circle-fill';
                    }
                @endphp
                <tr>
                    <td>
                        <div class="name-cell">
                            <div class="avatar-cell" style="background:{{ $color }}">{{ $initial }}</div>
                            <div class="name-text">
                                <div class="primary">{{ $a['nama_pegawai'] ?? 'ID: ' . ($a['id_pegawai'] ?? '-') }}</div>
                                <div class="secondary">ID: {{ $a['id_pegawai'] ?? '-' }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="white-space:nowrap">
                        {{ \Carbon\Carbon::parse($a['tanggal'])->locale('id')->isoFormat('DD MMM YYYY') }}
                    </td>
                    <td>
                        @if($jamMasuk)
                            <span class="badge-time badge-masuk"><i class="bi bi-box-arrow-in-right"></i> {{ $jamMasuk }}</span>
                        @else
                            <span class="badge-time badge-empty">—</span>
                        @endif
                    </td>
                    <td>
                        @if($jamPulang)
                            <span class="badge-time badge-pulang"><i class="bi bi-box-arrow-right"></i> {{ $jamPulang }}</span>
                        @else
                            <span class="badge-time badge-empty">—</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge-status {{ $statusClass }}">
                            <i class="bi bi-{{ $statusIcon }}" style="font-size:10px"></i> {{ $statusLabel }}
                        </span>
                    </td>
                    <td>
                        <div class="action-group">
                            <button type="button" class="btn-action btn-action-edit btn-edit-trigger"
                                    title="Edit Absensi"
                                    data-id="{{ $a['id_absensi'] }}"
                                    data-pegawai="{{ $a['nama_pegawai'] ?? ('ID ' . $a['id_pegawai']) }}"
                                    data-tanggal="{{ \Carbon\Carbon::parse($a['tanggal'])->locale('id')->isoFormat('DD MMM YYYY') }}"
                                    data-masuk="{{ $jamMasuk ?? '' }}"
                                    data-pulang="{{ $jamPulang ?? '' }}">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('absensi.destroy', $a['id_absensi']) }}" method="POST"
                                  class="d-inline" onsubmit="return confirm('Hapus absensi ini? Tindakan tidak dapat dibatalkan.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-action btn-action-delete" title="Hapus">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <i class="bi bi-calendar-x"></i>
                            <h5>Tidak ada data absensi</h5>
                            <p>Coba ubah filter atau tambah absensi manual untuk pegawai yang lupa absen</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mobile: Card View --}}
    <div class="absen-cards">
        @forelse($absensi as $a)
        @php
            $name = $a['nama_pegawai'] ?? ('ID: ' . ($a['id_pegawai'] ?? '-'));
            $initial = strtoupper(substr($name, 0, 1));
            $colors = ['#2563eb','#7c3aed','#0891b2','#059669','#d97706','#dc2626','#db2777'];
            $color = $colors[crc32($name) % count($colors)];
            $jamMasuk = !empty($a['jam_masuk']) ? substr($a['jam_masuk'], 0, 5) : null;
            $jamPulang = !empty($a['jam_pulang']) ? substr($a['jam_pulang'], 0, 5) : null;

            if ($jamMasuk && $jamPulang) {
                $statusLabel = 'Lengkap'; $statusClass = 'badge-lengkap';
            } elseif ($jamMasuk || $jamPulang) {
                $statusLabel = 'Sebagian'; $statusClass = 'badge-sebagian';
            } else {
                $statusLabel = 'Tidak Absen'; $statusClass = 'badge-tidak';
            }
        @endphp
        <div class="absen-card">
            <div class="absen-card-header">
                <div class="avatar-cell" style="background:{{ $color }}">{{ $initial }}</div>
                <div style="flex:1; min-width:0">
                    <div class="name-text">
                        <div class="primary" style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis">{{ $name }}</div>
                        <div class="secondary">{{ \Carbon\Carbon::parse($a['tanggal'])->locale('id')->isoFormat('DD MMM YYYY') }}</div>
                    </div>
                </div>
                <span class="badge-status {{ $statusClass }}">{{ $statusLabel }}</span>
            </div>
            <div class="absen-card-body">
                <div class="absen-card-row">
                    <div class="label">Jam Masuk</div>
                    <div class="value">
                        @if($jamMasuk)
                            <span class="badge-time badge-masuk"><i class="bi bi-box-arrow-in-right"></i> {{ $jamMasuk }}</span>
                        @else
                            <span style="color:var(--text-secondary)">—</span>
                        @endif
                    </div>
                </div>
                <div class="absen-card-row">
                    <div class="label">Jam Pulang</div>
                    <div class="value">
                        @if($jamPulang)
                            <span class="badge-time badge-pulang"><i class="bi bi-box-arrow-right"></i> {{ $jamPulang }}</span>
                        @else
                            <span style="color:var(--text-secondary)">—</span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="absen-card-actions">
                <button type="button" class="btn-action btn-action-edit btn-edit-trigger"
                        data-id="{{ $a['id_absensi'] }}"
                        data-pegawai="{{ $name }}"
                        data-tanggal="{{ \Carbon\Carbon::parse($a['tanggal'])->locale('id')->isoFormat('DD MMM YYYY') }}"
                        data-masuk="{{ $jamMasuk ?? '' }}"
                        data-pulang="{{ $jamPulang ?? '' }}">
                    <i class="bi bi-pencil"></i> Edit
                </button>
                <form action="{{ route('absensi.destroy', $a['id_absensi']) }}" method="POST"
                      style="flex:1" onsubmit="return confirm('Hapus absensi ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-action btn-action-delete" style="width:100%">
                        <i class="bi bi-trash3"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="empty-state">
            <i class="bi bi-calendar-x"></i>
            <h5>Tidak ada data absensi</h5>
            <p>Coba ubah filter atau tambah absensi manual</p>
        </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if(!empty($totalHalaman) && $totalHalaman > 1)
    <div class="pagination-bar">
        <div class="table-info">
            Halaman <strong>{{ $halaman }}</strong> dari <strong>{{ $totalHalaman }}</strong>
        </div>
        <ul class="pagination-modern">
            @if($halaman > 1)
                <li><a class="page-link-modern" href="{{ request()->fullUrlWithQuery(['halaman' => $halaman - 1]) }}">
                    <i class="bi bi-chevron-left"></i>
                </a></li>
            @endif

            @php
                $start = max(1, $halaman - 2);
                $end = min($totalHalaman, $halaman + 2);
            @endphp

            @if($start > 1)
                <li><a class="page-link-modern" href="{{ request()->fullUrlWithQuery(['halaman' => 1]) }}">1</a></li>
                @if($start > 2)<li><span class="page-link-modern" style="border:none">…</span></li>@endif
            @endif

            @for($i = $start; $i <= $end; $i++)
                <li>
                    <a class="page-link-modern {{ $halaman == $i ? 'active' : '' }}"
                       href="{{ request()->fullUrlWithQuery(['halaman' => $i]) }}">{{ $i }}</a>
                </li>
            @endfor

            @if($end < $totalHalaman)
                @if($end < $totalHalaman - 1)<li><span class="page-link-modern" style="border:none">…</span></li>@endif
                <li><a class="page-link-modern" href="{{ request()->fullUrlWithQuery(['halaman' => $totalHalaman]) }}">{{ $totalHalaman }}</a></li>
            @endif

            @if($halaman < $totalHalaman)
                <li><a class="page-link-modern" href="{{ request()->fullUrlWithQuery(['halaman' => $halaman + 1]) }}">
                    <i class="bi bi-chevron-right"></i>
                </a></li>
            @endif
        </ul>
    </div>
    @endif
</div>

{{-- ── MODAL TAMBAH ── --}}
<div class="modal fade modal-modern" id="tambahModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('absensi.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header success-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Tambah Absensi Manual</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group-modern">
                        <label class="form-label-modern">
                            <i class="bi bi-person-badge"></i>
                            ID Pegawai <span class="required">*</span>
                        </label>
                        <div class="input-icon-wrapper">
                            <i class="bi bi-hash input-icon"></i>
                            <input type="number" name="id_pegawai" class="form-input-modern"
                                   placeholder="Contoh: 1024" required min="1" autofocus>
                        </div>
                        <div class="form-helper-text">
                            <i class="bi bi-info-circle"></i> Masukkan ID pegawai sesuai data master
                        </div>
                    </div>

                    <div class="form-group-modern">
                        <label class="form-label-modern">
                            <i class="bi bi-calendar3"></i>
                            Tanggal Absen <span class="required">*</span>
                        </label>
                        <input type="date" name="tanggal" class="form-input-modern"
                               max="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="form-group-modern">
                        <div class="form-row-2">
                            <div>
                                <label class="form-label-modern">
                                    <i class="bi bi-box-arrow-in-right"></i>
                                    Jam Masuk <span class="required">*</span>
                                </label>
                                <input type="time" name="jam_masuk" class="form-input-modern" required>
                            </div>
                            <div>
                                <label class="form-label-modern">
                                    <i class="bi bi-box-arrow-right"></i>
                                    Jam Pulang <span class="required">*</span>
                                </label>
                                <input type="time" name="jam_pulang" class="form-input-modern" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group-modern">
                        <label class="form-label-modern">
                            <i class="bi bi-chat-left-text"></i>
                            Keterangan
                        </label>
                        <textarea name="keterangan" class="form-input-modern"
                                  placeholder="Contoh: Lupa absen karena pasien gawat darurat..."
                                  rows="3" maxlength="128"></textarea>
                        <div class="form-helper-text">
                            <i class="bi bi-info-circle"></i> Maksimal 128 karakter
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-outline-modern" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-success-modern">
                        <i class="bi bi-check-lg"></i> Simpan Absensi
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- ── MODAL EDIT (single shared) ── --}}
<div class="modal fade modal-modern" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form id="editForm" method="POST">
            @csrf @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i>Edit Absensi <span id="editId"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group-modern">
                        <label class="form-label-modern">
                            <i class="bi bi-person-badge"></i> Pegawai
                        </label>
                        <input type="text" id="editPegawai" class="form-input-modern" disabled>
                    </div>

                    <div class="form-group-modern">
                        <label class="form-label-modern">
                            <i class="bi bi-calendar3"></i> Tanggal
                        </label>
                        <input type="text" id="editTanggal" class="form-input-modern" disabled>
                    </div>

                    <div class="form-group-modern">
                        <div class="form-row-2">
                            <div>
                                <label class="form-label-modern">
                                    <i class="bi bi-box-arrow-in-right"></i> Jam Masuk
                                </label>
                                <input type="time" name="jam_masuk" id="editJamMasuk" class="form-input-modern">
                            </div>
                            <div>
                                <label class="form-label-modern">
                                    <i class="bi bi-box-arrow-right"></i> Jam Pulang
                                </label>
                                <input type="time" name="jam_pulang" id="editJamPulang" class="form-input-modern">
                            </div>
                        </div>
                    </div>

                    <div class="form-group-modern">
                        <label class="form-label-modern">
                            <i class="bi bi-chat-left-text"></i> Keterangan Perubahan
                        </label>
                        <textarea name="keterangan" class="form-input-modern"
                                  placeholder="Alasan perubahan jam absen..."
                                  rows="3" maxlength="128"></textarea>
                        <div class="form-helper-text">
                            <i class="bi bi-info-circle"></i> Riwayat perubahan akan tersimpan untuk audit
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-outline-modern" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-primary-modern">
                        <i class="bi bi-check-lg"></i> Simpan Perubahan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function() {
    'use strict';

    // ── Single shared edit modal (efisien untuk 100+ rows) ──
    const editModalEl = document.getElementById('editModal');
    const editModal = new bootstrap.Modal(editModalEl);
    const editForm = document.getElementById('editForm');
    const baseUrl = "{{ url('absensi') }}";

    document.querySelectorAll('.btn-edit-trigger').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            document.getElementById('editId').textContent = '#' + id;
            document.getElementById('editPegawai').value = this.dataset.pegawai || '-';
            document.getElementById('editTanggal').value = this.dataset.tanggal || '-';
            document.getElementById('editJamMasuk').value = this.dataset.masuk || '';
            document.getElementById('editJamPulang').value = this.dataset.pulang || '';
            editForm.action = baseUrl + '/' + id;
            editModal.show();
        });
    });

    // ── Auto-submit filter saat select berubah (UX lebih cepat) ──
    const filterForm = document.querySelector('form.filter-bar');
    if (filterForm) {
        filterForm.querySelectorAll('select').forEach(sel => {
            sel.addEventListener('change', () => filterForm.submit());
        });

        // Debounced search submit (Enter or 600ms idle)
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            let timer;
            searchInput.addEventListener('input', () => {
                clearTimeout(timer);
                timer = setTimeout(() => filterForm.submit(), 600);
            });
        }
    }

    // ── Auto-dismiss alert setelah 4 detik ──
    setTimeout(() => {
        document.querySelectorAll('.alert-modern').forEach(a => {
            a.style.transition = 'opacity 0.4s';
            a.style.opacity = '0';
            setTimeout(() => a.remove(), 400);
        });
    }, 4000);
})();
</script>
@endpush
