@extends('karyawan.layout')

@section('title', 'Pengajuan Cuti')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0"><i class="bi bi-calendar-plus me-2"></i>Form Pengajuan Cuti</h5>
        </div>
        <div class="card-body">
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('cuti.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Jenis Cuti</label>
                    <select name="jenis" class="form-select" required>
                        <option value="1">Cuti Tahunan (maksimal 12 hari)</option>
                        <option value="2">Cuti Besar (45 hari, perlu rincian)</option>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan (Alasan)</label>
                    <textarea name="keterangan" class="form-control" rows="3"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Atasan / Approver <span class="text-danger">*</span></label>
                    <select name="id_atasan" class="form-select" required>
                        <option value="">-- Pilih Atasan --</option>
                        @foreach($daftarAtasan as $id => $nama)
                            <option value="{{ $id }}" {{ $selectedAtasan == $id ? 'selected' : '' }}>{{ $nama }}</option>
                        @endforeach
                    </select>
                    <small class="form-text text-muted">Pilih atasan yang akan menyetujui cuti Anda</small>
                </div>

                <button type="submit" class="btn btn-primary">Ajukan Cuti</button>
                <a href="{{ route('karyawan.dashboard') }}" class="btn btn-secondary">Batal</a>
            </form>

            <hr class="my-4">
            <h6>Riwayat Pengajuan Cuti</h6>
            @if(!empty($myRequests) && count($myRequests) > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr><th>Periode</th><th>Jenis</th><th>Hari</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @foreach($myRequests as $p)
                            @php
                                $tglMulai = $p['TanggalMulai'] ?? $p['tanggal_mulai'] ?? '-';
                                $tglSelesai = $p['TanggalSelesai'] ?? $p['tanggal_selesai'] ?? '-';
                                $lamaHari = $p['LamaHari'] ?? $p['lama_hari'] ?? '-';
                                $jenisCuti = $p['JenisCuti'] ?? $p['jenis_cuti'] ?? '';
                                $status = $p['StatusKeseluruhan'] ?? $p['status_keseluruhan'] ?? 'pending';
                                
                                if ($jenisCuti == 'tahunan') {
                                    $jenisLabel = 'Tahunan';
                                } elseif ($jenisCuti == 'besar') {
                                    $jenisLabel = 'Besar';
                                } elseif (isset($p['jenis'])) {
                                    $jenisLabel = $p['jenis'] == 1 ? 'Tahunan' : ($p['jenis'] == 2 ? 'Besar' : '-');
                                } else {
                                    $jenisLabel = '-';
                                }
                                
                                $badge = $status == 'disetujui' ? 'success' : ($status == 'ditolak' ? 'danger' : 'warning');
                            @endphp
                            <tr>
                                <td>
                                    @if($tglMulai != '-')
                                        {{ \Carbon\Carbon::parse($tglMulai)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($tglSelesai)->format('d/m/Y') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $jenisLabel }}</td>
                                <td>{{ $lamaHari }}</td>
                                <td><span class="badge bg-{{ $badge }}">{{ ucfirst($status) }}</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted">Belum ada pengajuan.</p>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const jenis = document.querySelector('select[name="jenis"]');
    const tglMulai = document.querySelector('input[name="tanggal_mulai"]');
    const tglSelesai = document.querySelector('input[name="tanggal_selesai"]');
    const form = document.querySelector('form');

    function validateCutiBesar() {
        if (jenis.value == '2' && tglMulai.value && tglSelesai.value) {
            const days = (new Date(tglSelesai.value) - new Date(tglMulai.value)) / (1000*3600*24) + 1;
            if (days != 45) {
                alert('Cuti Besar harus berdurasi tepat 45 hari.');
                return false;
            }
        }
        return true;
    }

    form.addEventListener('submit', function(e) {
        if (!validateCutiBesar()) e.preventDefault();
    });
</script>
@endpush