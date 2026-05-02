@extends('layouts.admin')

@section('title', 'Edit User Keycloak')

@section('content')
<h1>Edit User Keycloak</h1>

<div class="card">
    <div class="card-body">
        <form action="{{ route('keycloak-users.update', $user['id']) }}" method="POST">
            @csrf
            <div class="row">
                <!-- Pilih Pegawai -->
                <div class="col-md-6 mb-3">
                <label>Pegawai</label>
                <select name="id_pegawai" id="pegawai-select" class="form-select">
                    <option value="">-- Pilih Pegawai --</option>
                    @foreach($pegawai as $p)
                        @php
                            $selected = ($attributes->id_pegawai ?? '') == $p['id_pegawai'] ? 'selected' : '';
                        @endphp
                        <option value="{{ $p['id_pegawai'] }}"
                                data-nik="{{ $p['nik'] ?? '' }}"
                                data-nama="{{ $p['nama_pegawai'] }}"
                                data-unit="{{ $p['unit']['nama_unit'] ?? ($p['nama_unit'] ?? '') }}"
                                data-id-unit="{{ $p['id_unit'] ?? '' }}"
                                {{ $selected }}>
                            {{ $p['nama_pegawai'] }} ({{ $p['nik'] ?? '-' }})
                        </option>
                    @endforeach
                </select>
            </div>

                <!-- NIK (, otomatis) -->
                <div class="col-md-6 mb-3">
                    <label>NIK</label>
                    <input type="text" id="nik-input" class="form-control" value="{{ $attributes->nik ?? '' }}" >
                    <input type="hidden" name="nik" id="nik-hidden" value="{{ $attributes->nik ?? '' }}">
                </div>

                <!-- Nama () -->
                <div class="col-md-6 mb-3">
                    <label>Nama (depan & belakang)</label>
                    <div class="row">
                        <div class="col-6">
                            <input type="text" name="first_name" id="nama-depan" class="form-control" value="{{ $user['firstName'] ?? '' }}" >
                        </div>
                        <div class="col-6">
                            <input type="text" name="last_name" id="nama-belakang" class="form-control" value="{{ $user['lastName'] ?? '' }}" >
                        </div>
                    </div>
                </div>

                <!-- Unit () -->
                <div class="col-md-6 mb-3">
                    <label>Unit</label>
                    <select name="id_unit" id="unit-select" class="form-select">
                        <option value="">-- Pilih Unit --</option>
                        @foreach($units as $u)
                            <option value="{{ $u['id_unit'] }}"
                                {{ ($attributes->id_unit ?? '') == $u['id_unit'] ? 'selected' : '' }}>
                                {{ $u['nama_unit'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <hr>
                <h5>Data Akun Keycloak</h5>

                <!-- Username (disabled) -->
                <div class="col-md-6 mb-3">
                    <label>Username</label>
                    <input type="text" class="form-control" value="{{ $user['username'] }}" disabled>
                </div>

                <!-- Email -->
                <div class="col-md-6 mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="{{ $user['email'] ?? '' }}">
                </div>

                <!-- Password (opsional) -->
                <div class="col-md-6 mb-3">
                    <label>Password Baru (kosongkan jika tidak diubah)</label>
                    <input type="password" name="password" class="form-control" minlength="6">
                </div>

                <!-- Level Pengguna -->
                <div class="col-md-6 mb-3">
                    <label>Level Pengguna</label>
                    <select name="id_level" class="form-select">
                        <option value="1" {{ ($attributes->id_level ?? 0) == 1 ? 'selected' : '' }}>Karyawan</option>
                        <option value="10" {{ ($attributes->id_level ?? 0) == 10 ? 'selected' : '' }}>Supervisor</option>
                        <option value="50" {{ ($attributes->id_level ?? 0) == 50 ? 'selected' : '' }}>Admin</option>
                        <option value="99" {{ ($attributes->id_level ?? 0) == 99 ? 'selected' : '' }}>Superadmin</option>
                    </select>
                </div>

                <!-- Status -->
                <div class="col-md-6 mb-3">
                    <label>Status</label>
                    <select name="enabled" class="form-select">
                        <option value="1" {{ ($user['enabled'] ?? false) ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ !($user['enabled'] ?? false) ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('keycloak-users.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Saat pegawai dipilih, isi otomatis NIK, nama, unit
    document.getElementById('pegawai-select').addEventListener('change', function() {
        const opt = this.options[this.selectedIndex];
        document.getElementById('nik-input').value = opt.dataset.nik || '';
        document.getElementById('nik-hidden').value = opt.dataset.nik || '';
        document.getElementById('nama-depan').value = opt.dataset.nama || '';
        document.getElementById('nama-belakang').value = '';
        document.getElementById('unit-select').value = opt.dataset.idUnit || '';
    });
</script>
@endpush