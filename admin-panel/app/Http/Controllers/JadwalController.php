<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    protected $api;

    public function __construct(ApiService $api)
    {
        $this->api = $api;
    }

    public function index(Request $request)
{
    $bulan = $request->get('bulan', date('m'));
    $tahun = $request->get('tahun', date('Y'));
    $idUnit = $request->get('id_unit', 0);

    $jadwal = $this->api->getWithQuery('/admin/jadwal', [
        'bulan' => $bulan,
        'tahun' => $tahun,
        'id_unit' => $idUnit,
    ]);

    $units = $this->api->get('/admin/unit');
    $shifts = $this->api->get('/admin/shift');

    return view('jadwal.index', compact('jadwal', 'units', 'shifts', 'bulan', 'tahun', 'idUnit'));
}

    public function batch(Request $request)
    {
        $request->validate([
            'jadwal' => 'required|json',
        ]);

        $decoded = json_decode($request->jadwal, true);

        if (!is_array($decoded)) {
            return back()->with('error', 'Format JSON tidak valid');
        }

        try {
            $this->api->post('/admin/jadwal/batch', ['jadwal' => $decoded]);
            return back()->with('success', 'Jadwal berhasil disimpan');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menyimpan jadwal: ' . $e->getMessage());
        }
    }
    

   public function create(Request $request)
{
    // Ambil semua pegawai (batas besar agar semua tampil)
    $pegawai = $this->api->getWithQuery('/pegawai', ['batas' => 1000, 'halaman' => 1]);
    $shifts = $this->api->get('/admin/shift');
    return view('jadwal.create', compact('pegawai', 'shifts'));
}

public function storeSingle(Request $request)
{
    $request->validate([
        'id_pegawai' => 'required|numeric',
        'id_shift'   => 'required|numeric',
        'tanggal'    => 'required|date',
    ]);

    $data = [
        'jadwal' => [
            [
                'id_pegawai' => (int) $request->id_pegawai,
                'tanggal'    => $request->tanggal,
                'id_shift'   => (int) $request->id_shift,
            ]
        ]
    ];

    try {
        $this->api->post('/admin/jadwal/batch', $data);
        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil ditambahkan');
    } catch (\Exception $e) {
        return back()->with('error', 'Gagal: ' . $e->getMessage())->withInput();
    }
}

    public function destroy(Request $request)
    {
        $idPegawai = $request->get('id_pegawai');
        $tanggal = $request->get('tanggal');

        try {
            $this->api->delete("/admin/jadwal?id_pegawai={$idPegawai}&tanggal={$tanggal}");
            return back()->with('success', 'Jadwal berhasil dihapus');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus jadwal: ' . $e->getMessage());
        }
    }
}