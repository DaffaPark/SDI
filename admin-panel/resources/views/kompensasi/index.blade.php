@extends('layouts.admin')
@section('title', 'Kompensasi')
@section('content')
<h1>Kompensasi</h1>
<form method="GET">
    <div class="row">
        <div class="col-md-2">
            <select name="jenis" class="form-select">
                @foreach(['remunerasi','snack','lembur','thr','jasa_langsung','jasa_pelayanan','jasa_lain'] as $j)
                <option value="{{ $j }}" {{ $jenis==$j?'selected':'' }}>{{ $j }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2"><input type="number" name="id_pegawai" value="{{ $idPegawai }}" placeholder="ID Pegawai" class="form-control"></div>
        <div class="col-md-2"><input type="number" name="tahun" value="{{ $tahun }}" placeholder="Tahun" class="form-control"></div>
        <div class="col-md-2"><button class="btn btn-primary">Filter</button></div>
    </div>
</form>

<form action="{{ route('kompensasi.store') }}?jenis={{ $jenis }}" method="POST" class="mt-3">
    @csrf
    <div class="row">
        <div class="col-md-2"><input type="number" name="id_pegawai" placeholder="ID Pegawai" class="form-control" required></div>
        <div class="col-md-2"><input type="text" name="no_rek" placeholder="No Rek" class="form-control" required></div>
        <div class="col-md-2"><input type="number" name="tahun" placeholder="Tahun" class="form-control" required></div>
        <div class="col-md-2"><input type="number" name="bulan" placeholder="Bulan" class="form-control" required></div>
        <div class="col-md-2"><input type="number" name="jumlah" placeholder="Jumlah" class="form-control" required></div>
        <div class="col-md-2"><button class="btn btn-success">Tambah</button></div>
    </div>
</form>

<table class="table table-bordered mt-3">
    <thead><tr><th>ID</th><th>Pegawai</th><th>Tahun</th><th>Bulan</th><th>Jumlah</th></tr></thead>
    <tbody>
        @forelse($data as $d)
        <tr><td>{{ $d['id_kompensasi'] }}</td><td>{{ $d['id_pegawai'] }}</td><td>{{ $d['tahun'] }}</td><td>{{ $d['bulan'] }}</td><td>{{ number_format($d['jumlah']) }}</td></tr>
        @empty
        <tr><td colspan="5">Tidak ada data.</td></tr>
        @endforelse
    </tbody>
</table>
<pre>{{ json_encode($data, JSON_PRETTY_PRINT) }}</pre>
@endsection