@extends('layouts.admin')

@section('title', 'Status Kerja')

@section('content')
<h1>Status Kerja</h1>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<a href="{{ route('status-kerja.create') }}" class="btn btn-primary mb-3">Tambah Status kerja</a>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Status kerja</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($status as $u)
        <tr>
            <td>{{ $u['id_status_kerja'] }}</td>
            <td>{{ $u['nama_status_kerja'] }}</td>
            <td>
                <a href="{{ route('status-kerja.edit', $u['id_status_kerja']) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('status-kerja.destroy', $u['id_status_kerja']) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus unit ini?')">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="3" class="text-center">Tidak ada data unit.</td>
        </tr>
        @endforelse
    </tbody>
</table>

<hr>
<h4>JSON Response</h4>
<pre>{{ json_encode($status, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
@endsection