@extends('karyawan.layout')

@section('title', 'Tukar Dinas')

@section('content')
<h1>Pengajuan Tukar Dinas</h1>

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
                <form action="{{ route('karyawan.tukar-dinas.ajukan') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>Pegawai Rekan</label>
                        <select name="id_pegawai_2" class="form-select" required>
                            <option value="">-- Pilih Rekan --</option>
                            @foreach($pegawaiList as $p)
                                @if($p['id_pegawai'] != $idPegawai)
                                <option value="{{ $p['id_pegawai'] }}">{{ $p['nama_pegawai'] }} ({{ $p['nik'] ?? '-' }})</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label>Tanggal Jadwal Anda</label>
                            <input type="date" name="tgl_tukar_1" class="form-control" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label>Tanggal Jadwal Rekan</label>
                            <input type="date" name="tgl_tukar_2" class="form-control" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label>Shift Anda</label>
                            <select name="id_shift_1" class="form-select" required>
                                <option value="">-- Pilih Shift --</option>
                                @foreach($shiftList as $s)
                                <option value="{{ $s['id_shift'] }}">{{ $s['kode_shift'] }} - {{ $s['nama_shift'] }} ({{ $s['jam_masuk'] }} - {{ $s['jam_pulang'] }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6 mb-3">
                            <label>Shift Rekan</label>
                            <select name="id_shift_2" class="form-select" required>
                                <option value="">-- Pilih Shift --</option>
                                @foreach($shiftList as $s)
                                <option value="{{ $s['id_shift'] }}">{{ $s['kode_shift'] }} - {{ $s['nama_shift'] }} ({{ $s['jam_masuk'] }} - {{ $s['jam_pulang'] }})</option>
                                @endforeach>
                            </select>
                        </div>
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
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Rekan</th>
                            <th>Tgl Anda</th>
                            <th>Shift Anda</th>
                            <th>Tgl Rekan</th>
                            <th>Shift Rekan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pengajuan as $p)
                        <tr>
                            <td>{{ $p['id_tukar_dinas'] }}</td>
                            <td>{{ $p['nama_pegawai_2'] ?? $p['id_pegawai_2'] }}</td>
                            <td>{{ $p['tgl_tukar_1'] }}</td>
                            <td>{{ $p['nama_shift_1'] ?? $p['id_shift_1'] }}</td>
                            <td>{{ $p['tgl_tukar_2'] }}</td>
                            <td>{{ $p['nama_shift_2'] ?? $p['id_shift_2'] }}</td>
                            <td>
                                @if($p['status'] == 'pending')
                                    <span class="badge bg-warning">Proses</span>
                                @elseif($p['status'] == 'disetujui')
                                    <span class="badge bg-success">Disetujui</span>
                                @else
                                    <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center">Belum ada pengajuan</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection