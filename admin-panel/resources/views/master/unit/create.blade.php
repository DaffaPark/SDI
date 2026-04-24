@extends('layouts.admin')
@section('title', 'Tambah Unit')
@section('content')
<h1>Tambah Unit</h1>
<form action="{{ route('unit.store') }}" method="POST">
    @csrf
    <div class="mb-3"><label>Nama Unit</label><input type="text" name="nama_unit" class="form-control" required></div>
    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('unit.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection