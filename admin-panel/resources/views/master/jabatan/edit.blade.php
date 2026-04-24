@extends('layouts.admin')
@section('title', 'Edit Jabatan')
@section('content')
<h1>Edit Jabatan</h1>
<form action="{{ route('jabatan.update', $jabatan['id_jabatan']) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3"><label>Nama Jabatan</label><input type="text" name="nama_jabatan" value="{{ $jabatan['nama_jabatan'] }}" class="form-control" required></div>
    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('jabatan.index') }}" class="btn btn-secondary">Batal</a>
</form>
<pre>{{ json_encode($jabatan, JSON_PRETTY_PRINT) }}</pre>
@endsection