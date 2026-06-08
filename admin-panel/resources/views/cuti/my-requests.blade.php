@extends('karyawan.layout')

@section('title', 'Pengajuan Cuti Saya')

@push('styles')
<style>
    .page-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        flex-wrap: wrap;
        gap: 16px;
    }

    .page-head h1 {
        font-size: 28px;
        font-weight: 800;
        margin: 0;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .page-head h1 i {
        color: #2563eb;
    }

    .btn-primary {
        background-color: #2563eb;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        border: none;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .btn-primary:hover {
        background-color: #1d4ed8;
    }

    .alert {
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .alert-success {
        background-color: #ecfdf5;
        border: 1px solid #d1fae5;
        color: #047857;
    }

    .alert-info {
        background-color: #f0f9ff;
        border: 1px solid #bae6fd;
        color: #0c4a6e;
    }

    .card {
        background: white;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        margin-bottom: 16px;
        overflow: hidden;
        transition: box-shadow 0.2s;
    }

    .card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .card-header {
        padding: 16px 20px;
        background-color: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .card-header h3 {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: #1e293b;
    }

    .badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .badge-pending {
        background-color: #fef3c7;
        color: #92400e;
    }

    .badge-approved {
        background-color: #d1fae5;
        color: #065f46;
    }

    .badge-rejected {
        background-color: #fee2e2;
        color: #991b1b;
    }

    .card-body {
        padding: 20px;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 16px;
    }

    .info-item {
        display: flex;
        flex-direction: column;
    }

    .info-label {
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        color: #64748b;
        margin-bottom: 4px;
    }

    .info-value {
        font-size: 14px;
        color: #1e293b;
        font-weight: 500;
    }

    .approval-chain {
        margin-top: 16px;
        padding-top: 16px;
        border-top: 1px solid #e2e8f0;
    }

    .approval-chain h4 {
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        color: #64748b;
        margin: 0 0 12px 0;
    }

    .approval-step {
        display: flex;
        align-items: flex-start;
        margin-bottom: 12px;
        font-size: 13px;
    }

    .approval-step-number {
        min-width: 28px;
        height: 28px;
        border-radius: 50%;
        background-color: #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        margin-right: 12px;
        flex-shrink: 0;
    }

    .approval-step.completed .approval-step-number {
        background-color: #d1fae5;
        color: #065f46;
    }

    .approval-step.rejected .approval-step-number {
        background-color: #fee2e2;
        color: #991b1b;
    }

    .approval-info {
        flex: 1;
    }

    .approval-step-text {
        color: #1e293b;
        font-weight: 500;
    }

    .approval-step-time {
        color: #64748b;
        font-size: 12px;
        margin-top: 4px;
    }

    .card-footer {
        padding: 16px 20px;
        background-color: #f8fafc;
        border-top: 1px solid #e2e8f0;
        display: flex;
        gap: 8px;
    }

    .btn-small {
        padding: 8px 12px;
        border-radius: 6px;
        border: 1px solid #cbd5e1;
        background-color: white;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-small:hover {
        background-color: #f1f5f9;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #64748b;
    }

    .empty-state i {
        font-size: 64px;
        color: #cbd5e1;
        margin-bottom: 16px;
    }

    .empty-state h3 {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin: 16px 0 8px;
    }

    .empty-state p {
        margin: 0 0 24px 0;
    }
</style>
@endpush

@section('content')

<div class="page-head">
    <div>
        <h1><i class="bi bi-file-earmark-text"></i> Pengajuan Cuti Saya</h1>
    </div>
    <a href="{{ route('cuti.index') }}" class="btn-primary">
        <i class="bi bi-plus-circle"></i> Ajukan Cuti Baru
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success">
        <i class="bi bi-check-circle-fill"></i>
        <div>{{ session('success') }}</div>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div>{{ session('error') }}</div>
    </div>
@endif

@if (is_array($pengajuan) && count($pengajuan) > 0)
    @foreach ($pengajuan as $p)
        <div class="card">
            <div class="card-header">
                <div>
                    <h3>
                        {{ ucfirst(strtolower($p['jenis'] ?? 'CUTI')) }}
                        @if ($p['kategori'] ?? false)
                            - {{ $p['kategori']['nama_kategori'] ?? '' }}
                        @endif
                    </h3>
                </div>
                <div class="badge 
                    @if (($p['status'] ?? 1) == 1)
                        badge-pending
                    @elseif (($p['status'] ?? 1) == 2)
                        badge-approved
                    @else
                        badge-rejected
                    @endif
                ">
                    @if (($p['status'] ?? 1) == 1)
                        Menunggu Approval
                    @elseif (($p['status'] ?? 1) == 2)
                        Disetujui
                    @else
                        Ditolak/Dibatalkan
                    @endif
                </div>
            </div>

            <div class="card-body">
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Tanggal Mulai</div>
                        <div class="info-value">
                            {{ \Carbon\Carbon::parse($p['tanggal_mulai'] ?? $p['tanggal'] ?? now())->format('d M Y') }}
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">Tanggal Selesai</div>
                        <div class="info-value">
                            {{ \Carbon\Carbon::parse($p['tanggal_selesai'] ?? $p['tanggal'] ?? now())->format('d M Y') }}
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">Total Hari</div>
                        <div class="info-value">{{ $p['total_hari'] ?? '1' }} Hari</div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">Dibuat Tanggal</div>
                        <div class="info-value">
                            {{ \Carbon\Carbon::parse($p['dibuat'] ?? $p['created_at'] ?? now())->format('d M Y H:i') }}
                        </div>
                    </div>
                </div>

                @if ($p['keterangan'] ?? false)
                    <div style="margin-top: 12px;">
                        <div class="info-label">Keterangan</div>
                        <div class="info-value" style="margin-top: 4px;">{{ $p['keterangan'] }}</div>
                    </div>
                @endif

                <!-- Approval Chain -->
                @if ($p['approvals'] ?? false)
                    <div class="approval-chain">
                        <h4>Status Approval</h4>
                        @foreach ($p['approvals'] as $idx => $approval)
                            <div class="approval-step 
                                @if (($approval['keputusan'] ?? 'PENDING') == 'DISETUJUI')
                                    completed
                                @elseif (($approval['keputusan'] ?? 'PENDING') == 'DITOLAK')
                                    rejected
                                @endif
                            ">
                                <div class="approval-step-number">{{ $idx + 1 }}</div>
                                <div class="approval-info">
                                    <div class="approval-step-text">
                                        {{ ucfirst(strtolower($approval['peran_approver'] ?? 'Approver')) }}
                                        @if (($approval['keputusan'] ?? 'PENDING') == 'DISETUJUI')
                                            <strong style="color: #065f46;">✓ Disetujui</strong>
                                        @elseif (($approval['keputusan'] ?? 'PENDING') == 'DITOLAK')
                                            <strong style="color: #991b1b;">✗ Ditolak</strong>
                                        @else
                                            <strong style="color: #b45309;">⏳ Menunggu</strong>
                                        @endif
                                    </div>
                                    @if ($approval['tanggal_keputusan'] ?? false)
                                        <div class="approval-step-time">
                                            {{ \Carbon\Carbon::parse($approval['tanggal_keputusan'])->format('d M Y H:i') }}
                                        </div>
                                    @endif
                                    @if ($approval['catatan'] ?? false)
                                        <div class="approval-step-time" style="color: #64748b; margin-top: 4px; font-style: italic;">
                                            "{{ $approval['catatan'] }}"
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            @if (($p['status'] ?? 1) == 2)
                <div class="card-footer">
                    <a href="#" class="btn-small">
                        <i class="bi bi-download"></i> Unduh Surat
                    </a>
                </div>
            @endif
        </div>
    @endforeach
@else
    <div class="card">
        <div class="empty-state">
            <div><i class="bi bi-inbox"></i></div>
            <h3>Belum Ada Pengajuan</h3>
            <p>Anda belum membuat pengajuan cuti. Mulai dengan mengajukan pengajuan baru.</p>
            <a href="{{ route('cuti.index') }}" class="btn-primary">
                <i class="bi bi-plus-circle"></i> Ajukan Cuti
            </a>
        </div>
    </div>
@endif

@endsection
