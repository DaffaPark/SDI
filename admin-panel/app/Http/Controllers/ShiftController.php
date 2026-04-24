<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    protected $api;
    public function __construct(ApiService $api) { $this->api = $api; }

    public function index()
    {
        $shifts = $this->api->get('/admin/shift');
        return view('shift.index', compact('shifts'));
    }

    public function create() { return view('shift.create'); }

    public function store(Request $request)
    {
        $request->validate(['kode_shift' => 'required', 'nama_shift' => 'required']);
        $this->api->post('/admin/shift', $request->all());
        return redirect()->route('shift.index')->with('success', 'Shift berhasil ditambahkan');
    }

    public function edit($id)
    {
        $shift = $this->api->get('/admin/shift/' . $id);
        return view('shift.edit', compact('shift'));
    }

    public function update(Request $request, $id)
    {
        $this->api->put('/admin/shift/' . $id, $request->all());
        return redirect()->route('shift.index')->with('success', 'Shift berhasil diperbarui');
    }

    public function destroy($id)
    {
        $this->api->delete('/admin/shift/' . $id);
        return redirect()->route('shift.index')->with('success', 'Shift berhasil dihapus');
    }
}