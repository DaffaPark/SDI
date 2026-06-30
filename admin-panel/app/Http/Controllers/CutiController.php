<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CutiController extends Controller
{
    protected $api;

    public function __construct(ApiService $api)
    {
        $this->api = $api;
    }

    // ========== KARYAWAN: Pintu utama cuti ==========
    public function index()
    {
        $idPegawai = session('id_pegawai');
        if (!$idPegawai) {
            return redirect()->route('login')->with('error', 'Silakan login ulang.');
        }

        try {
            $pengajuanList = $this->api->getWithQuery('/cuti/pengajuan', ['id_pegawai' => $idPegawai]);
            $cutiAktif = collect($pengajuanList)->first(function ($p) {
                $status = $p['StatusKeseluruhan'] ?? $p['status_keseluruhan'] ?? '';
                $sisa = $p['SisaCuti'] ?? $p['sisa_cuti'] ?? 0;
                return $status == 'disetujui' && $sisa > 0;
            });
            if ($cutiAktif) {
                return redirect()->route('cuti.pengambilan');
            }
        } catch (\Exception $e) {
            \Log::error('Gagal cek cuti aktif: ' . $e->getMessage());
        }

        return $this->showForm();
    }

    protected function showForm()
    {
        $idPegawai = session('id_pegawai');
        $namaPegawai = session('nama') ?? 'Karyawan';

        $daftarAtasan = $this->getCalonAtasan();
        $selectedAtasan = session('selected_atasan', null);

        try {
            $myRequests = $this->api->getWithQuery('/cuti/pengajuan', ['id_pegawai' => $idPegawai]);
            if (!is_array($myRequests)) $myRequests = [];
        } catch (\Exception $e) {
            $myRequests = [];
        }

        return view('cuti.form', compact('namaPegawai', 'myRequests', 'daftarAtasan', 'selectedAtasan'));
    }

    protected function getCalonAtasan()
    {
        try {
            $response = $this->api->getWithQuery('/admin/users', ['min_level' => 6]);
            $users = is_array($response) && isset($response['data']) ? $response['data'] : $response;
            if (!is_array($users)) $users = [];

            $list = [];
            foreach ($users as $user) {
                $id = $user['id_pegawai'] ?? null;
                $nama = $user['nama'] ?? $user['nama_pegawai'] ?? $user['username'] ?? 'Unknown';
                if ($id) {
                    $list[$id] = $nama;
                }
            }
            asort($list);
            return $list;
        } catch (\Exception $e) {
            \Log::error('Gagal ambil daftar atasan: ' . $e->getMessage());
            return [];
        }
    }

    // ========== KARYAWAN: Simpan pengajuan ==========
    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis'           => 'required|in:1,2',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'keterangan'      => 'nullable|string|max:500',
            'id_atasan'       => 'required|integer',
        ]);

        $idPegawai = session('id_pegawai');
        
        // Ambil data pegawai termasuk TMT
        try {
            $pegawai = $this->api->get('/pegawai/' . $idPegawai);
            $tmt = $pegawai['tmt'] ?? null;
        } catch (\Exception $e) {
            $tmt = null;
        }

        // Hitung periode cuti berdasarkan TMT
        $periode = $this->getPeriodeCuti($tmt, $validated['tanggal_mulai']);
        $mulaiPeriode = $periode['mulai'];
        $selesaiPeriode = $periode['selesai'];

        // Cek apakah sudah ada pengajuan cuti sejenis dalam periode ini
        try {
            $pengajuanList = $this->api->getWithQuery('/cuti/pengajuan', ['id_pegawai' => $idPegawai]);
            $jenisCuti = ($validated['jenis'] == 1) ? 'tahunan' : 'besar';
            foreach ($pengajuanList as $p) {
                $status = $p['StatusKeseluruhan'] ?? $p['status_keseluruhan'] ?? '';
                if ($status == 'ditolak') continue;
                $pJenis = $p['JenisCuti'] ?? $p['jenis_cuti'] ?? '';
                if ($pJenis != $jenisCuti) continue;
                $tglMulaiPengajuan = $p['TanggalMulai'] ?? $p['tanggal_mulai'] ?? '';
                if ($tglMulaiPengajuan && $tglMulaiPengajuan >= $mulaiPeriode && $tglMulaiPengajuan <= $selesaiPeriode) {
                    return back()->with('error', 'Anda sudah mengajukan cuti ' . ($validated['jenis'] == 1 ? 'tahunan' : 'besar') . ' untuk periode ini. Hanya satu kali pengajuan per periode.')->withInput();
                }
            }
        } catch (\Exception $e) {
            // Jika error, lanjutkan saja (tidak memblokir)
        }

        $mulai = new \DateTime($validated['tanggal_mulai']);
        $selesai = new \DateTime($validated['tanggal_selesai']);
        $totalHari = $selesai->diff($mulai)->days + 1;

        if ($validated['jenis'] == 1 && $totalHari > 12) {
            return back()->with('error', 'Cuti Tahunan maksimal 12 hari.')->withInput();
        }
        if ($validated['jenis'] == 2 && $totalHari != 45) {
            return back()->with('error', 'Cuti Besar harus berdurasi tepat 45 hari.')->withInput();
        }

        session(['selected_atasan' => $validated['id_atasan']]);

        $payload = [
            'id_pegawai'      => $idPegawai,
            'jenis'           => (int) $validated['jenis'],
            'tanggal_mulai'   => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'total_hari'      => $totalHari,
            'keterangan'      => $validated['keterangan'] ?? '',
            'approvers'       => [(int) $validated['id_atasan']],
        ];

        try {
            $this->api->post('/cuti/pengajuan', $payload);
            return redirect()->route('cuti.index')->with('success', 'Pengajuan berhasil dikirim.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal: ' . $e->getMessage())->withInput();
        }
    }

    protected function getPeriodeCuti($tmt, $tanggalPengajuan = null)
    {
        if (!$tmt) {
            $tahun = $tanggalPengajuan ? Carbon::parse($tanggalPengajuan)->year : date('Y');
            return [
                'mulai'   => $tahun . '-01-01',
                'selesai' => $tahun . '-12-31'
            ];
        }

        $tmtDate = Carbon::parse($tmt);
        $tanggal = $tanggalPengajuan ? Carbon::parse($tanggalPengajuan) : Carbon::now();

        $mulai = $tmtDate->copy();
        while ($mulai > $tanggal) {
            $mulai->subYear();
        }
        while ($mulai->copy()->addYear() <= $tanggal) {
            $mulai->addYear();
        }
        $selesai = $mulai->copy()->addYear()->subDay();

        return [
            'mulai'   => $mulai->toDateString(),
            'selesai' => $selesai->toDateString()
        ];
    }

    // ========== KARYAWAN: Halaman pengambilan cuti ==========
    public function pengambilan()
    {
        $idPegawai = session('id_pegawai');
        try {
            $pengajuanList = $this->api->getWithQuery('/cuti/pengajuan', ['id_pegawai' => $idPegawai]);
            if (!is_array($pengajuanList)) $pengajuanList = [];

            $riwayatPengambilan = $this->api->getWithQuery('/cuti/pengambilan', ['id_pegawai' => $idPegawai]);
            if (!is_array($riwayatPengambilan)) $riwayatPengambilan = [];

            $sisaCutiData = $this->api->getWithQuery('/cuti/sisa', ['id_pegawai' => $idPegawai, 'tahun' => date('Y')]);
            $sisaCuti = $sisaCutiData['sisa'] ?? '-';

            return view('cuti.pengambilan', compact('pengajuanList', 'riwayatPengambilan', 'sisaCuti'));
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memuat halaman pengambilan: ' . $e->getMessage());
        }
    }

    // ========== KARYAWAN: Simpan pengambilan ==========
    public function storePengambilan(Request $request)
    {
        $validated = $request->validate([
            'id_pengajuan_cuti' => 'required|integer',
            'id_pegawai'        => 'required|integer',
            'tanggal_cuti'      => 'required|date',
            'keterangan'        => 'nullable|string|max:200',
        ]);

        try {
            $tanggalCuti = new \DateTime($validated['tanggal_cuti']);

            $payload = [
                'id_pengajuan' => (int) $validated['id_pengajuan_cuti'],
                'id_pegawai'   => (int) $validated['id_pegawai'],
                'tanggal_cuti' => $validated['tanggal_cuti'],
                'keterangan'   => $validated['keterangan'] ?? '',
            ];

            $this->api->post('/cuti/pengambilan', $payload);
            return redirect()->route('cuti.pengambilan')->with('success', "Pengambilan cuti untuk tanggal " . $tanggalCuti->format('d/m/Y') . " berhasil diajukan dan menunggu konfirmasi PJ.");
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mencatat pengambilan: ' . $e->getMessage())->withInput();
        }
    }

    // ========== ATASAN: Daftar approval pending ==========
    public function myApprovals()
    {
        $idPegawai = session('id_pegawai');
        try {
            $approvals = $this->api->getWithQuery('/cuti/approvals/pending', ['id_approver' => $idPegawai]);
            if (!is_array($approvals)) $approvals = [];
            return view('cuti.my-approvals', compact('approvals'));
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memuat approval: ' . $e->getMessage());
        }
    }

    public function showApprovalForm($id)
    {
        try {
            $approval   = $this->api->get('/cuti/approval/' . $id);
            $pengajuan  = $this->api->get('/cuti/pengajuan/' . ($approval['id_pengajuan'] ?? 0));
            $approval['pengajuan'] = $pengajuan;
            return view('cuti.approval-form', compact('approval'));
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memuat approval: ' . $e->getMessage());
        }
    }

    public function approveRequest($id, Request $request)
    {
        $request->validate(['catatan' => 'nullable|string|max:500']);
        try {
            $this->api->put('/cuti/approval/' . $id . '/setujui', [
                'id_approver' => session('id_pegawai'),
                'catatan'     => $request->catatan ?? '',
            ]);
            return back()->with('success', 'Pengajuan disetujui!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menyetujui: ' . $e->getMessage());
        }
    }

    public function rejectRequest($id, Request $request)
    {
        $request->validate(['catatan' => 'required|string|min:5|max:500']);
        try {
            $this->api->put('/cuti/approval/' . $id . '/tolak', [
                'id_approver' => session('id_pegawai'),
                'catatan'     => $request->catatan,
            ]);
            return back()->with('success', 'Pengajuan ditolak.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menolak: ' . $e->getMessage());
        }
    }

    // ========== ADMIN: Lihat semua pengajuan cuti ==========
    public function adminIndex(Request $request)
{
    $query = $request->only(['status', 'bulan', 'tahun']);
    try {
        $response = $this->api->getWithQuery('/admin/cuti/pengajuan', $query);
        $data = is_array($response) ? $response : [];
        if (isset($data['data'])) {
            $data = $data['data'];
        }
        
        $pengajuan = [];
        foreach ($data as $item) {
            $idPegawai = $item['IDPegawai'] ?? $item['id_pegawai'] ?? null;
            // Coba ambil nama pegawai dari API jika tidak ada
            $namaPegawai = $item['NamaPegawai'] ?? ($item['pegawai']['nama_pegawai'] ?? null);
            if (!$namaPegawai && $idPegawai) {
                try {
                    $pegawai = $this->api->get('/pegawai/' . $idPegawai);
                    $namaPegawai = $pegawai['nama_pegawai'] ?? 'Pegawai #'.$idPegawai;
                } catch (\Exception $e) {
                    $namaPegawai = 'Pegawai #'.$idPegawai;
                }
            }
            
            $pengajuan[] = [
                'id_pengajuan' => $item['ID'] ?? $item['id'] ?? null,
                'id_pegawai'   => $idPegawai,
                'jenis_cuti'   => $item['JenisCuti'] ?? $item['jenis_cuti'] ?? '',
                'tanggal_mulai' => $item['TanggalMulai'] ?? $item['tanggal_mulai'] ?? null,
                'tanggal_selesai' => $item['TanggalSelesai'] ?? $item['tanggal_selesai'] ?? null,
                'tanggal'      => $item['TanggalMulai'] ?? $item['tanggal_mulai'] ?? null, // untuk view
                'lama_hari'    => $item['LamaHari'] ?? $item['lama_hari'] ?? 0,
                'status'       => $this->mapStatus($item['StatusKeseluruhan'] ?? $item['status_keseluruhan'] ?? 'pending'),
                'keterangan'   => $item['Alasan'] ?? $item['keterangan'] ?? '',
                'dibuat'       => $item['CreatedAt'] ?? $item['created_at'] ?? null,
                'pegawai' => [
                    'nama_pegawai' => $namaPegawai,
                    'nik'          => $item['NIK'] ?? ($item['pegawai']['nik'] ?? '-'),
                    'unit'         => $item['Unit'] ?? ($item['pegawai']['unit'] ?? '-'),
                    'jabatan'      => $item['Jabatan'] ?? ($item['pegawai']['jabatan'] ?? '-'),
                ]
            ];
        }
        
        return view('cuti.index', compact('pengajuan'));
    } catch (\Exception $e) {
        return back()->with('error', 'Gagal memuat data cuti: ' . $e->getMessage());
    }
}

protected function mapStatus($status)
{
    switch ($status) {
        case 'disetujui': return 2;
        case 'ditolak': return 0;
        default: return 1;
    }
}

    public function setujui($id, Request $request)
    {
        try {
            $this->api->put('/admin/cuti/pengajuan/' . $id . '/status', ['status' => 'disetujui']);
            return back()->with('success', 'Pengajuan disetujui');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menyetujui: ' . $e->getMessage());
        }
    }

    public function tolak($id, Request $request)
    {
        try {
            $this->api->put('/admin/cuti/pengajuan/' . $id . '/status', ['status' => 'ditolak']);
            return back()->with('success', 'Pengajuan ditolak');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menolak: ' . $e->getMessage());
        }
    }
}
