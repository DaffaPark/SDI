@extends('layouts.admin')

@section('title', 'Tambah Pegawai')

@section('content')
<h1>Tambah Pegawai</h1>

<form action="{{ route('pegawai.store') }}" method="POST">
    @csrf
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>NIK</label>
            <input type="text" name="nik" class="form-control">
        </div>
        <div class="col-md-6 mb-3">
            <label>No KTP</label>
            <input type="text" name="no_ktp" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_pegawai" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>Jenis Kelamin</label>
            <select name="jk" class="form-select">
                <option value="1">Laki-laki</option>
                <option value="0">Perempuan</option>
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label>Tempat Lahir</label>
            <input type="text" name="tmp_lahir" class="form-control">
        </div>
        <div class="col-md-6 mb-3">
            <label>Tanggal Lahir</label>
            <input type="date" name="tgl_lahir" class="form-control">
        </div>
        <div class="col-md-6 mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control"></textarea>
        </div>
        <div class="col-md-6 mb-3">
            <label>Telepon</label>
            <input type="text" name="telpon" class="form-control">
        </div>
        <div class="col-md-6 mb-3">
            <label>Unit</label>
            <select name="id_unit" class="form-select">
                <option value="">-- Pilih --</option>
                @foreach($units as $u)
                <option value="{{ $u['id_unit'] }}">{{ $u['nama_unit'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label>Jabatan</label>
            <select name="id_jabatan" class="form-select">
                <option value="">-- Pilih --</option>
                @foreach($jabatans as $j)
                <option value="{{ $j['id_jabatan'] }}">{{ $j['nama_jabatan'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label>Bidang</label>
            <select name="id_bidang" class="form-select">
                <option value="">-- Pilih --</option>
                @foreach($bidangs as $b)
                <option value="{{ $b['id_bidang'] }}">{{ $b['nama_bidang'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label>Departemen</label>
            <select name="id_departemen" class="form-select">
                <option value="">-- Pilih --</option>
                @foreach($departemens as $d)
                <option value="{{ $d['id_departemen'] }}">{{ $d['nama_departemen'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label>Status Kerja</label>
            <select name="id_status_kerja" class="form-select">
                <option value="">-- Pilih --</option>
                @foreach($statusKerjas as $s)
                <option value="{{ $s['id_status_kerja'] }}">{{ $s['nama_status_kerja'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label>Golongan Darah</label>
            <input type="number" name="id_golongan_darah" class="form-control" value="1">
        </div>
        <div class="col-md-6 mb-3">
            <label>Gaji Pokok</label>
            <input type="number" name="gajih_pokok" class="form-control" value="0">
        </div>
    </div>
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('pegawai.index') }}" class="btn btn-secondary">Batal</a>
</form>

<script>
    document.querySelector('form').addEventListener('submit', function(e) {
        const dateFields = ['tgl_lahir', 'tmt', 'pensiun'];
        dateFields.forEach(field => {
            const input = this.querySelector(`[name="${field}"]`);
            if (input && input.value && input.value.includes('-') && !input.value.includes('T')) {
                input.value = input.value + 'T00:00:00Z';
            }
        });
    });
</script>
@endsection