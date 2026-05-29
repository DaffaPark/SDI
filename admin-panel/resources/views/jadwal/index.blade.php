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
        display: flex; align-items: center; gap: 14px;
        transition: box-shadow var(--transition);
    }
    .stat-card:hover { box-shadow: var(--shadow-md); }
    .stat-icon {
        width: 46px; height: 46px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px; flex-shrink: 0;
    }
    .stat-info .value { font-size: 22px; font-weight: 800; line-height: 1; }
    .stat-info .label { font-size: 12px; color: var(--text-secondary); font-weight: 500; margin-top: 3px; }

    /* ── FILTER BAR (selaras dengan halaman pegawai) ── */
    .filter-bar {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 16px 20px;
        margin-bottom: 16px;
    }
    .filter-row {
        display: flex; flex-wrap: wrap; gap: 12px;
        align-items: flex-end;
    }
    .filter-row + .filter-row { margin-top: 12px; }
    .filter-group {
        display: flex; flex-direction: column; gap: 5px;
        flex: 1; min-width: 160px;
    }
    .filter-group label {
        font-size: 11.5px; font-weight: 600;
        color: var(--text-secondary);
        text-transform: uppercase; letter-spacing: 0.5px;
    }
    .filter-input {
        height: 38px;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 0 12px;
        font-size: 13.5px; font-family: inherit;
        color: var(--text-primary);
        background: var(--bg-main);
        outline: none; width: 100%;
        transition: border-color var(--transition);
    }
    .filter-input:focus { border-color: var(--accent); background: #fff; }
    .search-wrapper { flex: 2; min-width: 220px; }
    .search-inner { position: relative; }
    .search-inner i {
        position: absolute; left: 12px; top: 50%;
        transform: translateY(-50%);
        color: var(--text-secondary);
        font-size: 15px; pointer-events: none;
    }
    .search-inner .filter-input { padding-left: 36px; }

    .filter-actions { display: flex; gap: 8px; align-items: flex-end; flex-shrink: 0; }
    .btn-filter {
        height: 38px; padding: 0 16px;
        border-radius: var(--radius-sm);
        font-size: 13px; font-weight: 600;
        display: inline-flex; align-items: center; gap: 6px;
        cursor: pointer; border: none;
        transition: all var(--transition);
        text-decoration: none;
        white-space: nowrap;
    }
    .btn-filter-primary { background: var(--accent); color: #fff; }
    .btn-filter-primary:hover { background: var(--accent-dark); color: #fff; }
    .btn-filter-outline {
        background: transparent;
        color: var(--text-secondary);
        border: 1.5px solid var(--border);
    }
    .btn-filter-outline:hover { border-color: var(--accent); color: var(--accent); background: var(--accent-light); }

    /* ── SEARCHABLE UNIT DROPDOWN ── */
    .unit-search-wrapper {
        position: relative;
    }
    .unit-search-display {
        height: 38px;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 0 36px 0 12px;
        font-size: 13.5px; font-family: inherit;
        color: var(--text-primary);
        background: var(--bg-main);
        outline: none; width: 100%;
        cursor: pointer;
        display: flex; align-items: center;
        transition: border-color var(--transition);
    }
    .unit-search-display:focus,
    .unit-search-display.open {
        border-color: var(--accent);
        background: #fff;
    }
    .unit-search-display .chevron {
        position: absolute; right: 12px; top: 50%;
        transform: translateY(-50%);
        color: var(--text-secondary);
        font-size: 14px;
        pointer-events: none;
        transition: transform var(--transition);
    }
    .unit-search-display.open .chevron { transform: translateY(-50%) rotate(180deg); }

    .unit-search-display .selected-text {
        flex: 1;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .unit-search-display .selected-text.placeholder {  }

    .unit-dropdown {
        position: absolute;
        top: calc(100% + 4px);
        left: 0; right: 0;
        background: #fff;
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        box-shadow: var(--shadow-lg);
        z-index: 100;
        max-height: 280px;
        display: none;
        flex-direction: column;
    }
    .unit-dropdown.open { display: flex; }

    .unit-dropdown-search {
        padding: 8px;
        border-bottom: 1px solid var(--border);
        position: relative;
        flex-shrink: 0;
    }
    .unit-dropdown-search i {
        position: absolute; left: 18px; top: 50%;
        transform: translateY(-50%);
        color: var(--text-secondary);
        font-size: 13px; pointer-events: none;
    }
    .unit-dropdown-search input {
        width: 100%;
        height: 32px;
        border: 1.5px solid var(--border);
        border-radius: 6px;
        padding: 0 10px 0 30px;
        font-size: 13px;
        outline: none;
    }
    .unit-dropdown-search input:focus { border-color: var(--accent); }

    .unit-dropdown-list {
        overflow-y: auto;
        flex: 1;
        padding: 4px 0;
    }
    .unit-dropdown-item {
        padding: 8px 14px;
        font-size: 13px;
        cursor: pointer;
        transition: background var(--transition);
        display: flex; align-items: center; gap: 8px;
    }
    .unit-dropdown-item:hover { background: var(--accent-light); color: var(--accent-dark); }
    .unit-dropdown-item.selected {
        background: var(--accent);
        color: #fff;
        font-weight: 600;
    }
    .unit-dropdown-item .check { opacity: 0; font-size: 13px; }
    .unit-dropdown-item.selected .check { opacity: 1; }

    .unit-dropdown-hint {
        padding: 14px;
        text-align: center;
        color: var(--text-secondary);
        font-size: 12.5px;
    }
    .unit-dropdown-hint i { font-size: 16px; margin-bottom: 4px; display: block; opacity: 0.6; }

    /* ── ACTIVE FILTER CHIPS ── */
    .active-filters {
        display: flex; flex-wrap: wrap; gap: 6px; margin-top: 10px;
    }
    .filter-chip {
        background: #dbeafe;
        color: #1e40af;
        padding: 3px 10px 3px 12px;
        border-radius: 50px;
        font-size: 11.5px; font-weight: 600;
        display: inline-flex; align-items: center; gap: 6px;
    }
    .filter-chip .x {
        cursor: pointer; font-size: 13px; opacity: 0.7;
        transition: opacity 0.15s;
    }
    .filter-chip .x:hover { opacity: 1; }

    /* ── ACTION BAR ── */
    .action-bar {
        display: flex; align-items: center; justify-content: space-between;
        margin-bottom: 16px;
        flex-wrap: wrap; gap: 12px;
    }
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
        font-size: 13px; font-weight: 600;
        color: var(--text-secondary);
        text-decoration: none;
        border-radius: 7px;
        display: inline-flex; align-items: center; gap: 6px;
        transition: all var(--transition);
    }
    .view-toggle a.active { background: var(--accent); color: #fff; }
    .view-toggle a:not(.active):hover { color: var(--accent); }

    .action-buttons { display: flex; gap: 8px; flex-wrap: wrap; }
    .btn-action-bar {
        height: 40px;
        padding: 0 16px;
        border-radius: var(--radius-sm);
        font-size: 13px; font-weight: 600;
        display: inline-flex; align-items: center; gap: 7px;
        cursor: pointer; border: none;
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

    /* ── TABLE ── */
    .table-wrapper {
        background: var(--card-bg);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
    }
    .table-toolbar {
        display: flex; align-items: center; justify-content: space-between;
        padding: 14px 20px;
        border-bottom: 1px solid var(--border);
        flex-wrap: wrap; gap: 10px;
    }
    .table-info { font-size: 13px; color: var(--text-secondary); }
    .table-info strong { color: var(--text-primary); }

    .table-responsive-modern { overflow-x: auto; -webkit-overflow-scrolling: touch; }

    table.modern-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 820px;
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

    .shift-badge {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 4px 12px;
        border-radius: 6px;
        font-size: 12px; font-weight: 700;
        background: var(--accent-light);
        color: var(--accent-dark);
    }
    .shift-badge.libur { background: #fee2e2; color: #dc2626; }
    .shift-badge.kuliah { background: #ede9fe; color: #6d28d9; }
    .shift-badge.skorsing { background: #fef3c7; color: #b45309; }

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

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: var(--text-secondary);
    }
    .empty-state i { font-size: 48px; margin-bottom: 12px; opacity: 0.3; }
    .empty-state h5 { font-size: 15px; font-weight: 600; margin-bottom: 4px; color: var(--text-primary); }
    .empty-state p { font-size: 13px; margin-bottom: 14px; }

    /* ── CALENDAR GRID ── */
    .calendar-wrapper {
        background: var(--card-bg);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
    }
    .calendar-scroll { overflow-x: auto; -webkit-overflow-scrolling: touch; }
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
    .calendar-table th.sticky-col, .calendar-table td.sticky-col {
        position: sticky; left: 0;
        background: #fff; z-index: 2;
        text-align: left;
        padding: 8px 12px;
        min-width: 220px; max-width: 220px;
        border-right: 2px solid var(--border);
    }
    .calendar-table thead th {
        background: #f8fafc;
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--text-secondary);
        padding: 8px 4px;
        position: sticky; top: 0; z-index: 3;
        min-width: 36px;
    }
    .calendar-table thead th.sticky-col { z-index: 4; background: #f8fafc; text-align: left; }
    .calendar-table thead th.weekend { background: #fef3c7; color: #b45309; }
    .calendar-table thead th.today { background: var(--accent); color: #fff; }
    .calendar-day-num { font-size: 13px; font-weight: 700; }
    .calendar-day-name { font-size: 9.5px; opacity: 0.7; }

    .calendar-cell {
        min-width: 36px; height: 38px;
        font-size: 11px; font-weight: 700;
        cursor: pointer;
        transition: all var(--transition);
    }
    .calendar-cell.weekend { background: #fffbeb; }
    .calendar-cell.has-shift { background: var(--accent-light); color: var(--accent-dark); }
    .calendar-cell.has-shift.libur { background: #fee2e2; color: #dc2626; }
    .calendar-cell.has-shift.kuliah { background: #ede9fe; color: #6d28d9; }
    .calendar-cell.has-shift.skorsing { background: #fef3c7; color: #b45309; }
    .calendar-cell:hover { transform: scale(1.05); box-shadow: 0 0 0 2px var(--accent); position: relative; z-index: 1; }

    .pegawai-cell-name { font-weight: 600; font-size: 13px; line-height: 1.2; }
    .pegawai-cell-meta { font-size: 11px; color: var(--text-secondary); margin-top: 2px; }

    .calendar-legend {
        display: flex; gap: 14px;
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
    .modal-modern .modal-header.warning-header {
        background: linear-gradient(135deg, #b45309 0%, #d97706 100%);
    }
    .modal-modern .modal-title { color: #fff; font-weight: 700; font-size: 17px; display: flex; align-items: center; gap: 8px; margin: 0; }
    .modal-modern .modal-header .btn-close { filter: invert(1); }
    .modal-modern .modal-body { padding: 24px 28px; }
    .modal-modern .modal-footer { border: none; padding: 14px 28px 22px; background: #f8fafc; gap: 8px; }

    .form-group-modern { margin-bottom: 16px; }
    .form-label-modern {
        font-size: 12px; font-weight: 700;
        text-transform: uppercase; letter-spacing: 0.5px;
        color: var(--text-secondary);
        margin-bottom: 6px;
        display: flex; align-items: center; gap: 6px;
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
        background: #fff;
        transition: all var(--transition);
    }
    .form-input-modern:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }

    .pegawai-search-wrapper { position: relative; margin-bottom: 6px; }
    .pegawai-search-wrapper i {
        position: absolute; left: 12px; top: 50%;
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
        display: flex; align-items: center; gap: 10px;
        transition: background var(--transition);
    }
    .pegawai-list-item:hover { background: #f8faff; }
    .pegawai-list-item.selected { background: var(--accent-light); color: var(--accent-dark); font-weight: 600; }
    .pegawai-list-item:last-child { border-bottom: none; }
    .pegawai-list-item .pegawai-meta { font-size: 11px; color: var(--text-secondary); }
    .pegawai-list-item.selected .pegawai-meta { color: var(--accent-dark); opacity: 0.8; }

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
        font-size: 36px; color: var(--accent);
        margin-bottom: 8px; display: block;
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
        display: flex; align-items: center; gap: 10px;
        font-size: 13px; font-weight: 600;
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
        display: flex; gap: 8px;
    }
    .info-banner i { font-size: 16px; flex-shrink: 0; margin-top: 1px; }

    /* ── BADGE JK ── */
    .badge-jk {
        display: inline-flex; align-items: center; gap: 3px;
        padding: 2px 8px;
        border-radius: 50px;
        font-size: 11px; font-weight: 700;
    }
    .badge-laki { background: #dbeafe; color: #1d4ed8; }
    .badge-perempuan { background: #fce7f3; color: #be185d; }

    /* ── RESPONSIVE ── */
    @media (max-width: 991.98px) {
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
        .filter-group { min-width: 140px; }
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

    // Stats
    $totalJadwal = is_countable($jadwal) ? count($jadwal) : 0;
    $shiftCount = collect($jadwal)->filter(fn($j) => !empty($j['shift']) && empty($j['shift']['is_libur']))->count();
    $liburCount = collect($jadwal)->filter(fn($j) => !empty($j['shift']['is_libur']))->count();
    $uniquePegawai = collect($jadwal)->pluck('id_pegawai')->unique()->count();

    // Avatar color palette (sama dengan halaman pegawai)
    $avatarColors = ['#2563eb','#7c3aed','#0891b2','#059669','#d97706','#dc2626','#db2777'];

    // Helper lookup
    $lookup = function($map, $id) {
        if ($id === null || $id === '') return null;
        return $map[(string) $id] ?? $map[$id] ?? null;
    };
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

{{-- ── FILTER BAR (server-side: bulan/tahun, client-side: pegawai/unit/jabatan/dst) ── --}}
<form method="GET" action="{{ route('jadwal.index') }}" class="filter-bar" id="serverFilterForm">
    <input type="hidden" name="view" value="{{ $view }}">

    <div class="filter-row">
        <div class="filter-group search-wrapper">
            <label>Cari Pegawai</label>
            <div class="search-inner">
                <i class="bi bi-search"></i>
                <input type="text" id="searchInput" class="filter-input"
                       placeholder="Nama, NIK, No. KTP..." oninput="filterTable()">
            </div>
        </div>

        <div class="filter-group" style="max-width:140px">
            <label>Bulan</label>
            <select name="bulan" class="filter-input" onchange="document.getElementById('serverFilterForm').submit()">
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
                   min="2020" max="{{ date('Y') + 1 }}"
                   onchange="document.getElementById('serverFilterForm').submit()">
        </div>

        <div class="filter-actions">
            <button type="button" class="btn-filter btn-filter-outline" onclick="resetFilter()">
                <i class="bi bi-x-circle"></i> Reset Filter
            </button>
        </div>
    </div>

    <div class="filter-row">
        {{-- ── UNIT: SEARCHABLE DROPDOWN ── --}}
        <div class="filter-group">
            <label><i class="bi bi-building"></i> Unit ({{ $unitMap->count() }})</label>
            <div class="unit-search-wrapper" id="unitWrapper">
                <div class="unit-search-display" id="unitDisplay" tabindex="0">
                    <span class="selected-text placeholder" id="unitDisplayText">Semua Unit</span>
                    <i class="bi bi-chevron-down chevron"></i>
                </div>
                <input type="hidden" id="filterUnit" value="">
                <div class="unit-dropdown" id="unitDropdown">
                    <div class="unit-dropdown-search">
                        <i class="bi bi-search"></i>
                        <input type="text" id="unitDropdownSearch" placeholder="Ketik 2+ karakter untuk filter..." autocomplete="off">
                    </div>
                    <div class="unit-dropdown-list" id="unitDropdownList">
                        <div class="unit-dropdown-item selected" data-id="" data-name="Semua Unit">
                            <span>Semua Unit</span>
                            <i class="bi bi-check check"></i>
                        </div>
                        @foreach($unitMap as $id => $nama)
                            <div class="unit-dropdown-item"
                                 data-id="{{ $id }}"
                                 data-name="{{ $nama }}"
                                 data-search="{{ strtolower($nama) }}">
                                <span>{{ $nama }}</span>
                                <i class="bi bi-check check"></i>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="filter-group">
            <label><i class="bi bi-briefcase"></i> Jabatan ({{ $jabatanMap->count() }})</label>
            <select id="filterJabatan" class="filter-input" onchange="filterTable()">
                <option value="">Semua Jabatan</option>
                @foreach($jabatanMap as $id => $nama)
                    <option value="{{ $id }}">{{ $nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="filter-group">
            <label><i class="bi bi-diagram-3"></i> Bidang ({{ $bidangMap->count() }})</label>
            <select id="filterBidang" class="filter-input" onchange="filterTable()">
                <option value="">Semua Bidang</option>
                @foreach($bidangMap as $id => $nama)
                    <option value="{{ $id }}">{{ $nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="filter-group">
            <label><i class="bi bi-layers"></i> Departemen ({{ $departemanMap->count() }})</label>
            <select id="filterDepartemen" class="filter-input" onchange="filterTable()">
                <option value="">Semua Departemen</option>
                @foreach($departemanMap as $id => $nama)
                    <option value="{{ $id }}">{{ $nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="filter-group">
            <label><i class="bi bi-shield-check"></i> Status Kerja ({{ $statusKerjaMap->count() }})</label>
            <select id="filterStatusKerja" class="filter-input" onchange="filterTable()">
                <option value="">Semua Status</option>
                @foreach($statusKerjaMap as $id => $nama)
                    <option value="{{ $id }}">{{ $nama }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="active-filters" id="activeFilters"></div>
</form>

{{-- ── ACTION BAR ── --}}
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
        <a href="{{ route('jadwal.template', ['bulan' => $bulan, 'tahun' => $tahun]) }}" class="btn-action-bar outline">
            <i class="bi bi-download"></i> Template Excel
        </a>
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
            Menampilkan <strong id="visibleCount">{{ $totalJadwal }}</strong> dari
            <strong>{{ $totalJadwal }}</strong> jadwal
        </div>
    </div>

    <div class="table-responsive-modern">
        <table class="modern-table" id="jadwalTable">
            <thead>
                <tr>
                    <th style="width:50px">#</th>
                    <th style="width:30%">Pegawai</th>
                    <th>Tanggal</th>
                    <th>Hari</th>
                    <th>Shift</th>
                    <th>Jam Kerja</th>
                    <th style="text-align:center; width:110px">Aksi</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                @php $no = ($halaman - 1) * 50 + 1; @endphp
                @forelse($jadwal as $j)
                @php
                    $namaPegawai = $j['nama_pegawai'] ?? '';
                    $idPegawai = $j['id_pegawai'] ?? '';
                    $nik = $j['nik'] ?? '';
                    $noKtp = $j['no_ktp'] ?? '';

                    // Display name fallback
                    $displayName = $namaPegawai !== '' ? $namaPegawai : ('ID: ' . $idPegawai);
                    $initial = strtoupper(substr($displayName, 0, 1));
                    $color = $avatarColors[crc32($displayName) % count($avatarColors)];

                    // Lookup nama master
                    $namaUnit       = $lookup($unitMap,        $j['id_unit']        ?? null);
                    $namaJabatan    = $lookup($jabatanMap,     $j['id_jabatan']     ?? null);
                    $namaBidang     = $lookup($bidangMap,      $j['id_bidang']      ?? null);
                    $namaDepartemen = $lookup($departemanMap,  $j['id_departemen']  ?? null);
                    $namaStKerja    = $lookup($statusKerjaMap, $j['id_status_kerja']?? null);

                    // Search index — semua field yang dicari
                    $searchIndex = strtolower(
                        $namaPegawai . ' ' . $nik . ' ' . $noKtp . ' ' .
                        ($namaUnit ?? '') . ' ' . ($namaJabatan ?? '') . ' ' .
                        ($namaBidang ?? '') . ' ' . ($namaDepartemen ?? '')
                    );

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
                <tr data-search="{{ $searchIndex }}"
                    data-unit="{{ $j['id_unit'] ?? '' }}"
                    data-jabatan="{{ $j['id_jabatan'] ?? '' }}"
                    data-bidang="{{ $j['id_bidang'] ?? '' }}"
                    data-departemen="{{ $j['id_departemen'] ?? '' }}"
                    data-status-kerja="{{ $j['id_status_kerja'] ?? '' }}">
                    <td>{{ $no++ }}</td>
                    <td>
                        <div class="name-cell">
                            <div class="avatar-cell" style="background:{{ $color }}">{{ $initial }}</div>
                            <div class="name-text">
                                <div class="primary">{{ $displayName }}</div>
                                <div class="secondary">NIK: {{ $nik ?: '-' }}</div>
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
                            <button type="button" class="btn-action btn-action-edit btn-edit-trigger" title="Edit"
                                    data-id-pegawai="{{ $idPegawai }}"
                                    data-nama-pegawai="{{ $displayName }}"
                                    data-nik="{{ $nik }}"
                                    data-tanggal="{{ $j['tanggal'] }}"
                                    data-tanggal-display="{{ $tgl->isoFormat('DD MMM YYYY') }}"
                                    data-id-shift="{{ $j['id_shift'] ?? '' }}">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('jadwal.destroy') }}" method="POST"
                                  onsubmit="return confirm('Hapus jadwal {{ $displayName }} pada {{ $tgl->isoFormat('DD MMM YYYY') }}?')">
                                @csrf @method('DELETE')
                                <input type="hidden" name="id_pegawai" value="{{ $idPegawai }}">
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

                {{-- No result row for client-side filter --}}
                <tr id="noResultRow" style="display:none">
                    <td colspan="7">
                        <div class="empty-state">
                            <i class="bi bi-search"></i>
                            <h5>Tidak ada hasil</h5>
                            <p>Coba ubah kata kunci pencarian atau filter</p>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

{{-- ── CALENDAR VIEW ── --}}
@else
@php
    // Group jadwal by id_pegawai => tanggal => shift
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
                            NIK: {{ $row['nik'] ?? '-' }} • ID: {{ $idP }}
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

{{-- ── MODAL TAMBAH ── --}}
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
                            <i class="bi bi-person-badge"></i> Pegawai <span class="required">*</span>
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
                                        <div class="pegawai-meta">NIK: {{ $p['nik'] ?? '-' }} • ID: {{ $p['id_pegawai'] }}</div>
                                    </div>
                                </div>
                            @empty
                                <div class="pegawai-list-item" style="cursor:default">
                                    <div style="color:var(--text-secondary)">Tidak ada pegawai. Pilih unit terlebih dahulu.</div>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div class="form-group-modern">
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px">
                            <div>
                                <label class="form-label-modern">
                                    <i class="bi bi-calendar3"></i> Tanggal <span class="required">*</span>
                                </label>
                                <input type="date" name="tanggal" id="modalTanggal"
                                       class="form-input-modern" required value="{{ date('Y-m-d') }}">
                            </div>
                            <div>
                                <label class="form-label-modern">
                                    <i class="bi bi-clock"></i> Shift <span class="required">*</span>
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
                    <button type="button" class="btn-filter btn-filter-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-action-bar success">
                        <i class="bi bi-check-lg"></i> Simpan Jadwal
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- ── MODAL EDIT (single shared) ── --}}
<div class="modal fade modal-modern" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('jadwal.update') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header warning-header">
                    <h5 class="modal-title"><i class="bi bi-pencil-square"></i> Edit Jadwal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="info-banner">
                        <i class="bi bi-info-circle-fill"></i>
                        <div>
                            Ubah shift untuk pegawai pada tanggal yang dipilih.
                            Perubahan akan menimpa jadwal yang sudah ada.
                        </div>
                    </div>

                    <div class="form-group-modern">
                        <label class="form-label-modern">
                            <i class="bi bi-person-badge"></i> Pegawai
                        </label>
                        <input type="hidden" name="id_pegawai" id="editIdPegawai">
                        <input type="text" id="editNamaPegawai" class="form-input-modern" disabled>
                    </div>

                    <div class="form-group-modern">
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px">
                            <div>
                                <label class="form-label-modern">
                                    <i class="bi bi-calendar3"></i> Tanggal
                                </label>
                                <input type="hidden" name="tanggal" id="editTanggal">
                                <input type="text" id="editTanggalDisplay" class="form-input-modern" disabled>
                            </div>
                            <div>
                                <label class="form-label-modern">
                                    <i class="bi bi-clock"></i> Shift <span class="required">*</span>
                                </label>
                                <select name="id_shift" id="editIdShift" class="form-input-modern" required>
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
                    <button type="button" class="btn-filter btn-filter-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-action-bar primary">
                        <i class="bi bi-check-lg"></i> Simpan Perubahan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- ── MODAL IMPORT ── --}}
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
                                    <i class="bi bi-calendar"></i> Bulan <span class="required">*</span>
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
                                    <i class="bi bi-calendar2"></i> Tahun <span class="required">*</span>
                                </label>
                                <input type="number" name="tahun" id="importTahun" class="form-input-modern"
                                       min="2020" max="{{ date('Y') + 1 }}" value="{{ $tahun }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group-modern">
                        <label class="form-label-modern">
                            <i class="bi bi-cloud-arrow-up"></i> File Excel <span class="required">*</span>
                        </label>
                        <label for="fileInput" class="file-drop-zone" id="fileDropZone">
                            <i class="bi bi-cloud-arrow-up"></i>
                            <div class="main-text">Klik untuk pilih file</div>
                            <div class="sub-text">atau drag & drop di sini</div>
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
                    <button type="button" class="btn-filter btn-filter-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-action-bar primary">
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

    /* ──────────────────────────────────────────────────────
       MASTER LOOKUP (untuk filter chips)
    ────────────────────────────────────────────────────── */
    const unitMap        = @json($unitMap);
    const jabatanMap     = @json($jabatanMap);
    const bidangMap      = @json($bidangMap);
    const departemanMap  = @json($departemanMap);
    const statusKerjaMap = @json($statusKerjaMap);

    function lookupNamaOrId(map, id) {
        if (!id) return '';
        return map[id] || map[String(id)] || '#' + id;
    }

    /* ──────────────────────────────────────────────────────
       UNIT SEARCHABLE DROPDOWN (min 2 char untuk filter)
    ────────────────────────────────────────────────────── */
    const unitWrapper = document.getElementById('unitWrapper');
    const unitDisplay = document.getElementById('unitDisplay');
    const unitDisplayText = document.getElementById('unitDisplayText');
    const unitDropdown = document.getElementById('unitDropdown');
    const unitDropdownSearch = document.getElementById('unitDropdownSearch');
    const unitDropdownList = document.getElementById('unitDropdownList');
    const filterUnitInput = document.getElementById('filterUnit');

    function openUnitDropdown() {
        unitDropdown.classList.add('open');
        unitDisplay.classList.add('open');
        unitDropdownSearch.value = '';
        filterUnitItems('');
        setTimeout(() => unitDropdownSearch.focus(), 50);
    }
    function closeUnitDropdown() {
        unitDropdown.classList.remove('open');
        unitDisplay.classList.remove('open');
    }
    unitDisplay.addEventListener('click', () => {
        if (unitDropdown.classList.contains('open')) closeUnitDropdown();
        else openUnitDropdown();
    });
    unitDisplay.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            openUnitDropdown();
        }
    });
    document.addEventListener('click', (e) => {
        if (!unitWrapper.contains(e.target)) closeUnitDropdown();
    });

    /**
     * Aturan filter:
     * - Query kosong: tampilkan SEMUA opsi
     * - Query 1 char: tampilkan hint "Ketik minimal 2 karakter"
     * - Query 2+ char: filter berdasarkan substring (case-insensitive)
     */
    function filterUnitItems(query) {
        const items = unitDropdownList.querySelectorAll('.unit-dropdown-item');
        const q = query.trim().toLowerCase();

        // Hapus hint sebelumnya
        const oldHint = unitDropdownList.querySelector('.unit-dropdown-hint');
        if (oldHint) oldHint.remove();

        if (q.length === 0) {
            items.forEach(it => it.style.display = '');
            return;
        }
        if (q.length === 1) {
            items.forEach(it => it.style.display = 'none');
            const hint = document.createElement('div');
            hint.className = 'unit-dropdown-hint';
            hint.innerHTML = '<i class="bi bi-info-circle"></i>Ketik minimal 2 karakter untuk pencarian';
            unitDropdownList.appendChild(hint);
            return;
        }

        let matched = 0;
        items.forEach(it => {
            const search = it.dataset.search || '';
            const isAllOption = !it.dataset.id;
            if (isAllOption || search.includes(q)) {
                it.style.display = '';
                if (!isAllOption) matched++;
            } else {
                it.style.display = 'none';
            }
        });

        if (matched === 0) {
            const hint = document.createElement('div');
            hint.className = 'unit-dropdown-hint';
            hint.innerHTML = '<i class="bi bi-search"></i>Tidak ada unit yang cocok dengan "' + query + '"';
            unitDropdownList.appendChild(hint);
        }
    }

    unitDropdownSearch.addEventListener('input', (e) => {
        filterUnitItems(e.target.value);
    });

    // Pilih item unit
    unitDropdownList.addEventListener('click', (e) => {
        const item = e.target.closest('.unit-dropdown-item');
        if (!item) return;
        unitDropdownList.querySelectorAll('.unit-dropdown-item').forEach(i => i.classList.remove('selected'));
        item.classList.add('selected');
        const id = item.dataset.id || '';
        const nama = item.dataset.name || 'Semua Unit';
        filterUnitInput.value = id;
        unitDisplayText.textContent = nama;
        if (id) unitDisplayText.classList.remove('placeholder');
        else unitDisplayText.classList.add('placeholder');
        closeUnitDropdown();
        filterTable();
    });

    /* ──────────────────────────────────────────────────────
       FILTER TABLE (CLIENT-SIDE)
       Logic mirror dari halaman pegawai
    ────────────────────────────────────────────────────── */
    function getFilters() {
        return {
            search:      document.getElementById('searchInput').value.toLowerCase().trim(),
            unit:        document.getElementById('filterUnit').value,
            jabatan:     document.getElementById('filterJabatan').value,
            bidang:      document.getElementById('filterBidang').value,
            departemen:  document.getElementById('filterDepartemen').value,
            statusKerja: document.getElementById('filterStatusKerja').value,
        };
    }

    window.filterTable = function() {
        const f = getFilters();
        const rows = document.querySelectorAll('#tableBody tr[data-search]');
        let visible = 0;

        rows.forEach(row => {
            const matchSearch  = !f.search || row.dataset.search.includes(f.search);
            const matchUnit    = !f.unit || row.dataset.unit === f.unit;
            const matchJabatan = !f.jabatan || row.dataset.jabatan === f.jabatan;
            const matchBidang  = !f.bidang || row.dataset.bidang === f.bidang;
            const matchDept    = !f.departemen || row.dataset.departemen === f.departemen;
            const matchStKerja = !f.statusKerja || row.dataset.statusKerja === f.statusKerja;

            const show = matchSearch && matchUnit && matchJabatan && matchBidang && matchDept && matchStKerja;
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        const vc = document.getElementById('visibleCount');
        if (vc) vc.textContent = visible;

        const noResult = document.getElementById('noResultRow');
        if (noResult) noResult.style.display = (visible === 0 && rows.length > 0) ? '' : 'none';

        renderActiveChips(f);
    };

    function renderActiveChips(f) {
        const container = document.getElementById('activeFilters');
        if (!container) return;
        const chips = [];

        if (f.search)      chips.push(buildChip('Cari: "' + escapeHtml(f.search) + '"', 'clearSearch'));
        if (f.unit)        chips.push(buildChip('Unit: ' + escapeHtml(lookupNamaOrId(unitMap, f.unit)), 'clearUnit'));
        if (f.jabatan)     chips.push(buildChip('Jabatan: ' + escapeHtml(lookupNamaOrId(jabatanMap, f.jabatan)), 'clearJabatan'));
        if (f.bidang)      chips.push(buildChip('Bidang: ' + escapeHtml(lookupNamaOrId(bidangMap, f.bidang)), 'clearBidang'));
        if (f.departemen)  chips.push(buildChip('Departemen: ' + escapeHtml(lookupNamaOrId(departemanMap, f.departemen)), 'clearDepartemen'));
        if (f.statusKerja) chips.push(buildChip('St. Kerja: ' + escapeHtml(lookupNamaOrId(statusKerjaMap, f.statusKerja)), 'clearStatusKerja'));

        container.innerHTML = chips.join('');
    }
    function buildChip(text, action) {
        return '<span class="filter-chip">' + text +
               '<span class="x" data-action="' + action + '">&times;</span></span>';
    }
    function escapeHtml(s) {
        return String(s).replace(/[&<>"']/g, c =>
            ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    }

    // Click handler untuk hapus chip individual
    document.getElementById('activeFilters').addEventListener('click', (e) => {
        if (!e.target.classList.contains('x')) return;
        const action = e.target.dataset.action;
        switch (action) {
            case 'clearSearch':      document.getElementById('searchInput').value = ''; break;
            case 'clearUnit':        clearUnitFilter(); break;
            case 'clearJabatan':     document.getElementById('filterJabatan').value = ''; break;
            case 'clearBidang':      document.getElementById('filterBidang').value = ''; break;
            case 'clearDepartemen':  document.getElementById('filterDepartemen').value = ''; break;
            case 'clearStatusKerja': document.getElementById('filterStatusKerja').value = ''; break;
        }
        filterTable();
    });

    function clearUnitFilter() {
        filterUnitInput.value = '';
        unitDisplayText.textContent = 'Semua Unit';
        unitDisplayText.classList.add('placeholder');
        unitDropdownList.querySelectorAll('.unit-dropdown-item').forEach(i => i.classList.remove('selected'));
        const allOpt = unitDropdownList.querySelector('.unit-dropdown-item[data-id=""]');
        if (allOpt) allOpt.classList.add('selected');
    }

    window.resetFilter = function() {
        document.getElementById('searchInput').value = '';
        clearUnitFilter();
        document.getElementById('filterJabatan').value = '';
        document.getElementById('filterBidang').value = '';
        document.getElementById('filterDepartemen').value = '';
        document.getElementById('filterStatusKerja').value = '';
        filterTable();
    };

    /* ──────────────────────────────────────────────────────
       MODAL TAMBAH: pegawai search & select
    ────────────────────────────────────────────────────── */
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

    /* ──────────────────────────────────────────────────────
       MODAL EDIT: trigger dari tombol di tabel
    ────────────────────────────────────────────────────── */
    document.querySelectorAll('.btn-edit-trigger').forEach(btn => {
        btn.addEventListener('click', function() {
            const idPegawai = this.dataset.idPegawai;
            const namaPegawai = this.dataset.namaPegawai;
            const nik = this.dataset.nik;
            const tanggal = this.dataset.tanggal;
            const tanggalDisplay = this.dataset.tanggalDisplay;
            const idShift = this.dataset.idShift;

            document.getElementById('editIdPegawai').value = idPegawai;
            document.getElementById('editNamaPegawai').value = namaPegawai + (nik ? ' (NIK: ' + nik + ')' : '');
            document.getElementById('editTanggal').value = tanggal;
            document.getElementById('editTanggalDisplay').value = tanggalDisplay;
            document.getElementById('editIdShift').value = idShift;

            new bootstrap.Modal(document.getElementById('editModal')).show();
        });
    });

    /* ──────────────────────────────────────────────────────
       MODAL IMPORT: file drag & drop
    ────────────────────────────────────────────────────── */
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

    const downloadTemplateBtn = document.getElementById('downloadTemplateBtn');
    if (downloadTemplateBtn) {
        downloadTemplateBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const bulan = document.getElementById('importBulan').value;
            const tahun = document.getElementById('importTahun').value;
            window.location.href = "{{ route('jadwal.template') }}" + '?bulan=' + bulan + '&tahun=' + tahun;
        });
    }

    /* ──────────────────────────────────────────────────────
       CALENDAR CELL CLICK
    ────────────────────────────────────────────────────── */
    document.querySelectorAll('.calendar-cell[data-tanggal]').forEach(cell => {
        cell.addEventListener('click', function() {
            const tgl = this.dataset.tanggal;
            const pegawaiId = this.dataset.pegawaiId;
            const pegawaiNama = this.dataset.pegawaiNama;

            document.getElementById('modalTanggal').value = tgl;
            selectedPegawaiId.value = pegawaiId;

            pegawaiList.querySelectorAll('.pegawai-list-item').forEach(i => {
                i.classList.remove('selected');
                if (i.dataset.id === pegawaiId) {
                    i.classList.add('selected');
                    i.scrollIntoView({ block: 'nearest' });
                }
            });
            pegawaiSearch.value = pegawaiNama;
            new bootstrap.Modal(document.getElementById('tambahModal')).show();
        });
    });

    /* ──────────────────────────────────────────────────────
       AUTO-DISMISS ALERT
    ────────────────────────────────────────────────────── */
    setTimeout(() => {
        document.querySelectorAll('.alert-modern').forEach(a => {
            a.style.transition = 'opacity 0.4s';
            a.style.opacity = '0';
            setTimeout(() => a.remove(), 400);
        });
    }, 4500);

    // Initial render of chips (kalau ada filter aktif dari awal)
    filterTable();
})();
</script>
@endpush
