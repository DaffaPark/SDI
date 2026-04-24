<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class JabatanController extends Controller
{
    protected $api;
    public function __construct(ApiService $api) { $this->api = $api; }

    public function index()
    {
        $jabatans = $this->api->get('/admin/jabatan');
        return view('master.jabatan.index', compact('jabatans'));
    }

    public function create() { return view('master.jabatan.create'); }

    public function store(Request $request)
    {
        $request->validate(['nama_jabatan' => 'required']);
        $this->api->post('/admin/jabatan', $request->all());
        return redirect()->route('jabatan.index')->with('success', 'Jabatan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $jabatan = $this->api->get('/admin/jabatan/' . $id);
        return view('master.jabatan.edit', compact('jabatan'));
    }

    public function update(Request $request, $id)
    {
        $this->api->put('/admin/jabatan/' . $id, $request->all());
        return redirect()->route('jabatan.index')->with('success', 'Jabatan berhasil diperbarui');
    }

    public function destroy($id)
    {
        $this->api->delete('/admin/jabatan/' . $id);
        return redirect()->route('jabatan.index')->with('success', 'Jabatan berhasil dihapus');
    }
}