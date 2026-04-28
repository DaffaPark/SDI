@extends('layouts.admin')
@section('title', 'Tambah departemen')
@section('content')
<h1>Tambah departemen</h1>
<form action="{{ route('departemen.store') }}" method="POST">
    @csrf
    <div class="mb-3"><label>Nama departemen</label><input type="text" name="nama_departemen" class="form-control" required></div>
    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('departemen.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection