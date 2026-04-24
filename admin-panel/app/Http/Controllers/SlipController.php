<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class SlipController extends Controller
{
    protected $api;
    public function __construct(ApiService $api) { $this->api = $api; }

    public function index(Request $request)
    {
        $idPegawai = $request->get('id_pegawai', 0);
        $tahun = $request->get('tahun', date('Y'));

        $slip = $idPegawai ? $this->api->get("/penggajian/slip?id_pegawai={$idPegawai}&tahun={$tahun}") : [];
        return view('slip.index', compact('slip', 'idPegawai', 'tahun'));
    }

    public function batch(Request $request)
    {
        $this->api->post('/admin/slip/batch', ['slip' => $request->slip]);
        return back()->with('success', 'Slip gaji berhasil diupload');
    }
}