<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class StatusKerjaController extends Controller
{
    protected $api;

    public function __construct(ApiService $api)
    {
        $this->api = $api;
    }

    public function index()
    {
        $response = $this->api->get('/admin/status-kerja');
        $statusKerja = [];

        if (is_array($response)) {
            $statusKerja = array_map(function ($item) {
                return [
                    'id'            => Arr::get($item, 'id_status_kerja'),
                    'status_kerja'  => Arr::get($item, 'nama_status_kerja'),
                    'keterangan'    => Arr::get($item, 'keterangan', ''), // Default to empty string if not present
                ];
            }, $response);
        }

        return view('master.status-kerja.index', compact('statusKerja'));
    }

    public function create()
    {
        return view('master.status-kerja.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'status_kerja' => 'required|string|max:100',
            'keterangan'   => 'nullable|string',
        ]);

        $payload = [
            'nama_status_kerja' => $validated['status_kerja'],
            // Keterangan is not handled by backend model, so we don't send it
            // 'keterangan' => $validated['keterangan'],
        ];

        $this->api->post('/admin/status-kerja', $payload);

        return redirect()->route('status-kerja.index')->with('success', 'Status Kerja berhasil ditambahkan');
    }

    public function edit($id)
    {
        $response = $this->api->get('/admin/status-kerja/' . $id);

        $status = [
            'id'            => Arr::get($response, 'id_status_kerja'),
            'status_kerja'  => Arr::get($response, 'nama_status_kerja'),
            'keterangan'    => Arr::get($response, 'keterangan', ''),
        ];

        return view('master.status-kerja.edit', compact('status'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'status_kerja' => 'required|string|max:100',
            'keterangan'   => 'nullable|string',
        ]);

        $payload = [
            'nama_status_kerja' => $validated['status_kerja'],
            // Keterangan is not handled by backend model, so we don't send it
            // 'keterangan' => $validated['keterangan'],
        ];

        $this->api->put('/admin/status-kerja/' . $id, $payload);

        return redirect()->route('status-kerja.index')->with('success', 'Status Kerja berhasil diperbarui');
    }

    public function destroy($id)
    {
        $this->api->delete('/admin/status-kerja/' . $id);

        return redirect()->route('status-kerja.index')->with('success', 'Status Kerja berhasil dihapus');
    }
}