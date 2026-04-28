<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class AbsensiController extends Controller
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
        $cari = $request->get('cari', '');

        $absensi = $this->api->getWithQuery('/admin/absensi', [
            'bulan' => $bulan,
            'tahun' => $tahun,
            'id_unit' => $idUnit,
            'cari' => $cari,
        ]);

        $units = $this->api->get('/admin/unit');

        return view('absensi.index', compact('absensi', 'units', 'bulan', 'tahun', 'idUnit', 'cari'));
    }

    // Tambah absensi manual (untuk lupa absen)
    public function store(Request $request)
    {
        $request->validate([
            'id_pegawai' => 'required|numeric',
            'tanggal' => 'required|date',
            'jam_masuk' => 'required',
            'jam_pulang' => 'required',
        ]);

        $data = [
            'id_pegawai' => (int) $request->id_pegawai,
            'tanggal' => $request->tanggal,
            'jam_masuk' => $request->jam_masuk,
            'jam_pulang' => $request->jam_pulang,
            'keterangan' => $request->keterangan ?? 'Lupa absen',
        ];

        try {
            $this->api->post('/admin/absensi', $data);
            return back()->with('success', 'Absensi berhasil ditambahkan');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menambah absensi: ' . $e->getMessage());
        }
    }

    // Edit absensi (perubahan jam masuk/pulang)
    public function update(Request $request, $id)
    {
        $request->validate([
            'jam_masuk' => 'nullable|date_format:H:i',
            'jam_pulang' => 'nullable|date_format:H:i',
        ]);

        $data = $request->only(['jam_masuk', 'jam_pulang']);

        try {
            $this->api->put('/admin/absensi/' . $id, $data);
            return back()->with('success', 'Absensi berhasil diperbarui');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    // Hapus absensi
    public function destroy($id)
    {
        try {
            $this->api->delete('/admin/absensi/' . $id);
            return back()->with('success', 'Absensi berhasil dihapus');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus absensi: ' . $e->getMessage());
        }
    }
}