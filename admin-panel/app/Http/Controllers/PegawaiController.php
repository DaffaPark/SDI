<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Concerns\PreventsDuplicateSubmission;

class PegawaiController extends Controller
{
    use PreventsDuplicateSubmission;
    protected $api;

    /** TTL cache lookup master data (detik). */
    const MASTER_CACHE_TTL = 300;

    /** Jumlah baris per halaman. */
    const PER_PAGE = 15;

    /**
     * Kandidat endpoint untuk setiap master data.
     */
    const MASTER_ENDPOINTS = [
        'units' => [
            '/admin/pegawai-unit',
            '/admin/unit',
            '/master/pegawai-unit',
            '/master/unit',
            '/pegawai-unit',
        ],
        'jabatans' => [
            '/admin/jabatan',
            '/admin/pegawai-jabatan',
            '/master/jabatan',
            '/jabatan',
        ],
        'bidangs' => [
            '/admin/bidang',
            '/admin/pegawai-bidang',
            '/master/bidang',
            '/bidang',
        ],
        'departemens' => [
            '/admin/departemen',
            '/admin/pegawai-departemen',
            '/master/departemen',
            '/departemen',
        ],
        'statusKerjas' => [
            '/admin/status-kerja',
            '/admin/pegawai-status-kerja',
            '/master/status-kerja',
            '/status-kerja',
        ],
    ];

    /**
     * Field key (id) untuk validasi response.
     */
    const MASTER_ID_KEYS = [
        'units'        => 'id_unit',
        'jabatans'     => 'id_jabatan',
        'bidangs'      => 'id_bidang',
        'departemens'  => 'id_departemen',
        'statusKerjas' => 'id_status_kerja',
    ];

    public function __construct(ApiService $api)
    {
        $this->api = $api;
    }

    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // ── AMBIL SEMUA PEGAWAI (untuk filter & stats) ──
        $semuaPegawai = $this->fetchAllPegawai();

        // ── FILTER (client-side di atas data lengkap) ──
        $cari        = $request->input('cari', '');
        $fStatus     = $request->input('status', '');
        $fUnit       = $request->input('unit', '');
        $fJabatan    = $request->input('jabatan', '');
        $fBidang     = $request->input('bidang', '');
        $fDepartemen = $request->input('departemen', '');
        $fStKerja    = $request->input('status_kerja', '');

        // Ambil master data (cached) sebelum filter agar bisa lookup nama
        $masters = $this->getMasterData();
        $unitMap        = $this->buildLookupMap($masters['units'],        'id_unit',         ['nama_unit']);
        $jabatanMap     = $this->buildLookupMap($masters['jabatans'],     'id_jabatan',      ['nama_jabatan']);
        $bidangMap      = $this->buildLookupMap($masters['bidangs'],      'id_bidang',       ['nama_bidang']);
        $departemanMap  = $this->buildLookupMap($masters['departemens'],  'id_departemen',   ['nama_departemen']);
        $statusKerjaMap = $this->buildLookupMap($masters['statusKerjas'], 'id_status_kerja', ['nama_status_kerja']);

        // Terapkan filter
        $filtered = collect($semuaPegawai)->filter(function ($p) use (
            $cari, $fStatus, $fUnit, $fJabatan, $fBidang, $fDepartemen, $fStKerja
        ) {
            if ($fStatus !== '' && ($p['status'] ?? '') != $fStatus) return false;
            if ($fUnit       && ($p['id_unit']         ?? '') != $fUnit)       return false;
            if ($fJabatan    && ($p['id_jabatan']       ?? '') != $fJabatan)    return false;
            if ($fBidang     && ($p['id_bidang']        ?? '') != $fBidang)     return false;
            if ($fDepartemen && ($p['id_departemen']    ?? '') != $fDepartemen) return false;
            if ($fStKerja    && ($p['id_status_kerja']  ?? '') != $fStKerja)    return false;
            if ($cari) {
                $haystack = strtolower(
                    ($p['nama_pegawai'] ?? '') . ' ' .
                    ($p['nik']          ?? '') . ' ' .
                    ($p['no_ktp']       ?? '')
                );
                if (!str_contains($haystack, strtolower($cari))) return false;
            }
            return true;
        })->values();

        // ── STATISTIK (dari semua data, bukan yang difilter) ──
        $totalSemua = count($semuaPegawai);
        $aktif      = collect($semuaPegawai)->where('status', 1)->count();
        $nonaktif   = $totalSemua - $aktif;
        $totalUnit  = $unitMap->count();

        // ── PAGINATION ──
        $perPage       = self::PER_PAGE;
        $totalFiltered = $filtered->count();
        $totalHalaman  = max(1, (int) ceil($totalFiltered / $perPage));
        $page          = max(1, min((int) $request->input('page', 1), $totalHalaman));

        $pegawai = $filtered->slice(($page - 1) * $perPage, $perPage)->values();

        Log::info('[PegawaiController] Pegawai count total: ' . $totalSemua
            . ', filtered: ' . $totalFiltered
            . ', page: ' . $page . '/' . $totalHalaman);

        return view('pegawai.index', compact(
            'pegawai',
            'unitMap', 'jabatanMap', 'bidangMap', 'departemanMap', 'statusKerjaMap',
            // Stats
            'totalSemua', 'aktif', 'nonaktif', 'totalUnit',
            // Pagination
            'page', 'perPage', 'totalFiltered', 'totalHalaman',
            // Filter values (untuk populate form)
            'cari', 'fStatus', 'fUnit', 'fJabatan', 'fBidang', 'fDepartemen', 'fStKerja'
        ));
    }

    /**
     * Coba beberapa kombinasi parameter untuk dapat semua pegawai.
     */
    private function fetchAllPegawai(): array
    {
        $paramVariations = [
            '?batas=1000',
        ];

        foreach ($paramVariations as $params) {
            try {
                $raw  = $this->api->get('/pegawai' . $params);
                $data = $this->extractDataArray($raw);

                if (count($data) > 10) {
                    Log::info("[PegawaiController] Pegawai endpoint berhasil dengan param '{$params}', count: " . count($data));
                    return $data;
                }
            } catch (\Exception $e) {
                Log::warning("[PegawaiController] Param '{$params}' gagal: " . $e->getMessage());
                continue;
            }
        }

        // Last resort
        try {
            $raw = $this->api->get('/pegawai');
            return $this->extractDataArray($raw);
        } catch (\Exception $e) {
            Log::error('[PegawaiController] Semua endpoint pegawai gagal: ' . $e->getMessage());
            return [];
        }
    }

    public function create()
    {
        if (!Auth::check()) return redirect()->route('login');
        $masters = $this->getMasterData();
        $pjCandidates = $this->getPjCandidates($masters);
        return view('pegawai.create', [
            'units'        => $masters['units'],
            'jabatans'     => $masters['jabatans'],
            'bidangs'      => $masters['bidangs'],
            'departemens'  => $masters['departemens'],
            'statusKerjas' => $masters['statusKerjas'],
            'pjCandidates' => $pjCandidates,
        ]);
    }

    public function edit($id)
    {
        if (!Auth::check()) return redirect()->route('login');

        try {
            $pegawai = $this->api->get('/pegawai/' . $id);
        } catch (\Exception $e) {
            Log::error("[PegawaiController] Gagal ambil pegawai #{$id}: " . $e->getMessage());
            return redirect()->route('pegawai.index')->with('error', 'Pegawai tidak ditemukan.');
        }

        $masters = $this->getMasterData();
        $pjCandidates = $this->getPjCandidates($masters);

        $pjNama = null;
        if (!empty($pegawai['pj'])) {
            foreach ($pjCandidates as $c) {
                if ((string)$c['id_pegawai'] === (string)$pegawai['pj']) {
                    $pjNama = $c['nama_pegawai'];
                    break;
                }
            }
        }

        return view('pegawai.edit', [
            'pegawai'      => $pegawai,
            'units'        => $masters['units'],
            'jabatans'     => $masters['jabatans'],
            'bidangs'      => $masters['bidangs'],
            'departemens'  => $masters['departemens'],
            'statusKerjas' => $masters['statusKerjas'],
            'pjCandidates' => $pjCandidates,
            'pjNama'       => $pjNama,
        ]);
    }

    public function store(Request $request)
    {
        if (!Auth::check()) return back()->with('error', 'Sesi tidak valid.');

        if ($this->isDuplicateSubmission($request, 'pegawai.store')) {
            return redirect()->route('pegawai.index')->with('error', 'Permintaan duplikat terdeteksi.');
        }

        try {
            $data = $this->prepareData($request->all());
            $this->api->post('/pegawai', $data);
            $this->forgetPegawaiCache();
            $this->releaseSubmissionLock($request, 'pegawai.store');
            return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil ditambahkan.');
        } catch (\Exception $e) {
            $this->releaseSubmissionLock($request, 'pegawai.store');
            Log::error('[PegawaiController] Gagal store: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Gagal menambahkan pegawai: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        if (!Auth::check()) return back()->with('error', 'Sesi tidak valid.');

        if ($this->isDuplicateSubmission($request, "pegawai.update.{$id}")) {
            return redirect()->route('pegawai.index')->with('error', 'Permintaan duplikat terdeteksi.');
        }

        try {
            $data = $this->prepareData($request->all());
            $this->api->put('/pegawai/' . $id, $data);
            $this->forgetPegawaiCache();
            $this->releaseSubmissionLock($request, "pegawai.update.{$id}");
            return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil diperbarui.');
        } catch (\Exception $e) {
            $this->releaseSubmissionLock($request, "pegawai.update.{$id}");
            Log::error("[PegawaiController] Gagal update #{$id}: " . $e->getMessage());
            return back()->withInput()->with('error', 'Gagal memperbarui pegawai: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        if (!Auth::check()) return back()->with('error', 'Sesi tidak valid.');

        try {
            $this->api->delete('/pegawai/' . $id);
            $this->forgetPegawaiCache();
            return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error("[PegawaiController] Gagal hapus #{$id}: " . $e->getMessage());
            return redirect()->route('pegawai.index')->with('error', 'Gagal menghapus pegawai: ' . $e->getMessage());
        }
    }

    // ─────────────────────────────────────────────────────────────
    // PRIVATE — MASTER DATA HELPERS
    // ─────────────────────────────────────────────────────────────

    private function getMasterData(): array
    {
        return Cache::remember('pegawai_master_data_v2', self::MASTER_CACHE_TTL, function () {
            $result = [];
            foreach (self::MASTER_ENDPOINTS as $key => $endpoints) {
                $idKey = self::MASTER_ID_KEYS[$key] ?? null;
                $result[$key] = $this->tryFetchMaster($key, $endpoints, $idKey);
            }
            return $result;
        });
    }

    private function tryFetchMaster(string $name, array $endpoints, ?string $idKey): array
    {
        foreach ($endpoints as $endpoint) {
            try {
                $raw  = $this->api->get($endpoint);
                $data = $this->extractDataArray($raw);

                if (empty($data)) {
                    Log::info("[PegawaiController] Endpoint {$endpoint} kosong, coba endpoint berikutnya");
                    continue;
                }

                if ($idKey && isset($data[0]) && is_array($data[0]) && !array_key_exists($idKey, $data[0])) {
                    Log::warning("[PegawaiController] Endpoint {$endpoint} tidak punya field {$idKey}. "
                        . "Available keys: " . implode(',', array_keys($data[0])));
                    continue;
                }

                Log::info("[PegawaiController] Master '{$name}' berhasil dari {$endpoint}, count: " . count($data));
                return $data;
            } catch (\Exception $e) {
                Log::warning("[PegawaiController] Endpoint {$endpoint} error: " . $e->getMessage());
                continue;
            }
        }

        Log::error("[PegawaiController] SEMUA endpoint untuk '{$name}' gagal!");
        return [];
    }

    private function buildLookupMap(array $items, string $idField, array $nameFields)
    {
        $result = [];
        foreach ($items as $item) {
            if (!is_array($item)) continue;

            $id = $item[$idField] ?? $item['id'] ?? null;
            if ($id === null || $id === '') continue;

            $nama = null;
            foreach ($nameFields as $f) {
                if (isset($item[$f]) && $item[$f] !== '') {
                    $nama = $item[$f];
                    break;
                }
            }
            if ($nama === null) {
                $nama = $item['nama'] ?? '#' . $id;
            }

            $result[(string) $id] = $nama;
        }

        return collect($result);
    }

    private function extractDataArray($raw): array
    {
        if (!is_array($raw)) return [];

        if (array_keys($raw) !== range(0, count($raw) - 1)) {
            foreach (['data', 'result', 'items', 'rows'] as $key) {
                if (isset($raw[$key]) && is_array($raw[$key])) {
                    return $raw[$key];
                }
            }
            return [];
        }
        return $raw;
    }

    private function prepareData(array $data): array
    {
        $dateFields = ['tgl_lahir', 'tmt', 'pensiun'];
        foreach ($dateFields as $field) {
            if (!empty($data[$field]) && !str_contains($data[$field], 'T')) {
                $data[$field] = $data[$field] . 'T00:00:00Z';
            }
        }

        $intFields = ['jk', 'id_unit', 'id_jabatan', 'id_bidang', 'id_departemen',
                      'id_status_kerja', 'id_golongan_darah', 'id_pendidikan', 'id_status_kawin',
                      'status_shift', 'jml_anak', 'status', 'pj'];
        foreach ($intFields as $field) {
            if (isset($data[$field]) && $data[$field] !== '') {
                $data[$field] = (int) $data[$field];
            }
        }

        if (isset($data['gajih_pokok']) && $data['gajih_pokok'] !== '') {
            $data['gajih_pokok'] = (float) $data['gajih_pokok'];
        }

        return $data;
    }

    private function forgetPegawaiCache(): void
    {
        Cache::forget('pegawai_lookup_map');
        Cache::forget('pegawai_master_data');
        Cache::forget('pegawai_master_data_v2');
    }

    private function getPjCandidates(array $masters): array
    {
        $allPegawai = $this->fetchAllPegawai();

        $unitMap    = $this->buildLookupMap($masters['units'],    'id_unit',    ['nama_unit']);
        $jabatanMap = $this->buildLookupMap($masters['jabatans'], 'id_jabatan', ['nama_jabatan']);

        $candidates = [];
        foreach ($allPegawai as $p) {
            $id = $p['id_pegawai'] ?? $p['id'] ?? null;
            if (!$id) continue;

            $candidates[] = [
                'id_pegawai'   => $id,
                'nama_pegawai' => $p['nama_pegawai'] ?? '-',
                'nik'          => $p['nik']          ?? '-',
                'unit'         => $unitMap[(string)($p['id_unit']     ?? '')] ?? '-',
                'jabatan'      => $jabatanMap[(string)($p['id_jabatan'] ?? '')] ?? '-',
            ];
        }

        return $candidates;
    }
}