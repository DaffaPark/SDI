@extends('layouts.admin')
@section('title', 'Shift')
@section('content')
<h1>Shift</h1>
<a href="{{ route('shift.create') }}" class="btn btn-primary mb-3">Tambah Shift</a>
<table class="table table-bordered">
    <thead><tr><th>ID</th><th>Kode</th><th>Nama</th><th>Masuk</th><th>Pulang</th><th>Beban</th><th>Aksi</th></tr></thead>
    <tbody>
        @forelse($shifts as $s)
        <tr>
            <td>{{ $s['id_shift'] }}</td>
            <td>{{ $s['kode_shift'] }}</td>
            <td>{{ $s['nama_shift'] }}</td>
            <td>{{ $s['jam_masuk'] }}</td>
            <td>{{ $s['jam_pulang'] }}</td>
            <td>{{ $s['beban_jam'] }} jam</td>
            <td>
                <a href="{{ route('shift.edit', $s['id_shift']) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('shift.destroy', $s['id_shift']) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="7">Tidak ada shift.</td></tr>
        @endforelse
    </tbody>
</table>
<pre>{{ json_encode($shifts, JSON_PRETTY_PRINT) }}</pre>
@endsection