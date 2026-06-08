@extends('layouts.admin')

@section('title', 'Pengajuan Cuti')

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
        display: flex;
        align-items: center;
        gap: 10px;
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

    /* ── FILTER ── */
    .filter-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px 18px;
        margin-bottom: 18px;
    }
    .filter-row {
        display: grid;
        grid-template-columns: 1fr 140px 140px auto auto;
        gap: 10px;
        align-items: end;
    }
    .filter-field label {
        display: block;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        margin-bottom: 5px;
    }
    .filter-field .form-control,
    .filter-field .form-select {
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 8px 12px;
        font-size: 13.5px;
        height: 38px;
        width: 100%;
    }
    .filter-field .form-control:focus,
    .filter-field .form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.15);
        outline: none;
    }
    .btn-filter {
        height: 38px;
        padding: 0 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
    }
    .btn-filter.primary { background: #2563eb; color: #fff; }
    .btn-filter.primary:hover { background: #1d4ed8; }
    .btn-filter.ghost { background: #f1f5f9; color: #475569; }
    .btn-filter.ghost:hover { background: #e2e8f0; }

    /* ── DATA TABLE ── */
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
        display: flex;
        align-items: center;
        gap: 8px;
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
    .table-wrap tbody td {
        padding: 14px 16px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .table-wrap tbody tr:hover { background: #f8fafc; }
    .table-wrap tbody tr:last-child td { border-bottom: none; }

    .pegawai-cell {
        display: flex; align-items: center; gap: 10px;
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
    .pegawai-info .nik {
        font-size: 11.5px;
        color: #94a3b8;
        margin-top: 1px;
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
    .pill.info    { background: #dbeafe; color: #1e40af; }
    .pill.muted   { background: #f1f5f9; color: #475569; }

    /* ── ACTION BUTTONS ── */
    .action-group {
        display: flex;
        gap: 6px;
        justify-content: flex-end;
        flex-wrap: nowrap;
    }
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

    /* ────────── MODAL UMUM ────────── */
    .modal-overlay {
        position: fixed; inset: 0;
        background: rgba(15,23,42,0.55);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 1050;
        padding: 16px;
        overflow-y: auto;
    }
    .modal-overlay.show { display: flex; }

    /* ── Confirm modal ── */
    .confirm-box {
        background: #fff;
        border-radius: 14px;
        max-width: 420px;
        width: 100%;
        padding: 24px;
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
    .confirm-box h4 {
        text-align: center;
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 6px;
    }
    .confirm-box p {
        text-align: center;
        font-size: 13.5px;
        color: #64748b;
        margin-bottom: 18px;
    }
    .confirm-box .actions {
        display: flex; gap: 10px;
    }
    .confirm-box .actions button {
        flex: 1;
        padding: 10px;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 600;
        border: none;
        cursor: pointer;
    }
    .confirm-box .actions .cancel { background: #f1f5f9; color: #475569; }
    .confirm-box .actions .ok-approve { background: #16a34a; color: #fff; }
    .confirm-box .actions .ok-reject  { background: #dc2626; color: #fff; }

    /* ── Detail modal ── */
    .detail-box {
        background: #fff;
        border-radius: 14px;
        max-width: 560px;
        width: 100%;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        overflow: hidden;
        margin: auto;
    }
    .detail-head {
        padding: 18px 22px;
        background: linear-gradient(135deg, #1e40af, #2563eb);
        color: #fff;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .detail-head h4 {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        display: flex; align-items: center; gap: 8px;
    }
    .detail-head .close-btn {
        background: rgba(255,255,255,0.2);
        color: #fff;
        border: none;
        width: 30px; height: 30px;
        border-radius: 50%;
        cursor: pointer;
        font-size: 14px;
        display: flex; align-items: center; justify-content: center;
        transition: background 0.15s;
    }
    .detail-head .close-btn:hover { background: rgba(255,255,255,0.35); }

    .detail-body { padding: 22px; }

    .detail-pegawai {
        display: flex;
        align-items: center;
        gap: 14px;
        padding-bottom: 18px;
        margin-bottom: 18px;
        border-bottom: 1px solid #e2e8f0;
    }
    .detail-pegawai .av {
        width: 52px; height: 52px;
        border-radius: 50%;
        background: linear-gradient(135deg, #3b82f6, #1e40af);
        color: #fff;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700;
        font-size: 18px;
        flex-shrink: 0;
    }
    .detail-pegawai .nm { font-size: 16px; font-weight: 700; color: #0f172a; }
    .detail-pegawai .meta {
        font-size: 12.5px;
        color: #64748b;
        margin-top: 3px;
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }
    .detail-pegawai .meta span {
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px 18px;
    }
    .detail-item .lbl {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        margin-bottom: 4px;
    }
    .detail-item .val {
        font-size: 13.5px;
        font-weight: 600;
        color: #0f172a;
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
        display: flex;
        gap: 8px;
        justify-content: flex-end;
    }
    .detail-actions button,
    .detail-actions .btn-link {
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        text-decoration: none;
    }
    .detail-actions .btn-close { background: #f1f5f9; color: #475569; padding: 12px 60px; }
    .detail-actions .btn-close:hover { background: #e2e8f0; }
    .detail-actions .btn-approve { background: #16a34a; color: #fff; }
    .detail-actions .btn-approve:hover { background: #15803d; }
    .detail-actions .btn-reject { background: #dc2626; color: #fff; }
    .detail-actions .btn-reject:hover { background: #b91c1c; }

    /* ── RESPONSIVE ── */
    @media (max-width: 991.98px) {
        .summary-grid { grid-template-columns: repeat(2, 1fr); }
        .filter-row { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 575.98px) {
        .summary-grid { grid-template-columns: 1fr 1fr; }
        .filter-row { grid-template-columns: 1fr; }
        .detail-grid { grid-template-columns: 1fr; }
        .action-group { flex-wrap: wrap; }
    }
</style>
@endpush

@section('content')

@php
    $stats = ['total' => 0, 'proses' => 0, 'selesai' => 0, 'batal' => 0];
    foreach (($pengajuan ?? []) as $p) {
        $stats['total']++;
        $st = (int) ($p['status'] ?? 0);
        if ($st === 1) $stats['proses']++;
        elseif ($st === 2) $stats['selesai']++;
        else $stats['batal']++;
    }
@endphp

<div class="page-head">
    <div>
        <h1><i class="bi bi-envelope-paper-fill"></i> Pengajuan Cuti</h1>
        <div class="sub">Kelola permintaan cuti, izin, dan sakit dari karyawan</div>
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
            <div class="label">Total</div>
            <div class="value">{{ $stats['total'] }}</div>
        </div>
    </div>
    <div class="summary-card">
        <div class="summary-icon" style="background:#fef3c7; color:#b45309"><i class="bi bi-hourglass-split"></i></div>
        <div class="summary-info">
            <div class="label">Diproses</div>
            <div class="value" style="color:#b45309">{{ $stats['proses'] }}</div>
        </div>
    </div>
    <div class="summary-card">
        <div class="summary-icon" style="background:#dcfce7; color:#16a34a"><i class="bi bi-check2-circle"></i></div>
        <div class="summary-info">
            <div class="label">Selesai</div>
            <div class="value" style="color:#16a34a">{{ $stats['selesai'] }}</div>
        </div>
    </div>
    <div class="summary-card">
        <div class="summary-icon" style="background:#fee2e2; color:#dc2626"><i class="bi bi-x-circle"></i></div>
        <div class="summary-info">
            <div class="label">Batal</div>
            <div class="value" style="color:#dc2626">{{ $stats['batal'] }}</div>
        </div>
    </div>
</div>

{{-- ── FILTER ── --}}
<div class="filter-card">
    <form method="GET" id="filterForm">
        <div class="filter-row">
            <div class="filter-field">
                <label>Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="proses"  {{ request('status') == 'proses'  ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="batal"   {{ request('status') == 'batal'   ? 'selected' : '' }}>Batal</option>
                </select>
            </div>
            <div class="filter-field">
                <label>Bulan</label>
                <select name="bulan" class="form-select">
                    <option value="">Semua</option>
                    @php $bulanList = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember']; @endphp
                    @foreach($bulanList as $i => $nm)
                        <option value="{{ $i+1 }}" {{ (int)request('bulan') === $i+1 ? 'selected' : '' }}>{{ $nm }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-field">
                <label>Tahun</label>
                <input type="number" name="tahun" class="form-control"
                       placeholder="{{ date('Y') }}"
                       min="2020" max="{{ date('Y')+1 }}"
                       value="{{ request('tahun') }}">
            </div>
            <button type="submit" class="btn-filter primary">
                <i class="bi bi-funnel-fill"></i> Filter
            </button>
            @if(request()->hasAny(['status','bulan','tahun']))
                <a href="{{ url()->current() }}" class="btn-filter ghost">
                    <i class="bi bi-x-circle"></i> Reset
                </a>
            @endif
        </div>
    </form>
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
        <table>
            <thead>
                <tr>
                    <th style="width:60px">ID</th>
                    <th>Pegawai</th>
                    <th>Tanggal Cuti</th>
                    <th>Jenis</th>
                    <th>Status</th>
                    <th style="text-align:right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengajuan as $p)
                @php
                    $nama     = $p['pegawai']['nama_pegawai'] ?? null;
                    $namaDisp = $nama ?: 'Pegawai #'.$p['id_pegawai'];
                    $initial  = $nama ? strtoupper(mb_substr(trim($nama), 0, 1)) : '?';
                    $st       = (int) ($p['status'] ?? 0);
                    $jenis    = $p['kategori']['nama'] ?? ($p['kategori']['nama_kategori'] ?? '-');

                    // Data lengkap untuk modal detail (dikemas sebagai JSON)
                    $detailData = [
                        'id'         => $p['id_pengajuan']            ?? '-',
                        'nama'       => $namaDisp,
                        'initial'    => $initial,
                        'id_pegawai' => $p['id_pegawai']               ?? '-',
                        'nik'        => $p['pegawai']['nik']           ?? '-',
                        'unit'       => $p['pegawai']['unit']          ?? '-',
                        'jabatan'    => $p['pegawai']['jabatan']       ?? '-',
                        'tanggal'    => isset($p['tanggal'])
                            ? \Carbon\Carbon::parse($p['tanggal'])->locale('id')->isoFormat('dddd, DD MMMM YYYY')
                            : '-',
                        'kategori'   => $jenis,
                        'keterangan' => $p['keterangan'] ?? '-',
                        'tgl_dibuat' => isset($p['dibuat'])
                            ? \Carbon\Carbon::parse($p['dibuat'])->locale('id')->isoFormat('DD MMM YYYY HH:mm')
                            : '-',
                        'status'     => $st,
                    ];
                @endphp
                <tr>
                    <td><span style="font-weight:700; color:#64748b">#{{ $p['id_pengajuan'] }}</span></td>
                    <td>
                        <div class="pegawai-cell">
                            <div class="pegawai-avatar">{{ $initial }}</div>
                            <div class="pegawai-info">
                                <div class="nama">{{ $namaDisp }}</div>
                                @if(!empty($p['pegawai']['nik']))
                                    <div class="nik">NIK: {{ $p['pegawai']['nik'] }}</div>
                                @else
                                    <div class="nik">ID: {{ $p['id_pegawai'] ?? '-' }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td style="white-space:nowrap; font-weight:600">
                        <i class="bi bi-calendar3" style="color:#94a3b8"></i>
                        {{ \Carbon\Carbon::parse($p['tanggal'])->locale('id')->isoFormat('DD MMM YYYY') }}
                    </td>
                    <td><span class="pill muted">{{ $jenis }}</span></td>
                    <td>
                        @if($st === 1)
                            <span class="pill warning"><i class="bi bi-hourglass-split"></i> Diproses</span>
                        @elseif($st === 2)
                            <span class="pill success"><i class="bi bi-check-circle-fill"></i> Selesai</span>
                        @else
                            <span class="pill danger"><i class="bi bi-x-circle-fill"></i> Batal</span>
                        @endif
                    </td>
                    <td style="text-align:right">
                        <div class="action-group">
                            <button type="button" class="btn-act detail"
                                    data-detail='@json($detailData)'
                                    @if($st === 1)
                                        data-approve-url="{{ route('admin.cuti.setujui', $p['id_pengajuan']) }}"
                                        data-reject-url="{{ route('admin.cuti.tolak', $p['id_pengajuan']) }}"
                                    @endif>
                                <i class="bi bi-eye-fill"></i> Detail
                            </button>
                            @if($st === 1)
                                <button type="button" class="btn-act approve"
                                        data-confirm="approve"
                                        data-action="{{ route('admin.cuti.setujui', $p['id_pengajuan']) }}"
                                        data-nama="{{ $namaDisp }}">
                                    <i class="bi bi-check-lg"></i> Setujui
                                </button>
                                <button type="button" class="btn-act reject"
                                        data-confirm="reject"
                                        data-action="{{ route('admin.cuti.tolak', $p['id_pengajuan']) }}"
                                        data-nama="{{ $namaDisp }}">
                                    <i class="bi bi-x-lg"></i> Tolak
                                </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <i class="bi bi-inbox"></i>
                            <h5>Tidak ada pengajuan</h5>
                            <p>Belum ada pengajuan cuti yang sesuai dengan filter Anda</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Hidden form untuk approve/reject (CSRF safe) --}}
<form id="actionForm" method="POST" style="display:none">
    @csrf
    @method('PUT')
</form>

{{-- ── MODAL DETAIL ── --}}
<div class="modal-overlay" id="detailModal">
    <div class="detail-box">
        <div class="detail-head">
            <h4><i class="bi bi-file-earmark-text-fill"></i> Detail Pengajuan <span id="dtId"></span></h4>
            <button type="button" class="close-btn" data-close-modal><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="detail-body">
            <div class="detail-pegawai">
                <div class="av" id="dtAv"></div>
                <div style="flex:1; min-width:0">
                    <div class="nm" id="dtNama"></div>
                    <div class="meta">
                        <span><i class="bi bi-credit-card-2-front"></i> NIK: <strong id="dtNik"></strong></span>
                        <span><i class="bi bi-building"></i> <strong id="dtUnit"></strong></span>
                    </div>
                </div>
            </div>

            <div class="detail-grid">
                <div class="detail-item">
                    <div class="lbl"><i class="bi bi-calendar3"></i> Tanggal Cuti</div>
                    <div class="val" id="dtTanggal"></div>
                </div>
                <div class="detail-item">
                    <div class="lbl"><i class="bi bi-bookmark"></i> Jenis</div>
                    <div class="val" id="dtKategori"></div>
                </div>
                <div class="detail-item">
                    <div class="lbl"><i class="bi bi-person-badge"></i> Jabatan</div>
                    <div class="val" id="dtJabatan"></div>
                </div>
                <div class="detail-item">
                    <div class="lbl"><i class="bi bi-flag"></i> Status</div>
                    <div class="val" id="dtStatus"></div>
                </div>
                <div class="detail-item full">
                    <div class="lbl"><i class="bi bi-chat-left-text"></i> Keterangan</div>
                    <div class="val note" id="dtKeterangan"></div>
                </div>
                <div class="detail-item full">
                    <div class="lbl"><i class="bi bi-clock-history"></i> Diajukan Pada</div>
                    <div class="val" id="dtDibuat"></div>
                </div>
            </div>
        </div>
        <div class="detail-actions">
            <button type="button" class="btn-close" data-close-modal>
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

    /* ── Confirm modal ── */
    const confirmModal = document.getElementById('confirmModal');
    const confirmIcon  = document.getElementById('confirmIcon');
    const confirmTitle = document.getElementById('confirmTitle');
    const confirmMsg   = document.getElementById('confirmMsg');
    const confirmOk    = document.getElementById('confirmOk');
    const confirmCancel= document.getElementById('confirmCancel');
    const actionForm   = document.getElementById('actionForm');
    let pendingAction  = null;

    function openConfirm(type, url, nama) {
        pendingAction = url;
        if (type === 'approve') {
            confirmIcon.className = 'ico approve';
            confirmIcon.innerHTML = '<i class="bi bi-check-lg"></i>';
            confirmTitle.textContent = 'Setujui Pengajuan?';
            confirmMsg.innerHTML = 'Anda akan menyetujui pengajuan cuti dari <strong>' + nama + '</strong>. Tindakan ini tidak dapat dibatalkan.';
            confirmOk.className = 'ok-approve';
            confirmOk.innerHTML = '<i class="bi bi-check-lg"></i> Ya, Setujui';
        } else {
            confirmIcon.className = 'ico reject';
            confirmIcon.innerHTML = '<i class="bi bi-x-lg"></i>';
            confirmTitle.textContent = 'Tolak Pengajuan?';
            confirmMsg.innerHTML = 'Anda akan menolak pengajuan cuti dari <strong>' + nama + '</strong>. Tindakan ini tidak dapat dibatalkan.';
            confirmOk.className = 'ok-reject';
            confirmOk.innerHTML = '<i class="bi bi-x-lg"></i> Ya, Tolak';
        }
        confirmModal.classList.add('show');
    }

    document.querySelectorAll('[data-confirm]').forEach(btn => {
        btn.addEventListener('click', () => {
            openConfirm(btn.dataset.confirm, btn.dataset.action, btn.dataset.nama || 'pengajuan ini');
        });
    });

    confirmCancel.addEventListener('click', () => confirmModal.classList.remove('show'));
    confirmModal.addEventListener('click', (e) => {
        if (e.target === confirmModal) confirmModal.classList.remove('show');
    });
    confirmOk.addEventListener('click', () => {
        if (!pendingAction) return;
        actionForm.action = pendingAction;
        actionForm.submit();
    });

    /* ── Detail modal ── */
    const detailModal = document.getElementById('detailModal');
    const dtId        = document.getElementById('dtId');
    const dtAv        = document.getElementById('dtAv');
    const dtNama      = document.getElementById('dtNama');
    const dtNik       = document.getElementById('dtNik');
    const dtUnit      = document.getElementById('dtUnit');
    const dtTanggal   = document.getElementById('dtTanggal');
    const dtKategori  = document.getElementById('dtKategori');
    const dtJabatan   = document.getElementById('dtJabatan');
    const dtStatus    = document.getElementById('dtStatus');
    const dtKet       = document.getElementById('dtKeterangan');
    const dtDibuat    = document.getElementById('dtDibuat');
    const dtApproveBtn= document.getElementById('dtApproveBtn');
    const dtRejectBtn = document.getElementById('dtRejectBtn');

    function statusBadge(st) {
        if (st === 1) return '<span class="pill warning"><i class="bi bi-hourglass-split"></i> Diproses</span>';
        if (st === 2) return '<span class="pill success"><i class="bi bi-check-circle-fill"></i> Selesai</span>';
        return '<span class="pill danger"><i class="bi bi-x-circle-fill"></i> Batal</span>';
    }

    document.querySelectorAll('[data-detail]').forEach(btn => {
        btn.addEventListener('click', () => {
            let d;
            try { d = JSON.parse(btn.dataset.detail); } catch (e) { return; }

            dtId.textContent       = '#' + d.id;
            dtAv.textContent       = d.initial;
            dtNama.textContent     = d.nama;
            dtNik.textContent      = d.nik && d.nik !== '-' ? d.nik : '—';
            dtUnit.textContent     = d.unit && d.unit !== '-' ? d.unit : '—';
            dtTanggal.textContent  = d.tanggal;
            dtKategori.textContent = d.kategori;
            dtJabatan.textContent  = d.jabatan && d.jabatan !== '-' ? d.jabatan : '—';
            dtStatus.innerHTML     = statusBadge(d.status);
            dtKet.textContent      = d.keterangan && d.keterangan !== '-' ? d.keterangan : 'Tidak ada keterangan.';
            dtDibuat.textContent   = d.tgl_dibuat;

            // Tombol approve/reject hanya muncul jika status = 1 (Diproses)
            const approveUrl = btn.dataset.approveUrl;
            const rejectUrl  = btn.dataset.rejectUrl;
            if (d.status === 1 && approveUrl && rejectUrl) {
                dtApproveBtn.style.display = '';
                dtRejectBtn.style.display  = '';
                dtApproveBtn.onclick = () => {
                    detailModal.classList.remove('show');
                    openConfirm('approve', approveUrl, d.nama);
                };
                dtRejectBtn.onclick = () => {
                    detailModal.classList.remove('show');
                    openConfirm('reject', rejectUrl, d.nama);
                };
            } else {
                dtApproveBtn.style.display = 'none';
                dtRejectBtn.style.display  = 'none';
            }

            detailModal.classList.add('show');
        });
    });

    /* ── Universal close handlers ── */
    document.querySelectorAll('[data-close-modal]').forEach(btn => {
        btn.addEventListener('click', () => detailModal.classList.remove('show'));
    });
    detailModal.addEventListener('click', (e) => {
        if (e.target === detailModal) detailModal.classList.remove('show');
    });

    // ESC key untuk tutup semua modal
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            detailModal.classList.remove('show');
            confirmModal.classList.remove('show');
        }
    });
})();
</script>
@endpush
