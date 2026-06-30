<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class KategoriCutiController extends Controller
{
    protected $api;
    public function __construct(ApiService $api) { $this->api = $api; }

    public function index()
    {
        $response = $this->api->get('/admin/kategori-cuti');
        $kategori = [];
        if (is_array($response)) {
            $kategori = array_map(function ($item) {
                return [
                    'id_kategori' => Arr::get($item, 'IDKategori'),
                    'nama' => Arr::get($item, 'Nama'),
                    'jenis' => Arr::get($item, 'Jenis'),
                ];
            }, $response);
        }
        return view('cuti.kategori.index', compact('kategori'));
    }

    public function create() { return view('cuti.kategori.create'); }

    public function store(Request $request)
    {
        $validated = $request->validate(['nama' => 'required', 'jenis' => 'required|integer']);

        // Transform keys to match Go backend model (PascalCase)
        $payload = [
            'Nama' => $validated['nama'],
            'Jenis' => (int) $validated['jenis'],
        ];

        $this->api->post('/admin/kategori-cuti', $payload);
        return redirect()->route('kategori-cuti.index')->with('success', 'Kategori berhasil ditambahkan');
    }

    public function edit($id)
    {
        $response = $this->api->get('/admin/kategori-cuti/' . $id);
        $kategori = [];
        if (is_array($response)) {
            $kategori = [
                'id_kategori' => Arr::get($response, 'IDKategori'),
                'nama' => Arr::get($response, 'Nama'),
                'jenis' => Arr::get($response, 'Jenis'),
            ];
        }
        return view('cuti.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate(['nama' => 'required', 'jenis' => 'required|integer']);

        // Transform keys to match Go backend model (PascalCase)
        $payload = [
            'Nama' => $validated['nama'],
            'Jenis' => (int) $validated['jenis'],
        ];
        
        $this->api->put('/admin/kategori-cuti/' . $id, $payload);
        return redirect()->route('kategori-cuti.index')->with('success', 'Kategori berhasil diperbarui');
    }

    public function destroy($id)
    {
        $this->api->delete('/admin/kategori-cuti/' . $id);
        return redirect()->route('kategori-cuti.index')->with('success', 'Kategori berhasil dihapus');
    }
}