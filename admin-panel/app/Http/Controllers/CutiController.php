<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class CutiController extends Controller
{
    protected $api;
    public function __construct(ApiService $api) { $this->api = $api; }

    public function index(Request $request)
    {
        $pengajuan = $this->api->get('/admin/cuti/pengajuan?' . http_build_query($request->all()));
        return view('cuti.index', compact('pengajuan'));
    }

    public function setujui($id)
    {
        $this->api->put('/cuti/approval/' . $id . '/setujui', []);
        return back()->with('success', 'Pengajuan disetujui');
    }

    public function tolak($id)
    {
        $this->api->put('/cuti/approval/' . $id . '/tolak', []);
        return back()->with('success', 'Pengajuan ditolak');
    }
}