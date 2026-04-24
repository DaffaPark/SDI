@extends('layouts.admin')
@section('title', 'Tambah Jabatan')
@section('content')
<h1>Tambah Jabatan</h1>
<form action="{{ route('jabatan.store') }}" method="POST">
    @csrf
    <div class="mb-3"><label>Nama Jabtan</label><input type="text" name="nama_jabatan" class="form-control" required></div>
    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('jabatan.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection