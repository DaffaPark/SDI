<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class TukarDinasController extends Controller
{
    protected $api;

    public function __construct(ApiService $api) { $this->api = $api; }

    public function index(Request $request)
    {
        $status = $request->get('status', '');
        $tukar = $this->api->getWithQuery('/tukar-dinas', ['status' => $status]);
        return view('tukar-dinas.index', compact('tukar', 'status'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:disetujui,ditolak']);
        $this->api->put('/admin/tukar-dinas/' . $id, ['status' => $request->status]);
        return back()->with('success', 'Status berhasil diperbarui');
    }
}