@extends('layouts.admin')

@section('title', 'Tambah User Keycloak')

@section('content')
<h1>Tambah User Keycloak</h1>

<div class="card">
    <div class="card-body">
        <form action="{{ route('keycloak-users.store') }}" method="POST">
            @csrf
            <div class="row">
                <!-- Pilih Pegawai -->
                <div class="col-md-6 mb-3">
                    <label>Pegawai</label>
                    <select name="id_pegawai" id="pegawai-select" class="form-select" required>
                        <option value="">-- Pilih Pegawai --</option>
                        @foreach($pegawai as $p)
                            <option value="{{ $p['id_pegawai'] }}"
                                    data-nik="{{ $p['nik'] ?? '' }}"
                                    data-nama="{{ $p['nama_pegawai'] }}"
                                    data-unit="{{ $p['nama_unit'] ?? '' }}">
                                {{ $p['nama_pegawai'] }} ({{ $p['nik'] ?? '-' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Username (NIK) -, otomatis dari dropdown -->
                <div class="col-md-6 mb-3">
                    <label>Username (NIK)</label>
                    <input type="text" name="username" id="username-input" class="form-control" required>
                    <small class="text-muted">Username otomatis mengikuti NIK pegawai</small>
                </div>

                <!-- NIK (hidden, untuk disimpan) -->
                <input type="hidden" name="nik" id="nik-hidden">

                <!-- Nama (depan & belakang) - -->
                <div class="col-md-6 mb-3">
                    <label>Nama (depan & belakang)</label>
                    <div class="row">
                        <div class="col-6">
                            <input type="text" name="first_name" id="nama-depan" class="form-control" placeholder="Nama Depan">
                        </div>
                        <div class="col-6">
                            <input type="text" name="last_name" id="nama-belakang" class="form-control" placeholder="Nama Belakang">
                        </div>
                    </div>
                </div>

                <!-- Unit ) -->
                <div class="col-md-6 mb-3">
                    <label>Unit</label>
                    <select name="id_unit" id="unit-select" class="form-select">
                        <option value="">-- Pilih Unit --</option>
                        @foreach($units as $u)
                            <option value="{{ $u['id_unit'] }}">{{ $u['nama_unit'] }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Data Keycloak -->
                <hr>
                <h5>Data Akun Keycloak</h5>
                <div class="col-md-6 mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required minlength="6">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Level Pengguna</label>
                    <select name="id_level" class="form-select">
                        <option value="">-- Pilih Level --</option>
                        @foreach($levels as $l)
                            <option value="{{ $l['id_level'] }}">{{ $l['nama_level'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Status</label>
                    <select name="enabled" class="form-select">
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('keycloak-users.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // 1 event listener untuk semua field
    document.getElementById('pegawai-select').addEventListener('change', function() {
        const opt = this.options[this.selectedIndex];
        const nik = opt.dataset.nik || '';

        // Isi username & hidden nik
        document.getElementById('username-input').value = nik;
        document.getElementById('nik-hidden').value = nik;

        // Isi nama
        document.getElementById('nama-depan').value = opt.dataset.nama || '';
        document.getElementById('nama-belakang').value = '';

        // Isi unit\
        document.getElementById('unit-select').value = opt.dataset.idUnit || '';
        document.getElementById('unit-input').value = opt.dataset.unit || '';
        document.getElementById('unit-hidden').value = '';
    });
</script>
@endpush