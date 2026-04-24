<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    protected $api;
    
    public function __construct(ApiService $api)
    {
        $this->api = $api;
    }
    
    public function index()
    {
        $pegawai = $this->api->get('/pegawai');
        return view('pegawai.index', compact('pegawai'));
    }
    
    public function create()
    {
        $units = $this->api->get('/admin/unit');
        $jabatans = $this->api->get('/admin/jabatan');
        $bidangs = $this->api->get('/admin/bidang');
        $departemens = $this->api->get('/admin/departemen');
        $statusKerjas = $this->api->get('/admin/status-kerja');

        return view('pegawai.create', compact('units', 'jabatans', 'bidangs', 'departemens', 'statusKerjas'));
    }

    public function edit($id)
    {
        $pegawai = $this->api->get('/pegawai/' . $id);
        $units = $this->api->get('/admin/unit');
        $jabatans = $this->api->get('/admin/jabatan');
        $bidangs = $this->api->get('/admin/bidang');
        $departemens = $this->api->get('/admin/departemen');
        $statusKerjas = $this->api->get('/admin/status-kerja');

        return view('pegawai.edit', compact('pegawai', 'units', 'jabatans', 'bidangs', 'departemens', 'statusKerjas'));
    }
    
    public function store(Request $request)
    {
        $this->api->post('/pegawai', $request->all());
        return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil ditambahkan');
    }
    
    public function show($id) {}
    public function update(Request $request, $id) {}
    public function destroy($id) {}
}