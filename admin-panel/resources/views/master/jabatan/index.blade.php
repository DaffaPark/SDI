@extends('layouts.admin')
@section('title', 'Jabatan')
@section('content')
<h1>Jabatan</h1>
@if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
<a href="{{ route('jabatan.create') }}" class="btn btn-primary mb-3">Tambah Jabatan</a>
<table class="table table-bordered">
    <thead><tr><th>ID</th><th>Nama</th><th>Aksi</th></tr></thead>
    <tbody>
        @forelse($jabatans as $j)
        <tr>
            <td>{{ $j['id_jabatan'] }}</td>
            <td>{{ $j['nama_jabatan'] }}</td>
            <td>
                <a href="{{ route('jabatan.edit', $j['id_jabatan']) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('jabatan.destroy', $j['id_jabatan']) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="3">Tidak ada data.</td></tr>
        @endforelse
    </tbody>
</table>
<pre>{{ json_encode($jabatans, JSON_PRETTY_PRINT) }}</pre>
@endsection