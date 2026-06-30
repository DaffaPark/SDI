<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Concerns\PreventsDuplicateSubmission;

class PengajuanAbsenController extends Controller
{

    use PreventsDuplicateSubmission;
    protected $api;
    const PEGAWAI_CACHE_TTL = 300;

    public function __construct(ApiService $api)
    {
        $this->api = $api;
    }

    // ─────────────────────────────────────────────────────────────
    // INDEX — Daftar pengajuan perbaikan absen
    // ─────────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $status = $request->get('status', 'pending');
        if (!in_array($status, ['pending', 'disetujui', 'ditolak', 'all'], true)) {
            $status = 'pending';
        }

        // Coba beberapa endpoint berbeda — kalau API Anda pakai path berbeda
        $params = ['status' => $status];

        try {
            $response = $this->api->getWithQuery('/admin/pengajuan-absen', $params);
        } catch (\Exception $e) {
            Log::error('[PengajuanAbsen] Gagal ambil data: ' . $e->getMessage());
            $response = null;
        }

        // API diharapkan mengembalikan { "data": [...] }
        $pengajuan = $response['data'] ?? [];

        // Normalisasi field names jika diperlukan (opsional, tapi praktik yang baik)
        $pengajuan = $this->normalizeFields($pengajuan);

        // Enrich dengan data pegawai
        $pengajuan = $this->enrichPegawai($pengajuan);

        Log::info('[PengajuanAbsen] Final count after processing: ' . count($pengajuan));

        return view('pengajuan-absen.index', compact('pengajuan', 'status'));
    }

    /**
     * Normalisasi nama field. Database asli pakai:
     *   id_pengajuan_absen, tgl_absen, jam_absen_masuk, jam_absen_pulang
     * Tapi API mungkin sudah rename. View saya pakai:
     *   id_pengajuan, tanggal, jam_masuk, jam_pulang
     * Helper ini bikin keduanya tersedia.
     */
    private function normalizeFields(array $pengajuan): array
    {
        foreach ($pengajuan as &$p) {
            // Membuat normalisasi yang lebih kuat.
            // API bisa saja mengirim key dalam format PascalCase (nama field di struct Go)
            // atau snake_case (dari tag json). Kode ini menangani keduanya.
            $p['id_pengajuan'] = $p['id_pengajuan'] ?? $p['IDPengajuan'] ?? $p['id_pengajuan_absen'] ?? null;
            $p['id_pegawai']   = $p['id_pegawai']   ?? $p['IDPegawai']   ?? null;
            $p['tanggal']      = $p['tanggal']      ?? $p['Tanggal']     ?? $p['tgl_absen'] ?? null;
            $p['jam_masuk']    = $p['jam_masuk']    ?? $p['JamMasuk']    ?? $p['jam_absen_masuk'] ?? null;
            $p['jam_pulang']   = $p['jam_pulang']   ?? $p['JamPulang']   ?? $p['jam_absen_pulang'] ?? null;
            $p['keterangan']   = $p['keterangan']   ?? $p['Keterangan']  ?? null;

            // Status default
            $p['status'] = $p['status'] ?? $p['Status'] ?? 'pending';
        }
        unset($p);
        return $pengajuan;
    }

    // ─────────────────────────────────────────────────────────────
    // UPDATE STATUS — single approve/reject
    // ─────────────────────────────────────────────────────────────
    public function updateStatus(Request $request, $id)
    {
        if (!Auth::check()) {
            return back()->with('error', 'Sesi tidak valid.');
        }
        if (!is_numeric($id) || (int) $id <= 0) {
            return back()->with('error', 'ID pengajuan tidak valid.');
        }

        $request->validate([
            'status' => 'required|in:disetujui,ditolak',
        ]);

        if ($this->isDuplicateSubmission($request, "absen.update.{$id}", ['status'])) {
            return back()->with('error', 'Permintaan duplikat terdeteksi.');
        }

        try {
            $this->api->put('/admin/pengajuan-absen/' . $id, [ // URL sudah sesuai dengan rute baru di Go
                'status' => $request->status,
            ]);

            $msg = $request->status === 'disetujui'
                ? 'Pengajuan berhasil disetujui.'
                : 'Pengajuan berhasil ditolak.';

            return back()->with('success', $msg);
        } catch (\Exception $e) {
            $this->releaseSubmissionLock($request, "absen.update.{$id}", ['status']);
            Log::error("[PengajuanAbsen] Gagal update #{$id}: " . $e->getMessage());
            return back()->with('error', 'Gagal memperbarui status: ' . $e->getMessage());
        }
    }

    // ─────────────────────────────────────────────────────────────
    // BULK ACTION — approve/reject banyak sekaligus via API
    // ─────────────────────────────────────────────────────────────
    public function bulkAction(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'ids'     => 'required|array|min:1|max:100',
            'ids.*'   => 'integer|min:1',
            'action'  => 'required|in:disetujui,ditolak',
            'catatan' => 'nullable|string|max:255',
        ]);

        if ($this->isDuplicateSubmission($request, 'absen.bulk', ['ids', 'action'])) {
            return response()->json(['error' => 'Permintaan duplikat terdeteksi.'], 429);
        }

        $sukses = 0;
        $gagal  = 0;
        $errors = [];

        foreach ($validated['ids'] as $id) {
            try {
                $this->api->put('/admin/pengajuan-absen/' . $id, [ // URL sudah sesuai
                    'status'  => $validated['action'],
                    'catatan' => $validated['catatan'] ?? null,
                ]);
                $sukses++;
            } catch (\Exception $e) {
                $gagal++;
                $errors[] = "ID #{$id}: " . $e->getMessage();
                Log::warning("[bulkAction] Gagal #{$id}: " . $e->getMessage());
            }
        }

        return response()->json([
            'sukses' => $sukses,
            'gagal'  => $gagal,
            'total'  => count($validated['ids']),
            'errors' => $errors,
        ]);
    }

    // ─────────────────────────────────────────────────────────────
    // PRIVATE HELPERS
    // ─────────────────────────────────────────────────────────────

    private function enrichPegawai(array $pengajuan): array
    {
        if (empty($pengajuan)) return $pengajuan;

        $pegawaiMap = $this->getPegawaiLookup();
        if (empty($pegawaiMap)) return $pengajuan;

        foreach ($pengajuan as &$p) {
            $idPeg = $p['id_pegawai'] ?? null;
            if (!$idPeg || !isset($pegawaiMap[$idPeg])) continue;

            if (!isset($p['pegawai']) || !is_array($p['pegawai'])) {
                $p['pegawai'] = [];
            }

            $info = $pegawaiMap[$idPeg];

            $p['pegawai']['nama_pegawai'] = $p['pegawai']['nama_pegawai'] ?? $info['nama_pegawai'];
            $p['pegawai']['nik']          = $p['pegawai']['nik']          ?? $info['nik'];
            $p['pegawai']['unit']         = $p['pegawai']['unit']         ?? $info['nama_unit'];
            $p['pegawai']['jabatan']      = $p['pegawai']['jabatan']      ?? $info['nama_jabatan'];
        }
        unset($p);

        return $pengajuan;
    }

    private function getPegawaiLookup(): array
    {
        return Cache::remember('pegawai_lookup_map', self::PEGAWAI_CACHE_TTL, function () {
            try {
                $raw = $this->api->get('/pegawai?batas=10000');
            } catch (\Exception $e) {
                Log::warning('[PengajuanAbsen] Gagal ambil daftar pegawai: ' . $e->getMessage());
                return [];
            }

            $list = $raw['data'] ?? [];

            $map = [];
            foreach ($list as $row) {
                $id = $row['id_pegawai'] ?? null;
                if (!$id) continue;

                $map[$id] = [
                    'nama_pegawai' => $row['nama_pegawai'] ?? null,
                    'nik'          => $row['nik']          ?? null,
                    'nama_unit'    => $row['nama_unit']    ?? ($row['unit']['nama_unit']       ?? null),
                    'nama_jabatan' => $row['nama_jabatan'] ?? ($row['jabatan']['nama_jabatan'] ?? null),
                ];
            }
            return $map;
        });
    }
}
