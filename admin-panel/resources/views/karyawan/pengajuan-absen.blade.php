@extends('karyawan.layout')
@section('title', 'Pengajuan Perbaikan Absensi')
@section('content')
<h1>Pengajuan Perbaikan Absensi (Lupa Absen)</h1>

<div class="row">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header bg-primary text-white">Form Pengajuan</div>
            <div class="card-body">
                <form method="POST" action="{{ route('karyawan.pengajuan-absen.ajukan') }}">
                    @csrf
                    <div class="mb-3">
                        <label>Tanggal</label>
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
                        <label>Alasan</label>
                        <textarea name="keterangan" class="form-control" required></textarea>
                    </div>
                    <button class="btn btn-primary w-100">Kirim</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card">
            <div class="card-header bg-info text-white">Riwayat Pengajuan</div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead><tr><th>Tanggal</th><th>Masuk</th><th>Pulang</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($pengajuan as $p)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($p['tanggal'])->format('d M Y') }}</td>
                            <td>{{ $p['jam_masuk'] }}</td>
                            <td>{{ $p['jam_pulang'] }}</td>
                            <td>{{ $p['keterangan'] }}</td>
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
                        <tr><td colspan="4">Belum ada pengajuan</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection