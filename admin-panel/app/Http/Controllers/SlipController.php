<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class SlipController extends Controller
{
    protected $api;
    public function __construct(ApiService $api) { $this->api = $api; }

    public function index(Request $request)
    {
        $idPegawai = $request->get('id_pegawai', 0);
        $tahun = $request->get('tahun', date('Y'));

        $slip = [];
        try {
            $response = $this->api->getWithQuery('/penggajian/slip', [
                'id_pegawai' => $idPegawai,
                'tahun' => $tahun,
            ]);
            $slip = $response['data'] ?? $response;
        } catch (\Exception $e) {
            $slip = [];
        }

        return view('slip.index', compact('slip', 'idPegawai', 'tahun'));
    }

    public function store(Request $request)
{
    $data = $request->validate([
        'no_rek'      => 'required',
        'tahun'       => 'required|numeric',
        'bulan'       => 'required|numeric|min:1|max:12',
        'gaji_pokok'  => 'nullable|numeric',
        'tj_jabatan'  => 'nullable|numeric',
        'tj_istri_suami' => 'nullable|numeric',
        'tj_anak'     => 'nullable|numeric',
        'tkpp'        => 'nullable|numeric',
        'tj_fungsional' => 'nullable|numeric',
        'tj_beras'    => 'nullable|numeric',
        'kop_simp_wajib' => 'nullable|numeric',
        'bank'        => 'nullable|numeric',
        'piutang_umum' => 'nullable|numeric',
        'baju_kain'   => 'nullable|numeric',
        'obat'        => 'nullable|numeric',
        'lab'         => 'nullable|numeric',
        'zakat'       => 'nullable|numeric',
        'absen'       => 'nullable|numeric',
        'angsuran_pinjaman_kop' => 'nullable|numeric',
        'sumbangan'   => 'nullable|numeric',
        'lainnya'     => 'nullable|numeric',
        'radiologi'   => 'nullable|numeric',
        'jht_jp_bpjs' => 'nullable|numeric',
        'lain_lain'   => 'nullable|numeric',
        'jht'         => 'nullable|numeric',
        'jp'          => 'nullable|numeric',
        'bpjs'        => 'nullable|numeric',
    ]);

    // Konversi tahun dan bulan ke integer
    $data['tahun'] = (int) $data['tahun'];
    $data['bulan'] = (int) $data['bulan'];

    // Konversi semua field numerik ke float, default 0
    $fields = [
        'gaji_pokok','tj_jabatan','tj_istri_suami','tj_anak','tkpp','tj_fungsional',
        'tj_beras','kop_simp_wajib','bank','piutang_umum','baju_kain','obat','lab',
        'zakat','absen','angsuran_pinjaman_kop','sumbangan','lainnya','radiologi',
        'jht_jp_bpjs','lain_lain','jht','jp','bpjs'
    ];
    foreach ($fields as $f) {
        $data[$f] = (float) ($data[$f] ?? 0);
    }

    try {
        $this->api->post('/admin/slip', $data);
        return back()->with('success', 'Slip gaji berhasil ditambahkan');
    } catch (\Exception $e) {
        return back()->with('error', 'Gagal: ' . $e->getMessage());
    }
}

    public function batch(Request $request)
    {
        $request->validate(['slip' => 'required|json']);
        $decoded = json_decode($request->slip, true);
        if (!is_array($decoded)) {
            return back()->with('error', 'Format JSON tidak valid');
        }
        try {
            $this->api->post('/admin/slip/batch', ['slip' => $decoded]);
            return back()->with('success', 'Slip gaji berhasil diupload');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }
}