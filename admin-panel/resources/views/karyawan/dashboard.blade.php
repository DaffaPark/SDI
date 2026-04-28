@extends('karyawan.layout')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <!-- Selamat Datang -->
    <div class="col-12 mb-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h4>Selamat Datang, {{ Auth::user()->name ?? 'Pegawai' }}</h4>
                <p>ID Pegawai: {{ $idPegawai }}</p>
            </div>
        </div>
    </div>

    <!-- Jadwal Hari Ini -->
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Jadwal Hari Ini</h5>
            </div>
            <div class="card-body">
                @if(!empty($jadwal) && isset($jadwal['shift']))
                    <h4>{{ $jadwal['shift']['nama_shift'] }}</h4>
                    <p class="mb-1">
                        <i class="bi bi-clock"></i>
                        {{ $jadwal['shift']['jam_masuk'] }} - {{ $jadwal['shift']['jam_pulang'] }}
                    </p>
                    <span class="badge bg-primary">{{ $jadwal['shift']['kode_shift'] }}</span>
                @else
                    <div class="alert alert-warning mb-0">
                        Tidak ada jadwal untuk hari ini. Hubungi admin jika ini kesalahan.
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Absensi Hari Ini -->
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Absensi Hari Ini</h5>
            </div>
            <div class="card-body text-center">
                @if($todayAbsensi && $todayAbsensi['jam_masuk'])
                    <div class="alert alert-success mb-3">
                        <i class="bi bi-check-circle"></i> Anda sudah absen masuk
                        <br><strong>{{ $todayAbsensi['jam_masuk'] }}</strong>
                    </div>
                @else
                    <button id="absenMasukBtn" class="btn btn-primary btn-lg mb-2">
                        <i class="bi bi-box-arrow-in-right"></i> Absen Masuk
                    </button>
                @endif

                @if($todayAbsensi && $todayAbsensi['jam_pulang'])
                    <div class="alert alert-info mb-3">
                        <i class="bi bi-flag"></i> Anda sudah absen pulang
                        <br><strong>{{ $todayAbsensi['jam_pulang'] }}</strong>
                    </div>
                @elseif($todayAbsensi && $todayAbsensi['jam_masuk'])
                    <button id="absenPulangBtn" class="btn btn-danger btn-lg mb-2">
                        <i class="bi bi-box-arrow-right"></i> Absen Pulang
                    </button>
                @endif

                <p class="text-muted mt-2"><small>Lokasi akan diambil otomatis dari GPS perangkat Anda.</small></p>
                <div id="absenStatus" class="mt-2"></div>
            </div>
        </div>
    </div>
</div>

<!-- Riwayat Absensi Bulan Ini -->
<div class="card mb-4">
    <div class="card-header bg-secondary text-white">
        <h5 class="mb-0">Riwayat Absensi Bulan Ini</h5>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr><th>Tanggal</th><th>Masuk</th><th>Pulang</th></tr>
            </thead>
            <tbody>
                @forelse($absensiHariIni ?? [] as $a)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($a['tanggal'])->format('d M Y') }}</td>
                    <td>{{ $a['jam_masuk'] ?? '-' }}</td>
                    <td>{{ $a['jam_pulang'] ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="3" class="text-center">Belum ada data absensi bulan ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Rekap Kehadiran -->
<div class="card mb-4">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0">Rekap Kehadiran Bulan Ini</h5>
    </div>
    <div class="card-body">
        <div class="row text-center">
            <div class="col">
                <div class="border rounded p-2 bg-light">
                    <h6>Hadir</h6>
                    <h3 class="text-success">{{ $rekap['hadir'] ?? 0 }}</h3>
                </div>
            </div>
            <div class="col">
                <div class="border rounded p-2 bg-light">
                    <h6>Terlambat</h6>
                    <h3 class="text-warning">{{ $rekap['terlambat'] ?? 0 }}</h3>
                </div>
            </div>
            <div class="col">
                <div class="border rounded p-2 bg-light">
                    <h6>Izin</h6>
                    <h3 class="text-info">{{ $rekap['izin'] ?? 0 }}</h3>
                </div>
            </div>
            <div class="col">
                <div class="border rounded p-2 bg-light">
                    <h6>Sakit</h6>
                    <h3 class="text-primary">{{ $rekap['sakit'] ?? 0 }}</h3>
                </div>
            </div>
            <div class="col">
                <div class="border rounded p-2 bg-light">
                    <h6>Alpa</h6>
                    <h3 class="text-danger">{{ $rekap['alpa'] ?? 0 }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Fungsi untuk mendapatkan lokasi
    function getLocation(callback) {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                (pos) => callback({
                    latitude: pos.coords.latitude,   // ✅ nama property: latitude
                    longitude: pos.coords.longitude  // ✅ nama property: longitude
                }),
                (err) => {
                    alert('Gagal mendapatkan lokasi. Pastikan GPS aktif dan izin diberikan.');
                    console.error(err);
                }
            );
        } else {
            alert('Geolocation tidak didukung browser Anda.');
        }
    }

    // Fungsi untuk mengirim absen
    async function absen(type) {
        const btn = document.getElementById(type === 'masuk' ? 'absenMasukBtn' : 'absenPulangBtn');
        btn.disabled = true;
        btn.innerHTML = 'Memproses...';

        getLocation(async (coords) => {
            try {
                const res = await fetch(`/karyawan/absen/${type}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        latitude: coords.latitude,   // ✅ sesuai dengan yang dibuat di getLocation
                        longitude: coords.longitude  // ✅
                    })
                });

                if (res.redirected) {
                    window.location.href = res.url;
                } else {
                    location.reload();
                }
            } catch (e) {
                alert('Gagal menghubungi server.');
                btn.disabled = false;
                btn.innerHTML = type === 'masuk' ? 'Absen Masuk' : 'Absen Pulang';
            }
        });
    }

    // Pasang event listener
    const masukBtn = document.getElementById('absenMasukBtn');
    const pulangBtn = document.getElementById('absenPulangBtn');
    if (masukBtn) masukBtn.addEventListener('click', () => absen('masuk'));
    if (pulangBtn) pulangBtn.addEventListener('click', () => absen('pulang'));
</script>
@endpush