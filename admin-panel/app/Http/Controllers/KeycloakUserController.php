<?php

namespace App\Http\Controllers;

use App\Services\KeycloakAdminService;
use Illuminate\Http\Request;
use App\Services\ApiService;
use Illuminate\Support\Collection;

class KeycloakUserController extends Controller
{
    protected $keycloak;
    protected $api;

    public function __construct(KeycloakAdminService $keycloak, ApiService $api)
    {
        $this->keycloak = $keycloak;
        $this->api = $api;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $users = $this->keycloak->getUsers($search);
        return view('keycloak-users.index', compact('users', 'search'));
    }

     public function create()
    {
        $pegawaiList = $this->api->get('/pegawai?batas=1000');
        $units = $this->api->get('/admin/unit');
        $levels = $this->api->get('/admin/level');

        // Pastikan setiap pegawai memiliki 'nama_unit'
        $pegawai = collect($pegawaiList)->map(function ($p) use ($units) {
            $p['id_unit'] = $p['id_unit'] ?? null; // id_unit asli dari tabel pegawai
            $p['nama_unit'] = $p['unit']['nama_unit'] ?? '';
                if (empty($p['nama_unit']) && !empty($p['id_unit'])) {
                    $unit = collect($units)->firstWhere('id_unit', $p['id_unit']);
                    $p['nama_unit'] = $unit['nama_unit'] ?? '';
                }
            return $p;
        });

        return view('keycloak-users.create', compact('pegawai', 'units', 'levels'));
    }


    public function store(Request $request)
{
    $data = $request->validate([
        'username'    => 'required|string|max:50',
        'password'    => 'required|min:6',
        'email'       => 'nullable|email',
        'id_pegawai'  => 'required|numeric',
        'nik'         => 'required|string',
        'first_name'  => 'nullable|string',
        'last_name'   => 'nullable|string',
        'id_unit'     => 'nullable|string',
        'id_level'    => 'nullable|numeric',
        'enabled'     => 'nullable|boolean',
    ]);

    // Definisikan $userData di sini
    $userData = [
        'username'   => $data['username'],
        'email'      => $data['email'] ?? ($data['username'] . '@rsib.com'),
        'password'   => $data['password'],
        'enabled'    => (bool) ($data['enabled'] ?? true),
        'first_name' => $data['first_name'] ?? $data['username'],
        'last_name'  => $data['last_name'] ?? '',
    ];

    try {
        $userId = $this->keycloak->createUser($userData);
        \Log::info('User created with ID: ' . $userId);
    } catch (\Exception $e) {
        // Jika user sudah ada, cari ID-nya
        if (str_contains($e->getMessage(), 'User exists with same username')) {
            $existingUsers = $this->keycloak->getUsers($data['username']);
            if (!empty($existingUsers[0]['id'])) {
                $userId = $existingUsers[0]['id'];
            } else {
                return back()->with('error', 'User sudah ada tetapi tidak dapat ditemukan ID-nya')->withInput();
            }
        } else {
            \Log::error('Error creating user: ' . $e->getMessage());
            return back()->with('error', 'Gagal: ' . $e->getMessage())->withInput();
        }
    }

    // Simpan atribut lokal
    try {
        $this->keycloak->updateUserAttributes($userId, [
            'nik'        => $data['nik'],
            'id_pegawai' => $data['id_pegawai'],
            'id_level'   => $data['id_level'] ?? '',
            'id_unit'    => $data['id_unit'] ?? '',
        ]);
        \Log::info('Attributes saved for user ID: ' . $userId);
    } catch (\Exception $e) {
        \Log::error('Error saving attributes: ' . $e->getMessage());
        return back()->with('error', 'Atribut gagal disimpan: ' . $e->getMessage())->withInput();
    }

    return redirect()->route('keycloak-users.index')->with('success', 'User berhasil dibuat/diperbarui');
}

    public function edit($id)
    {
        $user = $this->keycloak->getUserById($id);
        if (!$user) abort(404);

        $attributes = $this->keycloak->getUserAttributes($id);

        $pegawaiList = $this->api->get('/pegawai?batas=1000');
        $units = $this->api->get('/admin/unit');
        $levels = $this->api->get('/admin/level');

        // Pastikan setiap pegawai memiliki 'nama_unit'
        $pegawai = collect($pegawaiList)->map(function ($p) use ($units) {
            $p['id_unit'] = $p['id_unit'] ?? null; // id_unit asli dari tabel pegawai
            $p['nama_unit'] = $p['unit']['nama_unit'] ?? '';
                if (empty($p['nama_unit']) && !empty($p['id_unit'])) {
                    $unit = collect($units)->firstWhere('id_unit', $p['id_unit']);
                    $p['nama_unit'] = $unit['nama_unit'] ?? '';
                }
                return $p;
        });

        return view('keycloak-users.edit', compact('user', 'attributes', 'pegawai', 'units', 'levels'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'email'      => 'nullable|email',
            'enabled'    => 'nullable|boolean',
            'first_name' => 'nullable|string',
            'last_name'  => 'nullable|string',
            'password'   => 'nullable|min:6',
            'nik'        => 'required|string',      
            'id_pegawai' => 'required|numeric',     
            'id_level'   => 'nullable|numeric',
            'id_unit'    => 'nullable|string',
        ]);

        try {
            // Update data dasar Keycloak
            $this->keycloak->updateUser($id, $request->only([
                'email', 'enabled', 'first_name', 'last_name', 'password'
            ]));

            // Simpan atribut lokal
            $this->keycloak->updateUserAttributes($id, [
                'nik'        => $data['nik'],
                'id_pegawai' => $data['id_pegawai'],
                'id_level'   => $data['id_level'] ?? '',
                'id_unit'    => $data['id_unit'] ?? '',
            ]);

            return redirect()->route('keycloak-users.index')->with('success', 'User berhasil diupdate');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $this->keycloak->deleteUser($id);
            return redirect()->route('keycloak-users.index')->with('success', 'User berhasil dihapus');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}