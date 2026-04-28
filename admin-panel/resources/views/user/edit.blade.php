@extends('layouts.admin')
@section('title', 'Edit User')
@section('content')
<h1>Edit User</h1>
<form action="{{ route('user.update', $user['id_user']) }}" method="POST">
    @csrf @method('PUT')
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Username</label>
            <input type="text" name="username" value="{{ $user['username'] }}" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>Password (kosongkan jika tidak diubah)</label>
            <input type="password" name="password" class="form-control" minlength="6">
        </div>
        <div class="col-md-6 mb-3">
            <label>Pegawai</label>
            <select name="id_pegawai" class="form-select" required>
                @foreach($pegawai as $p)
                <option value="{{ $p['id_pegawai'] }}" {{ $p['id_pegawai'] == ($user['id_pegawai'] ?? '') ? 'selected' : '' }}>
                    {{ $p['nama_pegawai'] }} ({{ $p['nik'] ?? '-' }})
                </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label>Level Pengguna</label>
            <select name="id_level" class="form-select" required>
                @foreach($levels ?? [] as $l)
                <option value="{{ $l['id_level'] }}" {{ $l['id_level'] == ($user['id_level'] ?? '') ? 'selected' : '' }}>
                    {{ $l['nama_level'] }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label>ID Unit</label>
            <input type="text" name="id_unit" value="{{ $user['id_unit'] ?? '' }}" class="form-control">
        </div>
        <div class="col-md-6 mb-3">
            <div class="form-check mt-4">
                <input type="checkbox" name="login_online" class="form-check-input" value="1" {{ ($user['login_online'] ?? false) ? 'checked' : '' }}>
                <label class="form-check-label">Aktif</label>
            </div>
        </div>
    </div>
    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    <a href="{{ route('user.index') }}" class="btn btn-secondary">Batal</a>
</form>
<pre>{{ json_encode($user, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
@endsection