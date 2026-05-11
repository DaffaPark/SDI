@extends('karyawan.layout')

@section('title', 'Pengajuan Cuti / Izin')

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
        <h1 class="page-title">Pengajuan Cuti / Izin</h1>
        <p class="page-subtitle">Ajukan cuti, izin, atau sakit dan pantau status pengajuan Anda</p>
    </div>
</div>

<div class="two-col-grid">
    {{-- ── FORM PENGAJUAN ── --}}
    <div class="card-modern">
        <div class="card-modern-header">
            <h5><i class="bi bi-pencil-square"></i> Form Pengajuan Baru</h5>
        </div>
        <div class="card-modern-body">
            <form action="{{ route('karyawan.cuti.ajukan') }}" method="POST">
                @csrf

                <div class="form-group-modern">
                    <label class="form-label-modern">
                        <i class="bi bi-calendar3"></i>
                        Tanggal <span class="required">*</span>
                    </label>
                    <input type="date" name="tanggal" class="form-input-modern"
                           value="{{ date('Y-m-d') }}" required>
                </div>

                <div class="form-group-modern">
                    <label class="form-label-modern">
                        <i class="bi bi-tags"></i>
                        Jenis Pengajuan <span class="required">*</span>
                    </label>
                    <select name="jenis" class="form-input-modern" required id="jenisSelect">
                        <option value="1">Cuti</option>
                        <option value="2">Izin</option>
                        <option value="3">Sakit</option>
                    </select>
                </div>

                <div class="form-group-modern">
                    <label class="form-label-modern">
                        <i class="bi bi-bookmark"></i>
                        Kategori <span class="required">*</span>
                    </label>
                    <select name="id_kategori" class="form-input-modern" required>
                        @foreach($kategori as $k)
                            <option value="{{ $k['id_kategori'] }}" data-jenis="{{ $k['jenis'] }}">
                                {{ $k['nama'] }} ({{ $k['jenis'] == 1 ? 'Cuti' : ($k['jenis'] == 2 ? 'Izin' : 'Sakit') }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group-modern">
                    <label class="form-label-modern">
                        <i class="bi bi-chat-left-text"></i>
                        Keterangan
                    </label>
                    <textarea name="keterangan" class="form-input-modern"
                              placeholder="Jelaskan alasan pengajuan Anda..." rows="3"></textarea>
                </div>

                <button type="submit" class="btn-primary-modern btn-block">
                    <i class="bi bi-send"></i> Kirim Pengajuan
                </button>
            </form>
        </div>
    </div>

    {{-- ── RIWAYAT PENGAJUAN ── --}}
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
                        <th>Jenis</th>
                        <th>Kategori</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengajuan as $p)
                    @php
                        $jenisLabel = $p['jenis'] == 1 ? ['Cuti', 'badge-info']
                                    : ($p['jenis'] == 2 ? ['Izin', 'badge-purple']
                                    : ['Sakit', 'badge-warning']);

                        if ($p['status'] == 1) { $sts = ['Proses', 'badge-warning', 'hourglass-split']; }
                        elseif ($p['status'] == 2) { $sts = ['Disetujui', 'badge-success', 'check-circle-fill']; }
                        else { $sts = ['Ditolak', 'badge-danger', 'x-circle-fill']; }
                    @endphp
                    <tr>
                        <td style="white-space:nowrap; font-weight:600">
                            {{ \Carbon\Carbon::parse($p['tanggal'])->locale('id')->isoFormat('DD MMM YYYY') }}
                        </td>
                        <td>
                            <span class="badge-modern {{ $jenisLabel[1] }}">{{ $jenisLabel[0] }}</span>
                        </td>
                        <td>{{ $p['kategori']['nama'] ?? '-' }}</td>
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
                                <p>Riwayat pengajuan cuti/izin akan muncul di sini</p>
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
