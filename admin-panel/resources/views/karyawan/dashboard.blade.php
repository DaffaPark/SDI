@extends('karyawan.layout')

@section('title', 'Dashboard')

@push('styles')
<style>
    /* ── HERO WELCOME CARD ── */
    .hero-card {
        background: linear-gradient(135deg, #1e40af 0%, #2563eb 50%, #3b82f6 100%);
        border-radius: var(--radius);
        padding: 26px 28px;
        color: #fff;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(37,99,235,0.20);
    }
    .hero-card::after {
        content: '';
        position: absolute;
        top: -40px; right: -40px;
        width: 180px; height: 180px;
        background: radial-gradient(circle, rgba(255,255,255,0.18) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }
    .hero-card .greeting { font-size: 13px; opacity: 0.85; font-weight: 500; }
    .hero-card .hero-name { font-size: 24px; font-weight: 800; margin-top: 4px; }
    .hero-card .hero-meta {
        display: flex; gap: 18px; flex-wrap: wrap;
        margin-top: 10px;
        font-size: 13px; opacity: 0.92;
    }
    .hero-card .hero-meta span { display: inline-flex; align-items: center; gap: 5px; }
    .hero-card .hero-meta i { font-size: 15px; }

    /* ── DASHBOARD GRID ── */
    .dashboard-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
        margin-bottom: 22px;
        align-items: stretch;
    }

    .info-card {
        background: var(--card-bg);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }
    .info-card-header {
        padding: 14px 20px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 700;
        font-size: 13.5px;
        justify-content: space-between;
    }
    .info-card-header .title-left {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .info-card-header i { color: var(--accent); font-size: 16px; }
    .info-card-header .badge-count {
        font-size: 11px;
        font-weight: 600;
        padding: 3px 10px;
        background: var(--accent-light);
        color: var(--accent-dark);
        border-radius: 50px;
    }
    .info-card-body { padding: 22px 20px; flex: 1; }

    /* ── ABSEN CARD ── */
    .absen-card-body {
        text-align: center;
        padding: 24px 20px;
    }
    .absen-status-row {
        display: flex;
        gap: 14px;
        margin-bottom: 20px;
    }
    .absen-status-box {
        flex: 1;
        padding: 14px;
        border-radius: 10px;
        background: #f8fafc;
        border: 1px solid var(--border);
    }
    .absen-status-box.done { background: #f0fdf4; border-color: #bbf7d0; }
    .absen-status-box.done.pulang { background: #eff6ff; border-color: #bfdbfe; }
    .absen-status-box .label {
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-secondary);
        margin-bottom: 4px;
    }
    .absen-status-box .time {
        font-size: 18px;
        font-weight: 800;
        color: var(--text-primary);
        font-variant-numeric: tabular-nums;
    }
    .absen-status-box.done .time { color: #15803d; }
    .absen-status-box.done.pulang .time { color: #1d4ed8; }
    .absen-status-box .empty-time {
        font-size: 18px;
        font-weight: 700;
        color: #cbd5e1;
        font-variant-numeric: tabular-nums;
    }

    /* ── BIG FINGERPRINT ABSEN BUTTON ── */
    .absen-big-btn {
        position: relative;
        width: 100%;
        min-height: 180px;
        border: none;
        border-radius: 18px;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 12px;
        padding: 24px 20px;
        font-family: inherit;
        transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
        overflow: hidden;
    }
    .absen-big-btn::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at 50% 30%, rgba(255,255,255,0.25) 0%, transparent 60%);
        pointer-events: none;
    }
    .absen-big-btn .fp-icon {
        font-size: 72px;
        color: #fff;
        line-height: 1;
        filter: drop-shadow(0 4px 12px rgba(0,0,0,0.25));
        animation: pulseFp 2.4s ease-in-out infinite;
    }
    .absen-big-btn .fp-label {
        color: #fff;
        font-size: 18px;
        font-weight: 800;
        letter-spacing: 0.3px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .absen-big-btn .fp-sub {
        color: rgba(255,255,255,0.85);
        font-size: 12px;
        font-weight: 500;
    }

    .absen-big-btn.masuk {
        background: linear-gradient(135deg, #10b981 0%, #059669 50%, #047857 100%);
        box-shadow: 0 10px 28px rgba(16,185,129,0.35);
    }
    .absen-big-btn.masuk:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 14px 32px rgba(16,185,129,0.45);
    }
    .absen-big-btn.pulang {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 50%, #b91c1c 100%);
        box-shadow: 0 10px 28px rgba(239,68,68,0.35);
    }
    .absen-big-btn.pulang:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 14px 32px rgba(239,68,68,0.45);
    }
    .absen-big-btn:active:not(:disabled) {
        transform: translateY(0);
        filter: brightness(0.95);
    }

    .absen-big-btn.disabled,
    .absen-big-btn:disabled {
        background: linear-gradient(135deg, #94a3b8 0%, #64748b 100%);
        box-shadow: none;
        cursor: not-allowed;
    }
    .absen-big-btn.disabled .fp-icon,
    .absen-big-btn:disabled .fp-icon { animation: none; opacity: 0.85; }

    @keyframes pulseFp {
        0%, 100% { transform: scale(1); opacity: 1; }
        50%      { transform: scale(1.06); opacity: 0.92; }
    }

    .countdown-box {
        margin-top: 14px;
        padding: 10px 14px;
        background: #fffbeb;
        border: 1px solid #fde68a;
        color: #b45309;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .countdown-box .cd-time {
        font-variant-numeric: tabular-nums;
        background: #f59e0b;
        color: #fff;
        padding: 2px 10px;
        border-radius: 50px;
        font-size: 12px;
    }

    .gps-hint {
        font-size: 11.5px;
        color: var(--text-secondary);
        margin-top: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
    }

    /* ── JADWAL PRESENSI TABLE ── */
    .jadwal-presensi-wrapper {
        max-height: 480px;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
    }
    .jadwal-presensi-wrapper::-webkit-scrollbar { width: 6px; }
    .jadwal-presensi-wrapper::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }

    .jp-table { width: 100%; border-collapse: collapse; }
    .jp-table thead th {
        position: sticky;
        top: 0;
        background: #f8fafc;
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: var(--text-secondary);
        padding: 10px 14px;
        border-bottom: 1px solid var(--border);
        text-align: left;
        z-index: 2;
    }
    .jp-table tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: background 0.2s;
    }
    .jp-table tbody tr:hover { background: #f8faff; }
    .jp-table tbody tr:last-child { border-bottom: none; }
    .jp-table tbody td {
        padding: 10px 14px;
        font-size: 13px;
        vertical-align: middle;
    }

    /* Highlight HARI INI */
    .jp-row-today {
        background: linear-gradient(90deg, #eff6ff 0%, #dbeafe 100%) !important;
        position: relative;
    }
    .jp-row-today::before {
        content: '';
        position: absolute;
        left: 0; top: 0; bottom: 0;
        width: 4px;
        background: var(--accent);
    }
    .jp-row-today td { font-weight: 600; }
    .jp-row-today td:first-child { color: var(--accent-dark); }

    .jp-date {
        display: flex;
        flex-direction: column;
        gap: 2px;
        white-space: nowrap;
    }
    .jp-date .day-num {
        font-size: 14px;
        font-weight: 700;
        line-height: 1.1;
    }
    .jp-date .day-name {
        font-size: 10.5px;
        color: var(--text-secondary);
        font-weight: 500;
    }
    .jp-row-today .jp-date .day-name { color: var(--accent); font-weight: 700; }

    .jp-badge-today {
        display: inline-block;
        padding: 2px 8px;
        background: var(--accent);
        color: #fff;
        font-size: 9.5px;
        font-weight: 700;
        border-radius: 50px;
        margin-left: 6px;
        vertical-align: middle;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .jp-shift-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 10px;
        border-radius: 50px;
        font-size: 11.5px;
        font-weight: 700;
        background: var(--accent-light);
        color: var(--accent-dark);
    }
    .jp-shift-pill.libur    { background: #fee2e2; color: #dc2626; }
    .jp-shift-pill.kuliah   { background: #ede9fe; color: #6d28d9; }
    .jp-shift-pill.skorsing { background: #fef3c7; color: #b45309; }
    .jp-shift-pill.empty    { background: #f1f5f9; color: #94a3b8; }

    .jp-time {
        font-size: 12px;
        color: var(--text-secondary);
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }
    .jp-row-today .jp-time { color: var(--accent-dark); font-weight: 600; }

    /* ── REKAP ── */
    .rekap-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 12px;
    }
    .rekap-item {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 16px 14px;
        text-align: center;
        transition: all var(--transition);
    }
    .rekap-item:hover { box-shadow: var(--shadow-md); transform: translateY(-2px); }
    .rekap-icon {
        width: 36px; height: 36px;
        border-radius: 10px;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 16px;
        margin-bottom: 8px;
    }
    .rekap-value { font-size: 22px; font-weight: 800; line-height: 1; }
    .rekap-label { font-size: 11px; color: var(--text-secondary); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-top: 4px; }

    /* ── RESPONSIVE ── */
    @media (max-width: 991.98px) {
        .dashboard-grid { grid-template-columns: 1fr; }
        .rekap-grid { grid-template-columns: repeat(3, 1fr); }
        .jadwal-presensi-wrapper { max-height: 360px; }
    }
    @media (max-width: 575.98px) {
        .hero-card { padding: 20px; }
        .hero-card .hero-name { font-size: 20px; }
        .rekap-grid { grid-template-columns: repeat(2, 1fr); }
        .absen-status-row { flex-direction: column; gap: 10px; }
        .absen-big-btn { min-height: 160px; }
        .absen-big-btn .fp-icon { font-size: 60px; }
        .absen-big-btn .fp-label { font-size: 16px; }
        .jp-table tbody td { padding: 9px 10px; font-size: 12.5px; }
        .jp-table thead th { padding: 8px 10px; }
    }
</style>
@endpush

@section('content')
{{-- ── HERO WELCOME ── --}}
<div class="hero-card">
    @php
        $hour = (int) date('H');
        $greet = $hour < 11 ? 'Selamat Pagi' : ($hour < 15 ? 'Selamat Siang' : ($hour < 18 ? 'Selamat Sore' : 'Selamat Malam'));
    @endphp
    <div class="greeting">{{ $greet }} 👋</div>
    <div class="hero-name">{{ Auth::user()->name ?? 'Pegawai' }}</div>
    <div class="hero-meta">
        <span><i class="bi bi-person-badge"></i> ID: {{ $idPegawai }}</span>
        <span><i class="bi bi-calendar3"></i> {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, DD MMMM YYYY') }}</span>
    </div>
</div>

@php
    /* ──────────────────────────────────────────────────────────
       LOGIKA VALIDASI WAKTU ABSEN (server-side)
       Aturan dari tabel `shift`:
       - Absen MASUK : boleh mulai (jam_masuk - 1 jam)
       - Absen PULANG: boleh jika sekarang >= jam_pulang
                       ATAU sekarang >= (waktu_absen_masuk + beban_jam)
       ────────────────────────────────────────────────────────── */
    $shift          = $jadwal['shift'] ?? null;
    $jamMasukShift  = $shift['jam_masuk']  ?? null;
    $jamPulangShift = $shift['jam_pulang'] ?? null;
    $bebanJam       = isset($shift['beban_jam']) ? (int) $shift['beban_jam'] : 0;
    $isLibur        = !empty($shift['is_libur']);

    $now = \Carbon\Carbon::now();

    $earliestMasuk = null;
    if ($jamMasukShift) {
        $earliestMasuk = \Carbon\Carbon::today()->setTimeFromTimeString($jamMasukShift)->subHour();
    }

    $earliestPulang = null;
    if ($jamPulangShift) {
        $earliestPulang = \Carbon\Carbon::today()->setTimeFromTimeString($jamPulangShift);
    }

    $earliestPulangByBeban = null;
    if (!empty($todayAbsensi['jam_masuk']) && $bebanJam > 0) {
        $earliestPulangByBeban = \Carbon\Carbon::parse(date('Y-m-d').' '.$todayAbsensi['jam_masuk'])
            ->addHours($bebanJam);
    }

    $sudahMasuk  = !empty($todayAbsensi['jam_masuk']);
    $sudahPulang = !empty($todayAbsensi['jam_pulang']);

    $bolehMasuk  = false;
    $alasanMasuk = '';
    if ($shift && !$isLibur && !$sudahMasuk && $earliestMasuk) {
        if ($now->lt($earliestMasuk)) {
            $alasanMasuk = 'Absen masuk dibuka pada ' . $earliestMasuk->format('H:i');
        } else {
            $bolehMasuk = true;
        }
    } elseif ($isLibur) {
        $alasanMasuk = 'Hari ini jadwal libur';
    } elseif (!$shift) {
        $alasanMasuk = 'Tidak ada jadwal hari ini';
    }

    $bolehPulang  = false;
    $alasanPulang = '';
    if ($sudahMasuk && !$sudahPulang) {
        $okShiftPulang = $earliestPulang && $now->gte($earliestPulang);
        $okBebanPulang = $earliestPulangByBeban && $now->gte($earliestPulangByBeban);

        if ($okShiftPulang || $okBebanPulang) {
            $bolehPulang = true;
        } else {
            $candidates = array_filter([$earliestPulang, $earliestPulangByBeban]);
            if (!empty($candidates)) {
                $next = collect($candidates)->sortBy(fn($d) => $d->timestamp)->first();
                $alasanPulang = 'Absen pulang dibuka pada ' . $next->format('H:i');
            } else {
                $alasanPulang = 'Belum waktunya absen pulang';
            }
        }
    }

    $namaBulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $bulanIni = $namaBulan[(int) date('n')];
    $todayStr = date('Y-m-d');

    // ── REORDER jadwalBulanIni: hari ini di paling atas, lalu sisanya ASC ──
    $jadwalSorted = collect($jadwalBulanIni ?? [])
        ->sortBy(function($j) use ($todayStr) {
            $tgl = $j['tanggal'] ?? '';
            // Hari ini priority 0, lainnya berdasarkan tanggal
            return $tgl === $todayStr ? '0' : ('1_' . $tgl);
        })
        ->values()
        ->all();
@endphp

{{-- ── PANEL: ABSEN + JADWAL PRESENSI ── --}}
<div class="dashboard-grid">
    {{-- ============ PANEL KIRI: ABSENSI HARI INI ============ --}}
    <div class="info-card">
        <div class="info-card-header">
            <div class="title-left">
                <i class="bi bi-fingerprint"></i> Absensi Hari Ini
            </div>
        </div>
        <div class="absen-card-body">
            <div class="absen-status-row">
                <div class="absen-status-box {{ $sudahMasuk ? 'done' : '' }}">
                    <div class="label"><i class="bi bi-box-arrow-in-right"></i> Masuk</div>
                    @if($sudahMasuk)
                        <div class="time">{{ substr($todayAbsensi['jam_masuk'], 0, 5) }}</div>
                    @else
                        <div class="empty-time">--:--</div>
                    @endif
                </div>
                <div class="absen-status-box pulang {{ $sudahPulang ? 'done' : '' }}">
                    <div class="label"><i class="bi bi-box-arrow-right"></i> Pulang</div>
                    @if($sudahPulang)
                        <div class="time">{{ substr($todayAbsensi['jam_pulang'], 0, 5) }}</div>
                    @else
                        <div class="empty-time">--:--</div>
                    @endif
                </div>
            </div>

            {{-- ── BIG ABSEN BUTTON ── --}}
            @if(!$sudahMasuk)
                <button id="absenMasukBtn"
                        class="absen-big-btn masuk {{ !$bolehMasuk ? 'disabled' : '' }}"
                        data-earliest="{{ $earliestMasuk ? $earliestMasuk->toIso8601String() : '' }}"
                        data-allowed="{{ $bolehMasuk ? '1' : '0' }}"
                        @if(!$bolehMasuk) disabled @endif>
                    <i class="bi bi-fingerprint fp-icon"></i>
                    <div class="fp-label">
                        <i class="bi bi-box-arrow-in-right"></i> ABSEN MASUK
                    </div>
                    <div class="fp-sub">Tekan untuk merekam kehadiran Anda</div>
                </button>
                @if(!$bolehMasuk && $alasanMasuk)
                    <div class="countdown-box">
                        <i class="bi bi-clock-history"></i>
                        <span>{{ $alasanMasuk }}</span>
                        @if($earliestMasuk && $now->lt($earliestMasuk))
                            <span class="cd-time" id="countdownMasuk"></span>
                        @endif
                    </div>
                @endif
            @elseif(!$sudahPulang)
                <button id="absenPulangBtn"
                        class="absen-big-btn pulang {{ !$bolehPulang ? 'disabled' : '' }}"
                        data-allowed="{{ $bolehPulang ? '1' : '0' }}"
                        @if(!$bolehPulang) disabled @endif>
                    <i class="bi bi-fingerprint fp-icon"></i>
                    <div class="fp-label">
                        <i class="bi bi-box-arrow-right"></i> ABSEN PULANG
                    </div>
                    <div class="fp-sub">Tekan untuk mengakhiri jam kerja</div>
                </button>
                @if(!$bolehPulang && $alasanPulang)
                    <div class="countdown-box">
                        <i class="bi bi-hourglass-split"></i>
                        <span>{{ $alasanPulang }}</span>
                    </div>
                @endif
                @if($bebanJam > 0 && $earliestPulangByBeban)
                    <div class="gps-hint" style="margin-top:8px">
                        <i class="bi bi-info-circle"></i>
                        Beban jam kerja: {{ $bebanJam }} jam (selesai {{ $earliestPulangByBeban->format('H:i') }})
                    </div>
                @endif
            @else
                <div class="alert-modern alert-success-modern" style="margin:0; justify-content:center">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Absensi hari ini sudah lengkap</span>
                </div>
            @endif

            <div class="gps-hint">
                <i class="bi bi-geo-alt"></i> Lokasi GPS akan diambil otomatis saat absen
            </div>
            <div id="absenStatus" style="margin-top:8px"></div>
        </div>
    </div>

    {{-- ============ PANEL KANAN: JADWAL PRESENSI BULAN INI ============ --}}
    <div class="info-card">
        <div class="info-card-header">
            <div class="title-left">
                <i class="bi bi-calendar-event"></i> Jadwal Presensi {{ $bulanIni }}
            </div>
            <span class="badge-count">{{ count($jadwalSorted) }} jadwal</span>
        </div>

        @if(empty($jadwalSorted))
            <div class="info-card-body">
                <div class="alert-modern alert-warning-modern" style="margin:0">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span>Belum ada jadwal untuk bulan ini. Hubungi admin jika ini kesalahan.</span>
                </div>
            </div>
        @else
            <div class="jadwal-presensi-wrapper">
                <table class="jp-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Shift</th>
                            <th>Jam Kerja</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($jadwalSorted as $j)
                            @php
                                $tgl = $j['tanggal'] ?? '';
                                $isToday = ($tgl === $todayStr);
                                $sh = $j['shift'] ?? null;

                                $kode = $sh['kode_shift'] ?? '—';
                                $nama = $sh['nama_shift'] ?? '—';

                                $shiftClass = '';
                                if (!empty($sh['is_libur']))    $shiftClass = 'libur';
                                elseif (!empty($sh['is_kuliah'])) $shiftClass = 'kuliah';
                                elseif (!empty($sh['is_skorsing'])) $shiftClass = 'skorsing';
                                elseif (!$sh) $shiftClass = 'empty';

                                $jm = !empty($sh['jam_masuk'])  ? substr($sh['jam_masuk'], 0, 5)  : null;
                                $jp = !empty($sh['jam_pulang']) ? substr($sh['jam_pulang'], 0, 5) : null;

                                try {
                                    $carbonDate = \Carbon\Carbon::parse($tgl)->locale('id');
                                } catch (\Exception $e) {
                                    $carbonDate = null;
                                }
                            @endphp
                            <tr class="{{ $isToday ? 'jp-row-today' : '' }}">
                                <td>
                                    <div class="jp-date">
                                        <span class="day-num">
                                            {{ $carbonDate ? $carbonDate->isoFormat('DD MMM') : $tgl }}
                                            @if($isToday)
                                                <span class="jp-badge-today">Hari Ini</span>
                                            @endif
                                        </span>
                                        <span class="day-name">
                                            {{ $carbonDate ? $carbonDate->isoFormat('dddd') : '' }}
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    @if($sh)
                                        <span class="jp-shift-pill {{ $shiftClass }}" title="{{ $nama }}">
                                            {{ $kode }} • {{ $nama }}
                                        </span>
                                    @else
                                        <span class="jp-shift-pill empty">— Tidak ada shift —</span>
                                    @endif
                                </td>
                                <td>
                                    @if($jm && $jp && empty($sh['is_libur']))
                                        <span class="jp-time">{{ $jm }} – {{ $jp }}</span>
                                    @else
                                        <span class="jp-time" style="color:#cbd5e1">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

{{-- ── REKAP BULAN INI ── --}}
<div class="page-header" style="margin-top:24px; margin-bottom:14px">
    <div>
        <h2 class="page-title" style="font-size:18px">Rekap Kehadiran {{ $bulanIni }} {{ date('Y') }}</h2>
    </div>
</div>

<div class="rekap-grid" style="margin-bottom:24px">
    <div class="rekap-item">
        <div class="rekap-icon" style="background:#dcfce7; color:#15803d"><i class="bi bi-check2-circle"></i></div>
        <div class="rekap-value" style="color:#15803d">{{ $rekap['hadir'] ?? 0 }}</div>
        <div class="rekap-label">Hadir</div>
    </div>
    <div class="rekap-item">
        <div class="rekap-icon" style="background:#fef3c7; color:#b45309"><i class="bi bi-clock-history"></i></div>
        <div class="rekap-value" style="color:#b45309">{{ $rekap['terlambat'] ?? 0 }}</div>
        <div class="rekap-label">Terlambat</div>
    </div>
    <div class="rekap-item">
        <div class="rekap-icon" style="background:#dbeafe; color:#1d4ed8"><i class="bi bi-envelope-paper"></i></div>
        <div class="rekap-value" style="color:#1d4ed8">{{ $rekap['izin'] ?? 0 }}</div>
        <div class="rekap-label">Izin</div>
    </div>
    <div class="rekap-item">
        <div class="rekap-icon" style="background:#ede9fe; color:#6d28d9"><i class="bi bi-thermometer-half"></i></div>
        <div class="rekap-value" style="color:#6d28d9">{{ $rekap['sakit'] ?? 0 }}</div>
        <div class="rekap-label">Sakit</div>
    </div>
    <div class="rekap-item">
        <div class="rekap-icon" style="background:#fee2e2; color:#dc2626"><i class="bi bi-x-circle"></i></div>
        <div class="rekap-value" style="color:#dc2626">{{ $rekap['alpa'] ?? 0 }}</div>
        <div class="rekap-label">Alpa</div>
    </div>
</div>

{{-- ── RIWAYAT ABSENSI ── --}}
<div class="card-modern">
    <div class="card-modern-header">
        <h5><i class="bi bi-clock-history"></i> Riwayat Absensi Bulan Ini</h5>
        <span style="font-size:12px; color:var(--text-secondary)">
            Total: <strong>{{ count($absensiHariIni ?? []) }}</strong> hari
        </span>
    </div>
    <div class="table-responsive-modern">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Jam Masuk</th>
                    <th>Jam Pulang</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($absensiHariIni ?? [] as $a)
                @php
                    $jm = !empty($a['jam_masuk']) ? substr($a['jam_masuk'], 0, 5) : null;
                    $jp = !empty($a['jam_pulang']) ? substr($a['jam_pulang'], 0, 5) : null;
                    if ($jm && $jp) { $sts = ['Lengkap','badge-success']; }
                    elseif ($jm || $jp) { $sts = ['Sebagian','badge-warning']; }
                    else { $sts = ['Tidak Absen','badge-danger']; }
                    $tglA = $a['tanggal'] ?? $a['tgl_absen'] ?? null;
                @endphp
                <tr>
                    <td style="white-space:nowrap; font-weight:600">
                        {{ $tglA ? \Carbon\Carbon::parse($tglA)->locale('id')->isoFormat('DD MMM YYYY') : '-' }}
                    </td>
                    <td>
                        @if($jm)
                            <span class="badge-modern badge-success"><i class="bi bi-box-arrow-in-right"></i> {{ $jm }}</span>
                        @else
                            <span style="color:#cbd5e1">—</span>
                        @endif
                    </td>
                    <td>
                        @if($jp)
                            <span class="badge-modern badge-info"><i class="bi bi-box-arrow-right"></i> {{ $jp }}</span>
                        @else
                            <span style="color:#cbd5e1">—</span>
                        @endif
                    </td>
                    <td><span class="badge-modern {{ $sts[1] }}">{{ $sts[0] }}</span></td>
                </tr>
                @empty
                <tr>
                    <td colspan="4">
                        <div class="empty-state">
                            <i class="bi bi-calendar-x"></i>
                            <h5>Belum ada absensi bulan ini</h5>
                            <p>Riwayat absensi akan muncul di sini setelah Anda absen masuk</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function() {
    'use strict';

    const statusBox = document.getElementById('absenStatus');
    const showStatus = (msg, type) => {
        statusBox.innerHTML = `<div class="alert-modern alert-${type}-modern" style="margin:0; font-size:12.5px"><i class="bi bi-info-circle"></i><span>${msg}</span></div>`;
    };

    function getLocation(callback) {
        if (!navigator.geolocation) {
            showStatus('Geolocation tidak didukung browser Anda.', 'danger');
            return;
        }
        navigator.geolocation.getCurrentPosition(
            (pos) => callback({ latitude: pos.coords.latitude, longitude: pos.coords.longitude }),
            (err) => {
                showStatus('Gagal mendapatkan lokasi. Pastikan GPS aktif & izin diberikan.', 'danger');
                console.error(err);
            },
            { enableHighAccuracy: true, timeout: 10000 }
        );
    }

    async function absen(type) {
        const btn = document.getElementById(type === 'masuk' ? 'absenMasukBtn' : 'absenPulangBtn');
        if (!btn) return;

        if (btn.dataset.allowed !== '1' || btn.disabled) {
            showStatus('Tombol absen belum aktif sesuai jadwal.', 'warning');
            return;
        }

        const originalHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="bi bi-hourglass-split fp-icon" style="font-size:48px"></i><div class="fp-label">Mengambil lokasi...</div>';

        getLocation(async (coords) => {
            btn.innerHTML = '<i class="bi bi-arrow-repeat fp-icon" style="font-size:48px"></i><div class="fp-label">Memproses...</div>';
            try {
                const res = await fetch(`/karyawan/absen/${type}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ latitude: coords.latitude, longitude: coords.longitude })
                });

                if (res.redirected) {
                    window.location.href = res.url;
                } else {
                    location.reload();
                }
            } catch (e) {
                showStatus('Gagal menghubungi server.', 'danger');
                btn.disabled = false;
                btn.innerHTML = originalHtml;
            }
        });
    }

    document.getElementById('absenMasukBtn')?.addEventListener('click', () => absen('masuk'));
    document.getElementById('absenPulangBtn')?.addEventListener('click', () => absen('pulang'));

    /* ── Countdown live untuk waktu absen masuk ── */
    const masukBtn = document.getElementById('absenMasukBtn');
    const cdEl     = document.getElementById('countdownMasuk');
    if (masukBtn && cdEl && masukBtn.dataset.earliest) {
        const target = new Date(masukBtn.dataset.earliest).getTime();
        const tick = () => {
            const diff = target - Date.now();
            if (diff <= 0) { location.reload(); return; }
            const h = Math.floor(diff / 3600000);
            const m = Math.floor((diff % 3600000) / 60000);
            const s = Math.floor((diff % 60000) / 1000);
            const pad = (n) => String(n).padStart(2, '0');
            cdEl.textContent = '(' + (h > 0 ? h + 'j ' : '') + pad(m) + 'm ' + pad(s) + 'd)';
        };
        tick();
        setInterval(tick, 1000);
    }

    /* ── Auto-scroll ke baris "hari ini" pada tabel jadwal presensi ── */
    /* (Tidak diperlukan karena hari ini sudah di paling atas, tapi
       kita pastikan wrapper scroll posisi top) */
    const jpWrap = document.querySelector('.jadwal-presensi-wrapper');
    if (jpWrap) jpWrap.scrollTop = 0;
})();
</script>
@endpush
