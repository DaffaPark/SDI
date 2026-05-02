<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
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

    // 1. Jadwal hari ini
    try {
        $jadwal = $this->api->getWithQuery('/jadwal/hari-ini', ['id_pegawai' => $idPegawai]);
    } catch (\Exception $e) {
        $jadwal = [];
    }

    // 2. Status absensi hari ini (cek apakah sudah absen)
    try {
        $absensiHariIni = $this->api->getWithQuery('/absensi/riwayat', [
            'id_pegawai' => $idPegawai,
            'bulan' => date('m'),
            'tahun' => date('Y'),
        ]);
        // Ambil absensi hari ini saja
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

    // Absen masuk
    public function absenMasuk(Request $request)
{
    $idPegawai = 667;

    if (!$idPegawai) {
        return back()->with('error', 'Sesi tidak valid. ID Pegawai tidak ditemukan.');
    }

    $data = [
        'id_pegawai' => $idPegawai,
        'latitude'   => (float) $request->latitude ?? 0,
        'longitude'  => (float) $request->longitude ?? 0,
    ];

    try {
        $response = $this->api->post('/absensi/masuk', $data);
        return back()->with('success', 'Absen masuk berhasil');
    } catch (\Exception $e) {
        // Tampilkan pesan error lengkap untuk debugging
        return back()->with('error', 'Gagal: ' . $e->getMessage());
    }
}

    // Absen pulang
    public function absenPulang(Request $request)
    {
        if (!Auth::check() || !session('id_pegawai')) {
            return back()->with('error', 'Sesi tidak valid');
        }

        try {
            $this->api->post('/absensi/pulang', [
                'id_pegawai' => session('id_pegawai'),
                'latitude'   => $request->latitude ?? 0,
                'longitude'  => $request->longitude ?? 0,
            ]);
            return back()->with('success', 'Absen pulang berhasil');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    // Halaman cuti
    // Halaman pengajuan cuti
public function cuti(Request $request)
{
    if (!Auth::check() || !session('id_pegawai')) {
        return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
    }

    $idPegawai = session('id_pegawai');

    // Ambil daftar kategori cuti
    try {
        $kategori = $this->api->get('/kategori-cuti'); 
    } catch (\Exception $e) {
        $kategori = [];
    }

    // Ambil riwayat pengajuan
    try {
        $pengajuan = $this->api->getWithQuery('/cuti/pengajuan', ['id_pegawai' => $idPegawai]);
    } catch (\Exception $e) {
        $pengajuan = [];
    }

    return view('karyawan.cuti', compact('kategori', 'pengajuan', 'idPegawai'));
}

// Proses pengajuan cuti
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
            'approvers'   => [], // Untuk sementara kosong, admin akan menambahkan nanti
        ]);
        return back()->with('success', 'Pengajuan cuti berhasil dikirim');
    } catch (\Exception $e) {
        return back()->with('error', 'Gagal: ' . $e->getMessage());
    }
}

// Halaman slip gaji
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

    // Ambil daftar pegawai (untuk dropdown rekan)
    $pegawaiList = $this->api->get('/pegawai?batas=1000');

    // Ambil daftar shift (untuk dropdown)
    $shiftList = $this->api->get('/shift');

    // Ambil riwayat pengajuan
    try {
        $pengajuan = $this->api->getWithQuery('/tukar-dinas', ['status' => '']);
    } catch (\Exception $e) {
        $pengajuan = [];   // Pastikan array kosong
    }

    // Jaminan ekstra: jika variabel masih null, ubah menjadi array kosong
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
    $pengajuan = $this->api->getWithQuery('/pengajuan-absen', ['id_pegawai' => $idPegawai]);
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