@extends('layouts.admin')
@section('title', 'Tambah Kategori')
@section('content')
<h1>Tambah Kategori Cuti</h1>
<form action="{{ route('kategori-cuti.store') }}" method="POST">
    @csrf
    <div class="mb-3"><label>Nama</label><input name="nama" class="form-control" required></div>
    <div class="mb-3"><label>Jenis</label><select name="jenis" class="form-select"><option value="1">Cuti</option><option value="2">Izin</option><option value="3">Sakit</option></select></div>
    <button class="btn btn-success">Simpan</button>
</form>
@endsection