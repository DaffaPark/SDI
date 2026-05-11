@extends('layouts.admin')

@section('title', 'Jadwal Pegawai')

@push('styles')
<style>
    /* ── STATS ── */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 22px;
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
    .stat-info .value { font-size: 22px; font-weight: 800; line-height: 1; }
    .stat-info .label { font-size: 12px; color: var(--text-secondary); font-weight: 500; margin-top: 3px; }

    /* ── FILTER BAR ── */
    .filter-bar {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 16px 20px;
        margin-bottom: 18px;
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
        outline: none;
        width: 100%;
    }
    .filter-input:focus { border-color: var(--accent); background: #fff; }

    .search-wrapper { flex: 2; min-width: 200px; }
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
        text-decoration: none;
    }
    .btn-filter-primary { background: var(--accent); color: #fff; }
    .btn-filter-primary:hover { background: var(--accent-dark); color: #fff; }
    .btn-filter-outline {
        background: transparent;
        color: var(--text-secondary);
        border: 1.5px solid var(--border);
    }
    .btn-filter-outline:hover { border-color: var(--accent); color: var(--accent); }

    /* ── ACTION BAR ── */
    .action-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 12px;
    }

    /* ── VIEW TOGGLE ── */
    .view-toggle {
        display: inline-flex;
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 3px;
        box-shadow: var(--shadow-sm);
    }
    .view-toggle a {
        padding: 7px 14px;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-secondary);
        text-decoration: none;
        border-radius: 7px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all var(--transition);
    }
    .view-toggle a.active {
        background: var(--accent);
        color: #fff;
    }
    .view-toggle a:not(.active):hover { color: var(--accent); }

    .action-buttons { display: flex; gap: 8px; flex-wrap: wrap; }

    .btn-action-bar {
        height: 40px;
        padding: 0 16px;
        border-radius: var(--radius-sm);
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        cursor: pointer;
        border: none;
        text-decoration: none;
        transition: all var(--transition);
    }
    .btn-action-bar.primary { background: var(--accent); color: #fff; }
    .btn-action-bar.primary:hover { background: var(--accent-dark); color: #fff; transform: translateY(-1px); }
    .btn-action-bar.success { background: #16a34a; color: #fff; }
    .btn-action-bar.success:hover { background: #15803d; color: #fff; transform: translateY(-1px); }
    .btn-action-bar.outline {
        background: transparent;
        color: var(--text-secondary);
        border: 1.5px solid var(--border);
    }
    .btn-action-bar.outline:hover { border-color: var(--accent); color: var(--accent); }

    /* ── TABLE LIST ── */
    .table-wrapper {
        background: var(--card-bg);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
    }
    .table-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 20px;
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
    .modern-table tbody tr { transition: background var(--transition); border-bottom: 1px solid #f1f5f9; }
    .modern-table tbody tr:hover { background: #f8faff; }
    .modern-table tbody tr:last-child { border-bottom: none; }
    .modern-table tbody td {
        padding: 12px 16px;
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

    /* ── SHIFT BADGE ── */
    .shift-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        background: var(--accent-light);
        color: var(--accent-dark);
    }
    .shift-badge.libur { background: #fee2e2; color: #dc2626; }
    .shift-badge.kuliah { background: #ede9fe; color: #6d28d9; }
    .shift-badge.skorsing { background: #fef3c7; color: #b45309; }
    .shift-badge .time { font-weight: 500; opacity: 0.85; font-size: 11px; }

    /* ── ACTION BUTTONS ── */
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
    .empty-state p { font-size: 13px; margin-bottom: 14px; }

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

    /* ── CALENDAR GRID ── */
    .calendar-wrapper {
        background: var(--card-bg);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
    }
    .calendar-scroll {
        overflow-x: auto;
        overflow-y: visible;
        -webkit-overflow-scrolling: touch;
    }
    .calendar-table {
        border-collapse: separate;
        border-spacing: 0;
        width: 100%;
        min-width: 900px;
    }
    .calendar-table th, .calendar-table td {
        border-right: 1px solid #f1f5f9;
        border-bottom: 1px solid #f1f5f9;
        padding: 0;
        text-align: center;
        font-size: 12px;
        background: #fff;
    }
    .calendar-table th.sticky-col,
    .calendar-table td.sticky-col {
        position: sticky;
        left: 0;
        background: #fff;
        z-index: 2;
        text-align: left;
        padding: 8px 12px;
        min-width: 220px;
        max-width: 220px;
        border-right: 2px solid var(--border);
    }
    .calendar-table thead th {
        background: #f8fafc;
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--text-secondary);
        padding: 8px 4px;
        position: sticky;
        top: 0;
        z-index: 3;
        min-width: 36px;
    }
    .calendar-table thead th.sticky-col {
        z-index: 4;
        background: #f8fafc;
        text-align: left;
    }
    .calendar-table thead th.weekend { background: #fef3c7; color: #b45309; }
    .calendar-table thead th.today {
        background: var(--accent);
        color: #fff;
        position: sticky;
        z-index: 3;
    }

    .calendar-day-num { font-size: 13px; font-weight: 700; }
    .calendar-day-name { font-size: 9.5px; opacity: 0.7; }

    .calendar-table tbody tr:hover td { background: #f8faff; }
    .calendar-table tbody tr:hover td.sticky-col { background: #f8faff; }

    .calendar-cell {
        min-width: 36px;
        height: 38px;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: all var(--transition);
    }
    .calendar-cell.weekend { background: #fffbeb; }
    .calendar-cell.has-shift {
        background: var(--accent-light);
        color: var(--accent-dark);
    }
    .calendar-cell.has-shift.libur { background: #fee2e2; color: #dc2626; }
    .calendar-cell.has-shift.kuliah { background: #ede9fe; color: #6d28d9; }
    .calendar-cell.has-shift.skorsing { background: #fef3c7; color: #b45309; }
    .calendar-cell:hover { transform: scale(1.05); box-shadow: 0 0 0 2px var(--accent); position: relative; z-index: 1; }

    .pegawai-cell-name { font-weight: 600; font-size: 13px; line-height: 1.2; }
    .pegawai-cell-meta { font-size: 11px; color: var(--text-secondary); margin-top: 2px; }

    .calendar-legend {
        display: flex;
        gap: 14px;
        padding: 12px 20px;
        border-top: 1px solid var(--border);
        font-size: 12px;
        color: var(--text-secondary);
        flex-wrap: wrap;
    }
    .legend-item { display: inline-flex; align-items: center; gap: 6px; }
    .legend-dot { width: 14px; height: 14px; border-radius: 3px; display: inline-block; }

    /* ── MODAL ── */
    .modal-modern .modal-dialog { max-width: 560px; }
    .modal-modern .modal-content { border-radius: 16px; border: none; box-shadow: var(--shadow-lg); overflow: hidden; }
    .modal-modern .modal-header {
        background: linear-gradient(135deg, #1e40af 0%, #2563eb 100%);
        border: none; padding: 20px 28px;
    }
    .modal-modern .modal-header.success-header {
        background: linear-gradient(135deg, #15803d 0%, #16a34a 100%);
    }
    .modal-modern .modal-title { color: #fff; font-weight: 700; font-size: 17px; display: flex; align-items: center; gap: 8px; margin: 0; }
    .modal-modern .modal-header .btn-close { filter: invert(1); }
    .modal-modern .modal-body { padding: 24px 28px; }
    .modal-modern .modal-footer { border: none; padding: 14px 28px 22px; background: #f8fafc; gap: 8px; }

    .form-group-modern { margin-bottom: 16px; }
    .form-label-modern {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-secondary);
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .form-label-modern i { font-size: 14px; color: var(--accent); }
    .form-label-modern .required { color: #dc2626; }

    .form-input-modern {
        width: 100%;
        height: 42px;
        border: 1.5px solid var(--border);
        border-radius: 10px;
        padding: 0 14px;
        font-size: 14px;
        font-family: inherit;
        outline: none;
        transition: all var(--transition);
        background: #fff;
    }
    .form-input-modern:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
    .form-input-modern::placeholder { color: #94a3b8; }

    .pegawai-search-wrapper {
        position: relative;
        margin-bottom: 6px;
    }
    .pegawai-search-wrapper i {
        position: absolute;
        left: 12px; top: 50%;
        transform: translateY(-50%);
        color: var(--text-secondary);
        font-size: 14px;
        pointer-events: none;
    }
    .pegawai-search-wrapper input {
        padding-left: 36px;
        height: 38px;
    }
    .pegawai-list {
        max-height: 220px;
        overflow-y: auto;
        border: 1.5px solid var(--border);
        border-radius: 10px;
        background: #fff;
    }
    .pegawai-list-item {
        padding: 10px 14px;
        font-size: 13px;
        border-bottom: 1px solid #f1f5f9;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: background var(--transition);
    }
    .pegawai-list-item:hover { background: #f8faff; }
    .pegawai-list-item.selected { background: var(--accent-light); color: var(--accent-dark); font-weight: 600; }
    .pegawai-list-item:last-child { border-bottom: none; }
    .pegawai-list-item .pegawai-meta { font-size: 11px; color: var(--text-secondary); }
    .pegawai-list-item.selected .pegawai-meta { color: var(--accent-dark); opacity: 0.8; }

    /* Import file zone */
    .file-drop-zone {
        border: 2px dashed var(--border);
        border-radius: 12px;
        padding: 28px 20px;
        text-align: center;
        background: #f8fafc;
        cursor: pointer;
        transition: all var(--transition);
    }
    .file-drop-zone:hover, .file-drop-zone.dragover {
        border-color: var(--accent);
        background: var(--accent-light);
    }
    .file-drop-zone i {
        font-size: 36px;
        color: var(--accent);
        margin-bottom: 8px;
        display: block;
    }
    .file-drop-zone .main-text { font-weight: 600; color: var(--text-primary); margin-bottom: 4px; }
    .file-drop-zone .sub-text { font-size: 12px; color: var(--text-secondary); }
    .file-drop-zone input[type="file"] { display: none; }

    .file-selected {
        margin-top: 12px;
        padding: 10px 14px;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 8px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        font-weight: 600;
        color: #15803d;
    }

    .info-banner {
        background: #eff6ff;
        border-left: 4px solid #3b82f6;
        border-radius: 8px;
        padding: 12px 14px;
        margin-bottom: 16px;
        font-size: 12.5px;
        color: #1e40af;
        display: flex;
        gap: 8px;
    }
    .info-banner i { font-size: 16px; flex-shrink: 0; margin-top: 1px; }

    .btn-success-modern, .btn-primary-modern, .btn-outline-modern { /* shared in admin layout */ }

    /* ── RESPONSIVE ── */
    @media (max-width: 991.98px) {
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
        .calendar-table .sticky-col { min-width: 180px; max-width: 180px; }
    }

    @media (max-width: 767.98px) {
        .filter-group { min-width: 100%; flex: 1 1 100%; }
        .filter-actions { width: 100%; }
        .filter-actions .btn-filter { flex: 1; justify-content: center; }
        .action-bar { flex-direction: column; align-items: stretch; }
        .view-toggle { width: 100%; }
        .view-toggle a { flex: 1; justify-content: center; }
        .action-buttons { width: 100%; }
        .action-buttons .btn-action-bar { flex: 1; justify-content: center; }
        .modal-modern .modal-dialog { max-width: none; margin: 12px; }
    }

    @media (max-width: 480px) {
        .stats-grid { gap: 10px; }
        .stat-card { padding: 14px; }
        .stat-icon { width: 38px; height: 38px; font-size: 17px; }
        .stat-info .value { font-size: 18px; }
    }
</style>
@endpush

@section('content')
@php
    $namaBulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $namaHari = ['Min','Sen','Sel','Rab','Kam','Jum','Sab'];

    // Stats sederhana berdasarkan data yang ditampilkan
    $totalJadwal = is_countable($jadwal) ? count($jadwal) : 0;
    $shiftCount = collect($jadwal)->filter(fn($j) => !empty($j['shift']) && empty($j['shift']['is_libur']))->count();
    $liburCount = collect($jadwal)->filter(fn($j) => !empty($j['shift']['is_libur']))->count();
    $uniquePegawai = collect($jadwal)->pluck('id_pegawai')->unique()->count();
@endphp

<div class="page-header">
    <div>
        <h1 class="page-title">Jadwal Pegawai</h1>
        <p class="page-subtitle">Kelola jadwal kerja pegawai per bulan & unit kerja</p>
    </div>
</div>

{{-- ── STATS ── --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background:#dbeafe; color:#2563eb"><i class="bi bi-calendar3"></i></div>
        <div class="stat-info">
            <div class="value">{{ number_format($totalJadwal) }}</div>
            <div class="label">Total Jadwal {{ $namaBulan[$bulan] ?? '' }} {{ $tahun }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#dcfce7; color:#15803d"><i class="bi bi-people-fill"></i></div>
        <div class="stat-info">
            <div class="value">{{ number_format($uniquePegawai) }}</div>
            <div class="label">Pegawai Terjadwal</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#ede9fe; color:#6d28d9"><i class="bi bi-clock-fill"></i></div>
        <div class="stat-info">
            <div class="value">{{ number_format($shiftCount) }}</div>
            <div class="label">Shift Aktif</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fee2e2; color:#dc2626"><i class="bi bi-x-circle-fill"></i></div>
        <div class="stat-info">
            <div class="value">{{ number_format($liburCount) }}</div>
            <div class="label">Libur</div>
        </div>
    </div>
</div>

{{-- ── FILTER ── --}}
<form method="GET" action="{{ route('jadwal.index') }}" class="filter-bar">
    <input type="hidden" name="view" value="{{ $view }}">

    <div class="filter-group search-wrapper">
        <label>Cari Pegawai</label>
        <div class="search-inner">
            <i class="bi bi-search"></i>
            <input type="text" name="cari" id="searchInput" class="filter-input"
                   placeholder="Nama atau NIK pegawai..." value="{{ $cari ?? '' }}">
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
        <a href="{{ route('jadwal.index') }}" class="btn-filter btn-filter-outline">
            <i class="bi bi-x-circle"></i> Reset
        </a>
    </div>
</form>

{{-- ── ACTION BAR (Toggle + Buttons) ── --}}
<div class="action-bar">
    <div class="view-toggle">
        <a href="{{ request()->fullUrlWithQuery(['view' => 'list', 'halaman' => 1]) }}"
           class="{{ $view === 'list' ? 'active' : '' }}">
            <i class="bi bi-list-ul"></i> List View
        </a>
        <a href="{{ request()->fullUrlWithQuery(['view' => 'calendar']) }}"
           class="{{ $view === 'calendar' ? 'active' : '' }}">
            <i class="bi bi-grid-3x3"></i> Calendar View
        </a>
    </div>

    <div class="action-buttons">
        {{-- <a href="{{ route('jadwal.template', ['bulan' => $bulan, 'tahun' => $tahun]) }}" class="btn-action-bar outline">
            <i class="bi bi-download"></i> Template Excel
        </a> --}}
        <button type="button" class="btn-action-bar outline" data-bs-toggle="modal" data-bs-target="#importModal">
            <i class="bi bi-file-earmark-excel"></i> Import Excel
        </button>
        <button type="button" class="btn-action-bar success" data-bs-toggle="modal" data-bs-target="#tambahModal">
            <i class="bi bi-plus-lg"></i> Tambah Jadwal
        </button>
    </div>
</div>

{{-- ── LIST VIEW ── --}}
@if($view === 'list')
<div class="table-wrapper">
    <div class="table-toolbar">
        <div class="table-info">
            Menampilkan <strong>{{ $totalJadwal }}</strong> jadwal
            @if(!empty($cari))
                untuk pencarian "<strong>{{ $cari }}</strong>"
            @endif
        </div>
    </div>

    <div class="table-responsive-modern">
        <table class="modern-table">
            <thead>
                <tr>
                    <th style="width:50px">#</th>
                    <th style="width:35%">Pegawai</th>
                    <th>Tanggal</th>
                    <th>Hari</th>
                    <th>Shift</th>
                    <th>Jam Kerja</th>
                    <th style="text-align:center; width:70px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $no = ($halaman - 1) * 50 + 1; @endphp
                @forelse($jadwal as $j)
                @php
                    $namaPegawai = $j['nama_pegawai'] ?? ('ID: ' . ($j['id_pegawai'] ?? '-'));
                    $initial = strtoupper(substr($namaPegawai, 0, 1));
                    $colors = ['#2563eb','#7c3aed','#0891b2','#059669','#d97706','#dc2626','#db2777'];
                    $color = $colors[crc32($namaPegawai) % count($colors)];

                    $shift = $j['shift'] ?? null;
                    $isLibur = !empty($shift['is_libur']);
                    $isKuliah = !empty($shift['is_kuliah']);
                    $isSkorsing = !empty($shift['is_skorsing']);

                    $shiftClass = '';
                    if ($isLibur) $shiftClass = 'libur';
                    elseif ($isKuliah) $shiftClass = 'kuliah';
                    elseif ($isSkorsing) $shiftClass = 'skorsing';

                    $tgl = \Carbon\Carbon::parse($j['tanggal'])->locale('id');
                @endphp
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>
                        <div class="name-cell">
                            <div class="avatar-cell" style="background:{{ $color }}">{{ $initial }}</div>
                            <div class="name-text">
                                <div class="primary">{{ $namaPegawai }}</div>
                                <div class="secondary">ID: {{ $j['id_pegawai'] ?? '-' }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="white-space:nowrap; font-weight:600">{{ $tgl->isoFormat('DD MMM YYYY') }}</td>
                    <td style="color:var(--text-secondary)">{{ $tgl->isoFormat('dddd') }}</td>
                    <td>
                        @if($shift)
                            <span class="shift-badge {{ $shiftClass }}">
                                {{ $shift['kode_shift'] ?? '?' }} • {{ $shift['nama_shift'] ?? '-' }}
                            </span>
                        @else
                            <span style="color:#cbd5e1">—</span>
                        @endif
                    </td>
                    <td style="font-variant-numeric:tabular-nums; color:var(--text-secondary)">
                        @if($shift && !$isLibur && !$isKuliah && !$isSkorsing)
                            {{ substr($shift['jam_masuk'] ?? '00:00', 0, 5) }} – {{ substr($shift['jam_pulang'] ?? '00:00', 0, 5) }}
                        @else
                            <span style="color:#cbd5e1">—</span>
                        @endif
                    </td>
                    <td>
                        <div class="action-group">
                            <form action="{{ route('jadwal.destroy') }}" method="POST"
                                  onsubmit="return confirm('Hapus jadwal {{ $namaPegawai }} pada {{ $tgl->isoFormat('DD MMM YYYY') }}?')">
                                @csrf @method('DELETE')
                                <input type="hidden" name="id_pegawai" value="{{ $j['id_pegawai'] }}">
                                <input type="hidden" name="tanggal" value="{{ $j['tanggal'] }}">
                                <button type="submit" class="btn-action btn-action-delete" title="Hapus">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <i class="bi bi-calendar-x"></i>
                            <h5>Tidak ada jadwal</h5>
                            <p>Coba ubah filter atau tambah jadwal baru</p>
                            <button type="button" class="btn-action-bar success" data-bs-toggle="modal" data-bs-target="#tambahModal">
                                <i class="bi bi-plus-lg"></i> Tambah Jadwal
                            </button>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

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

{{-- ── CALENDAR VIEW ── --}}
@else
@php
    // Group jadwal by id_pegawai → tanggal => shift
    $grouped = [];
    foreach ($jadwal as $j) {
        $idP = $j['id_pegawai'] ?? null;
        if (!$idP) continue;
        $tgl = $j['tanggal'] ?? null;
        if (!$tgl) continue;
        $hari = (int) date('j', strtotime($tgl));
        if (!isset($grouped[$idP])) {
            $grouped[$idP] = [
                'nama' => $j['nama_pegawai'] ?? ('ID ' . $idP),
                'nik'  => $j['nik'] ?? null,
                'days' => [],
            ];
        }
        $grouped[$idP]['days'][$hari] = $j['shift'] ?? null;
    }
    $todayDate = date('j');
    $todayMonth = (int) date('n');
    $todayYear = (int) date('Y');
    $isCurrentMonth = ($bulan === $todayMonth && $tahun === $todayYear);
@endphp

<div class="calendar-wrapper">
    <div class="table-toolbar">
        <div class="table-info">
            <strong>{{ count($grouped) }}</strong> pegawai terjadwal di
            {{ $namaBulan[$bulan] }} {{ $tahun }} ({{ $jumlahHari }} hari)
        </div>
        <div class="table-info" style="font-size:11.5px">
            <i class="bi bi-info-circle"></i> Klik sel untuk edit / tambah jadwal
        </div>
    </div>

    <div class="calendar-scroll">
        <table class="calendar-table">
            <thead>
                <tr>
                    <th class="sticky-col">Pegawai</th>
                    @for($d = 1; $d <= $jumlahHari; $d++)
                        @php
                            $dow = (int) date('w', mktime(0, 0, 0, $bulan, $d, $tahun));
                            $isWeekend = ($dow === 0 || $dow === 6);
                            $isToday = ($isCurrentMonth && $d === (int)$todayDate);
                            $thClass = $isToday ? 'today' : ($isWeekend ? 'weekend' : '');
                        @endphp
                        <th class="{{ $thClass }}">
                            <div class="calendar-day-num">{{ $d }}</div>
                            <div class="calendar-day-name">{{ $namaHari[$dow] }}</div>
                        </th>
                    @endfor
                </tr>
            </thead>
            <tbody>
                @forelse($grouped as $idP => $row)
                <tr>
                    <td class="sticky-col">
                        <div class="pegawai-cell-name">{{ $row['nama'] }}</div>
                        <div class="pegawai-cell-meta">
                            ID: {{ $idP }}{{ !empty($row['nik']) ? ' • '.$row['nik'] : '' }}
                        </div>
                    </td>
                    @for($d = 1; $d <= $jumlahHari; $d++)
                        @php
                            $dow = (int) date('w', mktime(0, 0, 0, $bulan, $d, $tahun));
                            $isWeekend = ($dow === 0 || $dow === 6);
                            $shift = $row['days'][$d] ?? null;

                            $cellClass = $isWeekend ? 'weekend' : '';
                            $tooltip = '';

                            if ($shift) {
                                $cellClass .= ' has-shift';
                                if (!empty($shift['is_libur'])) $cellClass .= ' libur';
                                elseif (!empty($shift['is_kuliah'])) $cellClass .= ' kuliah';
                                elseif (!empty($shift['is_skorsing'])) $cellClass .= ' skorsing';

                                $tooltip = ($shift['nama_shift'] ?? '-') .
                                    (!empty($shift['jam_masuk']) ? ' (' . substr($shift['jam_masuk'], 0, 5) . '-' . substr($shift['jam_pulang'], 0, 5) . ')' : '');
                            }

                            $tglFull = sprintf('%04d-%02d-%02d', $tahun, $bulan, $d);
                        @endphp
                        <td class="calendar-cell {{ $cellClass }}"
                            title="{{ $tooltip ?: 'Klik untuk tambah' }}"
                            data-tanggal="{{ $tglFull }}"
                            data-pegawai-id="{{ $idP }}"
                            data-pegawai-nama="{{ $row['nama'] }}">
                            {{ $shift['kode_shift'] ?? '' }}
                        </td>
                    @endfor
                </tr>
                @empty
                <tr>
                    <td colspan="{{ $jumlahHari + 1 }}">
                        <div class="empty-state">
                            <i class="bi bi-calendar-x"></i>
                            <h5>Tidak ada jadwal di bulan ini</h5>
                            <p>Mulai dengan menambah jadwal atau import dari Excel</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="calendar-legend">
        <span class="legend-item"><span class="legend-dot" style="background:var(--accent-light)"></span> Shift Aktif</span>
        <span class="legend-item"><span class="legend-dot" style="background:#fee2e2"></span> Libur</span>
        <span class="legend-item"><span class="legend-dot" style="background:#ede9fe"></span> Kuliah</span>
        <span class="legend-item"><span class="legend-dot" style="background:#fef3c7"></span> Skorsing</span>
        <span class="legend-item"><span class="legend-dot" style="background:#fffbeb"></span> Akhir Pekan</span>
    </div>
</div>
@endif

{{-- ── MODAL TAMBAH JADWAL ── --}}
<div class="modal fade modal-modern" id="tambahModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('jadwal.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header success-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Tambah Jadwal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group-modern">
                        <label class="form-label-modern">
                            <i class="bi bi-person-badge"></i>
                            Pegawai <span class="required">*</span>
                        </label>
                        <div class="pegawai-search-wrapper">
                            <i class="bi bi-search"></i>
                            <input type="text" id="pegawaiSearch" class="form-input-modern"
                                   placeholder="Ketik nama atau NIK untuk filter...">
                        </div>
                        <input type="hidden" name="id_pegawai" id="selectedPegawaiId" required>
                        <div class="pegawai-list" id="pegawaiList">
                            @forelse($pegawai as $p)
                                <div class="pegawai-list-item"
                                     data-id="{{ $p['id_pegawai'] }}"
                                     data-search="{{ strtolower(($p['nama_pegawai'] ?? '') . ' ' . ($p['nik'] ?? '')) }}">
                                    <div>
                                        <div>{{ $p['nama_pegawai'] }}</div>
                                        <div class="pegawai-meta">ID: {{ $p['id_pegawai'] }} {{ !empty($p['nik']) ? '• '.$p['nik'] : '' }}</div>
                                    </div>
                                </div>
                            @empty
                                <div class="pegawai-list-item" style="cursor:default">
                                    <div style="color:var(--text-secondary)">Tidak ada pegawai. Pilih unit dulu.</div>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div class="form-group-modern">
                        <div class="form-row-2" style="display:grid; grid-template-columns:1fr 1fr; gap:14px">
                            <div>
                                <label class="form-label-modern">
                                    <i class="bi bi-calendar3"></i>
                                    Tanggal <span class="required">*</span>
                                </label>
                                <input type="date" name="tanggal" id="modalTanggal" class="form-input-modern" required value="{{ date('Y-m-d') }}">
                            </div>
                            <div>
                                <label class="form-label-modern">
                                    <i class="bi bi-clock"></i>
                                    Shift <span class="required">*</span>
                                </label>
                                <select name="id_shift" class="form-input-modern" required>
                                    <option value="">— Pilih Shift —</option>
                                    @foreach($shifts as $s)
                                        <option value="{{ $s['id_shift'] }}">
                                            {{ $s['kode_shift'] }} • {{ $s['nama_shift'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-outline-modern" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-success-modern">
                        <i class="bi bi-check-lg"></i> Simpan Jadwal
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- ── MODAL IMPORT EXCEL ── --}}
<div class="modal fade modal-modern" id="importModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('jadwal.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-file-earmark-excel"></i> Import Jadwal dari Excel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="info-banner">
                        <i class="bi bi-info-circle-fill"></i>
                        <div>
                            <strong>Format Excel matriks RS:</strong>
                            <ul style="margin:6px 0 0 16px; padding:0; font-size:12px">
                                <li>Baris 11 = header tanggal (1, 2, 3, ..., 31)</li>
                                <li>Baris 12 ke bawah = data pegawai (kolom A = ID Pegawai)</li>
                                <li>Kolom K..AO = kode shift (P, PJ, X, dll) untuk tanggal 1..31</li>
                                <li>Sistem otomatis berhenti membaca saat ID kosong</li>
                            </ul>
                            <div style="margin-top:8px">
                                Belum punya template?
                                <a href="#" id="downloadTemplateBtn" style="color:#1e40af; font-weight:700">
                                    <i class="bi bi-download"></i> Download Template
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="form-group-modern">
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px">
                            <div>
                                <label class="form-label-modern">
                                    <i class="bi bi-calendar"></i>
                                    Bulan <span class="required">*</span>
                                </label>
                                <select name="bulan" id="importBulan" class="form-input-modern" required>
                                    @for($m = 1; $m <= 12; $m++)
                                        <option value="{{ $m }}" {{ (int)$bulan === $m ? 'selected' : '' }}>
                                            {{ $namaBulan[$m] }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div>
                                <label class="form-label-modern">
                                    <i class="bi bi-calendar2"></i>
                                    Tahun <span class="required">*</span>
                                </label>
                                <input type="number" name="tahun" id="importTahun" class="form-input-modern"
                                       min="2020" max="{{ date('Y') + 1 }}" value="{{ $tahun }}" required>
                            </div>
                        </div>
                        <div style="font-size:11.5px; color:var(--text-secondary); margin-top:6px">
                            <i class="bi bi-info-circle"></i> Bulan & tahun ini akan digunakan sebagai konteks tanggal di Excel
                        </div>
                    </div>

                    <div class="form-group-modern">
                        <label class="form-label-modern">
                            <i class="bi bi-cloud-arrow-up"></i>
                            File Excel <span class="required">*</span>
                        </label>
                        <label for="fileInput" class="file-drop-zone" id="fileDropZone">
                            <i class="bi bi-cloud-arrow-up"></i>
                            <div class="main-text">Klik untuk pilih file</div>
                            <div class="sub-text">atau drag & drop file di sini</div>
                            <div class="sub-text" style="margin-top:6px">Format: .xlsx, .xls (max 5MB)</div>
                            <input type="file" id="fileInput" name="file" accept=".xlsx,.xls" required>
                        </label>
                        <div id="fileSelected" class="file-selected" style="display:none">
                            <i class="bi bi-file-earmark-check-fill"></i>
                            <span id="fileName"></span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-outline-modern" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-primary-modern">
                        <i class="bi bi-upload"></i> Upload & Import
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

    // ── Auto-submit filter saat select berubah ──
    const filterForm = document.querySelector('form.filter-bar');
    if (filterForm) {
        filterForm.querySelectorAll('select').forEach(sel => {
            sel.addEventListener('change', () => filterForm.submit());
        });

        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            let timer;
            searchInput.addEventListener('input', () => {
                clearTimeout(timer);
                timer = setTimeout(() => filterForm.submit(), 600);
            });
        }
    }

    // ── Modal: Pegawai search & select ──
    const pegawaiSearch = document.getElementById('pegawaiSearch');
    const pegawaiList = document.getElementById('pegawaiList');
    const selectedPegawaiId = document.getElementById('selectedPegawaiId');

    if (pegawaiSearch && pegawaiList) {
        pegawaiSearch.addEventListener('input', function() {
            const q = this.value.toLowerCase().trim();
            pegawaiList.querySelectorAll('.pegawai-list-item').forEach(item => {
                const search = item.dataset.search || '';
                item.style.display = (q === '' || search.includes(q)) ? '' : 'none';
            });
        });

        pegawaiList.addEventListener('click', function(e) {
            const item = e.target.closest('.pegawai-list-item');
            if (!item || !item.dataset.id) return;
            pegawaiList.querySelectorAll('.pegawai-list-item').forEach(i => i.classList.remove('selected'));
            item.classList.add('selected');
            selectedPegawaiId.value = item.dataset.id;
        });
    }

    // ── Modal Import: file drag & drop ──
    const fileInput = document.getElementById('fileInput');
    const fileDropZone = document.getElementById('fileDropZone');
    const fileSelected = document.getElementById('fileSelected');
    const fileName = document.getElementById('fileName');

    if (fileInput && fileDropZone) {
        fileInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                fileName.textContent = this.files[0].name + ' (' + (this.files[0].size / 1024).toFixed(1) + ' KB)';
                fileSelected.style.display = 'flex';
            }
        });

        ['dragover', 'dragenter'].forEach(evt => {
            fileDropZone.addEventListener(evt, e => {
                e.preventDefault();
                fileDropZone.classList.add('dragover');
            });
        });
        ['dragleave', 'dragend', 'drop'].forEach(evt => {
            fileDropZone.addEventListener(evt, e => {
                e.preventDefault();
                fileDropZone.classList.remove('dragover');
            });
        });
        fileDropZone.addEventListener('drop', e => {
            if (e.dataTransfer.files && e.dataTransfer.files[0]) {
                fileInput.files = e.dataTransfer.files;
                fileInput.dispatchEvent(new Event('change'));
            }
        });
    }

    // // ── Download Template dari dalam modal: ikuti bulan/tahun yang dipilih ──
    // const downloadTemplateBtn = document.getElementById('downloadTemplateBtn');
    // if (downloadTemplateBtn) {
    //     downloadTemplateBtn.addEventListener('click', function(e) {
    //         e.preventDefault();
    //         const bulan = document.getElementById('importBulan').value;
    //         const tahun = document.getElementById('importTahun').value;
    //         const baseUrl = "{{ route('jadwal.template') }}";
    //         window.location.href = baseUrl + '?bulan=' + bulan + '&tahun=' + tahun;
    //     });
    // }

    // ── Calendar cell click → buka modal tambah dengan tanggal & pegawai pre-filled ──
    document.querySelectorAll('.calendar-cell[data-tanggal]').forEach(cell => {
        cell.addEventListener('click', function() {
            const tgl = this.dataset.tanggal;
            const pegawaiId = this.dataset.pegawaiId;
            const pegawaiNama = this.dataset.pegawaiNama;

            // Pre-fill modal
            document.getElementById('modalTanggal').value = tgl;
            selectedPegawaiId.value = pegawaiId;

            // Highlight pegawai di list
            pegawaiList.querySelectorAll('.pegawai-list-item').forEach(i => {
                i.classList.remove('selected');
                if (i.dataset.id === pegawaiId) {
                    i.classList.add('selected');
                    i.scrollIntoView({ block: 'nearest' });
                }
            });

            // Set search input
            pegawaiSearch.value = pegawaiNama;

            // Buka modal
            new bootstrap.Modal(document.getElementById('tambahModal')).show();
        });
    });

    // ── Auto-dismiss alerts ──
    setTimeout(() => {
        document.querySelectorAll('.alert-modern').forEach(a => {
            a.style.transition = 'opacity 0.4s';
            a.style.opacity = '0';
            setTimeout(() => a.remove(), 400);
        });
    }, 4500);
})();
</script>
@endpush
