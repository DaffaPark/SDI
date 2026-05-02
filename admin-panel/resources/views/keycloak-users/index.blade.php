@extends('layouts.admin')

@section('title', 'Akun Pengguna Keycloak')

@section('content')
<h1>Akun Pengguna Keycloak</h1>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="row mb-3">
    <div class="col-md-6">
        <form method="GET" class="d-flex">
            <input type="text" name="search" class="form-control me-2" placeholder="Cari username..." value="{{ $search ?? '' }}">
            <button type="submit" class="btn btn-primary">Cari</button>
        </form>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('keycloak-users.create') }}" class="btn btn-success">+ Tambah User</a>
    </div>
</div>

<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Nama Depan</th>
                    <th>Nama Belakang</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                <tr>
                    <td>{{ $u['username'] }}</td>
                    <td>{{ $u['email'] ?? '-' }}</td>
                    <td>{{ $u['firstName'] ?? '-' }}</td>
                    <td>{{ $u['lastName'] ?? '-' }}</td>
                    <td>
                        <span class="badge {{ $u['enabled'] ? 'bg-success' : 'bg-danger' }}">
                            {{ $u['enabled'] ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('keycloak-users.edit', $u['id']) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('keycloak-users.destroy', $u['id']) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus user ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada user</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection