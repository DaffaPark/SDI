<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class BidangController extends Controller
{
    protected $api;

    public function __construct(ApiService $api)
    {
        $this->api = $api;
    }

    // ─────────────────────────────────────────────────────────────
    // INDEX — Daftar semua bidang
    // ─────────────────────────────────────────────────────────────
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        try {
            $bidangs = $this->api->get('/admin/bidang');
        } catch (\Exception $e) {
            Log::error('[BidangController] Gagal ambil daftar bidang: ' . $e->getMessage());
            $bidangs = [];
        }

        if (!is_array($bidangs)) {
            $bidangs = [];
        }

        return view('master.bidang.index', compact('bidangs'));
    }

    // ─────────────────────────────────────────────────────────────
    // CREATE — sekarang dihandle modal di index, route ini tetap
    // ada untuk backward compatibility
    // ─────────────────────────────────────────────────────────────
    public function create()
    {
        return redirect()->route('bidang.index');
    }

    // ─────────────────────────────────────────────────────────────
    // STORE — Simpan bidang baru
    // ─────────────────────────────────────────────────────────────
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return back()->with('error', 'Sesi tidak valid.');
        }

        $request->validate([
            'nama_bidang' => 'required|string|max:50',
        ], [
            'nama_bidang.required' => 'Nama bidang wajib diisi.',
            'nama_bidang.max'      => 'Nama bidang maksimal 50 karakter.',
        ]);

        try {
            $this->api->post('/admin/bidang', [
                'nama_bidang' => trim($request->nama_bidang),
            ]);
            $this->forgetBidangCache();
            return redirect()->route('bidang.index')->with('success', 'Bidang berhasil ditambahkan.');
        } catch (\Exception $e) {
            Log::error('[BidangController] Gagal store bidang: ' . $e->getMessage());
            return back()
                ->withInput()
                ->with('error', 'Gagal menambahkan bidang: ' . $e->getMessage());
        }
    }

    // ─────────────────────────────────────────────────────────────
    // EDIT — sekarang dihandle modal, route tetap ada untuk fallback
    // ─────────────────────────────────────────────────────────────
    public function edit($id)
    {
        return redirect()->route('bidang.index');
    }

    // ─────────────────────────────────────────────────────────────
    // SHOW — Optional: untuk fetch detail via AJAX kalau dibutuhkan
    // ─────────────────────────────────────────────────────────────
    public function show($id)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        if (!is_numeric($id) || (int) $id <= 0) {
            return response()->json(['error' => 'ID tidak valid'], 400);
        }

        try {
            $bidang = $this->api->get('/admin/bidang/' . $id);
            return response()->json($bidang);
        } catch (\Exception $e) {
            Log::error("[BidangController] Gagal ambil bidang #{$id}: " . $e->getMessage());
            return response()->json(['error' => 'Bidang tidak ditemukan'], 404);
        }
    }

    // ─────────────────────────────────────────────────────────────
    // UPDATE — Perbarui data bidang
    // ─────────────────────────────────────────────────────────────
    public function update(Request $request, $id)
    {
        if (!Auth::check()) {
            return back()->with('error', 'Sesi tidak valid.');
        }

        if (!is_numeric($id) || (int) $id <= 0) {
            return redirect()->route('bidang.index')->with('error', 'ID bidang tidak valid.');
        }

        $request->validate([
            'nama_bidang' => 'required|string|max:50',
        ], [
            'nama_bidang.required' => 'Nama bidang wajib diisi.',
            'nama_bidang.max'      => 'Nama bidang maksimal 50 karakter.',
        ]);

        try {
            $this->api->put('/admin/bidang/' . $id, [
                'nama_bidang' => trim($request->nama_bidang),
            ]);
            $this->forgetBidangCache();
            return redirect()->route('bidang.index')->with('success', 'Bidang berhasil diperbarui.');
        } catch (\Exception $e) {
            Log::error("[BidangController] Gagal update bidang #{$id}: " . $e->getMessage());
            return back()
                ->withInput()
                ->with('error', 'Gagal memperbarui bidang: ' . $e->getMessage());
        }
    }

    // ─────────────────────────────────────────────────────────────
    // DESTROY — Hapus bidang
    // ─────────────────────────────────────────────────────────────
    public function destroy($id)
    {
        if (!Auth::check()) {
            return back()->with('error', 'Sesi tidak valid.');
        }

        if (!is_numeric($id) || (int) $id <= 0) {
            return redirect()->route('bidang.index')->with('error', 'ID bidang tidak valid.');
        }

        try {
            $this->api->delete('/admin/bidang/' . $id);
            $this->forgetBidangCache();
            return redirect()->route('bidang.index')->with('success', 'Bidang berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error("[BidangController] Gagal hapus bidang #{$id}: " . $e->getMessage());
            return redirect()->route('bidang.index')
                ->with('error', 'Gagal menghapus bidang: ' . $e->getMessage());
        }
    }

    // ─────────────────────────────────────────────────────────────
    // PRIVATE
    // ─────────────────────────────────────────────────────────────

    /**
     * Hapus cache pegawai_lookup_map karena field nama_bidang
     * mungkin dipakai di tempat lain (mis. lookup pegawai).
     */
    private function forgetBidangCache(): void
    {
        Cache::forget('pegawai_lookup_map');
    }
}
