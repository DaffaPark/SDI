<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class DepartemenController extends Controller
{
    protected $api;
    public function __construct(ApiService $api) { $this->api = $api; }

    public function index()
    {
        $departemens = $this->api->get('/admin/departemen');
        return view('master.departemen.index', compact('departemens'));
    }

    public function create() { return view('master.departemen.create'); }

    public function store(Request $request)
    {
        $request->validate(['nama_departemen' => 'required']);
        $this->api->post('/admin/departemen', $request->all());
        return redirect()->route('departemen.index')->with('success', 'Departemen berhasil ditambahkan');
    }

    public function edit($id)
    {
        $departemen = $this->api->get('/admin/departemen/' . $id);
        return view('master.departemen.edit', compact('departemen'));
    }

    public function update(Request $request, $id)
    {
        $this->api->put('/admin/departemen/' . $id, $request->all());
        return redirect()->route('departemen.index')->with('success', 'Departemen berhasil diperbarui');
    }

    public function destroy($id)
    {
        $this->api->delete('/admin/departemen/' . $id);
        return redirect()->route('departemen.index')->with('success', 'Departemen berhasil dihapus');
    }
}