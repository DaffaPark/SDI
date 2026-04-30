@extends('layouts.admin')

@section('title', 'Data Absensi')

@section('content')
<h1>Data Absensi</h1>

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

<!-- Filter & Tombol Tambah -->
<div class="card mb-4">
    <div class="card-header bg-primary text-white">Filter & Aksi</div>
    <div class="card-body">
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Unit</label>
                <select name="id_unit" class="form-select">
                    <option value="">Semua Unit</option>
                    @foreach($units as $u)
                    <option value="{{ $u['id_unit'] }}" {{ $idUnit == $u['id_unit'] ? 'selected' : '' }}>{{ $u['nama_unit'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Bulan</label>
                <input type="number" name="bulan" value="{{ $bulan }}" class="form-control" placeholder="Bulan" min="1" max="12">
            </div>
            <div class="col-md-2">
                <label class="form-label">Tahun</label>
                <input type="number" name="tahun" value="{{ $tahun }}" class="form-control" placeholder="Tahun">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
            <div class="col-md-3 text-end">
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#tambahModal">
                    + Tambah Absensi
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Absensi Manual -->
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
<div class="card">
    <div class="card-header bg-secondary text-white">Data Absensi</div>
    <div class="card-body table-responsive">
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
                    <td>{{ $a['jam_masuk'] ? \Carbon\Carbon::parse($a['jam_masuk'])->format('H:i') : '-' }}</td>
                    <td>{{ $a['jam_pulang'] ? \Carbon\Carbon::parse($a['jam_pulang'])->format('H:i') : '-' }}</td>
                    <td>
                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal{{ $a['id_absensi'] }}">
                            Edit
                        </button>
                        <form action="{{ route('absensi.destroy', $a['id_absensi']) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus absensi ini?')">Hapus</button>
                        </form>

                        <!-- Modal Edit -->
                        <div class="modal fade" id="editModal{{ $a['id_absensi'] }}" tabindex="-1">
                            <div class="modal-dialog">
                                <form action="{{ route('absensi.update', $a['id_absensi']) }}" method="POST">
                                    @csrf @method('PUT')
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Absensi #{{ $a['id_absensi'] }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label>Pegawai</label>
                                                <input type="text" class="form-control" value="{{ $a['nama_pegawai'] ?? $a['id_pegawai'] }}" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label>Tanggal</label>
                                                <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($a['tanggal'])->format('d M Y') }}" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label>Jam Masuk</label>
                                                <input type="time" name="jam_masuk" value="{{ $a['jam_masuk'] ? substr($a['jam_masuk'], 0, 5) : '' }}" class="form-control">
                                            </div>
                                            <div class="mb-3">
                                                <label>Jam Pulang</label>
                                                <input type="time" name="jam_pulang" value="{{ $a['jam_pulang'] ? substr($a['jam_pulang'], 0, 5) : '' }}" class="form-control">
                                            </div>
                                            <div class="mb-3">
                                                <label>Keterangan Perubahan</label>
                                                <textarea name="keterangan" class="form-control" placeholder="Alasan perubahan..."></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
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
    </div>
</div>

<!-- Navigasi Halaman -->
@if(!empty($totalHalaman) && $totalHalaman > 1)
<div class="d-flex justify-content-center mt-3">
    <nav>
        <ul class="pagination">
            @for($i = 1; $i <= $totalHalaman; $i++)
            <li class="page-item {{ $halaman == $i ? 'active' : '' }}">
                <a class="page-link" href="{{ request()->fullUrlWithQuery(['halaman' => $i]) }}">{{ $i }}</a>
            </li>
            @endfor
        </ul>
    </nav>
</div>
@endif

<!-- JSON Debug -->
<hr>
<h4>JSON Response</h4>
<pre>{{ json_encode($absensi, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
@endsection