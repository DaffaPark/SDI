@extends('layouts.admin')
@section('title', 'Pengajuan Cuti')
@section('content')
<h1>Pengajuan Cuti</h1>
<form method="GET">
    <div class="row">
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">Semua</option>
                <option value="proses" {{ request('status')=='proses'?"selected":"" }}>Proses</option>
                <option value="selesai" {{ request('status')=='selesai'?"selected":"" }}>Selesai</option>
                <option value="batal" {{ request('status')=='batal'?"selected":"" }}>Batal</option>
            </select>
        </div>
        <div class="col-md-2"><input type="number" name="bulan" value="{{ request('bulan') }}" placeholder="Bulan" class="form-control"></div>
        <div class="col-md-2"><input type="number" name="tahun" value="{{ request('tahun') }}" placeholder="Tahun" class="form-control"></div>
        <div class="col-md-2"><button class="btn btn-primary">Filter</button></div>
    </div>
</form>

<table class="table table-bordered mt-3">
    <thead><tr><th>ID</th><th>Pegawai</th><th>Tanggal</th><th>Jenis</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
        @forelse($pengajuan as $p)
        <tr>
            <td>{{ $p['id_pengajuan'] }}</td>
            <td>{{ $p['id_pegawai'] }}</td>
            <td>{{ $p['tanggal'] }}</td>
            <td>{{ $p['kategori']['nama'] ?? '-' }}</td>
            <td>{{ $p['status'] == 1 ? 'Proses' : ($p['status'] == 2 ? 'Selesai' : 'Batal') }}</td>
            <td>
                @if($p['status'] == 1)
                <form action="{{ route('cuti.setujui', $p['id_pengajuan']) }}" method="POST" class="d-inline">
                    @csrf @method('PUT')
                    <button class="btn btn-sm btn-success">Setujui</button>
                </form>
                <form action="{{ route('cuti.tolak', $p['id_pengajuan']) }}" method="POST" class="d-inline">
                    @csrf @method('PUT')
                    <button class="btn btn-sm btn-danger">Tolak</button>
                </form>
                @endif
            </td>
        </tr>
        @empty
        <tr><td colspan="6">Tidak ada pengajuan.</td></tr>
        @endforelse
    </tbody>
</table>
<pre>{{ json_encode($pengajuan, JSON_PRETTY_PRINT) }}</pre>
@endsection