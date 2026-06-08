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
        $page    = $request->get('page', 1);
        $perPage = 20;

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

        $totalHalaman = ceil($total / $perPage);
        $levels = $this->getLevels();

        return view('akun.index', compact('users', 'cari', 'page', 'perPage', 'total', 'totalHalaman', 'levels'));
    }

    public function store(Request $request)
    {
        $this->api->post('/admin/user', $request->all());
        return redirect()->route('akun.index')->with('success', 'Akun berhasil dibuat');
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
}