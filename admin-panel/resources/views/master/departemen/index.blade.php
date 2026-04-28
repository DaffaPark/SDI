@extends('layouts.admin')

@section('title', 'Departemen')

@section('content')
<h1>Departemen</h1>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<a href="{{ route('departemen.create') }}" class="btn btn-primary mb-3">Tambah departemen</a>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama departemen</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($departemens as $u)
        <tr>
            <td>{{ $u['id_departemen'] }}</td>
            <td>{{ $u['nama_departemen'] }}</td>
            <td>
                <a href="{{ route('departemen.edit', $u['id_departemen']) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('departemen.destroy', $u['id_departemen']) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus departemen ini?')">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="3" class="text-center">Tidak ada data departemen.</td>
        </tr>
        @endforelse
    </tbody>
</table>

<hr>
<h4>JSON Response</h4>
<pre>{{ json_encode($departemens, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
@endsection