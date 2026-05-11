@extends('layouts.admin')

@section('title', 'Pengajuan Perbaikan Absensi')

@push('styles')
<style>
    /* ── PAGE HEADER ── */
    .page-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 12px;
    }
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

    /* ── SUMMARY CARDS ── */
    .summary-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 20px;
    }
    .summary-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px 18px;
        display: flex;
        align-items: center;
        gap: 14px;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .summary-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(0,0,0,0.06);
    }
    .summary-icon {
        width: 44px; height: 44px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .summary-info .label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        margin-bottom: 2px;
    }
    .summary-info .value {
        font-size: 22px;
        font-weight: 800;
        line-height: 1;
        font-variant-numeric: tabular-nums;
    }

    /* ── FILTER & SEARCH ── */
    .toolbar {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 16px;
        margin-bottom: 16px;
        display: flex;
        gap: 12px;
        align-items: center;
        flex-wrap: wrap;
    }
    .toolbar .search-wrap {
        flex: 1;
        min-width: 220px;
        position: relative;
    }
    .toolbar .search-wrap input {
        width: 100%;
        padding: 9px 14px 9px 38px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 13.5px;
        height: 38px;
    }
    .toolbar .search-wrap input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.15);
        outline: none;
    }
    .toolbar .search-wrap i {
        position: absolute;
        left: 12px; top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
    }
    .filter-tabs {
        display: flex;
        gap: 4px;
        background: #f1f5f9;
        padding: 4px;
        border-radius: 10px;
    }
    .filter-tab {
        padding: 7px 14px;
        font-size: 12.5px;
        font-weight: 600;
        color: #475569;
        border: none;
        background: transparent;
        border-radius: 7px;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.15s;
        white-space: nowrap;
    }
    .filter-tab:hover { color: #0f172a; }
    .filter-tab.active {
        background: #fff;
        color: #1e40af;
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    }
    .filter-tab .ct {
        background: #e2e8f0;
        padding: 1px 7px;
        border-radius: 50px;
        font-size: 10.5px;
        font-weight: 700;
    }
    .filter-tab.active .ct { background: #dbeafe; color: #1e40af; }

    /* ── BULK ACTION BAR ── */
    .bulk-bar {
        background: linear-gradient(135deg, #1e40af, #2563eb);
        color: #fff;
        padding: 12px 18px;
        border-radius: 10px;
        margin-bottom: 14px;
        display: none;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    .bulk-bar.show { display: flex; }
    .bulk-bar .info { flex: 1; font-size: 13.5px; font-weight: 600; }
    .bulk-bar .info strong { font-size: 16px; }
    .bulk-bar button {
        padding: 7px 14px;
        border-radius: 7px;
        font-size: 12.5px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .bulk-bar .bulk-approve { background: #16a34a; color: #fff; }
    .bulk-bar .bulk-approve:hover { background: #15803d; }
    .bulk-bar .bulk-reject  { background: #dc2626; color: #fff; }
    .bulk-bar .bulk-reject:hover  { background: #b91c1c; }
    .bulk-bar .bulk-cancel  { background: rgba(255,255,255,0.2); color: #fff; }
    .bulk-bar .bulk-cancel:hover  { background: rgba(255,255,255,0.3); }

    /* ── DATA CARD ── */
    .data-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
    }
    .data-card-head {
        padding: 14px 18px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #f8fafc;
    }
    .data-card-head h5 {
        margin: 0;
        font-size: 14px;
        font-weight: 700;
        display: flex; align-items: center; gap: 8px;
    }
    .table-wrap { overflow-x: auto; }
    .table-wrap table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
    }
    .table-wrap thead th {
        background: #f8fafc;
        padding: 12px 16px;
        text-align: left;
        font-weight: 700;
        font-size: 11.5px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #475569;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
    }
    .table-wrap thead th.center { text-align: center; }
    .table-wrap tbody td {
        padding: 14px 16px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .table-wrap tbody tr { transition: background 0.1s; }
    .table-wrap tbody tr:hover { background: #f8fafc; }
    .table-wrap tbody tr.selected { background: #eff6ff; }
    .table-wrap tbody tr:last-child td { border-bottom: none; }
    .table-wrap tbody tr.hidden { display: none; }

    /* Checkbox */
    .row-check, .head-check {
        width: 16px; height: 16px;
        cursor: pointer;
        accent-color: #2563eb;
    }

    /* Pegawai cell */
    .pegawai-cell {
        display: flex; align-items: center; gap: 10px;
        min-width: 200px;
    }
    .pegawai-avatar {
        width: 36px; height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, #3b82f6, #1e40af);
        color: #fff;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700;
        font-size: 13px;
        flex-shrink: 0;
    }
    .pegawai-info .nama {
        font-weight: 600;
        color: #0f172a;
        font-size: 13.5px;
        line-height: 1.3;
    }
    .pegawai-info .unit {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 2px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .pegawai-info .unit i { font-size: 11px; }

    /* Time cells */
    .time-cell {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 9px;
        border-radius: 6px;
        background: #f1f5f9;
        color: #334155;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
        font-size: 12.5px;
    }
    .time-cell.in { background: #dcfce7; color: #166534; }
    .time-cell.out { background: #dbeafe; color: #1e40af; }

    /* Keterangan */
    .ket-text {
        color: #475569;
        font-size: 13px;
        max-width: 280px;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* ── BADGES ── */
    .pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 50px;
        font-size: 11.5px;
        font-weight: 700;
        white-space: nowrap;
    }
    .pill.warning { background: #fef3c7; color: #92400e; }
    .pill.success { background: #dcfce7; color: #166534; }
    .pill.danger  { background: #fee2e2; color: #991b1b; }

    /* ── ACTION BUTTONS ── */
    .action-group { display: flex; gap: 6px; justify-content: flex-end; flex-wrap: nowrap; }
    .btn-act {
        padding: 6px 12px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: all 0.15s;
        white-space: nowrap;
    }
    .btn-act.detail  { background: #e0e7ff; color: #4338ca; }
    .btn-act.detail:hover  { background: #4f46e5; color: #fff; }
    .btn-act.approve { background: #dcfce7; color: #166534; }
    .btn-act.approve:hover { background: #16a34a; color: #fff; }
    .btn-act.reject  { background: #fee2e2; color: #991b1b; }
    .btn-act.reject:hover  { background: #dc2626; color: #fff; }

    /* ── EMPTY ── */
    .empty-state {
        padding: 60px 20px;
        text-align: center;
        color: #94a3b8;
    }
    .empty-state i { font-size: 48px; display: block; margin-bottom: 12px; opacity: 0.5; }
    .empty-state h5 { font-size: 15px; font-weight: 700; color: #475569; margin-bottom: 4px; }
    .empty-state p { font-size: 13px; margin: 0; }

    /* ── ALERT ── */
    .alert-modern {
        padding: 12px 16px;
        border-radius: 10px;
        font-size: 13px;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .alert-modern.success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
    .alert-modern.danger  { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

    /* ── MODAL ── */
    .modal-overlay {
        position: fixed; inset: 0;
        background: rgba(15,23,42,0.55);
        display: none;
        align-items: center; justify-content: center;
        z-index: 1050; padding: 16px;
        overflow-y: auto;
    }
    .modal-overlay.show { display: flex; }

    .confirm-box {
        background: #fff; border-radius: 14px;
        max-width: 440px; width: 100%; padding: 24px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    }
    .confirm-box .ico {
        width: 56px; height: 56px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 28px;
        margin: 0 auto 14px;
    }
    .confirm-box .ico.approve { background: #dcfce7; color: #16a34a; }
    .confirm-box .ico.reject  { background: #fee2e2; color: #dc2626; }
    .confirm-box h4 { text-align: center; font-size: 17px; font-weight: 700; margin-bottom: 6px; }
    .confirm-box p  { text-align: center; font-size: 13.5px; color: #64748b; margin-bottom: 18px; }
    .confirm-box .actions { display: flex; gap: 10px; }
    .confirm-box .actions button {
        flex: 1; padding: 10px;
        border-radius: 8px; font-size: 13.5px; font-weight: 600;
        border: none; cursor: pointer;
    }
    .confirm-box .cancel { background: #f1f5f9; color: #475569; }
    .confirm-box .ok-approve { background: #16a34a; color: #fff; }
    .confirm-box .ok-reject  { background: #dc2626; color: #fff; }

    /* Detail modal */
    .detail-box {
        background: #fff; border-radius: 14px;
        max-width: 560px; width: 100%;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        overflow: hidden; margin: auto;
    }
    .detail-head {
        padding: 18px 22px;
        background: linear-gradient(135deg, #1e40af, #2563eb);
        color: #fff;
        display: flex; justify-content: space-between; align-items: center;
    }
    .detail-head h4 {
        margin: 0; font-size: 16px; font-weight: 700;
        display: flex; align-items: center; gap: 8px;
    }
    .detail-head .close-btn {
        background: rgba(255,255,255,0.2); color: #fff;
        border: none; width: 30px; height: 30px;
        border-radius: 50%; cursor: pointer; font-size: 14px;
        display: flex; align-items: center; justify-content: center;
    }
    .detail-head .close-btn:hover { background: rgba(255,255,255,0.35); }

    .detail-body { padding: 22px; }
    .detail-pegawai {
        display: flex; align-items: center; gap: 14px;
        padding-bottom: 18px; margin-bottom: 18px;
        border-bottom: 1px solid #e2e8f0;
    }
    .detail-pegawai .av {
        width: 52px; height: 52px;
        border-radius: 50%;
        background: linear-gradient(135deg, #3b82f6, #1e40af);
        color: #fff;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: 18px;
        flex-shrink: 0;
    }
    .detail-pegawai .nm { font-size: 16px; font-weight: 700; color: #0f172a; }
    .detail-pegawai .meta {
        font-size: 12.5px; color: #64748b; margin-top: 3px;
        display: flex; gap: 12px; flex-wrap: wrap;
    }
    .detail-pegawai .meta span {
        display: inline-flex; align-items: center; gap: 4px;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px 18px;
    }
    .detail-item .lbl {
        font-size: 11px; font-weight: 700;
        text-transform: uppercase; letter-spacing: 0.5px;
        color: #64748b; margin-bottom: 4px;
    }
    .detail-item .val {
        font-size: 13.5px; font-weight: 600; color: #0f172a;
        word-break: break-word;
    }
    .detail-item.full { grid-column: 1 / -1; }
    .detail-item .val.note {
        background: #f8fafc;
        padding: 10px 12px;
        border-radius: 8px;
        font-weight: 500;
        line-height: 1.5;
        border: 1px solid #e2e8f0;
        min-height: 60px;
    }

    .detail-actions {
        padding: 16px 22px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        display: flex; gap: 8px; justify-content: flex-end;
    }
    .detail-actions button {
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .detail-actions .btn-close { background: #f1f5f9; color: #475569; }
    .detail-actions .btn-approve { background: #16a34a; color: #fff; }
    .detail-actions .btn-reject  { background: #dc2626; color: #fff; }

    /* ── RESPONSIVE ── */
    @media (max-width: 991.98px) {
        .summary-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 575.98px) {
        .summary-grid { grid-template-columns: 1fr 1fr; }
        .detail-grid { grid-template-columns: 1fr; }
        .filter-tabs { width: 100%; overflow-x: auto; }
    }
</style>
@endpush

@section('content')

@php
    // Hitung statistik dari data yang sudah dimuat (nol query tambahan)
    $stats = ['total' => 0, 'pending' => 0, 'disetujui' => 0, 'ditolak' => 0];
    foreach (($pengajuan ?? []) as $p) {
        $stats['total']++;
        $st = $p['status'] ?? 'pending';
        if (isset($stats[$st])) $stats[$st]++;
    }
@endphp

<div class="page-head">
    <div>
        <h1><i class="bi bi-clock-history"></i> Pengajuan Perbaikan Absensi</h1>
        <div class="sub">Kelola pengajuan perbaikan absen dari karyawan yang lupa absen</div>
    </div>
</div>

@if(session('success'))
    <div class="alert-modern success">
        <i class="bi bi-check-circle-fill"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif
@if(session('error'))
    <div class="alert-modern danger">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <span>{{ session('error') }}</span>
    </div>
@endif

{{-- ── SUMMARY ── --}}
<div class="summary-grid">
    <div class="summary-card">
        <div class="summary-icon" style="background:#e0e7ff; color:#4338ca"><i class="bi bi-collection"></i></div>
        <div class="summary-info">
            <div class="label">Total Ditampilkan</div>
            <div class="value">{{ $stats['total'] }}</div>
        </div>
    </div>
    <div class="summary-card">
        <div class="summary-icon" style="background:#fef3c7; color:#b45309"><i class="bi bi-hourglass-split"></i></div>
        <div class="summary-info">
            <div class="label">Pending</div>
            <div class="value" style="color:#b45309">{{ $stats['pending'] }}</div>
        </div>
    </div>
    <div class="summary-card">
        <div class="summary-icon" style="background:#dcfce7; color:#16a34a"><i class="bi bi-check2-circle"></i></div>
        <div class="summary-info">
            <div class="label">Disetujui</div>
            <div class="value" style="color:#16a34a">{{ $stats['disetujui'] }}</div>
        </div>
    </div>
    <div class="summary-card">
        <div class="summary-icon" style="background:#fee2e2; color:#dc2626"><i class="bi bi-x-circle"></i></div>
        <div class="summary-info">
            <div class="label">Ditolak</div>
            <div class="value" style="color:#dc2626">{{ $stats['ditolak'] }}</div>
        </div>
    </div>
</div>

{{-- ── TOOLBAR ── --}}
<div class="toolbar">
    <div class="filter-tabs">
        <a href="{{ route('pengajuan-absen.index', ['status' => 'pending']) }}"
           class="filter-tab {{ $status === 'pending' ? 'active' : '' }}">
            <i class="bi bi-hourglass-split"></i> Pending
        </a>
        <a href="{{ route('pengajuan-absen.index', ['status' => 'disetujui']) }}"
           class="filter-tab {{ $status === 'disetujui' ? 'active' : '' }}">
            <i class="bi bi-check2-circle"></i> Disetujui
        </a>
        <a href="{{ route('pengajuan-absen.index', ['status' => 'ditolak']) }}"
           class="filter-tab {{ $status === 'ditolak' ? 'active' : '' }}">
            <i class="bi bi-x-circle"></i> Ditolak
        </a>
        <a href="{{ route('pengajuan-absen.index', ['status' => 'all']) }}"
           class="filter-tab {{ $status === 'all' ? 'active' : '' }}">
            <i class="bi bi-list-ul"></i> Semua
        </a>
    </div>
    <div class="search-wrap">
        <i class="bi bi-search"></i>
        <input type="text" id="searchInput" placeholder="Cari nama, unit, atau tanggal...">
    </div>
</div>

{{-- ── BULK ACTION BAR ── --}}
<div class="bulk-bar" id="bulkBar">
    <div class="info">
        <strong id="bulkCount">0</strong> pengajuan dipilih
    </div>
    <button type="button" class="bulk-approve" id="bulkApproveBtn">
        <i class="bi bi-check-lg"></i> Setujui Semua
    </button>
    <button type="button" class="bulk-reject" id="bulkRejectBtn">
        <i class="bi bi-x-lg"></i> Tolak Semua
    </button>
    <button type="button" class="bulk-cancel" id="bulkCancelBtn">
        <i class="bi bi-x"></i> Batal
    </button>
</div>

{{-- ── DATA TABLE ── --}}
<div class="data-card">
    <div class="data-card-head">
        <h5><i class="bi bi-list-ul"></i> Daftar Pengajuan</h5>
        <span style="font-size:12px; color:#64748b">
            Menampilkan <strong>{{ count($pengajuan ?? []) }}</strong> pengajuan
        </span>
    </div>
    <div class="table-wrap">
        <table id="absenTable">
            <thead>
                <tr>
                    @if($status === 'pending')
                    <th class="center" style="width:42px">
                        <input type="checkbox" class="head-check" id="selectAll" title="Pilih semua">
                    </th>
                    @endif
                    <th style="width:60px">ID</th>
                    <th>Pegawai</th>
                    <th>Tanggal</th>
                    <th>Masuk</th>
                    <th>Pulang</th>
                    <th>Alasan</th>
                    <th>Status</th>
                    <th style="text-align:right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengajuan as $p)
                @php
                    $nama     = $p['pegawai']['nama_pegawai'] ?? null;
                    $unit     = $p['pegawai']['unit'] ?? null;
                    $namaDisp = $nama ?: 'Pegawai #'.$p['id_pegawai'];
                    $initial  = $nama ? strtoupper(mb_substr(trim($nama), 0, 1)) : '?';
                    $st       = $p['status'] ?? 'pending';
                    $jm       = !empty($p['jam_masuk'])  ? substr($p['jam_masuk'], 0, 5)  : null;
                    $jp       = !empty($p['jam_pulang']) ? substr($p['jam_pulang'], 0, 5) : null;

                    $detailData = [
                        'id'         => $p['id_pengajuan'] ?? '-',
                        'nama'       => $namaDisp,
                        'initial'    => $initial,
                        'id_pegawai' => $p['id_pegawai']  ?? '-',
                        'nik'        => $p['pegawai']['nik']     ?? '-',
                        'unit'       => $unit ?: '-',
                        'jabatan'    => $p['pegawai']['jabatan'] ?? '-',
                        'tanggal'    => isset($p['tanggal'])
                            ? \Carbon\Carbon::parse($p['tanggal'])->locale('id')->isoFormat('dddd, DD MMMM YYYY')
                            : '-',
                        'jam_masuk'  => $jm ?: '-',
                        'jam_pulang' => $jp ?: '-',
                        'keterangan' => $p['keterangan'] ?? '-',
                        'status'     => $st,
                        'dibuat'     => isset($p['dibuat'])
                            ? \Carbon\Carbon::parse($p['dibuat'])->locale('id')->isoFormat('DD MMM YYYY HH:mm')
                            : '-',
                    ];
                    $searchKey = strtolower(($namaDisp ?: '') . ' ' . ($unit ?: '') . ' ' . ($p['tanggal'] ?? ''));
                @endphp
                <tr data-search="{{ $searchKey }}" data-id="{{ $p['id_pengajuan'] }}">
                    @if($status === 'pending')
                    <td class="center" style="text-align:center">
                        <input type="checkbox" class="row-check" value="{{ $p['id_pengajuan'] }}">
                    </td>
                    @endif
                    <td><span style="font-weight:700; color:#64748b">#{{ $p['id_pengajuan'] }}</span></td>
                    <td>
                        <div class="pegawai-cell">
                            <div class="pegawai-avatar">{{ $initial }}</div>
                            <div class="pegawai-info">
                                <div class="nama">{{ $namaDisp }}</div>
                                @if($unit)
                                    <div class="unit"><i class="bi bi-building"></i> {{ $unit }}</div>
                                @else
                                    <div class="unit"><i class="bi bi-credit-card-2-front"></i> ID: {{ $p['id_pegawai'] }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td style="white-space:nowrap; font-weight:600">
                        <i class="bi bi-calendar3" style="color:#94a3b8"></i>
                        {{ \Carbon\Carbon::parse($p['tanggal'])->locale('id')->isoFormat('DD MMM YYYY') }}
                    </td>
                    <td>
                        @if($jm)
                            <span class="time-cell in"><i class="bi bi-box-arrow-in-right"></i> {{ $jm }}</span>
                        @else
                            <span style="color:#cbd5e1">—</span>
                        @endif
                    </td>
                    <td>
                        @if($jp)
                            <span class="time-cell out"><i class="bi bi-box-arrow-right"></i> {{ $jp }}</span>
                        @else
                            <span style="color:#cbd5e1">—</span>
                        @endif
                    </td>
                    <td><div class="ket-text">{{ $p['keterangan'] ?? '-' }}</div></td>
                    <td>
                        @if($st === 'pending')
                            <span class="pill warning"><i class="bi bi-hourglass-split"></i> Pending</span>
                        @elseif($st === 'disetujui')
                            <span class="pill success"><i class="bi bi-check-circle-fill"></i> Disetujui</span>
                        @else
                            <span class="pill danger"><i class="bi bi-x-circle-fill"></i> Ditolak</span>
                        @endif
                    </td>
                    <td style="text-align:right">
                        <div class="action-group">
                            <button type="button" class="btn-act detail"
                                    data-detail='@json($detailData)'
                                    @if($st === 'pending')
                                        data-update-url="{{ route('pengajuan-absen.update', $p['id_pengajuan']) }}"
                                    @endif>
                                <i class="bi bi-eye-fill"></i> Detail
                            </button>
                            @if($st === 'pending')
                                <button type="button" class="btn-act approve"
                                        data-confirm="approve"
                                        data-action="{{ route('pengajuan-absen.update', $p['id_pengajuan']) }}"
                                        data-nama="{{ $namaDisp }}">
                                    <i class="bi bi-check-lg"></i> Setujui
                                </button>
                                <button type="button" class="btn-act reject"
                                        data-confirm="reject"
                                        data-action="{{ route('pengajuan-absen.update', $p['id_pengajuan']) }}"
                                        data-nama="{{ $namaDisp }}">
                                    <i class="bi bi-x-lg"></i> Tolak
                                </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="{{ $status === 'pending' ? 9 : 8 }}">
                        <div class="empty-state">
                            <i class="bi bi-inbox"></i>
                            <h5>Tidak ada pengajuan</h5>
                            <p>Belum ada pengajuan perbaikan absen dengan status "{{ ucfirst($status) }}"</p>
                        </div>
                    </td>
                </tr>
                @endforelse
                <tr id="noResultRow" style="display:none">
                    <td colspan="{{ $status === 'pending' ? 9 : 8 }}">
                        <div class="empty-state">
                            <i class="bi bi-search"></i>
                            <h5>Tidak ditemukan</h5>
                            <p>Tidak ada pengajuan yang cocok dengan pencarian Anda</p>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

{{-- Hidden form untuk single approve/reject --}}
<form id="actionForm" method="POST" style="display:none" data-guard data-loading-text="Memproses...">
    @csrf
    @method('PUT')
    <input type="hidden" name="status" id="actionFormStatus">
</form>

{{-- ── MODAL DETAIL ── --}}
<div class="modal-overlay" id="detailModal">
    <div class="detail-box">
        <div class="detail-head">
            <h4><i class="bi bi-file-earmark-text-fill"></i> Detail Pengajuan <span id="dtId"></span></h4>
            <button type="button" class="close-btn" data-close-detail><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="detail-body">
            <div class="detail-pegawai">
                <div class="av" id="dtAv"></div>
                <div style="flex:1; min-width:0">
                    <div class="nm" id="dtNama"></div>
                    <div class="meta">
                        <span><i class="bi bi-building"></i> <strong id="dtUnit"></strong></span>
                        <span><i class="bi bi-credit-card-2-front"></i> NIK: <strong id="dtNik"></strong></span>
                    </div>
                </div>
            </div>

            <div class="detail-grid">
                <div class="detail-item">
                    <div class="lbl"><i class="bi bi-calendar3"></i> Tanggal</div>
                    <div class="val" id="dtTanggal"></div>
                </div>
                <div class="detail-item">
                    <div class="lbl"><i class="bi bi-flag"></i> Status</div>
                    <div class="val" id="dtStatus"></div>
                </div>
                <div class="detail-item">
                    <div class="lbl"><i class="bi bi-box-arrow-in-right"></i> Jam Masuk</div>
                    <div class="val" id="dtMasuk"></div>
                </div>
                <div class="detail-item">
                    <div class="lbl"><i class="bi bi-box-arrow-right"></i> Jam Pulang</div>
                    <div class="val" id="dtPulang"></div>
                </div>
                <div class="detail-item full">
                    <div class="lbl"><i class="bi bi-chat-left-text"></i> Alasan / Keterangan</div>
                    <div class="val note" id="dtKeterangan"></div>
                </div>
                <div class="detail-item full">
                    <div class="lbl"><i class="bi bi-clock-history"></i> Diajukan Pada</div>
                    <div class="val" id="dtDibuat"></div>
                </div>
            </div>
        </div>
        <div class="detail-actions">
            <button type="button" class="btn-close" data-close-detail>
                <i class="bi bi-x-lg"></i> Tutup
            </button>
            <button type="button" class="btn-reject" id="dtRejectBtn" style="display:none">
                <i class="bi bi-x-lg"></i> Tolak
            </button>
            <button type="button" class="btn-approve" id="dtApproveBtn" style="display:none">
                <i class="bi bi-check-lg"></i> Setujui
            </button>
        </div>
    </div>
</div>

{{-- ── MODAL CONFIRM ── --}}
<div class="modal-overlay" id="confirmModal">
    <div class="confirm-box">
        <div class="ico" id="confirmIcon"></div>
        <h4 id="confirmTitle"></h4>
        <p id="confirmMsg"></p>
        <div class="actions">
            <button type="button" class="cancel" id="confirmCancel">Batal</button>
            <button type="button" id="confirmOk"></button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
(function() {
    'use strict';

    const ROUTE_BULK   = "{{ url('admin/pengajuan-absen/bulk') }}";
    const CSRF_TOKEN   = "{{ csrf_token() }}";

    /* ─────── CONFIRM MODAL ─────── */
    const confirmModal  = document.getElementById('confirmModal');
    const confirmIcon   = document.getElementById('confirmIcon');
    const confirmTitle  = document.getElementById('confirmTitle');
    const confirmMsg    = document.getElementById('confirmMsg');
    const confirmOk     = document.getElementById('confirmOk');
    const confirmCancel = document.getElementById('confirmCancel');
    const actionForm    = document.getElementById('actionForm');
    const actionFormStatus = document.getElementById('actionFormStatus');
    let pendingHandler  = null;

    function openConfirm(type, opts) {
        if (type === 'approve') {
            confirmIcon.className = 'ico approve';
            confirmIcon.innerHTML = '<i class="bi bi-check-lg"></i>';
            confirmTitle.textContent = opts.title || 'Setujui Pengajuan?';
            confirmMsg.innerHTML = opts.msg;
            confirmOk.className = 'ok-approve';
            confirmOk.innerHTML = '<i class="bi bi-check-lg"></i> ' + (opts.okText || 'Ya, Setujui');
        } else {
            confirmIcon.className = 'ico reject';
            confirmIcon.innerHTML = '<i class="bi bi-x-lg"></i>';
            confirmTitle.textContent = opts.title || 'Tolak Pengajuan?';
            confirmMsg.innerHTML = opts.msg;
            confirmOk.className = 'ok-reject';
            confirmOk.innerHTML = '<i class="bi bi-x-lg"></i> ' + (opts.okText || 'Ya, Tolak');
        }
        pendingHandler = opts.onConfirm;
        confirmModal.classList.add('show');
    }

    function closeConfirm() { confirmModal.classList.remove('show'); pendingHandler = null; }
    confirmCancel.addEventListener('click', closeConfirm);
    confirmModal.addEventListener('click', (e) => { if (e.target === confirmModal) closeConfirm(); });
    confirmOk.addEventListener('click', () => {
        if (typeof pendingHandler === 'function') pendingHandler();
        closeConfirm();
    });

    /* ─────── SINGLE APPROVE / REJECT ─────── */
    document.querySelectorAll('[data-confirm]').forEach(btn => {
        btn.addEventListener('click', () => {
            const type = btn.dataset.confirm;
            const url  = btn.dataset.action;
            const nama = btn.dataset.nama || 'pengajuan ini';

            openConfirm(type, {
                msg: 'Pengajuan perbaikan absen dari <strong>' + nama + '</strong> akan ' +
                     (type === 'approve' ? 'disetujui' : 'ditolak') + '.',
                onConfirm: () => {
                    actionForm.action = url;
                    actionFormStatus.value = type === 'approve' ? 'disetujui' : 'ditolak';
                    actionForm.submit();
                }
            });
        });
    });

    /* ─────── DETAIL MODAL ─────── */
    const detailModal = document.getElementById('detailModal');
    const dtId        = document.getElementById('dtId');
    const dtAv        = document.getElementById('dtAv');
    const dtNama      = document.getElementById('dtNama');
    const dtUnit      = document.getElementById('dtUnit');
    const dtNik       = document.getElementById('dtNik');
    const dtTanggal   = document.getElementById('dtTanggal');
    const dtStatus    = document.getElementById('dtStatus');
    const dtMasuk     = document.getElementById('dtMasuk');
    const dtPulang    = document.getElementById('dtPulang');
    const dtKet       = document.getElementById('dtKeterangan');
    const dtDibuat    = document.getElementById('dtDibuat');
    const dtApproveBtn= document.getElementById('dtApproveBtn');
    const dtRejectBtn = document.getElementById('dtRejectBtn');

    function statusBadge(st) {
        if (st === 'pending')   return '<span class="pill warning"><i class="bi bi-hourglass-split"></i> Pending</span>';
        if (st === 'disetujui') return '<span class="pill success"><i class="bi bi-check-circle-fill"></i> Disetujui</span>';
        return '<span class="pill danger"><i class="bi bi-x-circle-fill"></i> Ditolak</span>';
    }

    document.querySelectorAll('[data-detail]').forEach(btn => {
        btn.addEventListener('click', () => {
            let d;
            try { d = JSON.parse(btn.dataset.detail); } catch (e) { return; }

            dtId.textContent       = '#' + d.id;
            dtAv.textContent       = d.initial;
            dtNama.textContent     = d.nama;
            dtUnit.textContent     = d.unit && d.unit !== '-' ? d.unit : '—';
            dtNik.textContent      = d.nik && d.nik !== '-' ? d.nik : '—';
            dtTanggal.textContent  = d.tanggal;
            dtStatus.innerHTML     = statusBadge(d.status);
            dtMasuk.textContent    = d.jam_masuk;
            dtPulang.textContent   = d.jam_pulang;
            dtKet.textContent      = d.keterangan && d.keterangan !== '-' ? d.keterangan : 'Tidak ada keterangan.';
            dtDibuat.textContent   = d.dibuat;

            const updateUrl = btn.dataset.updateUrl;
            if (d.status === 'pending' && updateUrl) {
                dtApproveBtn.style.display = '';
                dtRejectBtn.style.display  = '';
                dtApproveBtn.onclick = () => {
                    detailModal.classList.remove('show');
                    openConfirm('approve', {
                        msg: 'Pengajuan perbaikan absen dari <strong>' + d.nama + '</strong> akan disetujui.',
                        onConfirm: () => {
                            actionForm.action = updateUrl;
                            actionFormStatus.value = 'disetujui';
                            actionForm.submit();
                        }
                    });
                };
                dtRejectBtn.onclick = () => {
                    detailModal.classList.remove('show');
                    openConfirm('reject', {
                        msg: 'Pengajuan perbaikan absen dari <strong>' + d.nama + '</strong> akan ditolak.',
                        onConfirm: () => {
                            actionForm.action = updateUrl;
                            actionFormStatus.value = 'ditolak';
                            actionForm.submit();
                        }
                    });
                };
            } else {
                dtApproveBtn.style.display = 'none';
                dtRejectBtn.style.display  = 'none';
            }
            detailModal.classList.add('show');
        });
    });

    document.querySelectorAll('[data-close-detail]').forEach(btn => {
        btn.addEventListener('click', () => detailModal.classList.remove('show'));
    });
    detailModal.addEventListener('click', (e) => {
        if (e.target === detailModal) detailModal.classList.remove('show');
    });

    /* ─────── SEARCH (client-side) ─────── */
    const searchInput = document.getElementById('searchInput');
    const allRows     = document.querySelectorAll('#absenTable tbody tr[data-search]');
    const noResult    = document.getElementById('noResultRow');

    searchInput?.addEventListener('input', (e) => {
        const q = e.target.value.toLowerCase().trim();
        let visible = 0;
        allRows.forEach(row => {
            const match = !q || row.dataset.search.includes(q);
            row.classList.toggle('hidden', !match);
            if (match) visible++;
        });
        noResult.style.display = (visible === 0 && allRows.length > 0) ? '' : 'none';
    });

    /* ─────── BULK SELECTION & ACTION ─────── */
    const selectAll    = document.getElementById('selectAll');
    const rowChecks    = document.querySelectorAll('.row-check');
    const bulkBar      = document.getElementById('bulkBar');
    const bulkCount    = document.getElementById('bulkCount');
    const bulkApprove  = document.getElementById('bulkApproveBtn');
    const bulkReject   = document.getElementById('bulkRejectBtn');
    const bulkCancel   = document.getElementById('bulkCancelBtn');

    function getSelectedIds() {
        return Array.from(rowChecks)
            .filter(c => c.checked && !c.closest('tr').classList.contains('hidden'))
            .map(c => parseInt(c.value, 10));
    }

    function refreshBulkBar() {
        const ids = getSelectedIds();
        bulkCount.textContent = ids.length;
        bulkBar.classList.toggle('show', ids.length > 0);
        // Highlight row terpilih
        rowChecks.forEach(c => c.closest('tr').classList.toggle('selected', c.checked));
        // Sync selectAll
        if (selectAll) {
            const visibleRows = Array.from(rowChecks).filter(c => !c.closest('tr').classList.contains('hidden'));
            const allChecked  = visibleRows.length > 0 && visibleRows.every(c => c.checked);
            selectAll.checked = allChecked;
            selectAll.indeterminate = !allChecked && visibleRows.some(c => c.checked);
        }
    }

    rowChecks.forEach(c => c.addEventListener('change', refreshBulkBar));
    selectAll?.addEventListener('change', () => {
        rowChecks.forEach(c => {
            if (!c.closest('tr').classList.contains('hidden')) c.checked = selectAll.checked;
        });
        refreshBulkBar();
    });
    bulkCancel?.addEventListener('click', () => {
        rowChecks.forEach(c => c.checked = false);
        if (selectAll) selectAll.checked = false;
        refreshBulkBar();
    });

    let isBulkSubmitting = false;
    async function doBulk(action) {
        if (isBulkSubmitting) return; // anti double-click
        const ids = getSelectedIds();
        if (ids.length === 0) return;

        isBulkSubmitting = true;
        bulkApprove.disabled = bulkReject.disabled = true;
        const origText = (action === 'disetujui' ? bulkApprove : bulkReject).innerHTML;
        (action === 'disetujui' ? bulkApprove : bulkReject).innerHTML =
            '<i class="bi bi-hourglass-split"></i> Memproses...';

        try {
            const res = await fetch(ROUTE_BULK, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ ids, action }),
            });
            const data = await res.json();
            if (res.ok) {
                alert('Berhasil: ' + data.sukses + ' / ' + data.total + ' pengajuan diproses.');
                location.reload();
            } else {
                alert('Gagal: ' + (data.error || 'Unknown error'));
                isBulkSubmitting = false;
                bulkApprove.disabled = bulkReject.disabled = false;
                (action === 'disetujui' ? bulkApprove : bulkReject).innerHTML = origText;
            }
        } catch (err) {
            alert('Error koneksi: ' + err.message);
            isBulkSubmitting = false;
            bulkApprove.disabled = bulkReject.disabled = false;
            (action === 'disetujui' ? bulkApprove : bulkReject).innerHTML = origText;
        }
    }

    bulkApprove?.addEventListener('click', () => {
        const ids = getSelectedIds();
        openConfirm('approve', {
            title: 'Setujui ' + ids.length + ' Pengajuan?',
            msg: '<strong>' + ids.length + '</strong> pengajuan perbaikan absen akan disetujui sekaligus. Lanjutkan?',
            okText: 'Ya, Setujui Semua',
            onConfirm: () => doBulk('disetujui'),
        });
    });
    bulkReject?.addEventListener('click', () => {
        const ids = getSelectedIds();
        openConfirm('reject', {
            title: 'Tolak ' + ids.length + ' Pengajuan?',
            msg: '<strong>' + ids.length + '</strong> pengajuan perbaikan absen akan ditolak sekaligus. Lanjutkan?',
            okText: 'Ya, Tolak Semua',
            onConfirm: () => doBulk('ditolak'),
        });
    });

    /* ─────── ESC handler ─────── */
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            confirmModal.classList.remove('show');
            detailModal.classList.remove('show');
        }
    });
})();
</script>
@endpush
