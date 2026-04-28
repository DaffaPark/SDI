<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class SyncController extends Controller
{
    protected $api;

    public function __construct(ApiService $api)
    {
        $this->api = $api;
    }

    public function index()
    {
        return view('sync.index');
    }

    public function syncKeycloak()
    {
        try {
            $response = $this->api->post('/admin/sync-keycloak', []);
            return back()->with('success', 'Sinkronisasi selesai. ' . json_encode($response));
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }
}