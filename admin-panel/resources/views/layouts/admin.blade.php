<!DOCTYPE html>
<html>
<head>
    <title>@yield('title') - Admin SDI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">SDI Admin</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('pegawai.index') }}">Pegawai</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('jadwal.index') }}">Jadwal</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('cuti.index') }}">Cuti</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('kompensasi.index') }}">Kompensasi</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('slip.index') }}">Slip Gaji</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('absensi.index') }}">Absensi</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('pengajuan-absen.index') }}">Pengajuan Absen</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('keycloak-users.index') }}">Akun Keycloak</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('tukar-dinas.index') }}">Tukar Dinas</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('sync.index') }}">Sync Keycloak</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Master</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('unit.index') }}">Unit</a></li>
                            <li><a class="dropdown-item" href="{{ route('jabatan.index') }}">Jabatan</a></li>
                            <li><a class="dropdown-item" href="{{ route('bidang.index') }}">Bidang</a></li>
                            <li><a class="dropdown-item" href="{{ route('departemen.index') }}">Departemen</a></li>
                            <li><a class="dropdown-item" href="{{ route('status-kerja.index') }}">Status Kerja</a></li>
                            <li><a class="dropdown-item" href="{{ route('shift.index') }}">Shift</a></li>
                            <li><a class="dropdown-item" href="{{ route('kategori-cuti.index') }}">Kategori Cuti</a></li>
                        </ul>
                    </li>
                </ul>
                <form action="{{ route('logout') }}" method="POST" class="d-flex">
                    @csrf
                    <button class="btn btn-outline-light">Logout</button>
                </form>
            </div>
        </div>
    </nav>
    <div class="container mt-4">
        @yield('content')
    </div>
    @stack('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>