<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class AkunController extends Controller
{
    protected $api;

    public function __construct(ApiService $api)
    {
        $this->api = $api;
    }

    public function index(Request $request)
    {
        $cari    = $request->get('cari', '');
        $page    = (int) $request->get('page', 1);
        $perPage = (int) $request->get('per_page', 20);

        // Panggil API dengan parameter pagination dan search
        $response = $this->api->getWithQuery('/admin/user', [
            'cari'     => $cari,
            'page'     => $page,
            'per_page' => $perPage,
        ]);

        // Normalisasi response
        $users = [];
        $total = 0;
        if (is_array($response)) {
            if (isset($response['data'])) {
                $users = $response['data'];
                $total = $response['total'] ?? count($users);
            } else {
                $users = $response;
                $total = count($users);
            }
        }

        $levels = $this->getLevels();
        $units = $this->getUnits();
        $pegawaiRows = $this->getPegawaiList();
        $pegawaiList = $this->formatPegawaiOptions($pegawaiRows);
        $pegawaiMeta = $this->formatPegawaiMetaById($pegawaiRows);

        foreach ($users as &$user) {
            $idPegawai = (int) ($user['id_pegawai'] ?? 0);
            $pegawai = $pegawaiMeta[$idPegawai] ?? [];

            $user['nama_pegawai'] = $user['nama_pegawai']
                ?? $user['nama']
                ?? ($pegawai['nama_pegawai'] ?? null);

            $user['id_unit_pegawai'] = $user['id_unit_pegawai']
                ?? ($pegawai['id_unit'] ?? null);

            $user['nama_unit_pegawai'] = $user['nama_unit_pegawai']
                ?? ($pegawai['nama_unit'] ?? null)
                ?? ($units[(string) ($user['id_unit_pegawai'] ?? '')] ?? null);
        }
        unset($user);

        $totalHalaman = (int) ceil($total / $perPage);

        return view('akun.index', compact(
            'users', 'cari', 'page', 'perPage',
            'total', 'totalHalaman', 'levels', 'units', 'pegawaiList'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'username'      => 'required|string|max:255',
            'id_pegawai'    => 'required|integer',
            'id_level'      => 'required|integer',
            'id_unit'       => 'required|string',
            'password'      => 'required|string|min:6',
            'NIK'           => 'nullable|string|max:4',
            'login_online'  => 'nullable|integer|in:0,1',  // validasi integer
            'keterangan'    => 'nullable|string|max:255',
        ]);

        $nik = trim($validated['NIK'] ?? '');
        if ($nik === '') {
            $nik = '0';
        }

        $payload = [
            'username'   => $validated['username'],
            'id_pegawai' => (int) $validated['id_pegawai'],
            'id_level'   => (int) $validated['id_level'],
            'id_unit'    => $validated['id_unit'],
            'password'   => $validated['password'],
            'NIK'        => $nik,
        ];

        // Pastikan login_online dikirim sebagai integer (bukan string)
        if (isset($validated['login_online'])) {
            $payload['login_online'] = (int) $validated['login_online'];
        } else {
            $payload['login_online'] = 1; // default aktif
        }

        if (!empty($validated['keterangan'])) {
            $payload['ket'] = $validated['keterangan'];
        }

        \Log::info('Payload kirim ke /admin/user:', $payload);

        try {
            $this->api->post('/admin/user', $payload);
            return redirect()->route('akun.index')->with('success', 'Akun berhasil dibuat');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal membuat akun: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $user    = $this->api->get('/admin/user/' . $id);
        $pegawai = $this->api->get('/pegawai?limit=1000')['data'] ?? [];
        $levels  = $this->getLevels();  // ambil semua level dari API
        return view('akun.edit', compact('user', 'pegawai', 'levels'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'username' => 'required|string',
            'id_level' => 'required|integer',
            'id_unit'  => 'required|string',
        ]);

        $data = [
            'username' => $request->username,
            'id_level' => (int) $request->id_level,
            'id_unit'  => $request->id_unit,
        ];

        if ($request->filled('password')) {
            $data['password'] = $request->password;
        }

        $this->api->put('/admin/user/' . $id, $data);
        return redirect()->route('akun.index')->with('success', 'Akun diperbarui');
    }

    public function toggleStatus($id)
    {
        $user      = $this->api->get('/admin/user/' . $id);
        $newStatus = $user['login_online'] == 1 ? 0 : 1;
        $this->api->put('/admin/user/' . $id . '/toggle-status', ['status' => $newStatus]);
        $msg = $newStatus == 1 ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->route('akun.index')->with('success', "Akun berhasil $msg");
    }

    public function destroy($id)
    {
        $this->api->delete('/admin/user/' . $id);
        return redirect()->route('akun.index')->with('success', 'Akun dihapus');
    }

/**
     * Ambil daftar level dari service_pegawai (endpoint /admin/level)
     * Jika gagal, gunakan fallback array statis.
     */
    private function getLevels()
    {
        try {
            $response = $this->api->get('/admin/level');
            // Pastikan response berupa array, jika berbentuk {data: [...]} maka ambil data
            if (is_array($response) && isset($response['data'])) {
                $levels = $response['data'];
            } elseif (is_array($response)) {
                $levels = $response;
            } else {
                $levels = [];
            }

            // Ubah format menjadi ['id_level' => 'nama_level']
            $formatted = [];
            foreach ($levels as $level) {
                $id = $level['id_level'] ?? $level['id'] ?? 0;
                $nama = $level['nama_level'] ?? $level['nama'] ?? 'Level ' . $id;
                if ($id) {
                    $formatted[$id] = $nama;
                }
            }
            return $formatted;
        } catch (\Exception $e) {
            \Log::error('Gagal ambil daftar level: ' . $e->getMessage());
            // Fallback hardcoded jika API error
            return [
                1 => 'Admin',
                7 => 'Kepala SDI',
                8 => 'Staf SDI',
                9 => 'Karyawan',
                86 => 'Keuangan',
            ];
        }
    }

    /**
     * Ambil daftar unit dari service_pegawai (endpoint /admin/unit)
     * Jika gagal, gunakan fallback array statis.
     */
    private function getUnits()
    {
        try {
            $response = $this->api->get('/admin/unit');
            if (is_array($response) && isset($response['data'])) {
                $units = $response['data'];
            } elseif (is_array($response)) {
                $units = $response;
            } else {
                $units = [];
            }

            // Ubah format menjadi ['id_unit' => 'nama_unit']
            $formatted = [];
            foreach ($units as $unit) {
                $id = $unit['id_unit'] ?? $unit['id'] ?? 0;
                $nama = $unit['nama_unit'] ?? $unit['nama'] ?? 'Unit ' . $id;
                if ($id) {
                    $formatted[$id] = $nama;
                }
            }
            return $formatted;
        } catch (\Exception $e) {
            \Log::error('Gagal ambil daftar unit: ' . $e->getMessage());
            return [
                1 => 'UGD',
                2 => 'Poliklinik Anak',
                3 => 'Poliklinik Umum',
                4 => 'Rawat Inap',
                5 => 'IGD',
            ];
        }
    }

    /**
     * Ambil daftar pegawai dari service_pegawai (endpoint /pegawai)
     * Digunakan untuk dropdown cari akun pegawai.
     */
    private function getPegawaiList()
    {
        try {
            $response = $this->api->get('/pegawai?limit=1000');
            if (is_array($response) && isset($response['data'])) {
                return $response['data'];
            } elseif (is_array($response)) {
                return $response;
            }
            return [];
        } catch (\Exception $e) {
            \Log::error('Gagal ambil daftar pegawai: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Format daftar pegawai menjadi [id_pegawai => 'NIK - Nama']
     */
    private function getPegawaiOptions()
    {
        return $this->formatPegawaiOptions($this->getPegawaiList());
    }

    private function formatPegawaiOptions(array $pegawai)
    {
        $formatted = [];
        foreach ($pegawai as $p) {
            $id = $p['id_pegawai'] ?? $p['id'] ?? 0;
            $nik = $p['NIK'] ?? $p['nik'] ?? '-';
            $nama = $p['nama_pegawai'] ?? $p['nama'] ?? $p['name'] ?? '-';
            if ($id) {
                $formatted[$id] = $nik . ' - ' . $nama;
            }
        }
        return $formatted;
    }

    private function formatPegawaiMetaById(array $pegawai)
    {
        $formatted = [];
        foreach ($pegawai as $p) {
            $id = (int) ($p['id_pegawai'] ?? $p['id'] ?? 0);
            if (!$id) {
                continue;
            }

            $formatted[$id] = [
                'nama_pegawai' => $p['nama_pegawai'] ?? $p['nama'] ?? $p['name'] ?? null,
                'id_unit' => $p['id_unit'] ?? null,
                'nama_unit' => $p['nama_unit'] ?? ($p['unit']['nama_unit'] ?? null),
            ];
        }
        return $formatted;
    }
}
