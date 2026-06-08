@extends('karyawan.layout')

@section('title', 'Ajukan Cuti')

@push('styles')
<style>
    .page-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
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

    .card {
        background: white;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #475569;
        margin-bottom: 8px;
    }

    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .form-control:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .form-control::placeholder {
        color: #cbd5e1;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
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

    .alert-danger {
        background-color: #fef2f2;
        border: 1px solid #fee2e2;
        color: #991b1b;
    }

    .alert-warning {
        background-color: #fffbeb;
        border: 1px solid #fde68a;
        color: #92400e;
    }

    .alert i {
        font-size: 18px;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .form-section {
        margin-bottom: 30px;
    }

    .form-section h3 {
        font-size: 16px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-section h3 i {
        color: #2563eb;
    }

    .button-group {
        display: flex;
        gap: 12px;
        margin-top: 30px;
    }

    .btn {
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .btn-primary {
        background-color: #2563eb;
        color: white;
    }

    .btn-primary:hover {
        background-color: #1d4ed8;
    }

    .btn-secondary {
        background-color: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
    }

    .btn-secondary:hover {
        background-color: #e2e8f0;
    }

    .info-box {
        background-color: #f0f9ff;
        border-left: 4px solid #0284c7;
        padding: 12px 16px;
        border-radius: 6px;
        margin-top: 12px;
        font-size: 13px;
        color: #0c4a6e;
    }

    .day-counter {
        font-size: 32px;
        font-weight: 800;
        color: #2563eb;
        text-align: center;
        padding: 20px;
        background-color: #f0f9ff;
        border-radius: 8px;
        margin-top: 16px;
    }

    .grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    @media (max-width: 768px) {
        .form-row, .grid-2 {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

<div class="page-head">
    <div>
        <h1><i class="bi bi-calendar-check"></i> Ajukan Cuti</h1>
    </div>
    <a href="{{ route('cuti.my-requests') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div>
            <strong>Terjadi Kesalahan:</strong>
            <ul style="margin-top: 8px; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

<div class="card">
    <div class="alert alert-warning">
        <i class="bi bi-info-circle-fill"></i>
        <div>
            <strong>Perhatian:</strong> Pengajuan cuti harus disetujui oleh atasan Anda hingga mencapai SDI. Proses approval biasanya memakan waktu 2-3 hari kerja.
        </div>
    </div>

    <form action="{{ route('cuti.store') }}" method="POST" id="cutiForm">
        @csrf

        <!-- Jenis Cuti Section -->
        <div class="form-section">
            <h3><i class="bi bi-collection"></i> Pilih Jenis Cuti</h3>
            
            <div class="form-group">
                <label class="form-label">Jenis Cuti <span style="color: #ef4444;">*</span></label>
                <select name="jenis" class="form-control @error('jenis') is-invalid @enderror" required onchange="updateKategori()">
                    <option value="">-- Pilih Jenis Cuti --</option>
                    <option value="CUTI" {{ old('jenis') == 'CUTI' ? 'selected' : '' }}>Cuti Tahunan/Besar</option>
                    <option value="IZIN" {{ old('jenis') == 'IZIN' ? 'selected' : '' }}>Izin</option>
                    <option value="SAKIT" {{ old('jenis') == 'SAKIT' ? 'selected' : '' }}>Sakit</option>
                    <option value="SKORSING" {{ old('jenis') == 'SKORSING' ? 'selected' : '' }}>Skorsing</option>
                </select>
                @error('jenis')
                    <span style="color: #ef4444; font-size: 12px;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Kategori Cuti</label>
                <select name="id_kategori" class="form-control">
                    <option value="">-- Pilih Kategori --</option>
                    @if (!empty($kategoris) && is_array($kategoris))
                        @foreach ($kategoris as $kat)
                            @php
                                $katId = $kat['id_kategori'] ?? $kat['id'] ?? null;
                                $katNama = $kat['nama_kategori'] ?? $kat['nama'] ?? '-';
                            @endphp
                            @if ($katId)
                                <option value="{{ $katId }}" 
                                    {{ old('id_kategori') == $katId ? 'selected' : '' }}>
                                    {{ $katNama }}
                                </option>
                            @endif
                        @endforeach
                    @endif
                </select>
            </div>
        </div>

        <!-- Tanggal Cuti Section -->
        <div class="form-section">
            <h3><i class="bi bi-calendar3"></i> Tanggal Cuti</h3>
            
            <div class="grid-2">
                <div>
                    <div class="form-group">
                        <label class="form-label">Tanggal Mulai <span style="color: #ef4444;">*</span></label>
                        <input type="date" name="tanggal_mulai" class="form-control @error('tanggal_mulai') is-invalid @enderror"
                            value="{{ old('tanggal_mulai') }}" required onchange="calculateDays()">
                        @error('tanggal_mulai')
                            <span style="color: #ef4444; font-size: 12px;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div>
                    <div class="form-group">
                        <label class="form-label">Tanggal Selesai <span style="color: #ef4444;">*</span></label>
                        <input type="date" name="tanggal_selesai" class="form-control @error('tanggal_selesai') is-invalid @enderror"
                            value="{{ old('tanggal_selesai') }}" required onchange="calculateDays()">
                        @error('tanggal_selesai')
                            <span style="color: #ef4444; font-size: 12px;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="day-counter">
                <div id="dayCount" style="font-size: 48px;">0</div>
                <div style="font-size: 14px; margin-top: 8px; color: #1e293b;">Hari Cuti</div>
            </div>
        </div>

        <!-- Keterangan Section -->
        <div class="form-section">
            <h3><i class="bi bi-chat-dots"></i> Keterangan</h3>
            
            <div class="form-group">
                <label class="form-label">Alasan / Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="4" placeholder="Jelaskan alasan pengajuan cuti Anda"
                    style="resize: vertical;">{{ old('keterangan') }}</textarea>
                <div class="info-box">
                    <i class="bi bi-info-circle"></i> Berikan keterangan yang jelas untuk membantu proses approval
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="button-group">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle"></i> Ajukan Cuti
            </button>
            <a href="{{ route('cuti.my-requests') }}" class="btn btn-secondary">
                <i class="bi bi-x-circle"></i> Batal
            </a>
        </div>
    </form>
</div>

@endsection

@push('scripts')
<script>
function calculateDays() {
    const start = document.querySelector('input[name="tanggal_mulai"]').value;
    const end = document.querySelector('input[name="tanggal_selesai"]').value;

    if (start && end) {
        const startDate = new Date(start);
        const endDate = new Date(end);
        const days = Math.floor((endDate - startDate) / (1000 * 60 * 60 * 24)) + 1;
        document.getElementById('dayCount').textContent = Math.max(0, days);
    } else {
        document.getElementById('dayCount').textContent = '0';
    }
}

function updateKategori() {
    // Logika untuk update kategori berdasarkan jenis cuti bisa ditambahkan di sini
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    calculateDays();
});
</script>
@endpush
