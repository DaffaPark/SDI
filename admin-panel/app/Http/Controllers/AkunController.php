<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class AkunController extends Controller
{
    protected $api;

    public function __construct(ApiService $api) { $this->api = $api; }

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

    $users        = $response['data']          ?? [];
    $total        = $response['total']         ?? 0;
    $totalHalaman = $response['total_halaman'] ?? 1;
    $levels       = $this->getLevels();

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
        $levels  = $this->getLevels();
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

    private function getLevels()
    {
        // Anda bisa memanggil API dari service_pegawai jika sudah ada endpoint level
        return [
            1 => 'Admin', 7 => 'Kepala SDI', 8 => 'Staf SDI', 9 => 'Karyawan', 86 => 'Keuangan'
        ];
    }
}