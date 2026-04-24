<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class KompensasiController extends Controller
{
    protected $api;
    public function __construct(ApiService $api) { $this->api = $api; }

    public function index(Request $request)
    {
        $jenis = $request->get('jenis', 'remunerasi');
        $idPegawai = $request->get('id_pegawai', 0);
        $tahun = $request->get('tahun', date('Y'));

        $data = $idPegawai ? $this->api->get("/admin/kompensasi?jenis={$jenis}&id_pegawai={$idPegawai}&tahun={$tahun}") : [];
        return view('kompensasi.index', compact('data', 'jenis', 'idPegawai', 'tahun'));
    }

    public function store(Request $request)
    {
        $jenis = $request->get('jenis', 'remunerasi');
        $this->api->post('/admin/kompensasi?jenis=' . $jenis, $request->all());
        return back()->with('success', 'Kompensasi berhasil disimpan');
    }
}