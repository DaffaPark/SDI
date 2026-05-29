@extends('karyawan.layout')

@section('title', 'Tukar Dinas')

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
    .swap-divider {
        text-align: center;
        margin: 8px 0;
        position: relative;
    }
    .swap-divider span {
        background: var(--card-bg);
        padding: 0 12px;
        position: relative;
        z-index: 1;
        font-size: 12px;
        font-weight: 700;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .swap-divider::before {
        content: '';
        position: absolute;
        left: 0; right: 0; top: 50%;
        height: 1px;
        background: var(--border);
    }
    .swap-divider i {
        background: var(--accent-light);
        color: var(--accent);
        width: 32px; height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-size: 14px;
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Tukar Dinas</h1>
        <p class="page-subtitle">Ajukan permintaan tukar jadwal kerja dengan rekan</p>
    </div>
</div>

<div class="two-col-grid">
    {{-- ── FORM ── --}}
    <div class="card-modern">
        <div class="card-modern-header">
            <h5><i class="bi bi-arrow-left-right"></i> Form Pengajuan Tukar</h5>
        </div>
        <div class="card-modern-body">
            <form action="{{ route('karyawan.tukar-dinas.ajukan') }}" method="POST">
                @csrf

                <div class="form-group-modern">
                    <label class="form-label-modern">
                        <i class="bi bi-people"></i>
                        Pegawai Rekan <span class="required">*</span>
                    </label>
                    <select name="id_pegawai_2" class="form-input-modern" required>
                        <option value="">— Pilih Rekan —</option>
                        @foreach($pegawaiList as $p)
                            @if($p['id_pegawai'] != $idPegawai)
                                <option value="{{ $p['id_pegawai'] }}">
                                    {{ $p['nama_pegawai'] }} ({{ $p['nik'] ?? '-' }})
                                </option>
                            @endif
                        @endforeach
                    </select>
                </div>

                {{-- Jadwal Anda --}}
                <div class="swap-divider">
                    <span><i class="bi bi-person-fill"></i> Jadwal Anda</span>
                </div>

                <div class="form-group-modern">
                    <div class="form-row-2">
                        <div>
                            <label class="form-label-modern">
                                <i class="bi bi-calendar3"></i>
                                Tanggal <span class="required">*</span>
                            </label>
                            <input type="date" name="tgl_tukar_1" class="form-input-modern" required>
                        </div>
                        <div>
                            <label class="form-label-modern">
                                <i class="bi bi-clock"></i>
                                Shift <span class="required">*</span>
                            </label>
                            <select name="id_shift_1" class="form-input-modern" required>
                                <option value="">— Pilih Shift —</option>
                                @foreach($shiftList as $s)
                                    <option value="{{ $s['id_shift'] }}">
                                        {{ $s['kode_shift'] }} • {{ $s['nama_shift'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Jadwal Rekan --}}
                <div class="swap-divider">
                    <span><i class="bi bi-people-fill"></i> Jadwal Rekan</span>
                </div>

                <div class="form-group-modern">
                    <div class="form-row-2">
                        <div>
                            <label class="form-label-modern">
                                <i class="bi bi-calendar3"></i>
                                Tanggal <span class="required">*</span>
                            </label>
                            <input type="date" name="tgl_tukar_2" class="form-input-modern" required>
                        </div>
                        <div>
                            <label class="form-label-modern">
                                <i class="bi bi-clock"></i>
                                Shift <span class="required">*</span>
                            </label>
                            <select name="id_shift_2" class="form-input-modern" required>
                                <option value="">— Pilih Shift —</option>
                                @foreach($shiftList as $s)
                                    <option value="{{ $s['id_shift'] }}">
                                        {{ $s['kode_shift'] }} • {{ $s['nama_shift'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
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
                        <th>ID</th>
                        <th>Rekan</th>
                        <th>Anda</th>
                        <th>Rekan</th>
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
                        <td><strong>#{{ $p['id_tukar_dinas'] }}</strong></td>
                        <td>{{ $p['nama_pegawai_2'] ?? 'ID '.$p['id_pegawai_2'] }}</td>
                        <td style="font-size:12px">
                            <div style="font-weight:600">{{ \Carbon\Carbon::parse($p['tgl_tukar_1'])->locale('id')->isoFormat('DD MMM') }}</div>
                            <div style="color:var(--text-secondary)">{{ $p['nama_shift_1'] ?? 'Shift '.$p['id_shift_1'] }}</div>
                        </td>
                        <td style="font-size:12px">
                            <div style="font-weight:600">{{ \Carbon\Carbon::parse($p['tgl_tukar_2'])->locale('id')->isoFormat('DD MMM') }}</div>
                            <div style="color:var(--text-secondary)">{{ $p['nama_shift_2'] ?? 'Shift '.$p['id_shift_2'] }}</div>
                        </td>
                        <td>
                            <span class="badge-modern {{ $sts[1] }}">
                                <i class="bi bi-{{ $sts[2] }}" style="font-size:10px"></i> {{ $sts[0] }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <i class="bi bi-arrow-left-right"></i>
                                <h5>Belum ada pengajuan tukar dinas</h5>
                                <p>Pengajuan tukar jadwal akan muncul di sini</p>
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
