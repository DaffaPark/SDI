<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class UnitController extends Controller
{
    protected $api;

    public function __construct(ApiService $api)
    {
        $this->api = $api;
    }

    // ─────────────────────────────────────────────────────────────
    // INDEX — Daftar semua unit
    // ─────────────────────────────────────────────────────────────
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        try {
            $units = $this->api->get('/admin/unit');
        } catch (\Exception $e) {
            Log::error('[UnitController] Gagal ambil daftar unit: ' . $e->getMessage());
            $units = [];
        }

        if (!is_array($units)) {
            $units = [];
        }

        return view('master.unit.index', compact('units'));
    }

    // ─────────────────────────────────────────────────────────────
    // CREATE — sekarang dihandle modal di index, route ini tetap ada
    // untuk backward compatibility (kalau ada link langsung ke /create)
    // ─────────────────────────────────────────────────────────────
    public function create()
    {
        // Redirect ke index karena form sudah ada di modal
        return redirect()->route('unit.index');
    }

    // ─────────────────────────────────────────────────────────────
    // STORE — Simpan unit baru
    // ─────────────────────────────────────────────────────────────
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return back()->with('error', 'Sesi tidak valid.');
        }

        $request->validate([
            'nama_unit' => 'required|string|max:128',
        ], [
            'nama_unit.required' => 'Nama unit wajib diisi.',
            'nama_unit.max'      => 'Nama unit maksimal 128 karakter.',
        ]);

        try {
            $this->api->post('/admin/unit', [
                'nama_unit' => trim($request->nama_unit),
            ]);
            $this->forgetUnitCache();
            return redirect()->route('unit.index')->with('success', 'Unit berhasil ditambahkan.');
        } catch (\Exception $e) {
            Log::error('[UnitController] Gagal store unit: ' . $e->getMessage());
            return back()
                ->withInput()
                ->with('error', 'Gagal menambahkan unit: ' . $e->getMessage());
        }
    }

    // ─────────────────────────────────────────────────────────────
    // EDIT — sekarang dihandle modal, route tetap ada untuk fallback
    // ─────────────────────────────────────────────────────────────
    public function edit($id)
    {
        // Redirect ke index karena form edit sudah ada di modal
        return redirect()->route('unit.index');
    }

    // ─────────────────────────────────────────────────────────────
    // SHOW — Optional: untuk fetch detail via AJAX kalau dibutuhkan
    // (saat ini view pakai data yang sudah dimuat di list, jadi
    // method ini optional, tapi disediakan untuk fleksibilitas)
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
            $unit = $this->api->get('/admin/unit/' . $id);
            return response()->json($unit);
        } catch (\Exception $e) {
            Log::error("[UnitController] Gagal ambil unit #{$id}: " . $e->getMessage());
            return response()->json(['error' => 'Unit tidak ditemukan'], 404);
        }
    }

    // ─────────────────────────────────────────────────────────────
    // UPDATE — Perbarui data unit
    // ─────────────────────────────────────────────────────────────
    public function update(Request $request, $id)
    {
        if (!Auth::check()) {
            return back()->with('error', 'Sesi tidak valid.');
        }

        if (!is_numeric($id) || (int) $id <= 0) {
            return redirect()->route('unit.index')->with('error', 'ID unit tidak valid.');
        }

        $request->validate([
            'nama_unit' => 'required|string|max:128',
        ], [
            'nama_unit.required' => 'Nama unit wajib diisi.',
            'nama_unit.max'      => 'Nama unit maksimal 128 karakter.',
        ]);

        try {
            $this->api->put('/admin/unit/' . $id, [
                'nama_unit' => trim($request->nama_unit),
            ]);
            $this->forgetUnitCache();
            return redirect()->route('unit.index')->with('success', 'Unit berhasil diperbarui.');
        } catch (\Exception $e) {
            Log::error("[UnitController] Gagal update unit #{$id}: " . $e->getMessage());
            return back()
                ->withInput()
                ->with('error', 'Gagal memperbarui unit: ' . $e->getMessage());
        }
    }

    // ─────────────────────────────────────────────────────────────
    // DESTROY — Hapus unit
    // ─────────────────────────────────────────────────────────────
    public function destroy($id)
    {
        if (!Auth::check()) {
            return back()->with('error', 'Sesi tidak valid.');
        }

        if (!is_numeric($id) || (int) $id <= 0) {
            return redirect()->route('unit.index')->with('error', 'ID unit tidak valid.');
        }

        try {
            $this->api->delete('/admin/unit/' . $id);
            $this->forgetUnitCache();
            return redirect()->route('unit.index')->with('success', 'Unit berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error("[UnitController] Gagal hapus unit #{$id}: " . $e->getMessage());
            return redirect()->route('unit.index')
                ->with('error', 'Gagal menghapus unit: ' . $e->getMessage());
        }
    }

    // ─────────────────────────────────────────────────────────────
    // PRIVATE
    // ─────────────────────────────────────────────────────────────

    /**
     * Hapus cache yang berkaitan dengan unit (jika nantinya pakai cache).
     * Juga invalidate cache pegawai_lookup_map karena field nama_unit
     * dipakai di lookup pegawai (lihat CutiController).
     */
    private function forgetUnitCache(): void
    {
        Cache::forget('pegawai_lookup_map');
    }
}
