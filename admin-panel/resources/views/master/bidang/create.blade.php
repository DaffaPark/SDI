@extends('layouts.admin')
@section('title', 'Tambah Bidang')
@section('content')
<h1>Tambah Bidang</h1>
<form action="{{ route('bidang.store') }}" method="POST">
    @csrf
    <div class="mb-3"><label>Nama Bidang</label><input name="nama_bidang" class="form-control" required></div>
    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('bidang.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection