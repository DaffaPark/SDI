@extends('layouts.admin')
@section('title', 'Edit Unit')
@section('content')
<h1>Edit Unit</h1>
<form action="{{ route('unit.update', $unit['id_unit']) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3"><label>Nama Unit</label><input type="text" name="nama_unit" value="{{ $unit['nama_unit'] }}" class="form-control" required></div>
    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('unit.index') }}" class="btn btn-secondary">Batal</a>
</form>
<pre>{{ json_encode($unit, JSON_PRETTY_PRINT) }}</pre>
@endsection