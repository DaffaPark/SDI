@extends('layouts.admin')

@section('title', 'Edit Pegawai')

@section('content')
<h1>Edit Pegawai #{{ $pegawai['id_pegawai'] }}</h1>

<form action="{{ route('pegawai.update', $pegawai['id_pegawai']) }}" method="POST">
    @csrf @method('PUT')
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>NIK</label>
            <input type="text" name="nik" class="form-control" value="{{ $pegawai['nik'] ?? '' }}">
        </div>
        <div class="col-md-6 mb-3">
            <label>No KTP</label>
            <input type="text" name="no_ktp" class="form-control" value="{{ $pegawai['no_ktp'] }}" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_pegawai" class="form-control" value="{{ $pegawai['nama_pegawai'] }}" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>Jenis Kelamin</label>
            <select name="jk" class="form-select">
                <option value="1" {{ ($pegawai['jk'] ?? '') == 1 ? 'selected' : '' }}>Laki-laki</option>
                <option value="0" {{ ($pegawai['jk'] ?? '') == 0 ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label>Tempat Lahir</label>
            <input type="text" name="tmp_lahir" class="form-control" value="{{ $pegawai['tmp_lahir'] ?? '' }}">
        </div>
        <div class="col-md-6 mb-3">
            <label>Tanggal Lahir</label>
            <input type="date" name="tgl_lahir" class="form-control" value="{{ $pegawai['tgl_lahir'] ? date('Y-m-d', strtotime($pegawai['tgl_lahir'])) : '' }}">
        </div>
        <div class="col-md-6 mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control">{{ $pegawai['alamat'] ?? '' }}</textarea>
        </div>
        <div class="col-md-6 mb-3">
            <label>Telepon</label>
            <input type="text" name="telpon" class="form-control" value="{{ $pegawai['telpon'] ?? '' }}">
        </div>
        <div class="col-md-6 mb-3">
            <label>Unit</label>
            <select name="id_unit" class="form-select">
                <option value="">-- Pilih --</option>
                @foreach($units as $u)
                <option value="{{ $u['id_unit'] }}" {{ ($pegawai['id_unit'] ?? '') == $u['id_unit'] ? 'selected' : '' }}>{{ $u['nama_unit'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label>Jabatan</label>
            <select name="id_jabatan" class="form-select">
                <option value="">-- Pilih --</option>
                @foreach($jabatans as $j)
                <option value="{{ $j['id_jabatan'] }}" {{ ($pegawai['id_jabatan'] ?? '') == $j['id_jabatan'] ? 'selected' : '' }}>{{ $j['nama_jabatan'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label>Bidang</label>
            <select name="id_bidang" class="form-select">
                <option value="">-- Pilih --</option>
                @foreach($bidangs as $b)
                <option value="{{ $b['id_bidang'] }}" {{ ($pegawai['id_bidang'] ?? '') == $b['id_bidang'] ? 'selected' : '' }}>{{ $b['nama_bidang'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label>Departemen</label>
            <select name="id_departemen" class="form-select">
                <option value="">-- Pilih --</option>
                @foreach($departemens as $d)
                <option value="{{ $d['id_departemen'] }}" {{ ($pegawai['id_departemen'] ?? '') == $d['id_departemen'] ? 'selected' : '' }}>{{ $d['nama_departemen'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label>Status Kerja</label>
            <select name="id_status_kerja" class="form-select">
                <option value="">-- Pilih --</option>
                @foreach($statusKerjas as $s)
                <option value="{{ $s['id_status_kerja'] }}" {{ ($pegawai['id_status_kerja'] ?? '') == $s['id_status_kerja'] ? 'selected' : '' }}>{{ $s['nama_status_kerja'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label>Golongan Darah</label>
            <input type="number" name="id_golongan_darah" class="form-control" value="{{ $pegawai['id_golongan_darah'] ?? 1 }}">
        </div>
        <div class="col-md-6 mb-3">
            <label>Gaji Pokok</label>
            <input type="number" name="gajih_pokok" class="form-control" value="{{ $pegawai['gajih_pokok'] ?? 0 }}">
        </div>
    </div>
    <button type="submit" class="btn btn-success">Simpan Perubahan</button>
    <a href="{{ route('pegawai.index') }}" class="btn btn-secondary">Batal</a>
</form>

<hr>
<h4>JSON Data</h4>
<pre>{{ json_encode($pegawai, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>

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