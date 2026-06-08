@extends('karyawan.layout')

@section('title', 'Approval Cuti - Menunggu Persetujuan Saya')

@section('content')
<div class="container-fluid px-4 py-3">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0 fw-bold text-dark">
                <i class="bi bi-clipboard2-check me-2 text-primary"></i>Persetujuan Cuti
            </h4>
            <p class="text-muted small mb-0 mt-1">Daftar pengajuan cuti yang menunggu persetujuan Anda</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('cuti.my-requests') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-person me-1"></i>Pengajuan Saya
            </a>
        </div>
    </div>

    {{-- Alert Flash --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Stats Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #f59e0b !important;">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:48px;height:48px;background:#fef3c7;">
                        <i class="bi bi-hourglass-split text-warning fs-5"></i>
                    </div>
                    <div>
                        <div class="fs-4 fw-bold text-dark" id="count-pending">
                            {{ is_array($approvals) ? count(array_filter($approvals, fn($a) => ($a['keputusan'] ?? '') === 'PENDING')) : 0 }}
                        </div>
                        <div class="text-muted small">Menunggu</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #10b981 !important;">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:48px;height:48px;background:#d1fae5;">
                        <i class="bi bi-check-circle text-success fs-5"></i>
                    </div>
                    <div>
                        <div class="fs-4 fw-bold text-dark">
                            {{ is_array($approvals) ? count(array_filter($approvals, fn($a) => ($a['keputusan'] ?? '') === 'DISETUJUI')) : 0 }}
                        </div>
                        <div class="text-muted small">Disetujui</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #ef4444 !important;">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:48px;height:48px;background:#fee2e2;">
                        <i class="bi bi-x-circle text-danger fs-5"></i>
                    </div>
                    <div>
                        <div class="fs-4 fw-bold text-dark">
                            {{ is_array($approvals) ? count(array_filter($approvals, fn($a) => ($a['keputusan'] ?? '') === 'DITOLAK')) : 0 }}
                        </div>
                        <div class="text-muted small">Ditolak</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #6366f1 !important;">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:48px;height:48px;background:#e0e7ff;">
                        <i class="bi bi-list-check text-indigo fs-5" style="color:#6366f1"></i>
                    </div>
                    <div>
                        <div class="fs-4 fw-bold text-dark">
                            {{ is_array($approvals) ? count($approvals) : 0 }}
                        </div>
                        <div class="text-muted small">Total</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter --}}
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body py-2 px-3">
            <div class="d-flex gap-2 flex-wrap align-items-center">
                <span class="text-muted small me-1"><i class="bi bi-funnel me-1"></i>Filter:</span>
                <button class="btn btn-sm btn-warning filter-btn active" data-status="PENDING">
                    <i class="bi bi-hourglass-split me-1"></i>Pending
                </button>
                <button class="btn btn-sm btn-outline-success filter-btn" data-status="DISETUJUI">
                    <i class="bi bi-check-circle me-1"></i>Disetujui
                </button>
                <button class="btn btn-sm btn-outline-danger filter-btn" data-status="DITOLAK">
                    <i class="bi bi-x-circle me-1"></i>Ditolak
                </button>
                <button class="btn btn-sm btn-outline-secondary filter-btn" data-status="ALL">
                    <i class="bi bi-list me-1"></i>Semua
                </button>
            </div>
        </div>
    </div>

    {{-- Approval List --}}
    @if(empty($approvals) || count($approvals) === 0)
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-inbox text-muted" style="font-size:3rem;"></i>
                <p class="text-muted mt-3 mb-0">Tidak ada pengajuan yang perlu disetujui</p>
            </div>
        </div>
    @else
        <div id="approval-list">
            @foreach($approvals as $approval)
                @php
                    $status = $approval['keputusan'] ?? 'PENDING';
                    $pengajuan = $approval['pengajuan'] ?? [];
                    $namaPegawai = $pengajuan['nama_pegawai'] ?? $pengajuan['id_pegawai'] ?? '-';
                    $jenisCuti = match($pengajuan['jenis'] ?? 0) {
                        1 => 'Cuti Tahunan',
                        2 => 'Cuti Besar',
                        default => 'Izin/Sakit'
                    };
                    $tglMulai = $pengajuan['tanggal_mulai'] ?? ($pengajuan['tgl_cuti'] ?? '-');
                    $tglSelesai = $pengajuan['tanggal_selesai'] ?? $tglMulai;
                    $totalHari = $pengajuan['total_hari'] ?? '-';
                    $keterangan = $pengajuan['keterangan'] ?? '-';
                    $peranApprover = $approval['peran_approver'] ?? '-';
                    $urutan = $approval['urutan'] ?? 1;
                @endphp
                <div class="card border-0 shadow-sm mb-3 approval-card" data-status="{{ $status }}">
                    <div class="card-body">
                        <div class="row align-items-center">
                            {{-- Info Kiri --}}
                            <div class="col-lg-7">
                                <div class="d-flex align-items-start gap-3">
                                    {{-- Avatar --}}
                                    <div class="rounded-circle text-white d-flex align-items-center justify-content-center flex-shrink-0"
                                         style="width:44px;height:44px;font-size:1.1rem;font-weight:700;
                                                background: linear-gradient(135deg,#667eea,#764ba2);">
                                        {{ strtoupper(substr($namaPegawai, 0, 1)) }}
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold text-dark mb-1">{{ $namaPegawai }}</div>
                                        <div class="d-flex flex-wrap gap-2 mb-2">
                                            <span class="badge bg-primary bg-opacity-10 text-primary">
                                                <i class="bi bi-tag me-1"></i>{{ $jenisCuti }}
                                            </span>
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                                Urutan ke-{{ $urutan }}
                                            </span>
                                            <span class="badge" style="background:#e0e7ff;color:#6366f1;">
                                                {{ $peranApprover }}
                                            </span>
                                        </div>
                                        <div class="text-muted small">
                                            <i class="bi bi-calendar3 me-1"></i>
                                            {{ \Carbon\Carbon::parse($tglMulai)->format('d M Y') }}
                                            @if($tglMulai !== $tglSelesai)
                                                &mdash; {{ \Carbon\Carbon::parse($tglSelesai)->format('d M Y') }}
                                            @endif
                                            <span class="ms-2 text-dark fw-medium">({{ $totalHari }} hari)</span>
                                        </div>
                                        @if($keterangan && $keterangan !== '-')
                                            <div class="text-muted small mt-1">
                                                <i class="bi bi-chat-left-text me-1"></i>{{ Str::limit($keterangan, 80) }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            {{-- Status & Action Kanan --}}
                            <div class="col-lg-5 mt-3 mt-lg-0">
                                <div class="d-flex justify-content-lg-end align-items-center gap-2 flex-wrap">
                                    @if($status === 'PENDING')
                                        <span class="badge bg-warning text-dark px-3 py-2">
                                            <i class="bi bi-hourglass-split me-1"></i>Menunggu
                                        </span>
                                        <button class="btn btn-success btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalSetujui"
                                                data-id="{{ $approval['id_approval'] }}"
                                                data-nama="{{ $namaPegawai }}"
                                                data-jenis="{{ $jenisCuti }}"
                                                data-tgl="{{ $tglMulai }}">
                                            <i class="bi bi-check-lg me-1"></i>Setujui
                                        </button>
                                        <button class="btn btn-danger btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalTolak"
                                                data-id="{{ $approval['id_approval'] }}"
                                                data-nama="{{ $namaPegawai }}"
                                                data-jenis="{{ $jenisCuti }}">
                                            <i class="bi bi-x-lg me-1"></i>Tolak
                                        </button>
                                    @elseif($status === 'DISETUJUI')
                                        <span class="badge bg-success px-3 py-2">
                                            <i class="bi bi-check-circle me-1"></i>Disetujui
                                        </span>
                                        @if(isset($approval['tanggal_keputusan']))
                                            <small class="text-muted">
                                                {{ \Carbon\Carbon::parse($approval['tanggal_keputusan'])->format('d M Y') }}
                                            </small>
                                        @endif
                                    @elseif($status === 'DITOLAK')
                                        <span class="badge bg-danger px-3 py-2">
                                            <i class="bi bi-x-circle me-1"></i>Ditolak
                                        </span>
                                        @if(!empty($approval['catatan']))
                                            <small class="text-muted fst-italic">{{ Str::limit($approval['catatan'], 40) }}</small>
                                        @endif
                                    @endif
                                    {{-- Detail --}}
                                    <a href="{{ route('cuti.approval-form', $approval['id_approval']) }}"
                                       class="btn btn-outline-secondary btn-sm">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- Progress bar chain --}}
                        @if(!empty($pengajuan['approvals']))
                            <div class="mt-3 pt-3 border-top">
                                <div class="d-flex align-items-center gap-1 flex-wrap">
                                    <span class="text-muted small me-2">Rantai:</span>
                                    @foreach($pengajuan['approvals'] as $step)
                                        @php $stepStatus = $step['keputusan'] ?? 'PENDING'; @endphp
                                        <div class="d-flex align-items-center">
                                            <span class="badge rounded-pill
                                                @if($stepStatus === 'DISETUJUI') bg-success
                                                @elseif($stepStatus === 'DITOLAK') bg-danger
                                                @else bg-secondary bg-opacity-25 text-secondary
                                                @endif
                                                px-2 py-1 small">
                                                {{ $step['peran_approver'] ?? 'Step '.$step['urutan'] }}
                                            </span>
                                            @if(!$loop->last)
                                                <i class="bi bi-chevron-right text-muted mx-1 small"></i>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

{{-- Modal Setujui --}}
<div class="modal fade" id="modalSetujui" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 bg-success bg-opacity-10">
                <h5 class="modal-title text-success">
                    <i class="bi bi-check-circle me-2"></i>Konfirmasi Persetujuan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formSetujui" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="alert alert-success bg-success bg-opacity-10 border-0 mb-3">
                        <p class="mb-1 small">Anda akan menyetujui pengajuan cuti:</p>
                        <p class="fw-semibold mb-0" id="setujui-info">-</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted">Catatan (opsional)</label>
                        <textarea name="catatan" class="form-control form-control-sm" rows="3"
                                  placeholder="Tambahkan catatan jika diperlukan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success btn-sm px-4">
                        <i class="bi bi-check-lg me-1"></i>Setujui
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Tolak --}}
<div class="modal fade" id="modalTolak" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 bg-danger bg-opacity-10">
                <h5 class="modal-title text-danger">
                    <i class="bi bi-x-circle me-2"></i>Konfirmasi Penolakan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formTolak" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="alert alert-danger bg-danger bg-opacity-10 border-0 mb-3">
                        <p class="mb-1 small">Anda akan menolak pengajuan cuti:</p>
                        <p class="fw-semibold mb-0" id="tolak-info">-</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted">
                            Alasan Penolakan <span class="text-danger">*</span>
                        </label>
                        <textarea name="catatan" class="form-control form-control-sm" rows="3"
                                  placeholder="Masukkan alasan penolakan (wajib diisi)..." required minlength="5"></textarea>
                        <div class="form-text text-muted">Minimal 5 karakter</div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger btn-sm px-4">
                        <i class="bi bi-x-lg me-1"></i>Tolak Pengajuan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Populate modal Setujui
document.getElementById('modalSetujui').addEventListener('show.bs.modal', function(e) {
    const btn = e.relatedTarget;
    const id = btn.dataset.id;
    const nama = btn.dataset.nama;
    const jenis = btn.dataset.jenis;
    const tgl = btn.dataset.tgl;

    document.getElementById('setujui-info').textContent = nama + ' — ' + jenis + ' (' + tgl + ')';
    document.getElementById('formSetujui').action = '/cuti/approval/' + id + '/approve';
});

// Populate modal Tolak
document.getElementById('modalTolak').addEventListener('show.bs.modal', function(e) {
    const btn = e.relatedTarget;
    const id = btn.dataset.id;
    const nama = btn.dataset.nama;
    const jenis = btn.dataset.jenis;

    document.getElementById('tolak-info').textContent = nama + ' — ' + jenis;
    document.getElementById('formTolak').action = '/cuti/approval/' + id + '/reject';
});

// Filter tabs
document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.filter-btn').forEach(b => {
            b.className = b.className
                .replace('btn-warning','btn-outline-warning')
                .replace('btn-success','btn-outline-success')
                .replace('btn-danger','btn-outline-danger')
                .replace('btn-secondary','btn-outline-secondary');
            b.classList.remove('active');
        });

        this.classList.add('active');
        // Restyle active button
        if(this.dataset.status === 'PENDING') {
            this.className = this.className.replace('btn-outline-warning','btn-warning');
        } else if(this.dataset.status === 'DISETUJUI') {
            this.className = this.className.replace('btn-outline-success','btn-success');
        } else if(this.dataset.status === 'DITOLAK') {
            this.className = this.className.replace('btn-outline-danger','btn-danger');
        } else {
            this.className = this.className.replace('btn-outline-secondary','btn-secondary');
        }

        const status = this.dataset.status;
        document.querySelectorAll('.approval-card').forEach(card => {
            if(status === 'ALL' || card.dataset.status === status) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    });
});

// Auto-filter ke PENDING saat load
document.querySelector('[data-status="PENDING"]').click();
</script>
@endpush