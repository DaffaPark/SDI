@extends('karyawan.layout')

@section('title', 'Pengajuan Cuti')

@section('content')
<h1>Pengajuan Cuti / Izin</h1>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="row">
    <!-- Form Pengajuan -->
    <div class="col-md-5">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Form Pengajuan</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('karyawan.cuti.ajukan') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" required value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="mb-3">
                        <label>Jenis</label>
                        <select name="jenis" class="form-select" required>
                            <option value="1">Cuti</option>
                            <option value="2">Izin</option>
                            <option value="3">Sakit</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Kategori</label>
                        <select name="id_kategori" class="form-select" required>
                            @foreach($kategori as $k)
                            <option value="{{ $k['id_kategori'] }}">{{ $k['nama'] }} ({{ $k['jenis'] == 1 ? 'Cuti' : ($k['jenis'] == 2 ? 'Izin' : 'Sakit') }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3" placeholder="Alasan..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Kirim Pengajuan</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Riwayat Pengajuan -->
    <div class="col-md-7">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Riwayat Pengajuan</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Kategori</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pengajuan as $p)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($p['tanggal'])->format('d M Y') }}</td>
                            <td>{{ $p['jenis'] == 1 ? 'Cuti' : ($p['jenis'] == 2 ? 'Izin' : 'Sakit') }}</td>
                            <td>{{ $p['kategori']['nama'] ?? '-' }}</td>
                            <td>
                                @if($p['status'] == 1)
                                    <span class="badge bg-warning">Proses</span>
                                @elseif($p['status'] == 2)
                                    <span class="badge bg-success">Disetujui</span>
                                @elseif($p['status'] == 0)
                                    <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center">Belum ada pengajuan</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection