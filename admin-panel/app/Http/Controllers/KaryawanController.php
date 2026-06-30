<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KaryawanController extends Controller
{
    protected $api;

    public function __construct(ApiService $api)
    {
        $this->api = $api;
    }

    private function getPegawaiData($idPegawai): array
    {
        try {
            $pegawai = $this->api->get('/pegawai/' . $idPegawai);
            return is_array($pegawai) ? $pegawai : [];
        } catch (\Exception $e) {
            return [];
        }
    }

    private function getPegawaiList($limit = 5000): array
    {
        try {
            $response = $this->api->get('/pegawai?batas=' . (int) $limit);
            $items = is_array($response) && isset($response['data']) ? $response['data'] : $response;
            return is_array($items) ? $items : [];
        } catch (\Exception $e) {
            return [];
        }
    }

    private function getLookupOptions(string $endpoint, array $idKeys, array $labelKeys, array $fallback = []): array
    {
        try {
            $response = $this->api->get($endpoint);
            $items = is_array($response) && isset($response['data']) ? $response['data'] : $response;
            $items = is_array($items) ? $items : [];

            $options = [];
            foreach ($items as $item) {
                if (!is_array($item)) {
                    continue;
                }

                $id = null;
                foreach ($idKeys as $key) {
                    if (isset($item[$key]) && $item[$key] !== '') {
                        $id = $item[$key];
                        break;
                    }
                }

                $label = null;
                foreach ($labelKeys as $key) {
                    if (!empty($item[$key])) {
                        $label = $item[$key];
                        break;
                    }
                }

                if ($id !== null && $label !== null) {
                    $options[(string) $id] = (string) $label;
                }
            }

            return $options ?: $fallback;
        } catch (\Exception $e) {
            return $fallback;
        }
    }

    private function extractNestedLabel(array $item, array $paths, string $fallback = '-'): string
    {
        foreach ($paths as $path) {
            $value = $item;
            $valid = true;
            foreach ($path as $segment) {
                if (!is_array($value) || !array_key_exists($segment, $value)) {
                    $valid = false;
                    break;
                }
                $value = $value[$segment];
            }

            if ($valid && $value !== null && $value !== '') {
                return (string) $value;
            }
        }

        return $fallback;
    }

    private function getPegawaiCandidates($excludeId = null): array
    {
        $items = $this->getPegawaiList(5000);
        $excludeId = $excludeId ? (int) $excludeId : null;

        $filtered = [];
        foreach ($items as $item) {
            if (!is_array($item)) {
                continue;
            }

            $id = (int) ($item['id_pegawai'] ?? $item['id'] ?? 0);
            if (!$id || ($excludeId && $id === $excludeId)) {
                continue;
            }

            $filtered[] = [
                'id_pegawai' => $id,
                'nik' => (string) ($item['nik'] ?? $item['NIK'] ?? '-'),
                'nama_pegawai' => (string) ($item['nama_pegawai'] ?? $item['nama'] ?? '-'),
                'unit' => $this->extractNestedLabel($item, [
                    ['unit', 'nama_unit'],
                    ['nama_unit'],
                    ['unit'],
                ]),
                'jabatan' => $this->extractNestedLabel($item, [
                    ['jabatan', 'nama_jabatan'],
                    ['nama_jabatan'],
                    ['jabatan'],
                ]),
            ];
        }

        usort($filtered, function ($a, $b) {
            return strcasecmp($a['nama_pegawai'], $b['nama_pegawai']);
        });

        return $filtered;
    }

    private function isPjRequired(array $pegawai): bool
    {
        $idJabatan = (int) ($pegawai['id_jabatan'] ?? 0);
        $pj = $pegawai['pj'] ?? null;
        return empty($pj) && !in_array($idJabatan, [5, 9], true);
    }

    private function formatApiDateValue($value)
    {
        if (!$value || $value === '0000-00-00') {
            return null;
        }

        if (is_string($value) && str_contains($value, 'T')) {
            return $value;
        }

        try {
            return Carbon::parse($value)->format('Y-m-d\T00:00:00\Z');
        } catch (\Exception $e) {
            return $value;
        }
    }

    private function formatDateInputValue($value): ?string
    {
        if (!$value || $value === '0000-00-00') {
            return null;
        }

        try {
            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    private function buildPegawaiPayload(array $pegawai, array $overrides = []): array
    {
        $payload = $pegawai;

        $payload['tmt'] = $this->formatApiDateValue($pegawai['tmt'] ?? null);
        $payload['pensiun'] = $this->formatApiDateValue($pegawai['pensiun'] ?? null);

        foreach ($overrides as $key => $value) {
            if (in_array($key, ['tmt', 'pensiun'], true)) {
                $payload[$key] = $this->formatApiDateValue($value);
                continue;
            }

            $payload[$key] = $value;
        }

        return $payload;
    }

    private function normalizePasswordModalMessage(string $text): string
    {
        return trim($text) !== '' ? trim($text) : 'Lengkapi data Anda terlebih dahulu.';
    }

    public function dashboard(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $idPegawai = session('id_pegawai');
        if (!$idPegawai) {
            return view('karyawan.dashboard_not_registered');
        }

        $nowApp = Carbon::now('Asia/Makassar');

        // 1. Jadwal hari ini (harus berisi data shift termasuk beban_jam, jam_masuk, jam_pulang)
        try {
            $jadwal = $this->api->getWithQuery('/jadwal/hari-ini', ['id_pegawai' => $idPegawai]);
        } catch (\Exception $e) {
            $jadwal = [];
        }

        // 1b. Jadwal bulanan (untuk tabel "Jadwal Presensi")
        try {
            $jadwalBulanan = $this->api->getWithQuery('/jadwal/bulanan', [
                'id_pegawai' => $idPegawai,
                'bulan' => $nowApp->format('m'),
                'tahun' => $nowApp->format('Y'),
            ]);
        } catch (\Exception $e) {
            $jadwalBulanan = [];
        }

        // 2. Status absensi hari ini
        try {
            $absensiHariIni = $this->api->getWithQuery('/absensi/riwayat', [
                'id_pegawai' => $idPegawai,
                'bulan' => $nowApp->format('m'),
                'tahun' => $nowApp->format('Y'),
            ]);

            // Normalisasi tanggal agar pencarian "hari ini" konsisten
            $absensiHariIni = collect($absensiHariIni)->map(function ($row) {
                $tanggal = $row['tanggal'] ?? $row['tgl_absen'] ?? null;
                if ($tanggal) {
                    try {
                        $row['tanggal'] = Carbon::parse($tanggal)->format('Y-m-d');
                    } catch (\Exception $e) {
                        // keep original if parse fails
                    }
                }
                return $row;
            })->values()->all();

            $todayAbsensi = collect($absensiHariIni)->firstWhere('tanggal', $nowApp->format('Y-m-d'));
        } catch (\Exception $e) {
            $absensiHariIni = [];
            $todayAbsensi = null;
        }

        try {
            $rekap = $this->api->getWithQuery('/absensi/rekap', [
                'id_pegawai' => $idPegawai,
                'bulan' => $nowApp->format('m'),
                'tahun' => $nowApp->format('Y'),
            ]);
        } catch (\Exception $e) {
            $rekap = [];
        }

        return view('karyawan.dashboard', compact(
            'jadwal', 'jadwalBulanan', 'absensiHariIni', 'todayAbsensi', 'rekap', 'idPegawai'
        ));
    }

    /**
     * Helper: ambil jadwal & absensi hari ini untuk validasi server-side.
     */
    private function getJadwalHariIni($idPegawai)
    {
        try {
            return $this->api->getWithQuery('/jadwal/hari-ini', ['id_pegawai' => $idPegawai]);
        } catch (\Exception $e) {
            return [];
        }
    }

    private function getAbsensiHariIni($idPegawai)
    {
        $nowApp = Carbon::now('Asia/Makassar');
        try {
            $rows = $this->api->getWithQuery('/absensi/riwayat', [
                'id_pegawai' => $idPegawai,
                'bulan' => $nowApp->format('m'),
                'tahun' => $nowApp->format('Y'),
            ]);
            return collect($rows)->first(function ($row) use ($nowApp) {
                $tanggal = $row['tanggal'] ?? $row['tgl_absen'] ?? null;
                if (!$tanggal) {
                    return false;
                }

                try {
                    return Carbon::parse($tanggal, 'Asia/Makassar')->format('Y-m-d') === $nowApp->format('Y-m-d');
                } catch (\Exception $e) {
                    return false;
                }
            });
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Respons sukses yang JSON-aware. Dipakai oleh absenMasuk/absenPulang
     * karena dipanggil via fetch() (JS) di dashboard, bukan submit form biasa.
     */
    private function responseSukses(Request $request, string $pesan)
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['message' => $pesan, 'success' => $pesan]);
        }
        return back()->with('success', $pesan);
    }

    /**
     * Respons gagal yang JSON-aware, dengan status code agar fetch()
     * di frontend bisa membedakan res.ok true/false.
     */
    private function responseGagal(Request $request, string $pesan, int $status = 422)
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['message' => $pesan, 'error' => $pesan], $status);
        }
        return back()->with('error', $pesan);
    }

    // ─────────────────────────────────────────────────────────
    // ABSEN MASUK
    // Aturan: hanya bisa absen mulai (jam_masuk shift - 1 jam)
    // ─────────────────────────────────────────────────────────
    public function riwayatPresensi(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $idPegawai = session('id_pegawai');
        if (!$idPegawai) {
            return view('karyawan.dashboard_not_registered');
        }

        $now = Carbon::now('Asia/Makassar');
        $bulan = (int) $request->query('bulan', $now->format('m'));
        $tahun = (int) $request->query('tahun', $now->format('Y'));
        $bulan = max(1, min(12, $bulan));
        $tahun = max(2000, $tahun);

        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];
        $periodeLabel = ($namaBulan[$bulan] ?? 'Bulan') . ' ' . $tahun;

        try {
            $rekap = $this->api->getWithQuery('/absensi/rekap', [
                'id_pegawai' => $idPegawai,
                'bulan' => sprintf('%02d', $bulan),
                'tahun' => $tahun,
            ]);
        } catch (\Exception $e) {
            $rekap = [];
        }

        try {
            $riwayatRows = $this->api->getWithQuery('/absensi/riwayat-presensi', [
                'id_pegawai' => $idPegawai,
                'bulan' => sprintf('%02d', $bulan),
                'tahun' => $tahun,
            ]);
        } catch (\Exception $e) {
            try {
                $jadwalBulanan = $this->api->getWithQuery('/jadwal/bulanan', [
                    'id_pegawai' => $idPegawai,
                    'bulan' => sprintf('%02d', $bulan),
                    'tahun' => $tahun,
                ]);
            } catch (\Exception $inner) {
                $jadwalBulanan = [];
            }

            try {
                $absensiBulanan = $this->api->getWithQuery('/absensi/riwayat', [
                    'id_pegawai' => $idPegawai,
                    'bulan' => sprintf('%02d', $bulan),
                    'tahun' => $tahun,
                ]);
            } catch (\Exception $inner) {
                $absensiBulanan = [];
            }

            $riwayatRows = $this->buildRiwayatPresensiRows($jadwalBulanan, $absensiBulanan);
        }

        $riwayatRows = collect($riwayatRows)->map(function ($row) {
            $status = strtolower(trim((string) ($row['status'] ?? $row['status_text'] ?? '')));
            $kategori = strtolower(trim((string) ($row['kategori'] ?? '')));
            $row['is_cuti_izin_sakit'] = in_array($status, ['cuti', 'izin', 'sakit'], true)
                || in_array($kategori, ['cuti', 'izin', 'sakit'], true);
            $row['is_libur'] = !empty($row['is_libur']) || $status === 'libur';
            $row['has_schedule'] = !empty($row['has_schedule']);
            $row['has_attendance'] = !empty($row['has_attendance']);
            $row['telat_menit'] = (int) ($row['telat_menit'] ?? 0);
            return $row;
        })->values()->all();

        $totalTelatMenit = collect($riwayatRows)->sum('telat_menit');
        $totalCutiHari = (int) ($rekap['cuti'] ?? 0);

        return view('karyawan.riwayat-presensi', [
            'idPegawai' => $idPegawai,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'periodeLabel' => $periodeLabel,
            'riwayatRows' => $riwayatRows,
            'rekap' => $rekap,
            'totalCutiHari' => $totalCutiHari,
            'totalIzin' => (int) ($rekap['izin'] ?? 0),
            'totalSakit' => (int) ($rekap['sakit'] ?? 0),
            'totalTelatMenit' => (int) $totalTelatMenit,
        ]);
    }

    private function buildRiwayatPresensiRows($jadwalBulanan, $absensiBulanan): array
    {
        $jadwalByTanggal = collect($jadwalBulanan ?? [])->mapWithKeys(function ($row) {
            $tanggal = $this->extractTanggal($row);
            return $tanggal ? [$tanggal => $row] : [];
        });

        $absensiByTanggal = collect($absensiBulanan ?? [])->mapWithKeys(function ($row) {
            $tanggal = $this->extractTanggal($row);
            return $tanggal ? [$tanggal => $row] : [];
        });

        $tanggalList = collect(array_unique(array_merge(
            $jadwalByTanggal->keys()->all(),
            $absensiByTanggal->keys()->all()
        )))->sort()->values();

        return $tanggalList->map(function ($tanggal) use ($jadwalByTanggal, $absensiByTanggal) {
            $jadwal = $jadwalByTanggal->get($tanggal, []);
            $absen = $absensiByTanggal->get($tanggal, []);
            $shift = $jadwal['shift'] ?? [];
            $statusText = strtolower(trim((string) ($absen['status'] ?? '')));
            $isLibur = !empty($shift['is_libur']);
            $isCutiIzinSakit = str_contains($statusText, 'cuti')
                || str_contains($statusText, 'izin')
                || str_contains($statusText, 'sakit');

            $jadwalMasuk = $this->formatJam($shift['jam_masuk'] ?? ($jadwal['jam_masuk'] ?? null));
            $jadwalPulang = $this->formatJam($shift['jam_pulang'] ?? ($jadwal['jam_pulang'] ?? null));
            $jamMasuk = $this->formatJam($absen['jam_masuk'] ?? null);
            $jamPulang = $this->formatJam($absen['jam_pulang'] ?? null);
            $telatMenit = $this->hitungTelatMenit($tanggal, $jadwalMasuk, $jamMasuk);
            $hasSchedule = !empty($jadwalMasuk) || !empty($jadwalPulang);
            $hasAttendance = !empty($jamMasuk) || !empty($jamPulang);

            return [
                'tanggal' => $tanggal,
                'jadwal_masuk' => $jadwalMasuk,
                'jam_masuk' => $jamMasuk,
                'jadwal_pulang' => $jadwalPulang,
                'jam_pulang' => $jamPulang,
                'telat_menit' => $telatMenit,
                'status_text' => $statusText,
                'is_libur' => $isLibur,
                'is_cuti_izin_sakit' => $isCutiIzinSakit,
                'has_schedule' => $hasSchedule,
                'has_attendance' => $hasAttendance,
            ];
        })->values()->all();
    }

    private function hitungTotalCutiBulan($cutiPengajuan, int $bulan, int $tahun): int
    {
        $totalHari = 0;
        $mulaiBulan = Carbon::createFromDate($tahun, $bulan, 1, 'Asia/Makassar')->startOfMonth();
        $selesaiBulan = Carbon::createFromDate($tahun, $bulan, 1, 'Asia/Makassar')->endOfMonth();

        foreach (($cutiPengajuan ?? []) as $row) {
            $status = strtolower(trim((string) ($row['StatusKeseluruhan'] ?? $row['status_keseluruhan'] ?? '')));
            if ($status !== 'disetujui') {
                continue;
            }

            $jenis = strtolower(trim((string) ($row['JenisCuti'] ?? $row['jenis_cuti'] ?? '')));
            if (!in_array($jenis, ['tahunan', 'besar'], true)) {
                continue;
            }

            $mulai = $this->parseTanggal($row['TanggalMulai'] ?? $row['tanggal_mulai'] ?? null);
            $selesai = $this->parseTanggal($row['TanggalSelesai'] ?? $row['tanggal_selesai'] ?? null) ?: $mulai;

            if (!$mulai || !$selesai) {
                continue;
            }

            $rangeMulai = $mulai->lt($mulaiBulan) ? $mulaiBulan->copy() : $mulai->copy();
            $rangeSelesai = $selesai->gt($selesaiBulan) ? $selesaiBulan->copy() : $selesai->copy();

            if ($rangeMulai->gt($rangeSelesai)) {
                continue;
            }

            $totalHari += $rangeMulai->diffInDays($rangeSelesai) + 1;
        }

        return $totalHari;
    }

    private function extractTanggal($row): ?string
    {
        $tanggal = $row['tanggal'] ?? $row['tgl_absen'] ?? $row['tgl_jadwal'] ?? null;
        if (!$tanggal) {
            return null;
        }

        try {
            return Carbon::parse($tanggal)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    private function parseTanggal($value): ?Carbon
    {
        if (!$value) {
            return null;
        }

        try {
            return Carbon::parse($value, 'Asia/Makassar')->startOfDay();
        } catch (\Exception $e) {
            return null;
        }
    }

    private function formatJam($value): ?string
    {
        if (!$value) {
            return null;
        }

        try {
            return Carbon::parse($value)->format('H:i');
        } catch (\Exception $e) {
            return substr((string) $value, 0, 5) ?: null;
        }
    }

    private function hitungTelatMenit(string $tanggal, ?string $jadwalMasuk, ?string $jamMasuk): int
    {
        if (!$jadwalMasuk || !$jamMasuk) {
            return 0;
        }

        try {
            $jadwal = Carbon::createFromFormat('Y-m-d H:i', $tanggal . ' ' . $jadwalMasuk, 'Asia/Makassar');
            $masuk = Carbon::createFromFormat('Y-m-d H:i', $tanggal . ' ' . $jamMasuk, 'Asia/Makassar');
            if ($masuk->lte($jadwal)) {
                return 0;
            }

            return (int) $jadwal->diffInMinutes($masuk);
        } catch (\Exception $e) {
            return 0;
        }
    }

    public function absenMasuk(Request $request)
    {
        if (!Auth::check() || !session('id_pegawai')) {
            return $this->responseGagal($request, 'Sesi tidak valid. ID Pegawai tidak ditemukan.', 401);
        }

        $idPegawai = session('id_pegawai');

        // Ambil jadwal hari ini untuk validasi
        $jadwal = $this->getJadwalHariIni($idPegawai);
        $shift  = $jadwal['shift'] ?? null;

        if (!$shift) {
            return $this->responseGagal($request, 'Tidak ada jadwal shift untuk hari ini.');
        }

        if (!empty($shift['is_libur'])) {
            return $this->responseGagal($request, 'Hari ini jadwal libur, tidak perlu absen.');
        }

        $jamMasukShift = $shift['jam_masuk'] ?? null;
        if (!$jamMasukShift) {
            return $this->responseGagal($request, 'Data jam masuk shift tidak valid.');
        }

        // Cek apakah sudah absen masuk hari ini
        $todayAbsensi = $this->getAbsensiHariIni($idPegawai);
        if ($todayAbsensi && !empty($todayAbsensi['jam_masuk'])) {
            return $this->responseGagal($request, 'Anda sudah absen masuk hari ini.');
        }

        $now           = Carbon::now('Asia/Makassar');
        $earliestMasuk = Carbon::today('Asia/Makassar')->setTimeFromTimeString($jamMasukShift)->subHour();

        if ($now->lt($earliestMasuk)) {
            return $this->responseGagal($request,
                'Belum waktunya absen masuk. Absen masuk dibuka pada '
                . $earliestMasuk->format('H:i') . '.'
            );
        }

        if (!$request->filled('latitude') || !$request->filled('longitude')) {
            return $this->responseGagal($request, 'Lokasi GPS wajib diisi untuk absen masuk.');
        }

        // Lanjut kirim ke API
        $data = [
            'id_pegawai' => $idPegawai,
            'latitude'   => (float) ($request->latitude ?? 0),
            'longitude'  => (float) ($request->longitude ?? 0),
        ];

        try {
            $this->api->post('/absensi/masuk', $data);
            return $this->responseSukses($request, 'Absen masuk berhasil');
        } catch (\Exception $e) {
            return $this->responseGagal($request, 'Gagal: ' . $e->getMessage());
        }
    }

    // ─────────────────────────────────────────────────────────
    // ABSEN PULANG
    // Aturan: hanya bisa absen jika
    //  (a) sekarang >= jam_pulang shift, ATAU
    //  (b) sekarang >= (jam_absen_masuk + beban_jam)  ← untuk kasus telat
    // ─────────────────────────────────────────────────────────
    public function absenPulang(Request $request)
    {
        if (!Auth::check() || !session('id_pegawai')) {
            return $this->responseGagal($request, 'Sesi tidak valid', 401);
        }

        $idPegawai = session('id_pegawai');

        $jadwal = $this->getJadwalHariIni($idPegawai);
        $shift  = $jadwal['shift'] ?? null;

        if (!$shift) {
            return $this->responseGagal($request, 'Tidak ada jadwal shift untuk hari ini.');
        }

        $todayAbsensi = $this->getAbsensiHariIni($idPegawai);
        if (!$todayAbsensi || empty($todayAbsensi['jam_masuk'])) {
            return $this->responseGagal($request, 'Anda belum melakukan absen masuk hari ini.');
        }
        if (!empty($todayAbsensi['jam_pulang'])) {
            return $this->responseGagal($request, 'Anda sudah absen pulang hari ini.');
        }

        $now            = Carbon::now('Asia/Makassar');
        $jamPulangShift = $shift['jam_pulang'] ?? null;
        $bebanJam       = isset($shift['beban_jam']) ? (int) $shift['beban_jam'] : 0;

        $earliestPulang = null;
        $okShiftPulang  = false;
        if ($jamPulangShift) {
            $earliestPulang = Carbon::today('Asia/Makassar')->setTimeFromTimeString($jamPulangShift);
            // Handle shift malam: jika jam_pulang < jam_masuk, berarti shift lewat tengah malam
            if (!empty($shift['jam_masuk'])
                && Carbon::createFromFormat('H:i:s', $jamPulangShift)
                    ->lt(Carbon::createFromFormat('H:i:s', $shift['jam_masuk']))) {
                $earliestPulang = $earliestPulang->addDay();
            }
            $okShiftPulang = $now->gte($earliestPulang);
        }

        $okBebanPulang = false;
        $earliestPulangByBeban = null;
        if ($bebanJam > 0) {
            $earliestPulangByBeban = Carbon::parse(
                $now->format('Y-m-d') . ' ' . $todayAbsensi['jam_masuk'],
                'Asia/Makassar'
            )->addHours($bebanJam);
            $okBebanPulang = $now->gte($earliestPulangByBeban);
        }

        // Server yang menentukan sendiri apakah ini "sudah waktunya" atau
        // "lebih awal" — TIDAK mengandalkan klaim dari frontend, supaya
        // alur password tidak bisa dilewati hanya dengan memanipulasi request.
        $sudahWaktunya = $okShiftPulang || $okBebanPulang;

        if ($sudahWaktunya) {
            // ── SUDAH WAKTUNYA PULANG: wajib geolokasi, tanpa password ──
            if (!$request->filled('latitude') || !$request->filled('longitude')) {
                return $this->responseGagal($request, 'Lokasi GPS wajib diisi untuk absen pulang.');
            }

            try {
                $this->api->post('/absensi/pulang', [
                    'id_pegawai' => $idPegawai,
                    'latitude'   => (float) $request->latitude,
                    'longitude'  => (float) $request->longitude,
                ]);
                return $this->responseSukses($request, 'Absen pulang berhasil');
            } catch (\Exception $e) {
                return $this->responseGagal($request, $e->getMessage());
            }
        }

        // ── BELUM WAKTUNYA PULANG: wajib konfirmasi password, tanpa geolokasi ──
        $request->validate([
            'password' => 'required|string',
        ], [
            'password.required' => 'Password wajib diisi untuk konfirmasi pulang lebih awal.',
        ]);

        $passwordHash = strtolower((string) Auth::user()->password);
        $passwordInputHash = md5((string) $request->password);

        if ($passwordHash !== $passwordInputHash) {
            return $this->responseGagal($request, 'Password salah.');
        }

        try {
            $this->api->post('/absensi/pulang', [
                'id_pegawai'          => $idPegawai,
                'latitude'            => 0,
                'longitude'           => 0,
                'lewati_validasi_geo' => true,
            ]);
            return $this->responseSukses($request, 'Absen pulang lebih awal berhasil dikonfirmasi.');
        } catch (\Exception $e) {
            return $this->responseGagal($request, $e->getMessage());
        }
    }

    // Halaman pengajuan cuti
    public function cuti(Request $request)
    {
        if (!Auth::check() || !session('id_pegawai')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $idPegawai = session('id_pegawai');
        $pegawai = $this->getPegawaiData($idPegawai);
        $requiresPj = $this->isPjRequired($pegawai);

        try {
            $kategori = $this->api->get('/kategori-cuti');
        } catch (\Exception $e) {
            $kategori = [];
        }

        try {
            $pengajuan = $this->api->getWithQuery('/cuti/pengajuan', ['id_pegawai' => $idPegawai]);
        } catch (\Exception $e) {
            $pengajuan = [];
        }

        $pjCandidates = $requiresPj ? $this->getPegawaiCandidates($idPegawai) : [];

        return view('karyawan.cuti', compact(
            'kategori',
            'pengajuan',
            'idPegawai',
            'pegawai',
            'requiresPj',
            'pjCandidates'
        ));
    }

    public function ajukanCuti(Request $request)
    {
        if (!Auth::check() || !session('id_pegawai')) {
            return back()->with('error', 'Sesi tidak valid');
        }

        $request->validate([
            'tanggal'      => 'required|date',
            'jenis'        => 'required|in:1,2,3',
            'id_kategori'  => 'required|numeric',
            'keterangan'   => 'nullable|string',
        ]);

        $pegawai = $this->getPegawaiData(session('id_pegawai'));
        if ($this->isPjRequired($pegawai)) {
            return back()->with('error', 'Lengkapi Penanggung Jawab (PJ) terlebih dahulu sebelum mengajukan cuti.')->withInput();
        }

        try {
            $this->api->post('/cuti/pengajuan', [
                'id_pegawai'  => session('id_pegawai'),
                'tanggal'     => $request->tanggal,
                'jenis'       => (int) $request->jenis,
                'id_kategori' => (int) $request->id_kategori,
                'keterangan'  => $request->keterangan ?? '',
                'approvers'   => [],
            ]);
            return back()->with('success', 'Pengajuan cuti berhasil dikirim');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function slipGaji(Request $request)
    {
        if (!Auth::check() || !session('id_pegawai')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $idPegawai = session('id_pegawai');
        $tahun = $request->get('tahun', date('Y'));

        try {
            $slip = $this->api->getWithQuery('/penggajian/slip', [
                'id_pegawai' => $idPegawai,
                'tahun' => $tahun,
            ]);
        } catch (\Exception $e) {
            $slip = [];
        }

        if (!is_array($slip)) {
            $slip = [];
        }

        return view('karyawan.slip', compact('slip', 'idPegawai', 'tahun'));
    }

    public function tukarDinas(Request $request)
    {
        if (!Auth::check() || !session('id_pegawai')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $idPegawai = session('id_pegawai');
        try {
            $pengajuan = $this->api->getWithQuery('/tukar-dinas', ['id_pegawai' => $idPegawai]);
        } catch (\Exception $e) {
            $pengajuan = [];
        }

        $pegawaiList = $this->api->get('/pegawai?batas=1000');
        $shiftList = $this->api->get('/shift');

        try {
            $pengajuan = $this->api->getWithQuery('/tukar-dinas', ['status' => '']);
        } catch (\Exception $e) {
            $pengajuan = [];
        }

        if (!is_array($pengajuan)) {
            $pengajuan = [];
        }

        return view('karyawan.tukar-dinas', compact('pengajuan', 'idPegawai', 'pegawaiList', 'shiftList'));
    }

    public function ajukanTukarDinas(Request $request)
    {
        if (!Auth::check() || !session('id_pegawai')) {
            return back()->with('error', 'Sesi tidak valid');
        }

        $request->validate([
            'id_pegawai_2' => 'required|numeric',
            'tgl_tukar_1'  => 'required|date',
            'tgl_tukar_2'  => 'required|date',
            'id_shift_1'   => 'required|numeric',
            'id_shift_2'   => 'required|numeric',
        ]);

        try {
            $this->api->post('/tukar-dinas', [
                'id_pegawai_1' => session('id_pegawai'),
                'id_pegawai_2' => (int) $request->id_pegawai_2,
                'tgl_tukar_1'  => $request->tgl_tukar_1,
                'tgl_tukar_2'  => $request->tgl_tukar_2,
                'id_shift_1'   => (int) $request->id_shift_1,
                'id_shift_2'   => (int) $request->id_shift_2,
            ]);
            return back()->with('success', 'Pengajuan tukar dinas berhasil dikirim');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function pengajuanAbsen(Request $request)
    {
        $idPegawai = session('id_pegawai');
        $pegawai = $this->getPegawaiData($idPegawai);
        $requiresPj = $this->isPjRequired($pegawai);
        try {
            $pengajuan = $this->api->getWithQuery('/pengajuan-absen', ['id_pegawai' => $idPegawai]);
        } catch (\Exception $e) {
            $pengajuan = [];
        }

        $pjCandidates = $requiresPj ? $this->getPegawaiCandidates($idPegawai) : [];

        return view('karyawan.pengajuan-absen', compact(
            'pengajuan',
            'idPegawai',
            'pegawai',
            'requiresPj',
            'pjCandidates'
        ));
    }

    public function ajukanPerbaikanAbsen(Request $request)
    {
        $request->validate([
            'tanggal'   => 'required|date',
            'jam_masuk' => 'required|date_format:H:i',
            'jam_pulang'=> 'required|date_format:H:i',
            'keterangan'=> 'required',
        ]);

        $pegawai = $this->getPegawaiData(session('id_pegawai'));
        if ($this->isPjRequired($pegawai)) {
            return back()->with('error', 'Lengkapi Penanggung Jawab (PJ) terlebih dahulu sebelum mengajukan perbaikan absensi.')->withInput();
        }

        $this->api->post('/pengajuan-absen', [
            'id_pegawai' => session('id_pegawai'),
            'tanggal'    => $request->tanggal,
            'jam_masuk'  => $request->jam_masuk,
            'jam_pulang' => $request->jam_pulang,
            'keterangan' => $request->keterangan,
        ]);

        return back()->with('success', 'Pengajuan perbaikan absensi terkirim');
    }

    private function normalizeApiList($response): array
    {
        $items = is_array($response) && isset($response['data']) ? $response['data'] : $response;
        return is_array($items) ? $items : [];
    }

    private function getBawahanPj($idPj): array
    {
        $pegawaiList = $this->getPegawaiList(5000);
        $bawahan = [];

        foreach ($pegawaiList as $pegawai) {
            if (!is_array($pegawai) || (int) ($pegawai['pj'] ?? 0) !== (int) $idPj) {
                continue;
            }

            $idPegawai = (int) ($pegawai['id_pegawai'] ?? $pegawai['id'] ?? 0);
            if (!$idPegawai) {
                continue;
            }

            $bawahan[$idPegawai] = [
                'id_pegawai' => $idPegawai,
                'nik' => (string) ($pegawai['nik'] ?? $pegawai['NIK'] ?? '-'),
                'nama_pegawai' => (string) ($pegawai['nama_pegawai'] ?? $pegawai['nama'] ?? 'Pegawai #' . $idPegawai),
                'unit' => $this->extractNestedLabel($pegawai, [
                    ['unit', 'nama_unit'],
                    ['nama_unit'],
                    ['unit'],
                ]),
                'jabatan' => $this->extractNestedLabel($pegawai, [
                    ['jabatan', 'nama_jabatan'],
                    ['nama_jabatan'],
                    ['jabatan'],
                ]),
            ];
        }

        return $bawahan;
    }

    private function kategoriCutiKey(string $jenisCuti): string
    {
        $jenis = strtolower(trim($jenisCuti));
        if (str_contains($jenis, 'sakit')) {
            return 'sakit';
        }
        if (str_contains($jenis, 'izin')) {
            return 'izin';
        }
        return 'cuti';
    }

    private function kategoriCutiLabel(string $jenisCuti): string
    {
        $jenis = strtolower(trim($jenisCuti));
        return match (true) {
            str_contains($jenis, 'sakit') => 'Sakit',
            str_contains($jenis, 'izin') => 'Izin',
            $jenis === 'besar' => 'Cuti Besar',
            $jenis === 'tahunan' => 'Cuti Tahunan',
            default => $jenisCuti !== '' ? ucwords(str_replace('_', ' ', $jenisCuti)) : 'Cuti',
        };
    }

    private function buildDaftarPengajuanPj(array $bawahan, string $kategoriFilter = 'semua'): array
    {
        $rows = [];

        foreach ($bawahan as $idPegawai => $pegawai) {
            try {
                $cutiList = $this->normalizeApiList($this->api->getWithQuery('/cuti/pengajuan', ['id_pegawai' => $idPegawai]));
            } catch (\Exception $e) {
                $cutiList = [];
            }

            foreach ($cutiList as $item) {
                if (!is_array($item)) {
                    continue;
                }

                $status = strtolower((string) ($item['StatusKeseluruhan'] ?? $item['status_keseluruhan'] ?? 'pending'));
                if ($status !== 'pending') {
                    continue;
                }

                $jenisCuti = (string) ($item['JenisCuti'] ?? $item['jenis_cuti'] ?? '');
                $kategoriKey = $this->kategoriCutiKey($jenisCuti);
                if ($kategoriFilter !== 'semua' && $kategoriFilter !== $kategoriKey) {
                    continue;
                }

                $tanggalMulai = $item['TanggalMulai'] ?? $item['tanggal_mulai'] ?? null;
                $tanggalSelesai = $item['TanggalSelesai'] ?? $item['tanggal_selesai'] ?? null;

                $rows[] = [
                    'id' => (int) ($item['ID'] ?? $item['id'] ?? 0),
                    'sumber' => 'cuti',
                    'kategori_key' => $kategoriKey,
                    'kategori_label' => $this->kategoriCutiLabel($jenisCuti),
                    'pegawai' => $pegawai,
                    'tanggal_mulai' => $tanggalMulai,
                    'tanggal_selesai' => $tanggalSelesai,
                    'jumlah_hari' => (int) ($item['LamaHari'] ?? $item['lama_hari'] ?? 0),
                    'keterangan' => (string) ($item['Alasan'] ?? $item['keterangan'] ?? '-'),
                    'dibuat' => $item['CreatedAt'] ?? $item['created_at'] ?? null,
                ];
            }

            try {
                $pengambilanList = $this->normalizeApiList($this->api->getWithQuery('/cuti/pengambilan', ['id_pegawai' => $idPegawai]));
            } catch (\Exception $e) {
                $pengambilanList = [];
            }

            foreach ($pengambilanList as $item) {
                if (!is_array($item)) {
                    continue;
                }

                $status = strtolower((string) ($item['Status'] ?? $item['status'] ?? 'pending'));
                if ($status !== 'pending' || ($kategoriFilter !== 'semua' && $kategoriFilter !== 'pengambilan')) {
                    continue;
                }

                $rows[] = [
                    'id' => (int) ($item['ID'] ?? $item['id'] ?? 0),
                    'sumber' => 'pengambilan',
                    'kategori_key' => 'pengambilan',
                    'kategori_label' => 'Pengambilan Cuti',
                    'pegawai' => $pegawai,
                    'tanggal_mulai' => $item['TanggalCuti'] ?? $item['tanggal_cuti'] ?? null,
                    'tanggal_selesai' => null,
                    'jumlah_hari' => 1,
                    'keterangan' => (string) ($item['Keterangan'] ?? $item['keterangan'] ?? 'Pengambilan cuti bertahap'),
                    'dibuat' => $item['CreatedAt'] ?? $item['created_at'] ?? null,
                ];
            }
        }

        usort($rows, function ($a, $b) {
            return strcmp((string) ($b['dibuat'] ?? ''), (string) ($a['dibuat'] ?? ''));
        });

        return $rows;
    }

    public function daftarPengajuan(Request $request)
    {
        if (!Auth::check() || !session('id_pegawai')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $kategori = (string) $request->query('kategori', 'semua');
        if (!in_array($kategori, ['semua', 'cuti', 'sakit', 'izin', 'pengambilan'], true)) {
            $kategori = 'semua';
        }

        $bawahan = $this->getBawahanPj(session('id_pegawai'));
        if (empty($bawahan)) {
            abort(403, 'Halaman ini hanya tersedia untuk PJ pegawai lain.');
        }

        $pengajuan = $this->buildDaftarPengajuanPj($bawahan, $kategori);

        return view('karyawan.daftar-pengajuan', [
            'pengajuan' => $pengajuan,
            'kategori' => $kategori,
            'totalBawahan' => count($bawahan),
        ]);
    }

    public function updateStatusDaftarPengajuan(Request $request, string $sumber, int $id)
    {
        if (!Auth::check() || !session('id_pegawai')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $validated = $request->validate([
            'status' => 'required|in:disetujui,ditolak',
        ]);

        $bawahan = $this->getBawahanPj(session('id_pegawai'));
        if (empty($bawahan)) {
            abort(403, 'Halaman ini hanya tersedia untuk PJ pegawai lain.');
        }
        $bawahanIds = array_keys($bawahan);

        try {
            if ($sumber === 'cuti') {
                $pengajuan = $this->api->get('/cuti/pengajuan/' . $id);
                $idPegawai = (int) ($pengajuan['IDPegawai'] ?? $pengajuan['id_pegawai'] ?? 0);
                if (!in_array($idPegawai, $bawahanIds, true)) {
                    abort(403, 'Anda bukan PJ untuk pegawai pengajuan ini.');
                }

                $this->api->put('/admin/cuti/pengajuan/' . $id . '/status', [
                    'status' => $validated['status'],
                ]);
            } elseif ($sumber === 'pengambilan') {
                $found = false;
                foreach ($bawahanIds as $idPegawai) {
                    $items = $this->normalizeApiList($this->api->getWithQuery('/cuti/pengambilan', ['id_pegawai' => $idPegawai]));
                    foreach ($items as $item) {
                        if ((int) ($item['ID'] ?? $item['id'] ?? 0) === (int) $id) {
                            $found = true;
                            break 2;
                        }
                    }
                }

                if (!$found) {
                    abort(403, 'Anda bukan PJ untuk pegawai pengambilan cuti ini.');
                }

                $this->api->put('/cuti/pengambilan/' . $id . '/status', [
                    'status' => $validated['status'],
                ]);
            } else {
                abort(404);
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memperbarui pengajuan: ' . $e->getMessage());
        }

        $message = $validated['status'] === 'disetujui'
            ? 'Pengajuan berhasil disetujui.'
            : 'Pengajuan berhasil ditolak.';

        return back()->with('success', $message);
    }

    public function profil()
    {
        if (!Auth::check() || !session('id_pegawai')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $idPegawai = session('id_pegawai');
        $pegawai = $this->getPegawaiData($idPegawai);

        if (!$pegawai) {
            return back()->with('error', 'Data pegawai tidak ditemukan.');
        }

        $statusKawinOptions = $this->getLookupOptions('/status-kawin', ['id_status_kawin'], ['nama_status_kawin', 'nama_status'], [
            '1' => 'Belum Menikah',
            '2' => 'Menikah',
            '3' => 'Cerai Hidup',
            '4' => 'Cerai Mati',
        ]);
        $golDarahOptions = $this->getLookupOptions('/golongan-darah', ['id_golongan_darah'], ['nama_golongan_darah'], [
            '1' => 'A',
            '2' => 'B',
            '3' => 'AB',
            '4' => 'O',
            '5' => '-',
        ]);
        $pendidikanOptions = $this->getLookupOptions('/pendidikan', ['id_pendidikan'], ['nama_pendidikan'], []);
        $unitOptions = $this->getLookupOptions('/admin/unit', ['id_unit'], ['nama_unit'], []);
        $jabatanOptions = $this->getLookupOptions('/admin/jabatan', ['id_jabatan'], ['nama_jabatan'], []);
        $bidangOptions = $this->getLookupOptions('/admin/bidang', ['id_bidang'], ['nama_bidang'], []);
        $departemenOptions = $this->getLookupOptions('/admin/departemen', ['id_departemen'], ['nama_departemen'], []);
        $statusKerjaOptions = $this->getLookupOptions('/admin/status-kerja', ['id_status_kerja'], ['nama_status_kerja'], []);

        $tmtValue = $this->formatDateInputValue($pegawai['tmt'] ?? null);
        $tmtEditable = !$tmtValue;
        $pjNama = '-';
        if (!empty($pegawai['pj'])) {
            $pjData = $this->getPegawaiData($pegawai['pj']);
            $pjNama = $pjData['nama_pegawai'] ?? ('Pegawai #' . $pegawai['pj']);
        }
        $pjCandidates = $this->getPegawaiCandidates($idPegawai);

        return view('karyawan.profil', compact(
            'pegawai',
            'statusKawinOptions',
            'golDarahOptions',
            'pendidikanOptions',
            'unitOptions',
            'jabatanOptions',
            'bidangOptions',
            'departemenOptions',
            'statusKerjaOptions',
            'tmtValue',
            'tmtEditable',
            'pjNama',
            'pjCandidates'
        ));
    }

    public function updateProfil(Request $request)
    {
        if (!Auth::check() || !session('id_pegawai')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $idPegawai = session('id_pegawai');
        $pegawai = $this->getPegawaiData($idPegawai);

        if (!$pegawai) {
            return back()->with('error', 'Data pegawai tidak ditemukan.');
        }

        $tmtValue = $this->formatDateInputValue($pegawai['tmt'] ?? null);
        $statusKawinSelected = $request->input('id_status_kawin', $pegawai['id_status_kawin'] ?? null);
        $statusKawinSelectedLabel = $this->statusKawinOptionsLabel($statusKawinSelected);
        $isMarriedSelected = str_contains(strtolower($statusKawinSelectedLabel), 'nikah');

        $rules = [
            'alamat' => 'nullable|string|max:255',
            'telpon' => 'nullable|string|max:20',
            'id_status_kawin' => 'nullable|integer',
            'nama_pasangan' => $isMarriedSelected ? 'required|string|max:255' : 'nullable|string|max:255',
            'pj' => 'nullable|integer',
        ];

        if (!$tmtValue) {
            $rules['tmt'] = 'required|date';
        }

        $validated = $request->validate($rules);

        $payload = $this->buildPegawaiPayload($pegawai, [
            'alamat' => $validated['alamat'] ?? ($pegawai['alamat'] ?? null),
            'telpon' => $validated['telpon'] ?? ($pegawai['telpon'] ?? null),
            'id_status_kawin' => isset($validated['id_status_kawin']) && $validated['id_status_kawin'] !== '' ? (int) $validated['id_status_kawin'] : ($pegawai['id_status_kawin'] ?? null),
        ]);

        if (array_key_exists('pj', $validated) && $validated['pj'] !== null && $validated['pj'] !== '') {
            if ((int) $validated['pj'] === (int) $idPegawai) {
                return back()->with('error', 'Anda tidak bisa memilih diri sendiri sebagai PJ.')->withInput();
            }
            $payload['pj'] = (int) $validated['pj'];
        } else {
            $payload['pj'] = $pegawai['pj'] ?? null;
        }

        $statusKawinLabel = '';
        if (!empty($validated['id_status_kawin'])) {
            $statusKawinLabel = $this->statusKawinOptionsLabel($validated['id_status_kawin']);
        } elseif (!empty($pegawai['id_status_kawin'])) {
            $statusKawinLabel = $this->statusKawinOptionsLabel($pegawai['id_status_kawin']);
        }

        $isMenikah = str_contains(strtolower($statusKawinLabel), 'nikah');
        $payload['nama_pasangan'] = $isMenikah ? ($validated['nama_pasangan'] ?? ($pegawai['nama_pasangan'] ?? null)) : null;

        if (!$tmtValue && !empty($validated['tmt'])) {
            $payload['tmt'] = $this->formatApiDateValue($validated['tmt']);
        } else {
            $payload['tmt'] = $pegawai['tmt'] ?? null;
        }

        try {
            $this->api->put('/pegawai/' . $idPegawai, $payload);
            return redirect()->route('karyawan.profil')->with('success', 'Profil berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memperbarui profil: ' . $e->getMessage())->withInput();
        }
    }

    public function updatePassword(Request $request)
    {
        if (!Auth::check() || !session('id_pegawai')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $validated = $request->validate([
            'password_lama' => 'required|string',
            'password_baru' => 'required|string|min:6',
            'konfirmasi_password' => 'required|string|same:password_baru',
        ], [
            'konfirmasi_password.same' => 'Konfirmasi password baru harus sama.',
        ]);

        $idPegawai = session('id_pegawai');
        $currentUserId = null;

        try {
            $response = $this->api->get('/admin/users');
            $userRows = is_array($response) && isset($response['data']) ? $response['data'] : $response;
            $userRows = is_array($userRows) ? $userRows : [];
            foreach ($userRows as $row) {
                if ((int) ($row['id_pegawai'] ?? 0) === (int) $idPegawai) {
                    $currentUserId = (int) ($row['id_user'] ?? 0);
                    break;
                }
            }
        } catch (\Exception $e) {
            $currentUserId = null;
        }

        if (!$currentUserId) {
            return back()->with('error', 'Akun user belum ditemukan.')->withInput();
        }

        try {
            $this->api->put('/admin/user/password/' . $currentUserId, [
                'password_lama' => $validated['password_lama'],
                'password_baru' => $validated['password_baru'],
                'konfirmasi_password' => $validated['konfirmasi_password'],
            ]);
            return back()->with('success', 'Password berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengganti password: ' . $e->getMessage())->withInput();
        }
    }

    public function updatePj(Request $request)
    {
        if (!Auth::check() || !session('id_pegawai')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $validated = $request->validate([
            'pj' => 'required|integer',
        ]);

        $idPegawai = session('id_pegawai');
        if ((int) $validated['pj'] === (int) $idPegawai) {
            return back()->with('error', 'Anda tidak bisa memilih diri sendiri sebagai PJ.')->withInput();
        }

        $pegawai = $this->getPegawaiData($idPegawai);
        if (!$pegawai) {
            return back()->with('error', 'Data pegawai tidak ditemukan.');
        }

        if (in_array((int) ($pegawai['id_jabatan'] ?? 0), [5, 9], true)) {
            return back()->with('error', 'Jabatan Anda tidak wajib mengisi PJ.');
        }

        try {
            $this->api->put('/pegawai/' . $idPegawai . '/pj', [
                'pj' => (int) $validated['pj'],
            ]);
            return back()->with('success', 'Penanggung jawab berhasil disimpan. Silakan lanjutkan pengajuan.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menyimpan PJ: ' . $e->getMessage())->withInput();
        }
    }

    private function statusKawinOptionsLabel($id): string
    {
        $options = $this->getLookupOptions('/status-kawin', ['id_status_kawin'], ['nama_status_kawin', 'nama_status'], [
            '1' => 'Belum Menikah',
            '2' => 'Menikah',
            '3' => 'Cerai Hidup',
            '4' => 'Cerai Mati',
        ]);

        return (string) ($options[(string) $id] ?? '');
    }
}
