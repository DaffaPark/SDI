@extends('layouts.admin')
@section('title', 'Edit Status Kerja')
@section('content')
<h1>Edit Status Kerja</h1>
<form action="{{ route('status-kerja.update', $status['id_status_kerja']) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3"><label>Nama Status Kerja</label><input type="text" name="nama_status_kerja" value="{{ $status['nama_status_kerja'] }}" class="form-control" required></div>
    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('status-kerja.index') }}" class="btn btn-secondary">Batal</a>
</form>
<pre>{{ json_encode($status, JSON_PRETTY_PRINT) }}</pre>
@endsection