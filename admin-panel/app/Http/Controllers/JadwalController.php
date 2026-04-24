<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    protected $api;
    public function __construct(ApiService $api) { $this->api = $api; }

    public function index(Request $request)
    {
        $bulan = $request->get('bulan', date('m'));
        $tahun = $request->get('tahun', date('Y'));
        $idUnit = $request->get('id_unit', 0);

        $jadwal = $this->api->get("/admin/jadwal?bulan={$bulan}&tahun={$tahun}&id_unit={$idUnit}");
        $units = $this->api->get('/admin/unit');
        $shifts = $this->api->get('/admin/shift');

        return view('jadwal.index', compact('jadwal', 'units', 'shifts', 'bulan', 'tahun', 'idUnit'));
    }

    public function batch(Request $request)
    {
        $request->validate(['jadwal' => 'required|array']);
        $this->api->post('/admin/jadwal/batch', ['jadwal' => $request->jadwal]);
        return back()->with('success', 'Jadwal berhasil disimpan');
    }
}