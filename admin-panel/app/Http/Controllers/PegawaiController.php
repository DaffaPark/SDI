<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\PreventsDuplicateSubmission;
use App\Services\ApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class PegawaiController extends Controller
{
    use PreventsDuplicateSubmission;

    protected $api;

    /** TTL cache lookup master data (detik). */
    const MASTER_CACHE_TTL = 300;

    /**
     * Kandidat endpoint untuk setiap master data.
     * Dicoba berurutan sampai ada yang return data valid.
     * Sesuaikan kalau Anda tahu pasti endpoint mana yang benar.
     */
    const MASTER_ENDPOINTS = [
        'units' => [
            '/admin/pegawai-unit',  // tabel `pegawai_unit` (sesuai schema DB)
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
     * Field key (id) untuk validasi: response harus berisi key ini supaya dianggap valid.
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

    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // ⬅️ AMBIL SEMUA PEGAWAI dengan multi-parameter fallback
        $pegawai = $this->fetchAllPegawai();

        // Ambil data master (cached)
        $masters = $this->getMasterData();

        // ⬅️ LOG untuk diagnosis — buka storage/logs/laravel.log
        Log::info('[PegawaiController] Pegawai count: ' . count($pegawai));
        Log::info('[PegawaiController] Master counts: '
            . 'units=' . count($masters['units'])
            . ', jabatans=' . count($masters['jabatans'])
            . ', bidangs=' . count($masters['bidangs'])
            . ', departemens=' . count($masters['departemens'])
            . ', statusKerjas=' . count($masters['statusKerjas']));

        // Build lookup maps dengan defensive: handle berbagai variasi nama field
        $unitMap        = $this->buildLookupMap($masters['units'],        'id_unit',         ['nama_unit']);
        $jabatanMap     = $this->buildLookupMap($masters['jabatans'],     'id_jabatan',      ['nama_jabatan']);
        $bidangMap      = $this->buildLookupMap($masters['bidangs'],      'id_bidang',       ['nama_bidang']);
        $departemanMap  = $this->buildLookupMap($masters['departemens'],  'id_departemen',   ['nama_departemen']);
        $statusKerjaMap = $this->buildLookupMap($masters['statusKerjas'], 'id_status_kerja', ['nama_status_kerja']);

        return view('pegawai.index', compact(
            'pegawai',
            'unitMap', 'jabatanMap', 'bidangMap', 'departemanMap', 'statusKerjaMap'
        ));
    }

    /**
     * Coba beberapa kombinasi parameter untuk dapat semua pegawai.
     */
    private function fetchAllPegawai(): array
    {
        // Daftar parameter yang akan dicoba (urutkan dari paling mungkin)
        $paramVariations = [
            '?batas=1000'  // tanpa parameter — fallback terakhir
        ];

        foreach ($paramVariations as $params) {
            try {
                $raw = $this->api->get('/pegawai' . $params);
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

        // Last resort: ambil apa yang bisa diambil walau cuma 10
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
        return view('pegawai.create', [
            'units'        => $masters['units'],
            'jabatans'     => $masters['jabatans'],
            'bidangs'      => $masters['bidangs'],
            'departemens'  => $masters['departemens'],
            'statusKerjas' => $masters['statusKerjas'],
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
        return view('pegawai.edit', [
            'pegawai'      => $pegawai,
            'units'        => $masters['units'],
            'jabatans'     => $masters['jabatans'],
            'bidangs'      => $masters['bidangs'],
            'departemens'  => $masters['departemens'],
            'statusKerjas' => $masters['statusKerjas'],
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

    /**
     * Ambil semua master data dengan multi-endpoint fallback.
     * Cache 5 menit per kombinasi.
     */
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

    /**
     * Coba beberapa endpoint sampai dapat response yang valid.
     * Response valid = array of objects yang punya field $idKey.
     */
    private function tryFetchMaster(string $name, array $endpoints, ?string $idKey): array
    {
        foreach ($endpoints as $endpoint) {
            try {
                $raw = $this->api->get($endpoint);
                $data = $this->extractDataArray($raw);

                if (empty($data)) {
                    Log::info("[PegawaiController] Endpoint {$endpoint} kosong, coba endpoint berikutnya");
                    continue;
                }

                // Validasi: cek apakah row pertama punya field id yang diharapkan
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

    /**
     * Build lookup map dengan defensive: handle variasi nama field & format ID.
     * Output: collection dengan key=id, value=nama
     */
    private function buildLookupMap(array $items, string $idField, array $nameFields)
    {
        $result = [];
        foreach ($items as $item) {
            if (!is_array($item)) continue;

            // Cari ID — coba field utama dulu, fallback ke variasi umum
            $id = $item[$idField] ?? $item['id'] ?? null;
            if ($id === null || $id === '') continue;

            // Cari nama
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

            // Pakai key sebagai string untuk konsistensi (tinyint dari DB jadi int, tapi
            // di view sering dicompare dengan string)
            $result[(string) $id] = $nama;
        }

        // Wrap ke Collection-like supaya kompatibel dengan @foreach di blade lama
        return collect($result);
    }

    /**
     * Extract array dari berbagai bentuk response API.
     */
    private function extractDataArray($raw): array
    {
        if (!is_array($raw)) return [];

        if (array_keys($raw) !== range(0, count($raw) - 1)) {
            // Associative — coba beberapa key wrapper umum
            foreach (['data', 'result', 'items', 'rows'] as $key) {
                if (isset($raw[$key]) && is_array($raw[$key])) {
                    return $raw[$key];
                }
            }
            return [];
        }
        return $raw;
    }

    /**
     * Konversi field tanggal & integer.
     */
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
                      'status_shift', 'jml_anak', 'status'];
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
        Cache::forget('pegawai_master_data');     // versi lama
        Cache::forget('pegawai_master_data_v2');  // versi baru
    }
}
