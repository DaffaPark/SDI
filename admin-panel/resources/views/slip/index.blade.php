@extends('layouts.admin')
@section('title', 'Slip Gaji')
@section('content')
<h1>Slip Gaji</h1>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Filter & Upload Batch -->
<div class="card mb-4">
    <div class="card-header bg-primary text-white">Filter & Upload</div>
    <div class="card-body">
        <!-- Filter -->
        <form method="GET" class="row g-3 align-items-end mb-4">
            <div class="col-md-3">
                <label>ID Pegawai</label>
                <input type="number" name="id_pegawai" value="{{ $idPegawai }}" class="form-control" placeholder="ID Pegawai">
            </div>
            <div class="col-md-3">
                <label>Tahun</label>
                <input type="number" name="tahun" value="{{ $tahun }}" class="form-control" placeholder="Tahun">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Lihat</button>
            </div>
        </form>

        <!-- Upload Batch -->
        <div class="card card-body bg-light">
            <h6 class="card-title">Upload Batch (JSON)</h6>
            <form action="{{ route('slip.batch') }}" method="POST">
                @csrf
                <textarea name="slip" class="form-control mb-3" rows="6" placeholder='[{"no_rek":"123","tahun":2026,"bulan":1,"gaji_pokok":5000000,...}]'></textarea>
                <button type="submit" class="btn btn-success">Upload</button>
            </form>
        </div>
    </div>
</div>

<!-- Form Tambah Single -->
<div class="card mb-4">
    <div class="card-header bg-success text-white">Tambah Slip Gaji</div>
    <div class="card-body">
        <form action="{{ route('slip.store') }}" method="POST" class="row g-3">
            @csrf
            <div class="col-md-4">
                <label>No Rekening</label>
                <input type="text" name="no_rek" class="form-control" required>
            </div>
            <div class="col-md-2">
                <label>Tahun</label>
                <input type="number" name="tahun" class="form-control" value="{{ date('Y') }}" required>
            </div>
            <div class="col-md-2">
                <label>Bulan</label>
                <input type="number" name="bulan" class="form-control" min="1" max="12" required>
            </div>
            <div class="col-md-4">
                <label>Gaji Pokok</label>
                <input type="number" name="gaji_pokok" class="form-control" step="0.01" value="0">
            </div>
            <div class="col-md-2">
                <label>Tj. Jabatan</label>
                <input type="number" name="tj_jabatan" class="form-control" step="0.01" value="0">
            </div>
            <div class="col-md-2">
                <label>Tj. Istri/Suami</label>
                <input type="number" name="tj_istri_suami" class="form-control" step="0.01" value="0">
            </div>
            <div class="col-md-2">
                <label>Tj. Anak</label>
                <input type="number" name="tj_anak" class="form-control" step="0.01" value="0">
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-success">Simpan Slip</button>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Data -->
<div class="card">
    <div class="card-header bg-secondary text-white">Data Slip Gaji</div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Bulan</th>
                    <th class="text-end">Pendapatan</th>
                    <th class="text-end">Potongan</th>
                    <th class="text-end">Gaji Bersih</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($slip as $s)
                @php
                    $pendapatan = ($s['gaji_pokok'] ?? 0) + ($s['tj_jabatan'] ?? 0) + ($s['tj_istri_suami'] ?? 0) 
                                + ($s['tj_anak'] ?? 0) + ($s['tkpp'] ?? 0) + ($s['tj_fungsional'] ?? 0) 
                                + ($s['tj_beras'] ?? 0);
                    $potongan = ($s['kop_simp_wajib'] ?? 0) + ($s['bank'] ?? 0) + ($s['piutang_umum'] ?? 0) 
                              + ($s['baju_kain'] ?? 0) + ($s['obat'] ?? 0) + ($s['lab'] ?? 0) 
                              + ($s['zakat'] ?? 0) + ($s['absen'] ?? 0) + ($s['angsuran_pinjaman_kop'] ?? 0) 
                              + ($s['sumbangan'] ?? 0) + ($s['lainnya'] ?? 0) + ($s['radiologi'] ?? 0) 
                              + ($s['jht_jp_bpjs'] ?? 0) + ($s['lain_lain'] ?? 0);
                    $bersih = $pendapatan - $potongan;
                @endphp
                <tr>
                    <td>{{ \Carbon\Carbon::createFromDate($s['tahun'] ?? date('Y'), $s['bulan'] ?? 1, 1)->format('F Y') }}</td>
                    <td class="text-end">Rp {{ number_format($pendapatan, 0, ',', '.') }}</td>
                    <td class="text-end">Rp {{ number_format($potongan, 0, ',', '.') }}</td>
                    <td class="text-end"><strong>Rp {{ number_format($bersih, 0, ',', '.') }}</strong></td>
                    <td>
                        <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#detailModal{{ $loop->index }}">
                            Detail
                        </button>

                        <!-- Modal Detail -->
                        <div class="modal fade" id="detailModal{{ $loop->index }}" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title">Slip Gaji {{ \Carbon\Carbon::createFromDate($s['tahun'] ?? date('Y'), $s['bulan'] ?? 1, 1)->format('F Y') }}</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <table class="table table-sm">
                                            <tr><th colspan="2" class="bg-light">Pendapatan</th></tr>
                                            <tr><td>Gaji Pokok</td><td class="text-end">Rp {{ number_format($s['gaji_pokok'] ?? 0, 0, ',', '.') }}</td></tr>
                                            <tr><td>Tunjangan Jabatan</td><td class="text-end">Rp {{ number_format($s['tj_jabatan'] ?? 0, 0, ',', '.') }}</td></tr>
                                            <tr><td>Tunjangan Istri/Suami</td><td class="text-end">Rp {{ number_format($s['tj_istri_suami'] ?? 0, 0, ',', '.') }}</td></tr>
                                            <tr><td>Tunjangan Anak</td><td class="text-end">Rp {{ number_format($s['tj_anak'] ?? 0, 0, ',', '.') }}</td></tr>
                                            <tr><td>TKPP</td><td class="text-end">Rp {{ number_format($s['tkpp'] ?? 0, 0, ',', '.') }}</td></tr>
                                            <tr><td>Tunjangan Fungsional</td><td class="text-end">Rp {{ number_format($s['tj_fungsional'] ?? 0, 0, ',', '.') }}</td></tr>
                                            <tr><td>Tunjangan Beras</td><td class="text-end">Rp {{ number_format($s['tj_beras'] ?? 0, 0, ',', '.') }}</td></tr>
                                            <tr><th colspan="2" class="bg-light">Potongan</th></tr>
                                            <tr><td>Koperasi Simpanan Wajib</td><td class="text-end">Rp {{ number_format($s['kop_simp_wajib'] ?? 0, 0, ',', '.') }}</td></tr>
                                            <tr><td>Bank</td><td class="text-end">Rp {{ number_format($s['bank'] ?? 0, 0, ',', '.') }}</td></tr>
                                            <tr><td>Piutang Umum</td><td class="text-end">Rp {{ number_format($s['piutang_umum'] ?? 0, 0, ',', '.') }}</td></tr>
                                            <tr><td>Baju Dinas</td><td class="text-end">Rp {{ number_format($s['baju_kain'] ?? 0, 0, ',', '.') }}</td></tr>
                                            <tr><td>Obat</td><td class="text-end">Rp {{ number_format($s['obat'] ?? 0, 0, ',', '.') }}</td></tr>
                                            <tr><td>Lab</td><td class="text-end">Rp {{ number_format($s['lab'] ?? 0, 0, ',', '.') }}</td></tr>
                                            <tr><td>Zakat</td><td class="text-end">Rp {{ number_format($s['zakat'] ?? 0, 0, ',', '.') }}</td></tr>
                                            <tr><td>Absen</td><td class="text-end">Rp {{ number_format($s['absen'] ?? 0, 0, ',', '.') }}</td></tr>
                                            <tr><td>Angsuran Koperasi</td><td class="text-end">Rp {{ number_format($s['angsuran_pinjaman_kop'] ?? 0, 0, ',', '.') }}</td></tr>
                                            <tr><td>Sumbangan</td><td class="text-end">Rp {{ number_format($s['sumbangan'] ?? 0, 0, ',', '.') }}</td></tr>
                                            <tr><td>Lainnya</td><td class="text-end">Rp {{ number_format($s['lainnya'] ?? 0, 0, ',', '.') }}</td></tr>
                                            <tr><td>Radiologi</td><td class="text-end">Rp {{ number_format($s['radiologi'] ?? 0, 0, ',', '.') }}</td></tr>
                                            <tr><td>JHT JP BPJS</td><td class="text-end">Rp {{ number_format($s['jht_jp_bpjs'] ?? 0, 0, ',', '.') }}</td></tr>
                                            <tr><td>Lain-lain</td><td class="text-end">Rp {{ number_format($s['lain_lain'] ?? 0, 0, ',', '.') }}</td></tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center">Tidak ada data slip gaji.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection