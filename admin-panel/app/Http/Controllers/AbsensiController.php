<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AbsensiController extends Controller
{
    protected $api;

    /**
     * Jumlah baris per halaman.
     * Dipertahankan kecil (25) agar render cepat saat 100+ user
     * concurrent, payload API kecil, dan TTFB rendah.
     */
    protected const PER_PAGE = 25;

    public function __construct(ApiService $api)
    {
        $this->api = $api;
    }

    public function index(Request $request)
    {
        // Sanitasi input filter
        $bulan   = (int) $request->get('bulan', date('m'));
        $tahun   = (int) $request->get('tahun', date('Y'));
        $idUnit  = (int) $request->get('id_unit', 0);
        $cari    = trim((string) $request->get('cari', ''));
        $halaman = max(1, (int) $request->get('halaman', 1));

        // Validasi range
        if ($bulan < 1 || $bulan > 12) $bulan = (int) date('m');
        if ($tahun < 2020 || $tahun > (int) date('Y') + 1) $tahun = (int) date('Y');

        // Ambil data absensi dari API dengan pagination server-side
        $response = $this->api->getWithQuery('/admin/absensi', [
            'bulan'   => $bulan,
            'tahun'   => $tahun,
            'id_unit' => $idUnit,
            'cari'    => $cari,
            'halaman' => $halaman,
            'limit'   => self::PER_PAGE,
        ]);

        // Normalisasi response: dukung dua bentuk
        // 1) {data: [...], total: N}  — disarankan
        // 2) [...]                    — fallback lama
        if (is_array($response) && isset($response['data'])) {
            $absensi      = $response['data'] ?? [];
            $totalData    = (int) ($response['total'] ?? count($absensi));
            $totalHalaman = (int) ceil($totalData / self::PER_PAGE);
        } else {
            $absensi      = is_array($response) ? $response : [];
            $totalData    = count($absensi);
            $totalHalaman = max(1, (int) ceil($totalData / self::PER_PAGE));
        }

        // Cache list unit selama 10 menit — jarang berubah, dipakai semua user
        $units = Cache::remember('master.units', 600, function () {
            return $this->api->get('/admin/unit') ?? [];
        });

        return view('absensi.index', compact(
            'absensi', 'units',
            'bulan', 'tahun', 'idUnit', 'cari',
            'halaman', 'totalHalaman', 'totalData'
        ));
    }

    /**
     * Tambah absensi manual (untuk lupa absen).
     * Idealnya tersimpan ke tabel `pegawai_pengajuan_lupa_absen`
     * untuk audit trail, lalu setelah disetujui baru masuk ke `pegawai_absensi`.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pegawai' => 'required|integer|min:1',
            'tanggal'    => 'required|date|before_or_equal:today',
            'jam_masuk'  => 'required|date_format:H:i',
            'jam_pulang' => 'required|date_format:H:i|after:jam_masuk',
            'keterangan' => 'nullable|string|max:128',
        ], [
            'jam_pulang.after' => 'Jam pulang harus lebih besar dari jam masuk.',
            'tanggal.before_or_equal' => 'Tanggal absen tidak boleh di masa depan.',
        ]);

        $data = [
            'id_pegawai' => (int) $validated['id_pegawai'],
            'tanggal'    => $validated['tanggal'],
            'jam_masuk'  => $validated['jam_masuk'],
            'jam_pulang' => $validated['jam_pulang'],
            'keterangan' => $validated['keterangan'] ?? 'Lupa absen',
        ];

        try {
            $this->api->post('/admin/absensi', $data);
            return back()->with('success', 'Absensi berhasil ditambahkan.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal menambah absensi: ' . $e->getMessage());
        }
    }

    /**
     * Edit absensi (perubahan jam masuk/pulang).
     * Audit perubahan akan masuk ke `pegawai_perubahan_absen` di sisi API.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'jam_masuk'  => 'nullable|date_format:H:i',
            'jam_pulang' => 'nullable|date_format:H:i',
            'keterangan' => 'nullable|string|max:128',
        ]);

        // Validasi tambahan: jika kedua jam diisi, pulang harus > masuk
        if (!empty($validated['jam_masuk']) && !empty($validated['jam_pulang'])) {
            if ($validated['jam_pulang'] <= $validated['jam_masuk']) {
                return back()->with('error', 'Jam pulang harus lebih besar dari jam masuk.');
            }
        }

        try {
            $this->api->put('/admin/absensi/' . (int) $id, $validated);
            return back()->with('success', 'Absensi berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memperbarui absensi: ' . $e->getMessage());
        }
    }

    /**
     * Hapus absensi.
     */
    public function destroy($id)
    {
        try {
            $this->api->delete('/admin/absensi/' . (int) $id);
            return back()->with('success', 'Absensi berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus absensi: ' . $e->getMessage());
        }
    }
}
