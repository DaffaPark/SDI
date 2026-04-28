@extends('layouts.admin')
@section('title', 'Tambah Status Kerja')
@section('content')
<h1>Tambah Status Kerja</h1>
<form action="{{ route('status-kerja.store') }}" method="POST">
    @csrf
    <div class="mb-3"><label>Nama Status kerja</label><input type="text" name="nama_status_kerja" class="form-control" required></div>
    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('status-kerja.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection