@extends('layouts.admin')

@section('title', 'Pengajuan Cuti')

@section('content')
<h1>Pengajuan Cuti</h1>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<!-- Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="proses" {{ request('status') == 'proses' ? 'selected' : '' }}>Proses</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="batal" {{ request('status') == 'batal' ? 'selected' : '' }}>Batal</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="number" name="bulan" class="form-control" placeholder="Bulan" value="{{ request('bulan') }}">
            </div>
            <div class="col-md-2">
                <input type="number" name="tahun" class="form-control" placeholder="Tahun" value="{{ request('tahun') }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Pengajuan -->
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Pegawai</th>
            <th>Tanggal</th>
            <th>Jenis</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pengajuan as $p)
        <tr>
            <td>{{ $p['id_pengajuan'] }}</td>
            <td>{{ $p['pegawai']['nama_pegawai'] ?? $p['id_pegawai'] }}</td>
            <td>{{ \Carbon\Carbon::parse($p['tanggal'])->format('d M Y') }}</td>
            <td>{{ $p['kategori']['nama'] ?? '-' }}</td>
            <td>
                @if($p['status'] == 1) <span class="badge bg-warning">Proses</span>
                @elseif($p['status'] == 2) <span class="badge bg-success">Selesai</span>
                @else <span class="badge bg-secondary">Batal</span>
                @endif
            </td>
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
        <tr><td colspan="6" class="text-center">Tidak ada pengajuan cuti.</td></tr>
        @endforelse
    </tbody>
</table>

<!-- JSON Debug -->
<hr>
<h4>JSON Response</h4>
<pre>{{ json_encode($pengajuan, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
@endsection