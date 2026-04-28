@extends('layouts.admin')

@section('title', 'Sinkronisasi Keycloak')

@section('content')
<h1>Sinkronisasi Pegawai ke Keycloak</h1>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card">
    <div class="card-body">
        <p>Klik tombol di bawah untuk mendaftarkan semua pegawai yang ada di database ke Keycloak.</p>
        <form action="{{ route('sync.keycloak') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-primary" onclick="return confirm('Yakin ingin sinkronisasi semua pegawai?')">
                Mulai Sinkronisasi
            </button>
        </form>
    </div>
</div>
@endsection