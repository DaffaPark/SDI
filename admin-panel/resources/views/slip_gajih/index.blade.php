@extends('layouts.admin')
@section('title', 'Slip Gaji')
@section('content')
<h1>Slip Gaji</h1>
<form method="GET">
    <div class="row">
        <div class="col-md-2"><input type="number" name="id_pegawai" value="{{ $idPegawai }}" placeholder="ID Pegawai" class="form-control"></div>
        <div class="col-md-2"><input type="number" name="tahun" value="{{ $tahun }}" placeholder="Tahun" class="form-control"></div>
        <div class="col-md-2"><button class="btn btn-primary">Lihat</button></div>
    </div>
</form>

<hr>
<h4>Upload Batch</h4>
<form action="{{ route('slip.batch') }}" method="POST">
    @csrf
    <textarea name="slip" class="form-control mb-3" rows="10" placeholder='[{"no_rek":"123","tahun":2026,"bulan":1,"gaji_pokok":5000000,...}]'></textarea>
    <button class="btn btn-success">Upload</button>
</form>

<table class="table table-bordered mt-3">
    <thead><tr><th>ID</th><th>No Rek</th><th>Tahun</th><th>Bulan</th><th>Gaji Pokok</th><th>Total</th></tr></thead>
    <tbody>
        @forelse($slip as $s)
        <tr><td>{{ $s['id_slip_gaji'] }}</td><td>{{ $s['no_rek'] }}</td><td>{{ $s['tahun'] }}</td><td>{{ $s['bulan'] }}</td><td>{{ number_format($s['gaji_pokok']) }}</td><td>{{ number_format($s['gaji_bersih']) }}</td></tr>
        @empty
        <tr><td colspan="6">Tidak ada data.</td></tr>
        @endforelse
    </tbody>
</table>
<pre>{{ json_encode($slip, JSON_PRETTY_PRINT) }}</pre>
@endsection