<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class CutiController extends Controller
{
    protected $api;

    public function __construct(ApiService $api)
    {
        $this->api = $api;
    }

    public function index(Request $request)
    {
        $query = http_build_query($request->only(['status', 'bulan', 'tahun']));
        $pengajuan = $this->api->get('/admin/cuti/pengajuan?' . $query);
        return view('cuti.index', compact('pengajuan'));
    }

    public function setujui($id, Request $request)
{
    try {
        $this->api->put('/admin/cuti/pengajuan/' . $id . '/status', ['status' => 2]); // 2 = selesai
        return back()->with('success', 'Pengajuan disetujui');
    } catch (\Exception $e) {
        return back()->with('error', 'Gagal menyetujui: ' . $e->getMessage());
    }
}

public function tolak($id, Request $request)
{
    try {
        $this->api->put('/admin/cuti/pengajuan/' . $id . '/status', ['status' => 0]); // 0 = batal
        return back()->with('success', 'Pengajuan ditolak');
    } catch (\Exception $e) {
        return back()->with('error', 'Gagal menolak: ' . $e->getMessage());
    }
}
}
