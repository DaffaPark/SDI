@extends('layouts.admin')
@section('title', 'Tambah User')
@section('content')
<h1>Tambah User</h1>
<form action="{{ route('user.store') }}" method="POST">
    @csrf
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required minlength="6">
        </div>
        <div class="col-md-6 mb-3">
            <label>Pegawai</label>
            <select name="id_pegawai" class="form-select" required>
                <option value="">-- Pilih Pegawai --</option>
                @foreach($pegawai as $p)
                <option value="{{ $p['id_pegawai'] }}">{{ $p['nama_pegawai'] }} ({{ $p['nik'] ?? '-' }})</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label>Level Pengguna</label>
            <select name="id_level" class="form-select" required>
                <option value="">-- Pilih Level --</option>
                @foreach($levels as $l)
                <option value="{{ $l['id_level'] }}">{{ $l['nama_level'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label>ID Unit (opsional)</label>
            <input type="text" name="id_unit" class="form-control">
        </div>
        <div class="col-md-6 mb-3">
            <div class="form-check mt-4">
                <input type="checkbox" name="login_online" class="form-check-input" value="1" checked>
                <label class="form-check-label">Aktif</label>
            </div>
        </div>
    </div>
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('user.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection