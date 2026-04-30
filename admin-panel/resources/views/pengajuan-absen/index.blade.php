@extends('layouts.admin')
@section('title', 'Pengajuan Perbaikan Absensi')
@section('content')
<h1>Pengajuan Perbaikan Absensi</h1>

<form method="GET" class="row g-3 mb-4">
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="pending" {{ $status=='pending' ? 'selected' : '' }}>Pending</option>
            <option value="disetujui" {{ $status=='disetujui' ? 'selected' : '' }}>Disetujui</option>
            <option value="ditolak" {{ $status=='ditolak' ? 'selected' : '' }}>Ditolak</option>
        </select>
    </div>
    <div class="col-auto">
        <button class="btn btn-primary">Filter</button>
    </div>
</form>

<table class="table table-bordered">
    <thead><tr><th>ID</th><th>Pegawai</th><th>Tanggal</th><th>Masuk</th><th>Pulang</th><th>Alasan</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
        @forelse($pengajuan as $p)
        <tr>
            <td>{{ $p['id_pengajuan'] }}</td>
            <td>{{ $p['id_pegawai'] }}</td>
            <td>{{ $p['tanggal'] }}</td>
            <td>{{ $p['jam_masuk'] }}</td>
            <td>{{ $p['jam_pulang'] }}</td>
            <td>{{ $p['keterangan'] }}</td>
            <td>{{ $p['status'] }}</td>
            <td>
                @if($p['status'] == 'pending')
                <form action="{{ route('pengajuan-absen.update', $p['id_pengajuan']) }}" method="POST" class="d-inline">
                    @csrf @method('PUT')
                    <input type="hidden" name="status" value="disetujui">
                    <button class="btn btn-sm btn-success">Setujui</button>
                </form>
                <form action="{{ route('pengajuan-absen.update', $p['id_pengajuan']) }}" method="POST" class="d-inline">
                    @csrf @method('PUT')
                    <input type="hidden" name="status" value="ditolak">
                    <button class="btn btn-sm btn-danger">Tolak</button>
                </form>
                @endif
            </td>
        </tr>
        @empty
        <tr><td colspan="8">Belum ada pengajuan</td></tr>
        @endforelse
    </tbody>
</table>
@endsection