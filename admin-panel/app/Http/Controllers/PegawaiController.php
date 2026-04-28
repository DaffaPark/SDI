<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    protected $api;
    
    public function __construct(ApiService $api)
    {
        $this->api = $api;
    }
    
    public function index()
    {
        $pegawai = $this->api->get('/pegawai');
        return view('pegawai.index', compact('pegawai'));
    }
    
    public function create()
    {
        $units = $this->api->get('/admin/unit');
        $jabatans = $this->api->get('/admin/jabatan');
        $bidangs = $this->api->get('/admin/bidang');
        $departemens = $this->api->get('/admin/departemen');
        $statusKerjas = $this->api->get('/admin/status-kerja');

        return view('pegawai.create', compact('units', 'jabatans', 'bidangs', 'departemens', 'statusKerjas'));
    }

    public function edit($id)
    {
        $pegawai = $this->api->get('/pegawai/' . $id);
        $units = $this->api->get('/admin/unit');
        $jabatans = $this->api->get('/admin/jabatan');
        $bidangs = $this->api->get('/admin/bidang');
        $departemens = $this->api->get('/admin/departemen');
        $statusKerjas = $this->api->get('/admin/status-kerja');

        return view('pegawai.edit', compact('pegawai', 'units', 'jabatans', 'bidangs', 'departemens', 'statusKerjas'));
    }
    
 public function store(Request $request)
{
    $data = $this->prepareData($request->all());
    $this->api->post('/pegawai', $data);
    return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil ditambahkan');
}

public function update(Request $request, $id)
{
    $data = $this->prepareData($request->all());
    $this->api->put('/pegawai/' . $id, $data);
    return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil diperbarui');
}

/**
 * Ubah field tanggal dari "YYYY-MM-DD" menjadi "YYYY-MM-DDT00:00:00Z"
 */
private function prepareData(array $data): array
{
    // Konversi tanggal
    $dateFields = ['tgl_lahir', 'tmt', 'pensiun'];
    foreach ($dateFields as $field) {
        if (!empty($data[$field]) && !str_contains($data[$field], 'T')) {
            $data[$field] = $data[$field] . 'T00:00:00Z';
        }
    }

    // Konversi field integer
    $intFields = ['jk', 'id_unit', 'id_jabatan', 'id_bidang', 'id_departemen',
                  'id_status_kerja', 'id_golongan_darah', 'id_pendidikan', 'id_status_kawin',
                  'status_shift', 'jml_anak', 'status'];
    foreach ($intFields as $field) {
        if (isset($data[$field]) && $data[$field] !== '') {
            $data[$field] = (int) $data[$field];
        }
    }

    // Konversi field float
    if (isset($data['gajih_pokok']) && $data['gajih_pokok'] !== '') {
        $data['gajih_pokok'] = (float) $data['gajih_pokok'];
    }

    return $data;
}
    public function destroy($id) {}
}