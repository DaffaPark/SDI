@extends('layouts.admin')
@section('title', 'Akun Pengguna')
@section('content')
<h1>Akun Pengguna</h1>

<form method="GET" class="row g-3 mb-4">
    <div class="col-md-4">
        <input type="text" name="cari" value="{{ $query ?? '' }}" class="form-control" placeholder="Cari username...">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-primary">Cari</button>
    </div>
    <div class="col-auto">
        <a href="{{ route('user.create') }}" class="btn btn-success">Tambah User</a>
    </div>
</form>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>ID Pegawai</th>
            <th>Level</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $u)
        <tr>
            <td>{{ $u['id_user'] }}</td>
            <td>{{ $u['username'] }}</td>
            <td>{{ $u['id_pegawai'] }}</td>
            <td>{{ $u['id_level'] }}</td>
            <td>
                <span class="badge {{ $u['login_online'] ? 'bg-success' : 'bg-danger' }}">
                    {{ $u['login_online'] ? 'Aktif' : 'Nonaktif' }}
                </span>
            </td>
            <td>
                <a href="{{ route('user.edit', $u['id_user']) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('user.destroy', $u['id_user']) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
<pre>{{ json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
@endsection