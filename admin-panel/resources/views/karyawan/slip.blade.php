@extends('karyawan.layout')

@section('title', 'Slip Gaji')

@push('styles')
<style>
    /* ── SUMMARY STATS ── */
    .summary-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 22px;
    }
    .summary-card {
        background: var(--card-bg);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        padding: 18px 20px;
        box-shadow: var(--shadow-sm);
    }
    .summary-card .label {
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-secondary);
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .summary-card .amount {
        font-size: 22px;
        font-weight: 800;
        color: var(--text-primary);
        font-variant-numeric: tabular-nums;
    }
    .summary-card.income .amount { color: #15803d; }
    .summary-card.deduction .amount { color: #dc2626; }
    .summary-card.net .amount { color: #1d4ed8; }

    /* ── FILTER ── */
    .filter-bar {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 14px 18px;
        margin-bottom: 20px;
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: flex-end;
    }
    .filter-bar .filter-group { flex: 0 0 auto; min-width: 140px; }
    .filter-bar label {
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-secondary);
        margin-bottom: 5px;
        display: block;
    }
    .filter-bar input {
        height: 38px;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 0 12px;
        font-size: 14px;
        width: 100%;
        outline: none;
    }
    .filter-bar input:focus { border-color: var(--accent); }

    /* ── DETAIL TABLE (in modal) ── */
    .detail-section {
        background: #f8fafc;
        border-radius: 10px;
        padding: 14px 16px;
        margin-bottom: 14px;
    }
    .detail-section.income { background: #f0fdf4; }
    .detail-section.deduction { background: #fef2f2; }
    .detail-section .section-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 10px;
        padding-bottom: 8px;
        border-bottom: 1px dashed var(--border);
    }
    .detail-section .section-title strong {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .detail-section.income .section-title strong { color: #15803d; }
    .detail-section.deduction .section-title strong { color: #dc2626; }
    .detail-section .section-total {
        font-size: 14px;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
    }
    .detail-section.income .section-total { color: #15803d; }
    .detail-section.deduction .section-total { color: #dc2626; }

    .detail-row {
        display: flex;
        justify-content: space-between;
        padding: 6px 0;
        font-size: 13px;
    }
    .detail-row .item { color: var(--text-secondary); }
    .detail-row .value { font-weight: 600; font-variant-numeric: tabular-nums; }
    .detail-row.muted .value { color: #cbd5e1; }

    .net-section {
        background: linear-gradient(135deg, #1e40af 0%, #2563eb 100%);
        color: #fff;
        border-radius: 10px;
        padding: 16px 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .net-section .label {
        font-size: 12px; font-weight: 700;
        text-transform: uppercase; letter-spacing: 0.5px;
        opacity: 0.9;
    }
    .net-section .amount {
        font-size: 22px; font-weight: 800;
        font-variant-numeric: tabular-nums;
    }

    /* ── BUTTON DETAIL ── */
    .btn-detail {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 12px;
        background: var(--accent-light);
        color: var(--accent-dark);
        border: none;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: all var(--transition);
    }
    .btn-detail:hover { background: var(--accent); color: #fff; }

    .modal-modern .modal-dialog { max-width: 680px; }

    @media (max-width: 767.98px) {
        .summary-grid { grid-template-columns: 1fr; gap: 12px; }
        .summary-card .amount { font-size: 19px; }
    }
</style>
@endpush

@section('content')
@php
    // Hitung total tahun untuk summary
    $totalPendapatan = 0;
    $totalPotongan = 0;
    foreach (($slip ?? []) as $s) {
        $totalPendapatan += ($s['gaji_pokok'] ?? 0) + ($s['tj_jabatan'] ?? 0) + ($s['tj_istri_suami'] ?? 0)
                          + ($s['tj_anak'] ?? 0) + ($s['tkpp'] ?? 0) + ($s['tj_fungsional'] ?? 0)
                          + ($s['tj_beras'] ?? 0);
        $totalPotongan  += ($s['kop_simp_wajib'] ?? 0) + ($s['bank'] ?? 0) + ($s['piutang_umum'] ?? 0)
                          + ($s['baju_kain'] ?? 0) + ($s['obat'] ?? 0) + ($s['lab'] ?? 0)
                          + ($s['zakat'] ?? 0) + ($s['absen'] ?? 0) + ($s['angsuran_pinjaman_kop'] ?? 0)
                          + ($s['sumbangan'] ?? 0) + ($s['lainnya'] ?? 0) + ($s['radiologi'] ?? 0)
                          + ($s['jht_jp_bpjs'] ?? 0) + ($s['lain_lain'] ?? 0);
    }
    $totalBersih = $totalPendapatan - $totalPotongan;
    $namaBulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
@endphp

<div class="page-header">
    <div>
        <h1 class="page-title">Slip Gaji</h1>
        <p class="page-subtitle">Riwayat slip gaji bulanan untuk tahun {{ $tahun }}</p>
    </div>
</div>

{{-- ── FILTER ── --}}
<form method="GET" class="filter-bar">
    <div class="filter-group">
        <label>Tahun</label>
        <input type="number" name="tahun" value="{{ $tahun }}" min="2020" max="{{ date('Y') + 1 }}">
    </div>
    <button type="submit" class="btn-primary-modern" style="height:38px">
        <i class="bi bi-funnel"></i> Filter
    </button>
</form>

@if(empty($slip))
    <div class="card-modern">
        <div class="empty-state">
            <i class="bi bi-receipt"></i>
            <h5>Belum ada slip gaji untuk tahun {{ $tahun }}</h5>
            <p>Coba pilih tahun yang berbeda atau hubungi bagian keuangan</p>
        </div>
    </div>
@else
    {{-- ── SUMMARY TAHUNAN ── --}}
    <div class="summary-grid">
        <div class="summary-card income">
            <div class="label"><i class="bi bi-arrow-down-circle"></i> Total Pendapatan {{ $tahun }}</div>
            <div class="amount">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
        </div>
        <div class="summary-card deduction">
            <div class="label"><i class="bi bi-arrow-up-circle"></i> Total Potongan {{ $tahun }}</div>
            <div class="amount">Rp {{ number_format($totalPotongan, 0, ',', '.') }}</div>
        </div>
        <div class="summary-card net">
            <div class="label"><i class="bi bi-wallet2"></i> Total Bersih Diterima</div>
            <div class="amount">Rp {{ number_format($totalBersih, 0, ',', '.') }}</div>
        </div>
    </div>

    {{-- ── TABLE SLIP PER BULAN ── --}}
    <div class="card-modern">
        <div class="card-modern-header">
            <h5><i class="bi bi-receipt"></i> Slip Gaji Bulanan</h5>
            <span style="font-size:12px; color:var(--text-secondary)">
                <strong>{{ count($slip) }}</strong> slip
            </span>
        </div>
        <div class="table-responsive-modern">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Bulan</th>
                        <th style="text-align:right">Pendapatan</th>
                        <th style="text-align:right">Potongan</th>
                        <th style="text-align:right">Gaji Bersih</th>
                        <th style="text-align:center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($slip as $s)
                    @php
                        $pendapatan = ($s['gaji_pokok'] ?? 0) + ($s['tj_jabatan'] ?? 0) + ($s['tj_istri_suami'] ?? 0)
                                    + ($s['tj_anak'] ?? 0) + ($s['tkpp'] ?? 0) + ($s['tj_fungsional'] ?? 0)
                                    + ($s['tj_beras'] ?? 0);
                        $potongan = ($s['kop_simp_wajib'] ?? 0) + ($s['bank'] ?? 0) + ($s['piutang_umum'] ?? 0)
                                  + ($s['baju_kain'] ?? 0) + ($s['obat'] ?? 0) + ($s['lab'] ?? 0)
                                  + ($s['zakat'] ?? 0) + ($s['absen'] ?? 0) + ($s['angsuran_pinjaman_kop'] ?? 0)
                                  + ($s['sumbangan'] ?? 0) + ($s['lainnya'] ?? 0) + ($s['radiologi'] ?? 0)
                                  + ($s['jht_jp_bpjs'] ?? 0) + ($s['lain_lain'] ?? 0);
                        $bersih = $pendapatan - $potongan;
                        $bulanInt = (int)($s['bulan'] ?? 1);
                        $tahunInt = $s['tahun'] ?? date('Y');
                    @endphp
                    <tr>
                        <td>
                            <div style="font-weight:700">{{ $namaBulan[$bulanInt] ?? '-' }}</div>
                            <div style="font-size:11.5px; color:var(--text-secondary)">{{ $tahunInt }}</div>
                        </td>
                        <td style="text-align:right; color:#15803d; font-weight:600; font-variant-numeric:tabular-nums">
                            Rp {{ number_format($pendapatan, 0, ',', '.') }}
                        </td>
                        <td style="text-align:right; color:#dc2626; font-weight:600; font-variant-numeric:tabular-nums">
                            Rp {{ number_format($potongan, 0, ',', '.') }}
                        </td>
                        <td style="text-align:right; font-weight:800; font-size:14px; color:#1d4ed8; font-variant-numeric:tabular-nums">
                            Rp {{ number_format($bersih, 0, ',', '.') }}
                        </td>
                        <td style="text-align:center">
                            <button type="button" class="btn-detail btn-detail-trigger"
                                data-bulan="{{ $namaBulan[$bulanInt] ?? '-' }} {{ $tahunInt }}"
                                data-slip='@json($s)'
                                data-pendapatan="{{ $pendapatan }}"
                                data-potongan="{{ $potongan }}"
                                data-bersih="{{ $bersih }}">
                                <i class="bi bi-eye"></i> Detail
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

{{-- ── SHARED DETAIL MODAL (1 modal untuk semua row, hemat DOM) ── --}}
<div class="modal fade modal-modern" id="slipModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-receipt"></i> Slip Gaji <span id="slipBulan"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                {{-- PENDAPATAN --}}
                <div class="detail-section income">
                    <div class="section-title">
                        <strong><i class="bi bi-arrow-down-circle"></i> Pendapatan</strong>
                        <span class="section-total" id="totPendapatan">Rp 0</span>
                    </div>
                    <div id="incomeDetails"></div>
                </div>

                {{-- POTONGAN --}}
                <div class="detail-section deduction">
                    <div class="section-title">
                        <strong><i class="bi bi-arrow-up-circle"></i> Potongan</strong>
                        <span class="section-total" id="totPotongan">Rp 0</span>
                    </div>
                    <div id="deductionDetails"></div>
                </div>

                {{-- GAJI BERSIH --}}
                <div class="net-section">
                    <span class="label">Gaji Bersih Diterima</span>
                    <span class="amount" id="totBersih">Rp 0</span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-outline-modern" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function() {
    'use strict';

    // Komponen pendapatan & potongan (label + key)
    const INCOME_FIELDS = [
        ['Gaji Pokok',           'gaji_pokok'],
        ['Tunjangan Jabatan',    'tj_jabatan'],
        ['Tunjangan Istri/Suami','tj_istri_suami'],
        ['Tunjangan Anak',       'tj_anak'],
        ['TKPP',                 'tkpp'],
        ['Tunjangan Fungsional', 'tj_fungsional'],
        ['Tunjangan Beras',      'tj_beras'],
    ];

    const DEDUCTION_FIELDS = [
        ['Koperasi Simpanan Wajib','kop_simp_wajib'],
        ['Bank',                   'bank'],
        ['Piutang Umum',           'piutang_umum'],
        ['Baju Dinas',             'baju_kain'],
        ['Obat',                   'obat'],
        ['Lab',                    'lab'],
        ['Zakat',                  'zakat'],
        ['Absen',                  'absen'],
        ['Angsuran Koperasi',      'angsuran_pinjaman_kop'],
        ['Sumbangan',              'sumbangan'],
        ['Lainnya',                'lainnya'],
        ['Radiologi',              'radiologi'],
        ['JHT JP BPJS',            'jht_jp_bpjs'],
        ['Lain-lain',              'lain_lain'],
    ];

    function fmtRupiah(num) {
        return 'Rp ' + (Number(num) || 0).toLocaleString('id-ID');
    }

    function buildRows(fields, slipData) {
        return fields.map(([label, key]) => {
            const value = Number(slipData[key]) || 0;
            const muted = value === 0 ? ' muted' : '';
            return `<div class="detail-row${muted}">
                        <span class="item">${label}</span>
                        <span class="value">${fmtRupiah(value)}</span>
                    </div>`;
        }).join('');
    }

    const modalEl = document.getElementById('slipModal');
    if (!modalEl) return;
    const modal = new bootstrap.Modal(modalEl);

    document.querySelectorAll('.btn-detail-trigger').forEach(btn => {
        btn.addEventListener('click', function() {
            const slipData = JSON.parse(this.dataset.slip || '{}');
            const bulan = this.dataset.bulan;
            const pendapatan = this.dataset.pendapatan;
            const potongan = this.dataset.potongan;
            const bersih = this.dataset.bersih;

            document.getElementById('slipBulan').textContent = bulan;
            document.getElementById('incomeDetails').innerHTML = buildRows(INCOME_FIELDS, slipData);
            document.getElementById('deductionDetails').innerHTML = buildRows(DEDUCTION_FIELDS, slipData);
            document.getElementById('totPendapatan').textContent = fmtRupiah(pendapatan);
            document.getElementById('totPotongan').textContent = fmtRupiah(potongan);
            document.getElementById('totBersih').textContent = fmtRupiah(bersih);

            modal.show();
        });
    });
})();
</script>
@endpush
