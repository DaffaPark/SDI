@extends('karyawan.layout')

@section('title', 'Detail Approval Cuti')

@section('content')
<div class="container-fluid px-4 py-3">

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('cuti.my-approvals') }}" class="text-decoration-none">Approval Cuti</a></li>
            <li class="breadcrumb-item active">Detail #{{ $approval['id_approval'] ?? '-' }}</li>
        </ol>
    </nav>

    @php
        $status = $approval['keputusan'] ?? 'PENDING';
        $pengajuan = $approval['pengajuan'] ?? [];
        $namaPegawai = $pengajuan['nama_pegawai'] ?? ('-');
        $nik = $pengajuan['nik'] ?? '-';
        $unit = $pengajuan['nama_unit'] ?? '-';
        $jabatan = $pengajuan['nama_jabatan'] ?? '-';
        $jenisCuti = match($pengajuan['jenis'] ?? 0) {
            1 => 'Cuti Tahunan',
            2 => 'Cuti Besar',
            default => 'Izin/Sakit'
        };
        $tglMulai = $pengajuan['tanggal_mulai'] ?? ($pengajuan['tgl_cuti'] ?? '-');
        $tglSelesai = $pengajuan['tanggal_selesai'] ?? $tglMulai;
        $totalHari = $pengajuan['total_hari'] ?? '-';
        $keterangan = $pengajuan['keterangan'] ?? '-';
        $dibuatAt = $pengajuan['dibuat'] ?? ($pengajuan['created_at'] ?? null);
    @endphp

    <div class="row g-4">
        {{-- Left: Detail Pengajuan --}}
        <div class="col-lg-7">
            {{-- Card Header Pegawai --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-circle text-white d-flex align-items-center justify-content-center flex-shrink-0 fs-4 fw-bold"
                             style="width:56px;height:56px;background:linear-gradient(135deg,#667eea,#764ba2);">
                            {{ strtoupper(substr($namaPegawai, 0, 1)) }}
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">{{ $namaPegawai }}</h5>
                            <div class="text-muted small">
                                NIK: {{ $nik }} &bull; {{ $jabatan }} &bull; {{ $unit }}
                            </div>
                        </div>
                        <div class="ms-auto">
                            @if($status === 'PENDING')
                                <span class="badge bg-warning text-dark px-3 py-2 fs-6">
                                    <i class="bi bi-hourglass-split me-1"></i>Menunggu
                                </span>
                            @elseif($status === 'DISETUJUI')
                                <span class="badge bg-success px-3 py-2 fs-6">
                                    <i class="bi bi-check-circle me-1"></i>Disetujui
                                </span>
                            @elseif($status === 'DITOLAK')
                                <span class="badge bg-danger px-3 py-2 fs-6">
                                    <i class="bi bi-x-circle me-1"></i>Ditolak
                                </span>
                            @endif
                        </div>
                    </div>

                    <hr class="my-3">

                    {{-- Detail Grid --}}
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="bg-light rounded p-3">
                                <div class="text-muted small mb-1">Jenis Cuti</div>
                                <div class="fw-semibold">
                                    <i class="bi bi-tag me-1 text-primary"></i>{{ $jenisCuti }}
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="bg-light rounded p-3">
                                <div class="text-muted small mb-1">Total Hari</div>
                                <div class="fw-semibold">
                                    <i class="bi bi-calendar-range me-1 text-primary"></i>{{ $totalHari }} Hari
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="bg-light rounded p-3">
                                <div class="text-muted small mb-1">Tanggal Mulai</div>
                                <div class="fw-semibold">
                                    <i class="bi bi-calendar-date me-1 text-success"></i>
                                    {{ $tglMulai !== '-' ? \Carbon\Carbon::parse($tglMulai)->format('d M Y') : '-' }}
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="bg-light rounded p-3">
                                <div class="text-muted small mb-1">Tanggal Selesai</div>
                                <div class="fw-semibold">
                                    <i class="bi bi-calendar-check me-1 text-danger"></i>
                                    {{ $tglSelesai !== '-' ? \Carbon\Carbon::parse($tglSelesai)->format('d M Y') : '-' }}
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="bg-light rounded p-3">
                                <div class="text-muted small mb-1">Keterangan</div>
                                <div class="fw-semibold">{{ $keterangan }}</div>
                            </div>
                        </div>
                        @if($dibuatAt)
                        <div class="col-12">
                            <div class="text-muted small">
                                <i class="bi bi-clock me-1"></i>Diajukan pada:
                                {{ \Carbon\Carbon::parse($dibuatAt)->format('d M Y, H:i') }}
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Rantai Approval --}}
            @if(!empty($pengajuan['approvals']))
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pb-0">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-diagram-3 me-2 text-primary"></i>Rantai Persetujuan
                    </h6>
                </div>
                <div class="card-body pt-3">
                    @foreach($pengajuan['approvals'] as $step)
                    @php
                        $stepStatus = $step['keputusan'] ?? 'PENDING';
                        $isCurrentStep = ($step['id_approval'] ?? null) == ($approval['id_approval'] ?? null);
                    @endphp
                    <div class="d-flex align-items-start gap-3 mb-3 {{ $isCurrentStep ? 'bg-primary bg-opacity-10 rounded p-2' : '' }}">
                        {{-- Circle indicator --}}
                        <div class="d-flex flex-column align-items-center flex-shrink-0">
                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                 style="width:36px;height:36px;
                                        @if($stepStatus === 'DISETUJUI') background:#d1fae5;
                                        @elseif($stepStatus === 'DITOLAK') background:#fee2e2;
                                        @else background:#f3f4f6; @endif">
                                @if($stepStatus === 'DISETUJUI')
                                    <i class="bi bi-check-lg text-success"></i>
                                @elseif($stepStatus === 'DITOLAK')
                                    <i class="bi bi-x-lg text-danger"></i>
                                @else
                                    <span class="text-muted small fw-bold">{{ $step['urutan'] ?? '-' }}</span>
                                @endif
                            </div>
                            @if(!$loop->last)
                                <div style="width:2px;height:24px;background:#e5e7eb;margin-top:2px;"></div>
                            @endif
                        </div>
                        <div class="flex-grow-1 py-1">
                            <div class="fw-medium small">{{ $step['peran_approver'] ?? 'Step '.$step['urutan'] }}</div>
                            @if(!empty($step['nama_approver']))
                                <div class="text-muted small">{{ $step['nama_approver'] }}</div>
                            @endif
                            @if(!empty($step['catatan']))
                                <div class="mt-1 small fst-italic text-muted">
                                    <i class="bi bi-chat-left me-1"></i>"{{ $step['catatan'] }}"
                                </div>
                            @endif
                            @if(!empty($step['tanggal_keputusan']))
                                <div class="small text-muted mt-1">
                                    {{ \Carbon\Carbon::parse($step['tanggal_keputusan'])->format('d M Y, H:i') }}
                                </div>
                            @endif
                            @if($isCurrentStep)
                                <span class="badge bg-primary bg-opacity-75 small mt-1">Giliran Anda</span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        {{-- Right: Action Panel --}}
        <div class="col-lg-5">
            @if($status === 'PENDING')
            {{-- Form Setujui --}}
            <div class="card border-0 shadow-sm mb-3 border-success" style="border-top: 3px solid #10b981 !important;">
                <div class="card-header bg-white border-0 pb-0">
                    <h6 class="fw-bold text-success mb-0">
                        <i class="bi bi-check-circle me-2"></i>Setujui Pengajuan
                    </h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('cuti.approve', $approval['id_approval']) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label small text-muted">Catatan (opsional)</label>
                            <textarea name="catatan" class="form-control form-control-sm" rows="3"
                                      placeholder="Tambahkan catatan jika diperlukan..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-success w-100"
                                onclick="return confirm('Yakin menyetujui pengajuan cuti ini?')">
                            <i class="bi bi-check-lg me-2"></i>Setujui Pengajuan
                        </button>
                    </form>
                </div>
            </div>

            {{-- Form Tolak --}}
            <div class="card border-0 shadow-sm border-danger" style="border-top: 3px solid #ef4444 !important;">
                <div class="card-header bg-white border-0 pb-0">
                    <h6 class="fw-bold text-danger mb-0">
                        <i class="bi bi-x-circle me-2"></i>Tolak Pengajuan
                    </h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('cuti.reject', $approval['id_approval']) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label small text-muted">
                                Alasan Penolakan <span class="text-danger">*</span>
                            </label>
                            <textarea name="catatan" class="form-control form-control-sm" rows="3"
                                      placeholder="Masukkan alasan penolakan..." required minlength="5"></textarea>
                            <div class="form-text">Alasan wajib diisi minimal 5 karakter</div>
                        </div>
                        <button type="submit" class="btn btn-danger w-100"
                                onclick="return confirm('Yakin menolak pengajuan cuti ini?')">
                            <i class="bi bi-x-lg me-2"></i>Tolak Pengajuan
                        </button>
                    </form>
                </div>
            </div>

            @else
            {{-- Already processed --}}
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    @if($status === 'DISETUJUI')
                        <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3"
                             style="width:64px;height:64px;">
                            <i class="bi bi-check-circle-fill text-success fs-2"></i>
                        </div>
                        <h6 class="fw-bold text-success">Sudah Disetujui</h6>
                        @if(!empty($approval['tanggal_keputusan']))
                            <p class="text-muted small mb-0">
                                {{ \Carbon\Carbon::parse($approval['tanggal_keputusan'])->format('d M Y, H:i') }}
                            </p>
                        @endif
                        @if(!empty($approval['catatan']))
                            <p class="text-muted small mt-2 fst-italic">"{{ $approval['catatan'] }}"</p>
                        @endif
                    @else
                        <div class="rounded-circle bg-danger bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3"
                             style="width:64px;height:64px;">
                            <i class="bi bi-x-circle-fill text-danger fs-2"></i>
                        </div>
                        <h6 class="fw-bold text-danger">Sudah Ditolak</h6>
                        @if(!empty($approval['catatan']))
                            <p class="text-muted small mt-2 fst-italic">"{{ $approval['catatan'] }}"</p>
                        @endif
                    @endif
                </div>
            </div>
            @endif

            {{-- Back button --}}
            <div class="mt-3">
                <a href="{{ route('cuti.my-approvals') }}" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar Approval
                </a>
            </div>
        </div>
    </div>
</div>
@endsection