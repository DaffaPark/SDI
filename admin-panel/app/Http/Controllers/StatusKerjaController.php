<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class StatusKerjaController extends Controller
{
    protected $api;
    public function __construct(ApiService $api) { $this->api = $api; }

    public function index()
    {
        $status = $this->api->get('/admin/status-kerja');
        return view('master.status-kerja.index', compact('status'));
    }

    public function create() { return view('master.status-kerja.create'); }

    public function store(Request $request)
    {
        $request->validate(['nama_status_kerja' => 'required']);
        $this->api->post('/admin/status-kerja', $request->all());
        return redirect()->route('status-kerja.index')->with('success', 'Status Kerja berhasil ditambahkan');
    }

    public function edit($id)
    {
        $status = $this->api->get('/admin/status-kerja/' . $id);
        return view('master.status-kerja.edit', compact('status'));
    }

    public function update(Request $request, $id)
    {
        $this->api->put('/admin/status-kerja/' . $id, $request->all());
        return redirect()->route('status-kerja.index')->with('success', 'Status Kerja berhasil diperbarui');
    }

    public function destroy($id)
    {
        $this->api->delete('/admin/status-kerja/' . $id);
        return redirect()->route('status-kerja.index')->with('success', 'Status Kerja berhasil dihapus');
    }
}