@extends('layouts.admin')
@section('title', 'Kompensasi')
@section('content')
<h1>Kompensasi</h1>
<form method="GET" class="row g-3 mb-4">
    <div class="col-md-2">
        <select name="jenis" class="form-select">
            @foreach(['remunerasi','snack','lembur','thr','jasa_langsung','jasa_pelayanan','jasa_lain'] as $j)
            <option value="{{ $j }}" {{ $jenis == $j ? 'selected' : '' }}>{{ $j }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <input type="text" name="cari" class="form-control" placeholder="Cari Nama/NIK" value="{{ $cari ?? '' }}">
    </div>
    <div class="col-md-2">
        <input type="number" name="id_pegawai" class="form-control" placeholder="ID Pegawai (opsional)" value="{{ $idPegawai ?? '' }}">
    </div>
    <div class="col-md-2">
        <input type="number" name="tahun" class="form-control" placeholder="Tahun" value="{{ $tahun ?? '' }}">
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-primary">Filter</button>
    </div>
</form>

<!-- Form Tambah -->
<form action="{{ route('kompensasi.store') }}?jenis={{ $jenis }}" method="POST" class="row g-3 mb-4">
    @csrf
    <input type="hidden" name="jenis" value="{{ $jenis }}">
    <div class="col-md-2">
        <input type="number" name="id_pegawai" class="form-control" placeholder="ID Pegawai" required>
    </div>
    <div class="col-md-2">
        <input type="text" name="no_rek" class="form-control" placeholder="No Rekening" required>
    </div>
    <div class="col-md-2">
        <input type="number" name="tahun" class="form-control" placeholder="Tahun" required>
    </div>
    <div class="col-md-2">
        <input type="number" name="bulan" class="form-control" placeholder="Bulan" min="1" max="12" required>
    </div>
    <div class="col-md-2">
        <input type="number" name="jumlah" class="form-control" placeholder="Jumlah" step="0.01" required>
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-success">Tambah</button>
    </div>
</form>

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
            <td>{{ number_format($d['jumlah']) }}</td>
            <td>{{ $d['keterangan'] ?? '-' }}</td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center">Tidak ada data kompensasi.</td></tr>
        @endforelse
    </tbody>
</table>
<pre>{{ json_encode($data, JSON_PRETTY_PRINT) }}</pre>
@endsection