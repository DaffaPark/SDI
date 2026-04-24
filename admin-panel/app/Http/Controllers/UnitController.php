<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    protected $api;
    public function __construct(ApiService $api) { $this->api = $api; }

    public function index()
    {
        $units = $this->api->get('/admin/unit');
        return view('master.unit.index', compact('units'));
    }

    public function create() { return view('master.unit.create'); }

    public function store(Request $request)
    {
        $request->validate(['nama_unit' => 'required']);
        $this->api->post('/admin/unit', $request->all());
        return redirect()->route('unit.index')->with('success', 'Unit berhasil ditambahkan');
    }

    public function edit($id)
    {
        $unit = $this->api->get('/admin/unit/' . $id);
        return view('master.unit.edit', compact('unit'));
    }

    public function update(Request $request, $id)
    {
        $this->api->put('/admin/unit/' . $id, $request->all());
        return redirect()->route('unit.index')->with('success', 'Unit berhasil diperbarui');
    }

    public function destroy($id)
    {
        $this->api->delete('/admin/unit/' . $id);
        return redirect()->route('unit.index')->with('success', 'Unit berhasil dihapus');
    }
}