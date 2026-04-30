@extends('layouts.admin')

@section('title', 'Tukar Dinas')

@section('content')
<h1>Pengajuan Tukar Dinas</h1>

<form method="GET" class="row g-3 mb-4">
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">Semua</option>
            <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="disetujui" {{ $status == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
            <option value="ditolak" {{ $status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
        </select>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-primary">Filter</button>
    </div>
</form>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Pegawai 1</th>
            <th>Tanggal 1</th>
            <th>Shift 1</th>
            <th>Pegawai 2</th>
            <th>Tanggal 2</th>
            <th>Shift 2</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($tukar as $t)
        <tr>
            <td>{{ $t['id_tukar_dinas'] }}</td>
            <td>{{ $t['nama_pegawai_1'] ?? $t['id_pegawai_1'] }}</td>
            <td>{{ $t['tgl_tukar_1'] }}</td>
            <td>{{ $t['kode_shift_1'] ?? $t['id_shift_1'] }} - {{ $t['nama_shift_1'] ?? '' }}</td>
            <td>{{ $t['nama_pegawai_2'] ?? $t['id_pegawai_2'] }}</td>
            <td>{{ $t['tgl_tukar_2'] }}</td>
            <td>{{ $t['kode_shift_2'] ?? $t['id_shift_2'] }} - {{ $t['nama_shift_2'] ?? '' }}</td>
            <td>
                @if($t['status'] == 'pending')
                    <span class="badge bg-warning">Proses</span>
                @elseif($t['status'] == 'disetujui')
                    <span class="badge bg-success">Disetujui</span>
                @else
                    <span class="badge bg-danger">Ditolak</span>
                @endif
            </td>
            <td>
                @if($t['status'] == 'pending')
                <form action="{{ route('tukar-dinas.update', $t['id_tukar_dinas']) }}" method="POST" class="d-inline">
                    @csrf @method('PUT')
                    <input type="hidden" name="status" value="disetujui">
                    <button class="btn btn-sm btn-success">Setujui</button>
                </form>
                <form action="{{ route('tukar-dinas.update', $t['id_tukar_dinas']) }}" method="POST" class="d-inline">
                    @csrf @method('PUT')
                    <input type="hidden" name="status" value="ditolak">
                    <button class="btn btn-sm btn-danger">Tolak</button>
                </form>
                @endif
            </td>
        </tr>
        @empty
        <tr><td colspan="9">Belum ada pengajuan.</td></tr>
        @endforelse
    </tbody>
</table>
<pre>{{ json_encode($tukar, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
@endsection