@extends('layouts.admin')

@section('title', 'Jadwal Pegawai')

@section('content')
<h1>Jadwal Pegawai</h1>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Filter & Upload Batch -->
<div class="card mb-4">
    <div class="card-header bg-primary text-white">Filter & Upload Jadwal</div>
    <div class="card-body">
        <!-- Filter -->
        <form method="GET" class="row g-3 align-items-end mb-4">
            <div class="col-md-3">
                <label class="form-label">Unit</label>
                <select name="id_unit" class="form-select">
                    <option value="">Semua Unit</option>
                    @foreach($units as $u)
                        <option value="{{ $u['id_unit'] }}" {{ $idUnit == $u['id_unit'] ? 'selected' : '' }}>
                            {{ $u['nama_unit'] }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Bulan</label>
                <input type="number" name="bulan" value="{{ $bulan }}" class="form-control" min="1" max="12">
            </div>
            <div class="col-md-2">
                <label class="form-label">Tahun</label>
                <input type="number" name="tahun" value="{{ $tahun }}" class="form-control">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
            <div class="col-md-3 text-end">
                <a href="{{ route('jadwal.create') }}" class="btn btn-success">+ Tambah Jadwal</a>
            </div>
        </form>

        <!-- Upload Batch -->
        <div class="card card-body bg-light">
            <h6 class="card-title">Upload Batch Jadwal (JSON)</h6>
            <form action="{{ route('jadwal.batch') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <textarea name="jadwal" class="form-control" rows="6" placeholder='[{"id_pegawai":1,"tanggal":"2026-05-01","id_shift":2}, {"id_pegawai":1,"tanggal":"2026-05-02","id_shift":2}]'></textarea>
                    <small class="text-muted">Masukkan array JSON berisi id_pegawai, tanggal, id_shift.</small>
                </div>
                <button type="submit" class="btn btn-success">Simpan Batch</button>
            </form>
        </div>
    </div>
</div>

<!-- Tabel Jadwal -->
<div class="card">
    <div class="card-header bg-secondary text-white">Data Jadwal</div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pegawai</th>
                    <th>Tanggal</th>
                    <th>Shift</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $no = 1; @endphp
                @forelse($jadwal as $j)
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $j['id_pegawai'] ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($j['tanggal'])->format('d M Y') }}</td>
                    <td>{{ $j['shift']['nama_shift'] ?? '-' }} ({{ $j['shift']['kode_shift'] ?? '' }})</td>
                    <td>
                        <form action="{{ route('jadwal.destroy') }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <input type="hidden" name="id_pegawai" value="{{ $j['id_pegawai'] }}">
                            <input type="hidden" name="tanggal" value="{{ $j['tanggal'] }}">
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus jadwal ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data jadwal.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- JSON Debug -->
<hr>
<h4>JSON Response</h4>
<pre>{{ json_encode($jadwal, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
@endsection