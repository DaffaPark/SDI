@extends('karyawan.layout')

@section('title', 'Pengambilan Cuti')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0 fw-bold">
                <i class="bi bi-calendar2-check me-2 text-success"></i>Pengambilan Cuti
            </h4>
            <p class="text-muted small mb-0 mt-1">
                Catat pengambilan cuti bertahap (satu hari per pengambilan)
            </p>
        </div>
        <a href="{{ route('cuti.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @php
        $idPegawai = session('id_pegawai');
        $namaPegawai = session('nama') ?? 'Karyawan';
        $nik = session('nik') ?? '-';
        $jabatan = session('jabatan') ?? '-';
        $unit = session('unit') ?? '-';
        $sisaCuti = $sisaCuti ?? 0;

        $pengajuanDisetujui = [];
        $pengajuanProses = [];
        if (!empty($pengajuanList)) {
            foreach ($pengajuanList as $p) {
                $status = $p['StatusKeseluruhan'] ?? $p['status_keseluruhan'] ?? '';
                $sisa = $p['SisaCuti'] ?? $p['sisa_cuti'] ?? 0;
                if ($status == 'disetujui' && $sisa > 0) {
                    $pengajuanDisetujui[] = $p;
                } elseif ($status != 'disetujui') {
                    $pengajuanProses[] = $p;
                }
            }
        }
    @endphp

    {{-- Info Card Pegawai --}}
    <div class="card border-0 shadow-sm mb-4" style="background: linear-gradient(135deg, #1e3a8a, #3b82f6);">
        <div class="card-body p-4 text-white">
            <div class="row align-items-center">
                <div class="col-auto">
                    <div class="rounded-circle bg-white bg-opacity-25 d-flex align-items-center justify-content-center"
                         style="width: 56px; height: 56px; font-size: 24px; font-weight: bold;">
                        {{ strtoupper(substr($namaPegawai, 0, 1)) }}
                    </div>
                </div>
                <div class="col">
                    <h5 class="mb-1 fw-bold">{{ $namaPegawai }}</h5>
                    <div class="small opacity-75">
                        <i class="bi bi-credit-card me-1"></i>NIK: {{ $nik }} &nbsp;|&nbsp;
                        <i class="bi bi-briefcase me-1"></i>{{ $jabatan }} &nbsp;|&nbsp;
                        <i class="bi bi-building me-1"></i>{{ $unit }}
                    </div>
                </div>
                <div class="col-auto text-end">
                    <div class="small opacity-75">Sisa Cuti Tahunan</div>
                    <div class="fs-3 fw-bold">{{ $sisaCuti }} <span class="fs-6">hari</span></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- LEFT: Daftar cuti yang bisa diambil --}}
        <div class="col-lg-7">
            @if(count($pengajuanDisetujui) > 0)
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 pt-3 pb-0">
                        <h6 class="fw-bold"><i class="bi bi-check-circle-fill text-success me-2"></i>Cuti Siap Diambil</h6>
                        <p class="text-muted small">Pengajuan yang telah mendapat semua persetujuan</p>
                    </div>
                    <div class="card-body">
                        @foreach($pengajuanDisetujui as $p)
                            @php
                                $jenis = ($p['JenisCuti'] ?? $p['jenis_cuti'] ?? '') == 'tahunan' ? 'Cuti Tahunan' : 'Cuti Besar';
                                $tglMulai = $p['TanggalMulai'] ?? $p['tanggal_mulai'] ?? null;
                                $tglSelesai = $p['TanggalSelesai'] ?? $p['tanggal_selesai'] ?? null;
                                $totalHari = $p['LamaHari'] ?? $p['lama_hari'] ?? 0;
                                $sisaHari = $p['SisaCuti'] ?? $p['sisa_cuti'] ?? 0;
                                $idPengajuan = $p['ID'] ?? $p['id'] ?? 0;
                            @endphp
                            <div class="border rounded p-3 mb-3">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <span class="badge bg-success bg-opacity-10 text-success">{{ $jenis }}</span>
                                        <span class="badge bg-secondary bg-opacity-10 ms-2">Sisa {{ $sisaHari }} hari</span>
                                    </div>
                                    <span class="badge bg-success">{{ $sisaHari }}/{{ $totalHari }} hari</span>
                                </div>
                                <div class="row small mb-3">
                                    <div class="col-6">
                                        <span class="text-muted">Periode</span><br>
                                        <strong>{{ \Carbon\Carbon::parse($tglMulai)->translatedFormat('d M Y') }} - {{ \Carbon\Carbon::parse($tglSelesai)->translatedFormat('d M Y') }}</strong>
                                    </div>
                                    <div class="col-6">
                                        <div class="progress" style="height: 6px;">
                                            @php $persen = ($totalHari > 0) ? (($totalHari - $sisaHari) / $totalHari) * 100 : 0; @endphp
                                            <div class="progress-bar bg-success" style="width: {{ $persen }}%"></div>
                                        </div>
                                    </div>
                                </div>
                                <button class="btn btn-success btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalPengambilan"
                                        data-id="{{ $idPengajuan }}"
                                        data-jenis="{{ $jenis }}"
                                        data-tgl-mulai="{{ $tglMulai }}"
                                        data-tgl-selesai="{{ $tglSelesai }}"
                                        data-sisa="{{ $sisaHari }}">
                                    <i class="bi bi-calendar-plus me-1"></i>Catat Pengambilan
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-calendar-x fs-1 text-muted"></i>
                        <p class="mt-3 text-muted">Belum ada cuti yang siap diambil.<br>Silakan ajukan cuti terlebih dahulu.</p>
                        <a href="{{ route('cuti.index') }}" class="btn btn-primary btn-sm">Ajukan Cuti</a>
                    </div>
                </div>
            @endif

            @if(count($pengajuanProses) > 0)
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pt-3 pb-0">
                        <h6 class="fw-bold"><i class="bi bi-hourglass-split text-warning me-2"></i>Sedang Diproses</h6>
                        <p class="text-muted small">Menunggu persetujuan atasan</p>
                    </div>
                    <div class="card-body">
                        @foreach($pengajuanProses as $p)
                            @php
                                $jenis = ($p['JenisCuti'] ?? $p['jenis_cuti'] ?? '') == 'tahunan' ? 'Cuti Tahunan' : 'Cuti Besar';
                                $tglMulai = $p['TanggalMulai'] ?? $p['tanggal_mulai'] ?? null;
                            @endphp
                            <div class="border-start border-3 border-warning ps-3 mb-2 py-1">
                                <div>{{ $jenis }}</div>
                                <small class="text-muted">{{ \Carbon\Carbon::parse($tglMulai)->translatedFormat('d M Y') }}</small>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- RIGHT: Blangko dan Riwayat --}}
        <div class="col-lg-5">
            {{-- Blangko Pengambilan Cuti --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-3 pb-0">
                    <h6 class="fw-bold"><i class="bi bi-file-text me-2 text-primary"></i>Blangko Pengambilan Cuti</h6>
                    <p class="text-muted small">Sesuai dengan blangko RS Islam Banjarmasin</p>
                </div>
                <div class="card-body">
                    <div class="border rounded p-3 bg-light" style="font-family: 'Courier New', monospace; font-size: 13px;">
                        <div class="text-center fw-bold mb-2">
                            BLANGKO PENGAMBILAN CUTI BERTAHAP / CICILAN<br>
                            <small>KARYAWAN RS ISLAM BANJARMASIN</small>
                        </div>
                        <div class="border-top pt-2 mt-1">
                            <div class="row mb-1">
                                <div class="col-4">Nama</div>
                                <div class="col-8">: {{ $namaPegawai }}</div>
                            </div>
                            <div class="row mb-1">
                                <div class="col-4">NIK</div>
                                <div class="col-8">: {{ $nik }}</div>
                            </div>
                            <div class="row mb-1">
                                <div class="col-4">Bag/Jab</div>
                                <div class="col-8">: {{ $jabatan }}</div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-4">Untuk Cuti</div>
                                <div class="col-8">: [ ] Tahunan &nbsp; [ ] Besar</div>
                            </div>
                            <div class="border-top pt-2">
                                <div class="row mb-1">
                                    <div class="col-6">Jumlah mau diambil</div>
                                    <div class="col-6">: ........ hari</div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-6">Jumlah telah diambil</div>
                                    <div class="col-6">: ........ hari</div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-6">Sisa Cuti</div>
                                    <div class="col-6">: ........ hari</div>
                                </div>
                            </div>
                            <div class="border-top mt-3 pt-2 text-center">
                                <div class="row">
                                    <div class="col-6">Ka. Unit</div>
                                    <div class="col-6">Pemohon</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @if(count($pengajuanDisetujui) > 0)
                        <button class="btn btn-outline-primary btn-sm w-100 mt-3" onclick="window.print()">
                            <i class="bi bi-printer me-1"></i>Cetak Blangko
                        </button>
                    @endif
                </div>
            </div>

            {{-- Riwayat Pengambilan --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-3 pb-0">
                    <h6 class="fw-bold"><i class="bi bi-clock-history me-2 text-secondary"></i>Riwayat Pengambilan</h6>
                </div>
                <div class="card-body">
                    @forelse($riwayatPengambilan as $r)
                        @php
                            $tgl = $r['TanggalCuti'] ?? $r['tanggal_cuti'] ?? null;
                            $status = $r['Status'] ?? $r['status'] ?? 'pending';
                            $badge = match($status) {
                                'disetujui' => 'success',
                                'ditolak' => 'danger',
                                default => 'warning'
                            };
                        @endphp
                        <div class="d-flex align-items-center gap-2 mb-2 pb-2 border-bottom">
                            <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0"
                                 style="width: 32px; height: 32px;">
                                <i class="bi bi-calendar-check text-primary"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-medium">{{ \Carbon\Carbon::parse($tgl)->translatedFormat('d M Y') }}</div>
                                <div class="text-muted small">Status: <span class="badge bg-{{ $badge }}">{{ ucfirst($status) }}</span></div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-3 text-muted">
                            <i class="bi bi-inbox"></i>
                            <div class="small">Belum ada riwayat pengambilan</div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Pengambilan Cuti --}}
<div class="modal fade" id="modalPengambilan" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 bg-light">
                <h5 class="modal-title fw-bold"><i class="bi bi-calendar-plus me-2 text-success"></i>Catat Pengambilan Cuti</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('cuti.pengambilan.store') }}" method="POST">
                @csrf
                <input type="hidden" name="id_pengajuan_cuti" id="input-id-pengajuan">
                <input type="hidden" name="id_pegawai" value="{{ session('id_pegawai') }}">
                <div class="modal-body">
                    <div class="alert alert-info small">
                        <div><strong>Jenis Cuti:</strong> <span id="modal-jenis"></span></div>
                        <div><strong>Periode:</strong> <span id="modal-periode"></span></div>
                        <div><strong>Sisa hari:</strong> <span id="modal-sisa"></span> hari</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Cuti <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_cuti" id="tanggal-cuti" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <input type="text" name="keterangan" class="form-control" placeholder="Opsional">
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan Pengambilan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    const modal = document.getElementById('modalPengambilan');
    modal.addEventListener('show.bs.modal', function(event) {
        const btn = event.relatedTarget;
        document.getElementById('input-id-pengajuan').value = btn.dataset.id;
        document.getElementById('modal-jenis').textContent = btn.dataset.jenis;
        document.getElementById('modal-sisa').textContent = btn.dataset.sisa;
        const tglMulai = btn.dataset.tglMulai;
        const tglSelesai = btn.dataset.tglSelesai;
        document.getElementById('modal-periode').innerHTML = formatDate(tglMulai) + ' — ' + formatDate(tglSelesai);
        const tanggalInput = document.getElementById('tanggal-cuti');
        tanggalInput.min = tglMulai;
        tanggalInput.max = tglSelesai;
    });

    function formatDate(dateStr) {
        if (!dateStr) return '-';
        const d = new Date(dateStr);
        return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
    }
</script>
@endpush

@push('styles')
<style>
    @media print {
        .btn, nav, .alert, #modalPengambilan { display: none !important; }
        .card { box-shadow: none !important; border: 1px solid #ddd !important; }
    }
</style>
@endpush