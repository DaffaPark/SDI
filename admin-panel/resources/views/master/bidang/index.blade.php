@extends('layouts.admin')
@section('title', 'Bidang')
@section('content')
<h1>Data Bidang</h1>
@if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
<a href="{{ route('bidang.create') }}" class="btn btn-primary mb-3">Tambah Bidang</a>
<table class="table table-bordered">
    <thead><tr><th>ID</th><th>Nama</th><th>Aksi</th></tr></thead>
    <tbody>
        @forelse($bidangs as $b)
        <tr>
            <td>{{ $b['id_bidang'] }}</td>
            <td>{{ $b['nama_bidang'] }}</td>
            <td>
                <a href="{{ route('bidang.edit', $b['id_bidang']) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('bidang.destroy', $b['id_bidang']) }}" method="POST" class="d-inline">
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
<pre>{{ json_encode($bidangs, JSON_PRETTY_PRINT) }}</pre>
@endsection