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
        // Asumsikan ID approver diambil dari session atau input
        $idApprover = session('id_pegawai', 1); // Ganti dengan ID approver sesungguhnya
        try {
            $this->api->put('/cuti/approval/' . $id . '/setujui', [
                'id_approver' => $idApprover,
                'catatan' => $request->catatan ?? 'Disetujui via sistem',
            ]);
            return back()->with('success', 'Pengajuan disetujui');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menyetujui: ' . $e->getMessage());
        }
    }

    public function tolak($id, Request $request)
    {
        $idApprover = session('id_pegawai', 1);
        try {
            $this->api->put('/cuti/approval/' . $id . '/tolak', [
                'id_approver' => $idApprover,
                'catatan' => $request->catatan ?? 'Ditolak via sistem',
            ]);
            return back()->with('success', 'Pengajuan ditolak');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menolak: ' . $e->getMessage());
        }
    }
}