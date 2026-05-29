@extends('layouts.admin')

@section('title', 'Data Pegawai')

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
        display: flex; align-items: center; gap: 14px;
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
        transition: border-color var(--transition);
        outline: none; width: 100%;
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
        white-space: nowrap;
    }
    .btn-filter-outline {
        background: transparent;
        color: var(--text-secondary);
        border: 1.5px solid var(--border);
    }
    .btn-filter-outline:hover { border-color: var(--accent); color: var(--accent); background: var(--accent-light); }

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

    /* Warning ketika master data kosong */
    .master-warn {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
        padding: 10px 14px;
        border-radius: 8px;
        margin-top: 10px;
        font-size: 12.5px;
        display: flex; align-items: center; gap: 8px;
    }

    /* ── TABLE ── */
    .table-toolbar {
        display: flex; align-items: center; justify-content: space-between;
        padding: 16px 20px; border-bottom: 1px solid var(--border);
        flex-wrap: wrap; gap: 10px;
    }
    .table-info { font-size: 13px; color: var(--text-secondary); }
    .table-info strong { color: var(--text-primary); }
    .table-responsive-modern { overflow-x: auto; }
    table.modern-table { width: 100%; border-collapse: collapse; }
    .modern-table thead th {
        background: #f8fafc;
        font-size: 11.5px; font-weight: 700;
        text-transform: uppercase; letter-spacing: 0.6px;
        color: var(--text-secondary);
        padding: 11px 16px;
        border-bottom: 1px solid var(--border);
        white-space: nowrap;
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

    .badge-jk {
        display: inline-flex; align-items: center; gap: 4px;
        padding: 3px 10px; border-radius: 50px;
        font-size: 11.5px; font-weight: 600;
    }
    .badge-laki { background: #dbeafe; color: #1d4ed8; }
    .badge-perempuan { background: #fce7f3; color: #be185d; }
    .badge-status {
        display: inline-flex; align-items: center; gap: 4px;
        padding: 3px 10px; border-radius: 50px;
        font-size: 11.5px; font-weight: 600;
    }
    .badge-active { background: #dcfce7; color: #15803d; }
    .badge-inactive { background: #fee2e2; color: #dc2626; }

    .avatar-cell {
        width: 34px; height: 34px;
        border-radius: 50%;
        display: inline-flex; align-items: center; justify-content: center;
        color: #fff;
        font-weight: 700; font-size: 13px;
        flex-shrink: 0;
    }
    .name-cell { display: flex; align-items: center; gap: 10px; }
    .name-text .primary {
        font-weight: 600; color: var(--text-primary);
        line-height: 1.3;
    }
    .name-text .secondary {
        font-size: 11.5px; color: var(--text-secondary); margin-top: 2px;
    }

    .action-group { display: flex; gap: 6px; justify-content: center; }
    .btn-action {
        width: 32px; height: 32px;
        border-radius: 7px;
        display: inline-flex; align-items: center; justify-content: center;
        text-decoration: none; border: none; cursor: pointer;
        font-size: 14px;
        transition: all 0.15s;
    }
    .btn-action-detail { background: #e0e7ff; color: #4338ca; }
    .btn-action-detail:hover { background: #4f46e5; color: #fff; }
    .btn-action-edit { background: #fef3c7; color: #92400e; }
    .btn-action-edit:hover { background: #f59e0b; color: #fff; }
    .btn-action-delete { background: #fee2e2; color: #991b1b; }
    .btn-action-delete:hover { background: #dc2626; color: #fff; }

    .empty-state {
        padding: 60px 20px;
        text-align: center;
        color: var(--text-secondary);
    }
    .empty-state i { font-size: 48px; display: block; margin-bottom: 12px; opacity: 0.5; }
    .empty-state h5 { font-size: 15px; font-weight: 700; color: var(--text-primary); margin-bottom: 4px; }
    .empty-state p { font-size: 13px; margin: 0; }

    .pagination-bar {
        padding: 14px 20px;
        border-top: 1px solid var(--border);
        display: flex;
        justify-content: flex-end;
    }

    /* ── DETAIL MODAL ── */
    .detail-header {
        display: flex; align-items: center; gap: 16px;
        padding-bottom: 18px; margin-bottom: 18px;
        border-bottom: 1px solid var(--border);
    }
    .detail-avatar {
        width: 60px; height: 60px;
        border-radius: 50%;
        color: #fff;
        display: flex; align-items: center; justify-content: center;
        font-size: 22px; font-weight: 700;
        flex-shrink: 0;
    }
    .detail-name { font-size: 18px; font-weight: 700; color: var(--text-primary); }
    .detail-nik { font-size: 12.5px; color: var(--text-secondary); margin-top: 3px; }
    .detail-meta { display: flex; gap: 6px; margin-top: 8px; }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px 18px;
    }
    .detail-item.full-width { grid-column: 1 / -1; }
    .detail-item .label {
        font-size: 11px; font-weight: 700;
        text-transform: uppercase; letter-spacing: 0.5px;
        color: var(--text-secondary);
        margin-bottom: 4px;
    }
    .detail-item .value {
        font-size: 13.5px; font-weight: 600;
        color: var(--text-primary);
    }

    @media (max-width: 991.98px) {
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 767.98px) {
        .detail-grid { grid-template-columns: 1fr; }
        .detail-item.full-width { grid-column: auto; }
        .filter-group { min-width: 140px; }
        .search-wrapper { min-width: 100%; }
        .filter-actions { width: 100%; justify-content: flex-end; }
    }
    @media (max-width: 480px) {
        .stats-grid { grid-template-columns: 1fr 1fr; gap: 10px; }
    }
</style>
@endpush

@section('content')

@php
    /* ──────────────────────────────────────────────────────────
       HELPER LOOKUP
       Karena ID di tabel pegawai bisa int (56), tapi key di map
       bisa string ("56") atau int (56) tergantung casting,
       kita normalisasi dulu pakai cast string konsisten.
       ────────────────────────────────────────────────────────── */
    $lookup = function ($map, $id) {
        if ($id === null || $id === '') return null;
        $key = (string) $id;
        // Coba string key dulu, lalu int key
        if ($map->has($key)) return $map->get($key);
        if ($map->has((int) $id)) return $map->get((int) $id);
        return null;
    };

    $totalPegawai = count($pegawai);
    $aktif = collect($pegawai)->where('status', 1)->count();
    $nonaktif = $totalPegawai - $aktif;
    $totalUnit = $unitMap->count();

    // Cek apakah master data kosong (untuk tampilkan warning)
    $masterEmpty = $unitMap->isEmpty() && $jabatanMap->isEmpty()
                && $bidangMap->isEmpty() && $departemanMap->isEmpty()
                && $statusKerjaMap->isEmpty();
@endphp

<div class="page-header">
    <div>
        <h1 class="page-title">Data Pegawai</h1>
        <p class="page-subtitle">Manajemen seluruh data pegawai</p>
    </div>
    <a href="{{ route('pegawai.create') }}" class="btn-primary-modern">
        <i class="bi bi-plus-lg"></i> Tambah Pegawai
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
    </div>
@endif

{{-- ── STATS ── --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background:#dbeafe;color:#2563eb"><i class="bi bi-people-fill"></i></div>
        <div class="stat-info">
            <div class="value">{{ $totalPegawai }}</div>
            <div class="label">Total Pegawai</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#dcfce7;color:#15803d"><i class="bi bi-person-check-fill"></i></div>
        <div class="stat-info">
            <div class="value">{{ $aktif }}</div>
            <div class="label">Aktif</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fee2e2;color:#dc2626"><i class="bi bi-person-x-fill"></i></div>
        <div class="stat-info">
            <div class="value">{{ $nonaktif }}</div>
            <div class="label">Nonaktif</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#ede9fe;color:#6d28d9"><i class="bi bi-building"></i></div>
        <div class="stat-info">
            <div class="value">{{ $totalUnit }}</div>
            <div class="label">Total Unit</div>
        </div>
    </div>
</div>

{{-- ── FILTER BAR ── --}}
<div class="filter-bar">
    <div class="filter-row">
        <div class="filter-group search-wrapper">
            <label>Cari Pegawai</label>
            <div class="search-inner">
                <i class="bi bi-search"></i>
                <input type="text" id="searchInput" class="filter-input"
                       placeholder="Nama, NIK, No. KTP..." oninput="filterTable()">
            </div>
        </div>

        <div class="filter-group" style="max-width:180px">
            <label>Status</label>
            <select id="filterStatus" class="filter-input" onchange="filterTable()">
                <option value="">Semua</option>
                <option value="1">Aktif</option>
                <option value="0">Nonaktif</option>
            </select>
        </div>

        <div class="filter-actions">
            <button class="btn-filter btn-filter-outline" onclick="resetFilter()">
                <i class="bi bi-x-circle"></i> Reset Semua
            </button>
        </div>
    </div>

    <div class="filter-row">
        <div class="filter-group">
            <label><i class="bi bi-building"></i> Unit ({{ $unitMap->count() }})</label>
            <select id="filterUnit" class="filter-input" onchange="filterTable()">
                <option value="">Semua Unit</option>
                @foreach($unitMap as $id => $nama)
                    <option value="{{ $id }}">{{ $nama }}</option>
                @endforeach
            </select>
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
</div>

{{-- ── TABLE ── --}}
<div class="card-modern">
    <div class="table-toolbar">
        <div class="table-info">
            Menampilkan <strong id="visibleCount">{{ count($pegawai) }}</strong> dari
            <strong>{{ count($pegawai) }}</strong> pegawai
        </div>
    </div>

    <div class="table-responsive-modern">
        <table class="modern-table" id="pegawaiTable">
            <thead>
                <tr>
                    <th>Pegawai</th>
                    <th>JK</th>
                    <th>Unit</th>
                    <th>Jabatan</th>
                    <th>Status</th>
                    <th style="text-align:center">Aksi</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                @forelse($pegawai as $p)
                @php
                    $name = $p['nama_pegawai'] ?? '-';
                    $initial = strtoupper(substr($name, 0, 1));
                    $colors = ['#2563eb','#7c3aed','#0891b2','#059669','#d97706','#dc2626','#db2777'];
                    $color = $colors[crc32($name) % count($colors)];

                    // Lookup nama-nama master dengan helper
                    $namaUnit       = $lookup($unitMap,        $p['id_unit']        ?? null);
                    $namaJabatan    = $lookup($jabatanMap,     $p['id_jabatan']     ?? null);
                    $namaBidang     = $lookup($bidangMap,      $p['id_bidang']      ?? null);
                    $namaDepartemen = $lookup($departemanMap,  $p['id_departemen']  ?? null);
                    $namaStKerja    = $lookup($statusKerjaMap, $p['id_status_kerja']?? null);

                    // Search index — semua field yang bisa dicari
                    $searchIndex = strtolower(
                        ($p['nama_pegawai'] ?? '') . ' ' .
                        ($p['nik'] ?? '') . ' ' .
                        ($p['no_ktp'] ?? '') . ' ' .
                        ($namaUnit ?? '') . ' ' .
                        ($namaJabatan ?? '') . ' ' .
                        ($namaBidang ?? '') . ' ' .
                        ($namaDepartemen ?? '') . ' ' .
                        ($namaStKerja ?? '')
                    );
                @endphp
                <tr
                    data-status="{{ $p['status'] ?? '' }}"
                    data-unit="{{ $p['id_unit'] ?? '' }}"
                    data-jabatan="{{ $p['id_jabatan'] ?? '' }}"
                    data-bidang="{{ $p['id_bidang'] ?? '' }}"
                    data-departemen="{{ $p['id_departemen'] ?? '' }}"
                    data-status-kerja="{{ $p['id_status_kerja'] ?? '' }}"
                    data-search="{{ $searchIndex }}"
                >
                    <td>
                        <div class="name-cell">
                            <div class="avatar-cell" style="background:{{ $color }}">{{ $initial }}</div>
                            <div class="name-text">
                                <div class="primary">{{ $p['nama_pegawai'] ?? '-' }}</div>
                                <div class="secondary">NIK: {{ $p['nik'] ?? '-' }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        @if(($p['jk'] ?? '') == 1)
                            <span class="badge-jk badge-laki"><i class="bi bi-gender-male"></i> L</span>
                        @else
                            <span class="badge-jk badge-perempuan"><i class="bi bi-gender-female"></i> P</span>
                        @endif
                    </td>
                    <td>
                        @if($namaUnit)
                            {{ $namaUnit }}
                        @elseif(!empty($p['id_unit']))
                            <span style="color:#94a3b8" title="ID unit tidak ditemukan di master">
                                <i class="bi bi-question-circle"></i> #{{ $p['id_unit'] }}
                            </span>
                        @else
                            <span style="color:#cbd5e1">—</span>
                        @endif
                    </td>
                    <td>
                        @if($namaJabatan)
                            {{ $namaJabatan }}
                        @elseif(!empty($p['id_jabatan']))
                            <span style="color:#94a3b8" title="ID jabatan tidak ditemukan di master">
                                <i class="bi bi-question-circle"></i> #{{ $p['id_jabatan'] }}
                            </span>
                        @else
                            <span style="color:#cbd5e1">—</span>
                        @endif
                    </td>
                    <td>
                        @if(($p['status'] ?? 1) == 1)
                            <span class="badge-status badge-active"><i class="bi bi-circle-fill" style="font-size:7px"></i> Aktif</span>
                        @else
                            <span class="badge-status badge-inactive"><i class="bi bi-circle-fill" style="font-size:7px"></i> Nonaktif</span>
                        @endif
                    </td>
                    <td>
                        <div class="action-group" style="justify-content:center">
                            <button class="btn-action btn-action-detail" title="Detail"
                                    onclick="showDetail({{ json_encode($p, JSON_UNESCAPED_UNICODE) }})">
                                <i class="bi bi-eye"></i>
                            </button>
                            <a href="{{ route('pegawai.edit', $p['id_pegawai']) }}" class="btn-action btn-action-edit" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('pegawai.destroy', $p['id_pegawai']) }}" method="POST" class="d-inline" onsubmit="return confirmDelete(event, this)">
                                @csrf @method('DELETE')
                                <button class="btn-action btn-action-delete" type="submit" title="Hapus">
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
                            <i class="bi bi-people"></i>
                            <h5>Belum ada data pegawai</h5>
                            <p>Tambah pegawai pertama dengan klik tombol "Tambah Pegawai"</p>
                        </div>
                    </td>
                </tr>
                @endforelse
                <tr id="noResultRow" style="display:none">
                    <td colspan="6">
                        <div class="empty-state">
                            <i class="bi bi-search"></i>
                            <h5>Tidak ditemukan</h5>
                            <p>Tidak ada pegawai yang cocok dengan filter Anda</p>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="pagination-bar">
        <div class="table-info" id="paginationInfo">
            Menampilkan <strong id="pageFrom">{{ count($pegawai) > 0 ? 1 : 0 }}</strong>–<strong id="pageTo">{{ count($pegawai) }}</strong>
            dari <strong id="pageTotal">{{ count($pegawai) }}</strong> hasil
        </div>
    </div>
</div>

{{-- ── DETAIL MODAL ── --}}
<div class="modal fade modal-modern" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-person-vcard me-2"></i>Detail Pegawai</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="detail-header">
                    <div class="detail-avatar" id="detailAvatar"></div>
                    <div>
                        <div class="detail-name" id="detailName"></div>
                        <div class="detail-nik" id="detailNik"></div>
                        <div class="detail-meta" id="detailMeta"></div>
                    </div>
                </div>

                <div class="detail-grid">
                    <div class="detail-item">
                        <div class="label"><i class="bi bi-card-text me-1"></i>No. KTP</div>
                        <div class="value" id="d-ktp">-</div>
                    </div>
                    <div class="detail-item">
                        <div class="label"><i class="bi bi-telephone me-1"></i>Telepon</div>
                        <div class="value" id="d-telp">-</div>
                    </div>
                    <div class="detail-item">
                        <div class="label"><i class="bi bi-geo-alt me-1"></i>Tempat Lahir</div>
                        <div class="value" id="d-tmplahir">-</div>
                    </div>
                    <div class="detail-item">
                        <div class="label"><i class="bi bi-calendar me-1"></i>Tanggal Lahir</div>
                        <div class="value" id="d-tgllahir">-</div>
                    </div>
                    <div class="detail-item">
                        <div class="label"><i class="bi bi-building me-1"></i>Unit</div>
                        <div class="value" id="d-unit">-</div>
                    </div>
                    <div class="detail-item">
                        <div class="label"><i class="bi bi-briefcase me-1"></i>Jabatan</div>
                        <div class="value" id="d-jabatan">-</div>
                    </div>
                    <div class="detail-item">
                        <div class="label"><i class="bi bi-diagram-3 me-1"></i>Bidang</div>
                        <div class="value" id="d-bidang">-</div>
                    </div>
                    <div class="detail-item">
                        <div class="label"><i class="bi bi-layers me-1"></i>Departemen</div>
                        <div class="value" id="d-dept">-</div>
                    </div>
                    <div class="detail-item">
                        <div class="label"><i class="bi bi-shield-check me-1"></i>Status Kerja</div>
                        <div class="value" id="d-statuskerja">-</div>
                    </div>
                    <div class="detail-item">
                        <div class="label"><i class="bi bi-currency-dollar me-1"></i>Gaji Pokok</div>
                        <div class="value" id="d-gaji">-</div>
                    </div>
                    <div class="detail-item">
                        <div class="label"><i class="bi bi-calendar-event me-1"></i>TMT</div>
                        <div class="value" id="d-tmt">-</div>
                    </div>
                    <div class="detail-item full-width">
                        <div class="label"><i class="bi bi-map me-1"></i>Alamat</div>
                        <div class="value" id="d-alamat">-</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <a href="#" class="btn-primary-modern" id="detailEditBtn"><i class="bi bi-pencil"></i> Edit Pegawai</a>
                <button class="btn-outline-modern" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // ── LOOKUP MAPS (dari PHP → JS) ──
    const unitMap        = @json($unitMap ?? []);
    const jabatanMap     = @json($jabatanMap ?? []);
    const bidangMap      = @json($bidangMap ?? []);
    const departemanMap  = @json($departemanMap ?? []);
    const statusKerjaMap = @json($statusKerjaMap ?? []);

    // Helper lookup yang konsisten antara int & string key
    function lookupNama(map, id) {
        if (id === null || id === undefined || id === '') return null;
        // Coba string key dulu, lalu int key
        const key = String(id);
        if (map[key] !== undefined) return map[key];
        if (map[Number(id)] !== undefined) return map[Number(id)];
        return null;
    }

    function lookupNamaOrId(map, id) {
        const nama = lookupNama(map, id);
        if (nama) return nama;
        if (id) return '#' + id;
        return '-';
    }

    // ── FILTER & SEARCH ──
    function getFilters() {
        return {
            search:      document.getElementById('searchInput').value.toLowerCase().trim(),
            status:      document.getElementById('filterStatus').value,
            unit:        document.getElementById('filterUnit').value,
            jabatan:     document.getElementById('filterJabatan').value,
            bidang:      document.getElementById('filterBidang').value,
            departemen:  document.getElementById('filterDepartemen').value,
            statusKerja: document.getElementById('filterStatusKerja').value,
        };
    }

    function filterTable() {
        const f = getFilters();
        const rows = document.querySelectorAll('#tableBody tr[data-search]');
        let visible = 0;

        rows.forEach(row => {
            const matchSearch  = !f.search    || row.dataset.search.includes(f.search);
            const matchStatus  = !f.status    || row.dataset.status === f.status;
            const matchUnit    = !f.unit      || row.dataset.unit === f.unit;
            const matchJabatan = !f.jabatan   || row.dataset.jabatan === f.jabatan;
            const matchBidang  = !f.bidang    || row.dataset.bidang === f.bidang;
            const matchDept    = !f.departemen|| row.dataset.departemen === f.departemen;
            const matchStKerja = !f.statusKerja|| row.dataset.statusKerja === f.statusKerja;

            const show = matchSearch && matchStatus && matchUnit && matchJabatan
                       && matchBidang && matchDept && matchStKerja;
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        document.getElementById('visibleCount').textContent = visible;
        document.getElementById('pageTotal').textContent = visible;
        document.getElementById('pageFrom').textContent = visible > 0 ? 1 : 0;
        document.getElementById('pageTo').textContent = visible;

        const totalRows = rows.length;
        document.getElementById('noResultRow').style.display =
            (visible === 0 && totalRows > 0) ? '' : 'none';

        renderActiveChips(f);
    }

    function renderActiveChips(f) {
        const container = document.getElementById('activeFilters');
        const chips = [];

        if (f.search)      chips.push(buildChip('Cari: "' + f.search + '"', 'searchInput'));
        if (f.status)      chips.push(buildChip('Status: ' + (f.status === '1' ? 'Aktif' : 'Nonaktif'), 'filterStatus'));
        if (f.unit)        chips.push(buildChip('Unit: ' + lookupNamaOrId(unitMap, f.unit), 'filterUnit'));
        if (f.jabatan)     chips.push(buildChip('Jabatan: ' + lookupNamaOrId(jabatanMap, f.jabatan), 'filterJabatan'));
        if (f.bidang)      chips.push(buildChip('Bidang: ' + lookupNamaOrId(bidangMap, f.bidang), 'filterBidang'));
        if (f.departemen)  chips.push(buildChip('Departemen: ' + lookupNamaOrId(departemanMap, f.departemen), 'filterDepartemen'));
        if (f.statusKerja) chips.push(buildChip('St. Kerja: ' + lookupNamaOrId(statusKerjaMap, f.statusKerja), 'filterStatusKerja'));

        container.innerHTML = chips.join('');
    }

    function buildChip(text, inputId) {
        return '<span class="filter-chip">' +
                   text +
                   '<span class="x" onclick="clearFilter(\'' + inputId + '\')">&times;</span>' +
               '</span>';
    }

    function clearFilter(inputId) {
        const el = document.getElementById(inputId);
        if (el) el.value = '';
        filterTable();
    }

    function resetFilter() {
        document.getElementById('searchInput').value = '';
        document.getElementById('filterStatus').value = '';
        document.getElementById('filterUnit').value = '';
        document.getElementById('filterJabatan').value = '';
        document.getElementById('filterBidang').value = '';
        document.getElementById('filterDepartemen').value = '';
        document.getElementById('filterStatusKerja').value = '';
        filterTable();
    }

    // ── DETAIL MODAL ──
    const avatarColors = ['#2563eb','#7c3aed','#0891b2','#059669','#d97706','#dc2626','#db2777'];
    function getColor(name) {
        let hash = 0;
        for (let i = 0; i < name.length; i++) hash = name.charCodeAt(i) + ((hash << 5) - hash);
        return avatarColors[Math.abs(hash) % avatarColors.length];
    }
    function fmt(val) { return val || '-'; }
    function fmtDate(val) {
        if (!val) return '-';
        try { return new Date(val).toLocaleDateString('id-ID', { day:'numeric', month:'long', year:'numeric' }); }
        catch(e) { return val; }
    }
    function fmtCurrency(val) {
        if (!val) return '-';
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(val);
    }

    function showDetail(p) {
        const name = p.nama_pegawai || '-';
        const color = getColor(name);
        const initial = name.charAt(0).toUpperCase();

        document.getElementById('detailAvatar').textContent = initial;
        document.getElementById('detailAvatar').style.background = color;
        document.getElementById('detailName').textContent = name;
        document.getElementById('detailNik').textContent = 'NIK: ' + fmt(p.nik) + '  ·  ID: ' + fmt(p.id_pegawai);

        const jkBadge = p.jk == 1
            ? '<span class="badge-jk badge-laki"><i class="bi bi-gender-male"></i> Laki-laki</span>'
            : '<span class="badge-jk badge-perempuan"><i class="bi bi-gender-female"></i> Perempuan</span>';
        const statusBadge = (p.status == 1)
            ? '<span class="badge-status badge-active"><i class="bi bi-circle-fill" style="font-size:7px"></i> Aktif</span>'
            : '<span class="badge-status badge-inactive"><i class="bi bi-circle-fill" style="font-size:7px"></i> Nonaktif</span>';
        document.getElementById('detailMeta').innerHTML = jkBadge + statusBadge;

        document.getElementById('d-ktp').textContent = fmt(p.no_ktp);
        document.getElementById('d-telp').textContent = fmt(p.telpon);
        document.getElementById('d-tmplahir').textContent = fmt(p.tmp_lahir);
        document.getElementById('d-tgllahir').textContent = fmtDate(p.tgl_lahir);
        document.getElementById('d-unit').textContent = lookupNamaOrId(unitMap, p.id_unit);
        document.getElementById('d-jabatan').textContent = lookupNamaOrId(jabatanMap, p.id_jabatan);
        document.getElementById('d-bidang').textContent = lookupNamaOrId(bidangMap, p.id_bidang);
        document.getElementById('d-dept').textContent = lookupNamaOrId(departemanMap, p.id_departemen);
        document.getElementById('d-statuskerja').textContent = lookupNamaOrId(statusKerjaMap, p.id_status_kerja);
        document.getElementById('d-gaji').textContent = fmtCurrency(p.gajih_pokok);
        document.getElementById('d-tmt').textContent = fmtDate(p.tmt);
        document.getElementById('d-alamat').textContent = fmt(p.alamat);

        document.getElementById('detailEditBtn').href = `/pegawai/${p.id_pegawai}/edit`;

        new bootstrap.Modal(document.getElementById('detailModal')).show();
    }

    // ── DELETE CONFIRM ──
    function confirmDelete(e, form) {
        e.preventDefault();
        if (confirm('Yakin ingin menghapus pegawai ini? Tindakan tidak dapat dibatalkan.')) {
            form.submit();
        }
        return false;
    }
</script>
@endpush
