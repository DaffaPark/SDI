<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class KompensasiController extends Controller
{
    protected $api;

    public function __construct(ApiService $api)
    {
        $this->api = $api;
    }

    public function index(Request $request)
    {
        $jenis     = $request->get('jenis', 'remunerasi');
        $idPegawai = $request->get('id_pegawai');
        $tahun     = $request->get('tahun');
        $cari      = $request->get('cari');
        $halaman   = $request->get('halaman', 1);

        $data = [];
        $total = 0;
        $totalHalaman = 0;

        if ($idPegawai || $tahun || $cari) {
            $response = $this->api->getWithQuery('/admin/kompensasi', array_filter([
                'jenis'       => $jenis,
                'id_pegawai'  => $idPegawai,
                'tahun'       => $tahun,
                'cari'        => $cari,
                'batas'       => 50,
                'halaman'     => $halaman,
            ]));

            $data  = $response['data'] ?? [];
            $total = $response['total'] ?? 0;
            $totalHalaman = ceil($total / 50);
        }

        // Ambil data pegawai untuk modal tambah kompensasi
        $pegawaiList = [];
        try {
            $resPegawai = $this->api->get('/pegawai?batas=5000');
            $list = isset($resPegawai['data']) && is_array($resPegawai['data'])
                ? $resPegawai['data']
                : $resPegawai;
            $list = is_array($list) ? $list : [];

            foreach ($list as $p) {
                $id = $p['id_pegawai'] ?? null;
                $nama = $p['nama_pegawai'] ?? 'ID ' . $id;
                if ($id) {
                    $pegawaiList[$id] = [
                        'nama' => $nama,
                        'nik' => $p['nik'] ?? '-',
                        'no_rek' => $p['no_rek'] ?? '',
                    ];
                }
            }
        } catch (\Exception $e) {
            \Log::warning('Gagal ambil daftar pegawai untuk kompensasi: ' . $e->getMessage());
        }

        return view('kompensasi.index', compact(
            'data',
            'jenis',
            'idPegawai',
            'tahun',
            'cari',
            'halaman',
            'total',
            'totalHalaman',
            'pegawaiList'
        ));
    }

    public function store(Request $request)
    {
        $jenis = $request->query('jenis', 'remunerasi'); // ambil dari URL query string

        $data = [
            'id_pegawai' => (int) $request->id_pegawai,
            'tahun'      => (int) $request->tahun,
            'bulan'      => (int) $request->bulan,
            'jumlah'     => (float) $request->jumlah,
            'keterangan' => $request->keterangan ?? '',
        ];

        try {
            $this->api->post("/admin/kompensasi?jenis={$jenis}", $data);
            return back()->with('success', 'Kompensasi berhasil disimpan');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menyimpan: ' . $e->getMessage())->withInput();
        }
    }
}
