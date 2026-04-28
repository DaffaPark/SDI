@extends('layouts.admin')
@section('title', 'Edit Kategori')
@section('content')
<h1>Edit Kategori</h1>
<form action="{{ route('kategori-cuti.update', $kategori['id_kategori']) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3"><label>Nama</label><input name="nama" value="{{ $kategori['nama'] }}" class="form-control" required></div>
    <div class="mb-3"><label>Jenis</label><select name="jenis" class="form-select"><option value="1" {{ $kategori['jenis']==1?'selected':'' }}>Cuti</option><option value="2" {{ $kategori['jenis']==2?'selected':'' }}>Izin</option><option value="3" {{ $kategori['jenis']==3?'selected':'' }}>Sakit</option></select></div>
    <button class="btn btn-success">Simpan</button>
</form>
<pre>{{ json_encode($kategori, JSON_PRETTY_PRINT) }}</pre>
@endsection