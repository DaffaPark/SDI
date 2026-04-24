@extends('layouts.admin')

@section('title', 'Data Unit')

@section('content')
<h1>Data Pegawai</h1>
<a href="{{ route('pegawai.create') }}" class="btn btn-primary mb-3">Tambah Pegawai</a>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>NIK</th>
            <th>Nama</th>
            <th>Unit</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($pegawai as $p)
        <tr>
            <td>{{ $p['id_unit'] }}</td>
            <td>{{ $p['nik'] }}</td>
            <td>{{ $p['nama_unit'] }}</td>
            <td>{{ $p['nama_jabatan'] ?? '-' }}</td>
            <td>
                <a href="{{ route('pegawai.edit', $p['id_unit']) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('pegawai.destroy', $p['id_unit']) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection