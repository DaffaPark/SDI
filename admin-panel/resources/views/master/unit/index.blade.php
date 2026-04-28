@extends('layouts.admin')

@section('title', 'Unit Kerja')

@section('content')
<h1>Unit Kerja</h1>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<a href="{{ route('unit.create') }}" class="btn btn-primary mb-3">Tambah Unit</a>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Unit</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($units as $u)
        <tr>
            <td>{{ $u['id_unit'] }}</td>
            <td>{{ $u['nama_unit'] }}</td>
            <td>
                <a href="{{ route('unit.edit', $u['id_unit']) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('unit.destroy', $u['id_unit']) }}" method="POST" class="d-inline">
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
<pre>{{ json_encode($units, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
@endsection