@extends('layouts.admin')
@section('title', 'Jadwal')
@section('content')
<h1>Jadwal</h1>
<form method="GET">
    <div class="row">
        <div class="col-md-3">
            <select name="id_unit" class="form-select">
                <option value="">Semua Unit</option>
                @foreach($units as $u)
                <option value="{{ $u['id_unit'] }}" {{ $idUnit == $u['id_unit'] ? 'selected' : '' }}>{{ $u['nama_unit'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2"><input type="number" name="bulan" value="{{ $bulan }}" placeholder="Bulan" class="form-control"></div>
        <div class="col-md-2"><input type="number" name="tahun" value="{{ $tahun }}" placeholder="Tahun" class="form-control"></div>
        <div class="col-md-2"><button class="btn btn-primary">Filter</button></div>
    </div>
</form>

<hr>
<h4>Upload Batch</h4>
<form action="{{ route('jadwal.batch') }}" method="POST">
    @csrf
    <textarea name="jadwal" class="form-control mb-3" rows="10" placeholder='[{"id_pegawai":1,"tanggal":"2026-05-01","id_shift":2}, ...]'></textarea>
    <button class="btn btn-success">Simpan Batch</button>
</form>

<hr>
<table class="table table-bordered">
    <thead><tr><th>Pegawai</th><th>Tanggal</th><th>Shift</th></tr></thead>
    <tbody>
        @forelse($jadwal as $j)
        <tr><td>{{ $j['id_pegawai'] }}</td><td>{{ $j['tanggal'] }}</td><td>{{ $j['shift']['nama_shift'] ?? '-' }}</td></tr>
        @empty
        <tr><td colspan="3">Tidak ada data.</td></tr>
        @endforelse
    </tbody>
</table>
<pre>{{ json_encode($jadwal, JSON_PRETTY_PRINT) }}</pre>
@endsection