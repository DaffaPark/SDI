@extends('karyawan.layout')

@section('title', 'Perbaikan Absensi')

@push('styles')
<style>
    .two-col-grid {
        display: grid;
        grid-template-columns: 5fr 7fr;
        gap: 20px;
    }
    @media (max-width: 991.98px) {
        .two-col-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Perbaikan Absensi</h1>
        <p class="page-subtitle">Ajukan perbaikan jika Anda lupa absen masuk atau pulang</p>
    </div>
</div>

<div class="two-col-grid">
    {{-- ── FORM PENGAJUAN ── --}}
    <div class="card-modern">
        <div class="card-modern-header">
            <h5><i class="bi bi-pencil-square"></i> Form Pengajuan</h5>
        </div>
        <div class="card-modern-body">
            <form method="POST" action="{{ route('karyawan.pengajuan-absen.ajukan') }}">
                @csrf

                <div class="form-group-modern">
                    <label class="form-label-modern">
                        <i class="bi bi-calendar3"></i>
                        Tanggal <span class="required">*</span>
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
                        Alasan <span class="required">*</span>
                    </label>
                    <textarea name="keterangan" class="form-input-modern"
                              placeholder="Jelaskan alasan lupa absen..." rows="3" required maxlength="128"></textarea>
                </div>

                <button type="submit" class="btn-primary-modern btn-block">
                    <i class="bi bi-send"></i> Kirim Pengajuan
                </button>
            </form>
        </div>
    </div>

    {{-- ── RIWAYAT ── --}}
    <div class="card-modern">
        <div class="card-modern-header">
            <h5><i class="bi bi-clock-history"></i> Riwayat Pengajuan</h5>
            <span style="font-size:12px; color:var(--text-secondary)">
                Total: <strong>{{ count($pengajuan ?? []) }}</strong>
            </span>
        </div>
        <div class="table-responsive-modern">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Masuk</th>
                        <th>Pulang</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengajuan as $p)
                    @php
                        $status = strtolower($p['status'] ?? 'pending');
                        if ($status === 'disetujui') { $sts = ['Disetujui', 'badge-success', 'check-circle-fill']; }
                        elseif ($status === 'ditolak') { $sts = ['Ditolak', 'badge-danger', 'x-circle-fill']; }
                        else { $sts = ['Proses', 'badge-warning', 'hourglass-split']; }
                    @endphp
                    <tr>
                        <td style="white-space:nowrap; font-weight:600">
                            {{ \Carbon\Carbon::parse($p['tanggal'])->locale('id')->isoFormat('DD MMM YYYY') }}
                        </td>
                        <td>
                            <span class="badge-modern badge-success">
                                <i class="bi bi-box-arrow-in-right"></i> {{ substr($p['jam_masuk'] ?? '-', 0, 5) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge-modern badge-info">
                                <i class="bi bi-box-arrow-right"></i> {{ substr($p['jam_pulang'] ?? '-', 0, 5) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge-modern {{ $sts[1] }}">
                                <i class="bi bi-{{ $sts[2] }}" style="font-size:10px"></i> {{ $sts[0] }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">
                            <div class="empty-state">
                                <i class="bi bi-inbox"></i>
                                <h5>Belum ada pengajuan</h5>
                                <p>Pengajuan perbaikan absen akan muncul di sini</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
