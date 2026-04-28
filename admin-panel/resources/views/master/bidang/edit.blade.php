@extends('layouts.admin')
@section('title', 'Edit Bidang')
@section('content')
<h1>Edit Bidang</h1>
<form action="{{ route('bidang.update', $bidang['id_bidang']) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3"><label>Nama Bidang</label><input name="nama_bidang" value="{{ $bidang['nama_bidang'] }}" class="form-control" required></div>
    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('bidang.index') }}" class="btn btn-secondary">Batal</a>
</form>
<pre>{{ json_encode($bidang, JSON_PRETTY_PRINT) }}</pre>
@endsection