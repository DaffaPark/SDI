@extends('layouts.admin')

@section('title', 'Kategori Cuti')

@section('content')
<h1>Kategori Cuti</h1>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<a href="{{ route('kategori-cuti.create') }}" class="btn btn-primary mb-3">Tambah Kategori</a>

<table class="table table-bordered">
    <thead><tr><th>ID</th><th>Nama</th><th>Jenis</th><th>Aksi</th></tr></thead>
    <tbody>
        @forelse($kategori as $k)
        <tr>
            <td>{{ $k['id_kategori'] }}</td>
            <td>{{ $k['nama'] }}</td>
            <td>{{ $k['jenis'] == 1 ? 'Cuti' : ($k['jenis'] == 2 ? 'Izin' : 'Sakit') }}</td>
            <td>
                <a href="{{ route('kategori-cuti.edit', $k['id_kategori']) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('kategori-cuti.destroy', $k['id_kategori']) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="4">Tidak ada data.</td></tr>
        @endforelse
    </tbody>
</table>
<pre>{{ json_encode($kategori, JSON_PRETTY_PRINT) }}</pre>
@endsection