@extends('layouts.admin')

@section('title', 'Data Pegawai')

@section('content')
<h1>Data Pegawai</h1>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<a href="{{ route('pegawai.create') }}" class="btn btn-primary mb-3">Tambah Pegawai</a>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>NIK</th>
            <th>Nama</th>
            <th>JK</th>
            <th>Unit</th>
            <th>Jabatan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pegawai as $p)
        <tr>
            <td>{{ $p['id_pegawai'] }}</td>
            <td>{{ $p['nik'] ?? '-' }}</td>
            <td>{{ $p['nama_pegawai'] }}</td>
            <td>{{ $p['jk'] == 1 ? 'L' : 'P' }}</td>
            <td>{{ $p['id_unit'] ?? '-' }}</td>
            <td>{{ $p['id_unit'] ?? '-' }}</td>
            <td>
                <a href="{{ route('pegawai.edit', $p['id_pegawai']) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('pegawai.destroy', $p['id_pegawai']) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="7">Tidak ada data pegawai.</td></tr>
        @endforelse
    </tbody>
</table>

<hr>
<h4>JSON Response (Debug)</h4>
<pre>{{ json_encode($pegawai, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
@endsection