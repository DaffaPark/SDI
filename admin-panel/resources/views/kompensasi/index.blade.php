@extends('layouts.admin')
@section('title', 'Kompensasi')
@section('content')
<h1>Data Kompensasi</h1>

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

<!-- Filter & Form Tambah -->
<div class="card mb-4">
    <div class="card-header bg-primary text-white">Filter & Input Data</div>
    <div class="card-body">
        <!-- Filter -->
        <form method="GET" class="row g-3 mb-4">
            <div class="col-md-2">
                <label class="form-label">Jenis Kompensasi</label>
                <select name="jenis" class="form-select">
                    @foreach(['remunerasi','snack','lembur','thr','jasa_langsung','jasa_pelayanan','jasa_lain'] as $j)
                    <option value="{{ $j }}" {{ $jenis == $j ? 'selected' : '' }}>{{ $j }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Cari Nama/NIK</label>
                <input type="text" name="cari" class="form-control" placeholder="Nama/NIK" value="{{ $cari ?? '' }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">ID Pegawai (opsional)</label>
                <input type="number" name="id_pegawai" class="form-control" placeholder="ID Pegawai" value="{{ $idPegawai ?? '' }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Tahun</label>
                <input type="number" name="tahun" class="form-control" placeholder="Tahun" value="{{ $tahun ?? '' }}">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </form>

        <!-- Form Tambah -->
        <div class="card card-body bg-light">
            <h6 class="card-title">Tambah Kompensasi Baru</h6>
            <form action="{{ route('kompensasi.store') }}?jenis={{ $jenis }}" method="POST" class="row g-3">
                @csrf
                <input type="hidden" name="jenis" value="{{ $jenis }}">
                <div class="col-md-2">
                    <label class="form-label">ID Pegawai</label>
                    <input type="number" name="id_pegawai" class="form-control" placeholder="ID Pegawai" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">No Rekening</label>
                    <input type="text" name="no_rek" class="form-control" placeholder="No Rek" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Tahun</label>
                    <input type="number" name="tahun" class="form-control" placeholder="Tahun" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Bulan</label>
                    <input type="number" name="bulan" class="form-control" placeholder="Bulan" min="1" max="12" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="jumlah" class="form-control" placeholder="Jumlah" step="0.01" required>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-success w-100">Tambah</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Tabel Data -->
<div class="card">
    <div class="card-header bg-secondary text-white">
        Data Kompensasi
    </div>
    <div class="card-body">
        @if($total > 0)
        <div class="d-flex justify-content-between mb-3">
            <div>Total: {{ $total }} data | Halaman {{ $halaman }} dari {{ $totalHalaman }}</div>
            @if($totalHalaman > 1)
            <nav>
                <ul class="pagination">
                    @for($i = 1; $i <= $totalHalaman; $i++)
                    <li class="page-item {{ $i == $halaman ? 'active' : '' }}">
                        <a class="page-link" href="{{ request()->fullUrlWithQuery(['halaman' => $i]) }}">{{ $i }}</a>
                    </li>
                    @endfor
                </ul>
            </nav>
            @endif
        </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Pegawai</th>
                        <th>Tahun</th>
                        <th>Bulan</th>
                        <th>Jumlah</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $d)
                    <tr>
                        <td>{{ $d['id_kompensasi'] }}</td>
                        <td>{{ $d['nama_pegawai'] ?? $d['id_pegawai'] }}</td>
                        <td>{{ $d['tahun'] }}</td>
                        <td>{{ $d['bulan'] }}</td>
                        <td class="text-end">Rp {{ number_format($d['jumlah'], 0, ',', '.') }}</td>
                        <td>{{ $d['keterangan'] ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center">Tidak ada data kompensasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection