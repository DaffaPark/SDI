@extends('layouts.admin')
@section('title', 'Edit Departemen')
@section('content')
<h1>Edit Departemen</h1>
<form action="{{ route('departemen.update', $departemen['id_departemen']) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3"><label>Nama Departemen</label><input type="text" name="nama_departemen" value="{{ $departemen['nama_departemen'] }}" class="form-control" required></div>
    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('departemen.index') }}" class="btn btn-secondary">Batal</a>
</form>
<pre>{{ json_encode($departemen, JSON_PRETTY_PRINT) }}</pre>
@endsection