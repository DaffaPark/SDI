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

    public function dashboard(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $idPegawai = session('id_pegawai');
        if (!$idPegawai) {
            return view('karyawan.dashboard_not_registered');
        }

        // 1. Jadwal hari ini (harus berisi data shift termasuk beban_jam, jam_masuk, jam_pulang)
        try {
            $jadwal = $this->api->getWithQuery('/jadwal/hari-ini', ['id_pegawai' => $idPegawai]);
        } catch (\Exception $e) {
            $jadwal = [];
        }

        // 2. Status absensi hari ini
        try {
            $absensiHariIni = $this->api->getWithQuery('/absensi/riwayat', [
                'id_pegawai' => $idPegawai,
                'bulan' => date('m'),
                'tahun' => date('Y'),
            ]);
            $todayAbsensi = collect($absensiHariIni)->firstWhere('tanggal', date('Y-m-d'));
        } catch (\Exception $e) {
            $absensiHariIni = [];
            $todayAbsensi = null;
        }

        try {
            $rekap = $this->api->getWithQuery('/absensi/rekap', [
                'id_pegawai' => $idPegawai,
                'bulan' => date('m'),
                'tahun' => date('Y'),
            ]);
        } catch (\Exception $e) {
            $rekap = [];
        }

        return view('karyawan.dashboard', compact(
            'jadwal', 'absensiHariIni', 'todayAbsensi', 'rekap', 'idPegawai'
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
        try {
            $rows = $this->api->getWithQuery('/absensi/riwayat', [
                'id_pegawai' => $idPegawai,
                'bulan' => date('m'),
                'tahun' => date('Y'),
            ]);
            return collect($rows)->firstWhere('tanggal', date('Y-m-d'));
        } catch (\Exception $e) {
            return null;
        }
    }

    // ─────────────────────────────────────────────────────────
    // ABSEN MASUK
    // Aturan: hanya bisa absen mulai (jam_masuk shift - 1 jam)
    // ─────────────────────────────────────────────────────────
    public function absenMasuk(Request $request)
    {
        if (!Auth::check() || !session('id_pegawai')) {
            return back()->with('error', 'Sesi tidak valid. ID Pegawai tidak ditemukan.');
        }

        $idPegawai = session('id_pegawai');

        // Ambil jadwal hari ini untuk validasi
        $jadwal = $this->getJadwalHariIni($idPegawai);
        $shift  = $jadwal['shift'] ?? null;

        if (!$shift) {
            return back()->with('error', 'Tidak ada jadwal shift untuk hari ini.');
        }

        if (!empty($shift['is_libur'])) {
            return back()->with('error', 'Hari ini jadwal libur, tidak perlu absen.');
        }

        $jamMasukShift = $shift['jam_masuk'] ?? null;
        if (!$jamMasukShift) {
            return back()->with('error', 'Data jam masuk shift tidak valid.');
        }

        // Cek apakah sudah absen masuk hari ini
        $todayAbsensi = $this->getAbsensiHariIni($idPegawai);
        if ($todayAbsensi && !empty($todayAbsensi['jam_masuk'])) {
            return back()->with('error', 'Anda sudah absen masuk hari ini.');
        }

        $now           = Carbon::now();
        $earliestMasuk = Carbon::today()->setTimeFromTimeString($jamMasukShift)->subHour();

        if ($now->lt($earliestMasuk)) {
            return back()->with('error',
                'Belum waktunya absen masuk. Absen masuk dibuka pada '
                . $earliestMasuk->format('H:i') . '.'
            );
        }

        // Lanjut kirim ke API
        $data = [
            'id_pegawai' => $idPegawai,
            'latitude'   => (float) ($request->latitude ?? 0),
            'longitude'  => (float) ($request->longitude ?? 0),
        ];

        try {
            $this->api->post('/absensi/masuk', $data);
            return back()->with('success', 'Absen masuk berhasil');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal: ' . $e->getMessage());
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
            return back()->with('error', 'Sesi tidak valid');
        }

        $idPegawai = session('id_pegawai');

        $jadwal = $this->getJadwalHariIni($idPegawai);
        $shift  = $jadwal['shift'] ?? null;

        if (!$shift) {
            return back()->with('error', 'Tidak ada jadwal shift untuk hari ini.');
        }

        $todayAbsensi = $this->getAbsensiHariIni($idPegawai);
        if (!$todayAbsensi || empty($todayAbsensi['jam_masuk'])) {
            return back()->with('error', 'Anda belum melakukan absen masuk hari ini.');
        }
        if (!empty($todayAbsensi['jam_pulang'])) {
            return back()->with('error', 'Anda sudah absen pulang hari ini.');
        }

        $now            = Carbon::now();
        $jamPulangShift = $shift['jam_pulang'] ?? null;
        $bebanJam       = isset($shift['beban_jam']) ? (int) $shift['beban_jam'] : 0;

        $okShiftPulang = false;
        if ($jamPulangShift) {
            $earliestPulang = Carbon::today()->setTimeFromTimeString($jamPulangShift);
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
                date('Y-m-d') . ' ' . $todayAbsensi['jam_masuk']
            )->addHours($bebanJam);
            $okBebanPulang = $now->gte($earliestPulangByBeban);
        }

        if (!$okShiftPulang && !$okBebanPulang) {
            $candidates = array_filter([$earliestPulang ?? null, $earliestPulangByBeban]);
            $next       = collect($candidates)->sortBy(fn($d) => $d->timestamp)->first();
            $waktu      = $next ? $next->format('H:i') : '-';
            return back()->with('error',
                'Belum waktunya absen pulang. Absen pulang dibuka pada ' . $waktu . '.'
            );
        }

        try {
            $this->api->post('/absensi/pulang', [
                'id_pegawai' => $idPegawai,
                'latitude'   => $request->latitude ?? 0,
                'longitude'  => $request->longitude ?? 0,
            ]);
            return back()->with('success', 'Absen pulang berhasil');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    // Halaman pengajuan cuti
    public function cuti(Request $request)
    {
        if (!Auth::check() || !session('id_pegawai')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $idPegawai = session('id_pegawai');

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

        return view('karyawan.cuti', compact('kategori', 'pengajuan', 'idPegawai'));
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
        try {
            $pengajuan = $this->api->getWithQuery('/pengajuan-absen', ['id_pegawai' => $idPegawai]);
        } catch (\Exception $e) {
            $pengajuan = [];
        }
        return view('karyawan.pengajuan-absen', compact('pengajuan', 'idPegawai'));
    }

    public function ajukanPerbaikanAbsen(Request $request)
    {
        $request->validate([
            'tanggal'   => 'required|date',
            'jam_masuk' => 'required',
            'jam_pulang'=> 'required',
            'keterangan'=> 'required',
        ]);

        $this->api->post('/pengajuan-absen', [
            'id_pegawai' => session('id_pegawai'),
            'tanggal'    => $request->tanggal,
            'jam_masuk'  => $request->jam_masuk,
            'jam_pulang' => $request->jam_pulang,
            'keterangan' => $request->keterangan,
        ]);

        return back()->with('success', 'Pengajuan perbaikan absensi terkirim');
    }
}
