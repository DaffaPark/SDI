<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class KategoriCutiController extends Controller
{
    protected $api;
    public function __construct(ApiService $api) { $this->api = $api; }

    public function index()
    {
        $kategori = $this->api->get('/admin/kategori-cuti');
        return view('cuti.kategori.index', compact('kategori'));
    }

    public function create() { return view('cuti.kategori.create'); }

    public function store(Request $request)
    {
        $request->validate(['nama' => 'required', 'jenis' => 'required']);
        $this->api->post('/admin/kategori-cuti', $request->all());
        return redirect()->route('kategori-cuti.index')->with('success', 'Kategori berhasil ditambahkan');
    }

    public function edit($id)
    {
        $kategori = $this->api->get('/admin/kategori-cuti/' . $id);
        return view('cuti.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $this->api->put('/admin/kategori-cuti/' . $id, $request->all());
        return redirect()->route('kategori-cuti.index')->with('success', 'Kategori berhasil diperbarui');
    }

    public function destroy($id)
    {
        $this->api->delete('/admin/kategori-cuti/' . $id);
        return redirect()->route('kategori-cuti.index')->with('success', 'Kategori berhasil dihapus');
    }
}