@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<h1>Dashboard Admin SDI</h1>
<p>Selamat datang, {{ Auth::user()->name }}!</p>
<p>Role: {{ implode(', ', session('roles', [])) }}</p>
<p>Token: {{ substr(session('access_token'), 0, 50) }}...</p>
@endsection
