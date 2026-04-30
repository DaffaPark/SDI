<?php
namespace App\Http\Controllers;
use App\Services\ApiService;
use Illuminate\Http\Request;

class PengajuanAbsenController extends Controller
{
    protected $api;
    public function __construct(ApiService $api) { $this->api = $api; }

    public function index(Request $request)
    {
        $status = $request->get('status', 'pending');
        $pengajuan = $this->api->getWithQuery('/admin/pengajuan-absen', ['status' => $status]);
        return view('pengajuan-absen.index', compact('pengajuan', 'status'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:disetujui,ditolak']);
        $this->api->put('/admin/pengajuan-absen/' . $id, ['status' => $request->status]);
        return back()->with('success', 'Status berhasil diperbarui');
    }
}