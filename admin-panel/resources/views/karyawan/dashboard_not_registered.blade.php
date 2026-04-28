@extends('karyawan.layout')

@section('title', 'Dashboard')

@section('content')
<div class="alert alert-warning">
    <h4>Akun Anda berhasil login, tetapi data pegawai belum terdaftar di sistem.</h4>
    <p>Silakan hubungi admin SDI untuk mendaftarkan data Anda. Setelah terdaftar, Anda dapat mengakses fitur karyawan.</p>
</div>
<a href="{{ route('logout') }}" class="btn btn-primary"
   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
   Logout
</a>
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>
@endsection