@extends('layouts.admin')

@section('title', 'Data Absensi')

@section('content')
<h1>Data Absensi</h1>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif
<div class="col-md-2">
    <button type="button" class="btn btn-success w-100" data-bs-toggle="modal" data-bs-target="#tambahModal">
        + Tambah Absensi
    </button>
</div>
<!-- Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <select name="id_unit" class="form-select">
                    <option value="">Semua Unit</option>
                    @foreach($units as $u)
                    <option value="{{ $u['id_unit'] }}" {{ $idUnit == $u['id_unit'] ? 'selected' : '' }}>{{ $u['nama_unit'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="number" name="bulan" value="{{ $bulan }}" class="form-control" placeholder="Bulan">
            </div>
            <div class="col-md-2">
                <input type="number" name="tahun" value="{{ $tahun }}" class="form-control" placeholder="Tahun">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
        </form>
    </div>
</div>
<!-- Modal Tambah Absensi Manual (Lupa Absen) -->
<div class="modal fade" id="tambahModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('absensi.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Tambah Absensi Manual (Lupa Absen)</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>ID Pegawai</label>
                        <input type="number" name="id_pegawai" class="form-control" placeholder="Masukkan ID Pegawai" required>
                    </div>
                    <div class="mb-3">
                        <label>Tanggal Absen</label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Jam Masuk</label>
                        <input type="time" name="jam_masuk" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Jam Pulang</label>
                        <input type="time" name="jam_pulang" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Keterangan</label>
                        <textarea name="keterangan" class="form-control" placeholder="Alasan lupa absen..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>
<!-- Tabel Absensi -->
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Pegawai</th>
            <th>Tanggal</th>
            <th>Jam Masuk</th>
            <th>Jam Pulang</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($absensi as $a)
        <tr>
            <td>{{ $a['id_absensi'] }}</td>
            <td>{{ $a['nama_pegawai'] ?? $a['id_pegawai'] }}</td>
            <td>{{ \Carbon\Carbon::parse($a['tanggal'])->format('d M Y') }}</td>
            <td>{{ $a['jam_masuk'] ?? '-' }}</td>
            <td>{{ $a['jam_pulang'] ?? '-' }}</td>
            <td>
                <!-- Tombol edit (modal sederhana atau inline) -->
                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal{{ $a['id_absensi'] }}">Edit</button>
                <form action="{{ route('absensi.destroy', $a['id_absensi']) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus absensi ini?')">Hapus</button>
                </form>

                <!-- Modal Edit -->
                <div class="modal fade" id="editModal{{ $a['id_absensi'] }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <form action="{{ route('absensi.update', $a['id_absensi']) }}" method="POST">
                            @csrf @method('PUT')
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Absensi #{{ $a['id_absensi'] }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <label>Jam Masuk</label>
                                    <input type="time" name="jam_masuk" value="{{ $a['jam_masuk'] }}" class="form-control mb-3">
                                    <label>Jam Pulang</label>
                                    <input type="time" name="jam_pulang" value="{{ $a['jam_pulang'] }}" class="form-control">
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center">Tidak ada data absensi.</td></tr>
        @endforelse
    </tbody>
</table>

<pre>{{ json_encode($absensi, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
@endsection