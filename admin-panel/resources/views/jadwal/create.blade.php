@extends('layouts.admin')

@section('title', 'Tambah Jadwal')

@section('content')
<h1>Tambah Jadwal Pegawai</h1>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card">
    <div class="card-body">
        <form action="{{ route('jadwal.store') }}" method="POST">
            @csrf
            <div class="row mb-3 align-items-end">
                <div class="col-md-5">
                    <label>Pegawai</label>
                    <input type="text" id="cariPegawai" class="form-control mb-2" placeholder="🔍 Cari nama / NIK...">
                    <select name="id_pegawai" id="id_pegawai" class="form-select" style="height: 300px;" size="10" required>
                        <option value="">-- Pilih Pegawai --</option>
                        @foreach($pegawai as $p)
                        <option value="{{ $p['id_pegawai'] }}"
                                data-nama="{{ strtolower($p['nama_pegawai']) }}"
                                data-nik="{{ strtolower($p['nik'] ?? '') }}">
                            {{ $p['nama_pegawai'] }} ({{ $p['nik'] ?? '-' }})
                        </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Ketik di kotak pencarian untuk memfilter. Total: {{ count($pegawai) }} pegawai</small>
                </div>
                <div class="col-md-3">
                    <label>Shift</label>
                    <select name="id_shift" class="form-select" required>
                        <option value="">-- Pilih Shift --</option>
                        @foreach($shifts as $s)
                        <option value="{{ $s['id_shift'] }}">{{ $s['nama_shift'] }} ({{ $s['jam_masuk'] }} - {{ $s['jam_pulang'] }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" required value="{{ date('Y-m-d') }}">
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-primary w-100">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('cariPegawai').addEventListener('keyup', function() {
        const filter = this.value.toLowerCase();
        const options = document.getElementById('id_pegawai').options;
        for (let i = 1; i < options.length; i++) {
            const nama = options[i].getAttribute('data-nama');
            const nik = options[i].getAttribute('data-nik');
            const cocok = nama.includes(filter) || nik.includes(filter);
            options[i].style.display = cocok ? '' : 'none';
        }
    });
</script>
@endpush