<?php
namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected $api;
    public function __construct(ApiService $api) { $this->api = $api; }

    public function index(Request $request)
    {
        // Ambil data user dengan pencarian jika ada
        $query = $request->get('cari');
        $users = $this->api->get('/admin/user' . ($query ? '?cari=' . $query : ''));
        return view('user.index', compact('users', 'query'));
    }

    public function create()
    {
        $pegawai = $this->api->get('/pegawai?batas=1000');
        $levels = $this->api->get('/admin/level'); // <-- ambil data level
        return view('user.create', compact('pegawai', 'levels'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'username'    => 'required|unique:user,username',
            'password'    => 'required|min:6',
            'id_pegawai'  => 'required|numeric',
            'id_level'    => 'required|numeric',
            'id_unit'     => 'nullable|string',
            'login_online'=> 'boolean',
        ]);
        $data['login_online'] = $request->has('login_online') ? 1 : 0;
        $this->api->post('/admin/user', $data);
        return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan');
    }

    public function edit($id)
    {
        $user = $this->api->get('/admin/user/' . $id);
        $pegawai = $this->api->get('/pegawai?batas=1000');
        $levels = $this->api->get('/admin/level'); // <-- ambil data level
        return view('user.edit', compact('user', 'pegawai', 'levels'));
    }

    public function update(Request $request, $id)
{
    $data = $request->validate([
        'username'    => 'required',
        'id_pegawai'  => 'required|numeric',
        'id_level'    => 'required|numeric',
        'id_unit'     => 'nullable|string',
        'login_online'=> 'nullable',
    ]);

    // Konversi ke tipe yang tepat
    $data['id_pegawai'] = (int) $data['id_pegawai'];
    $data['id_level']   = (int) $data['id_level'];
    $data['login_online'] = $request->has('login_online') && $request->login_online == '1';

    // Hanya sertakan password jika diisi
    if ($request->filled('password')) {
        $data['password'] = $request->password;
    } else {
        unset($data['password']);
    }

    // Pastikan id_unit string (kosong jika tidak ada)
    if (empty($data['id_unit'])) {
        $data['id_unit'] = '';
    }

    $this->api->put('/admin/user/' . $id, $data);
    return redirect()->route('user.index')->with('success', 'User berhasil diperbarui');
}

    public function destroy($id)
    {
        $this->api->delete('/admin/user/' . $id);
        return redirect()->route('user.index')->with('success', 'User berhasil dihapus');
    }
}