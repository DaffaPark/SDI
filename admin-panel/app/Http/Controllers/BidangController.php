<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class BidangController extends Controller
{
    protected $api;
    public function __construct(ApiService $api) { $this->api = $api; }

    public function index()
    {
        $bidangs = $this->api->get('/admin/bidang');
        return view('master.bidang.index', compact('bidangs'));
    }

    public function create() { return view('master.bidang.create'); }

    public function store(Request $request)
    {
        $request->validate(['nama_bidang' => 'required']);
        $this->api->post('/admin/bidang', $request->all());
        return redirect()->route('bidang.index')->with('success', 'Bidang berhasil ditambahkan');
    }

    public function edit($id)
    {
        $bidang = $this->api->get('/admin/bidang/' . $id);
        return view('master.bidang.edit', compact('bidang'));
    }

    public function update(Request $request, $id)
    {
        $this->api->put('/admin/bidang/' . $id, $request->all());
        return redirect()->route('bidang.index')->with('success', 'Bidang berhasil diperbarui');
    }

    public function destroy($id)
    {
        $this->api->delete('/admin/bidang/' . $id);
        return redirect()->route('bidang.index')->with('success', 'Bidang berhasil dihapus');
    }
}