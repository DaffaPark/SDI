<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class JadwalController extends Controller
{
    protected $api;

    /** Jumlah baris per halaman untuk list view */
    protected const PER_PAGE = 50;

    /**
     * Konfigurasi format template Excel jadwal (matriks).
     * Header pegawai mulai baris HEADER_ROW, data mulai DATA_START_ROW.
     * Kolom A = ID Pegawai, kolom K..AO = tanggal 1..31.
     */
    protected const HEADER_ROW       = 11;   // baris berisi 1, 2, 3, ..., 31
    protected const DATA_START_ROW   = 12;   // baris pertama berisi data pegawai
    protected const ID_COLUMN        = 'A';
    protected const NAMA_COLUMN      = 'C';
    protected const SHIFT_START_COL  = 'K';  // kolom untuk tanggal 1
    protected const SHIFT_END_COL    = 'AO'; // kolom untuk tanggal 31
    protected const MAX_SCAN_ROWS    = 500;  // batas paranoid (cukup untuk 1 unit)

    public function __construct(ApiService $api)
    {
        $this->api = $api;
    }

    public function index(Request $request)
    {
        // Sanitasi filter
        $bulan   = (int) $request->input('bulan', date('m'));
        $tahun   = (int) $request->input('tahun', date('Y'));
        $idUnit  = (int) $request->input('id_unit', 0);
        $cari    = trim((string) $request->input('cari', ''));
        $halaman = max(1, (int) $request->input('halaman', 1));
        $view    = $request->input('view', 'list'); // list | calendar

        if ($bulan < 1 || $bulan > 12) $bulan = (int) date('m');
        if ($tahun < 2020 || $tahun > (int) date('Y') + 1) $tahun = (int) date('Y');

        $response = $this->api->getWithQuery('/admin/jadwal', [
            'bulan'   => $bulan,
            'tahun'   => $tahun,
            'id_unit' => $idUnit,
            'cari'    => $cari,
            'halaman' => $halaman,
            'limit'   => self::PER_PAGE,
        ]);

        if (is_array($response) && isset($response['data'])) {
            $jadwal       = $response['data'] ?? [];
            $totalData    = (int) ($response['total'] ?? count($jadwal));
            $totalHalaman = max(1, (int) ceil($totalData / self::PER_PAGE));
        } else {
            $jadwal       = is_array($response) ? $response : [];
            $totalData    = count($jadwal);
            $totalHalaman = 1;
        }

        $units  = $this->api->get('/admin/unit') ?? [];
        $shifts = $this->api->get('/admin/shift') ?? [];

        $pegawai = $this->api->getWithQuery('/pegawai', [
            'batas'   => 1000,
            'halaman' => 1,
            'id_unit' => $idUnit,
        ]) ?? [];
        if (is_array($pegawai) && isset($pegawai['data'])) {
            $pegawai = $pegawai['data'];
        }

        $jumlahHari = (int) date('t', mktime(0, 0, 0, $bulan, 1, $tahun));

        return view('jadwal.index', compact(
            'jadwal', 'units', 'shifts', 'pegawai',
            'bulan', 'tahun', 'idUnit', 'cari',
            'halaman', 'totalHalaman', 'totalData',
            'view', 'jumlahHari'
        ));
    }

    /**
     * Tambah jadwal single entry (dari modal).
     */
    public function storeSingle(Request $request)
    {
        $validated = $request->validate([
            'id_pegawai' => 'required|integer|min:1',
            'id_shift'   => 'required|integer|min:1',
            'tanggal'    => 'required|date',
        ]);

        $data = [
            'jadwal' => [[
                'id_pegawai' => (int) $validated['id_pegawai'],
                'tanggal'    => $validated['tanggal'],
                'id_shift'   => (int) $validated['id_shift'],
            ]]
        ];

        try {
            $this->api->post('/admin/jadwal/batch', $data);
            return back()->with('success', 'Jadwal berhasil ditambahkan.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Import jadwal dari file Excel format matriks RS:
     * Baris 11 = header (1,2,...,31)
     * Baris 12+ = data pegawai (A=id, K..AO=kode shift per tanggal)
     * Berhenti otomatis saat kolom A kosong / non-numeric.
     */
    public function import(Request $request)
    {
        $validated = $request->validate([
            'file'  => 'required|file|mimes:xlsx,xls|max:5120',
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2020|max:' . (date('Y') + 1),
        ], [
            'file.mimes' => 'File harus berformat .xlsx atau .xls',
            'file.max'   => 'Ukuran file maksimal 5 MB',
            'bulan.required' => 'Pilih bulan terlebih dahulu',
            'tahun.required' => 'Pilih tahun terlebih dahulu',
        ]);

        $bulan = (int) $validated['bulan'];
        $tahun = (int) $validated['tahun'];
        $jumlahHari = (int) date('t', mktime(0, 0, 0, $bulan, 1, $tahun));

        try {
            // Lookup kode_shift => id_shift dari API (cache di memory request)
            $shifts = $this->api->get('/admin/shift') ?? [];
            $shiftMap = []; // 'P' => 1, 'PJ' => 2, dst
            foreach ($shifts as $s) {
                $kode = strtoupper(trim($s['kode_shift'] ?? ''));
                if ($kode !== '') {
                    $shiftMap[$kode] = (int) $s['id_shift'];
                }
            }

            if (empty($shiftMap)) {
                return back()->with('error', 'Master data shift kosong. Tambah data shift terlebih dahulu.');
            }

            // Load Excel (read-only mode untuk efisiensi memori — penting untuk file besar)
            $reader = IOFactory::createReaderForFile($request->file('file')->getPathname());
            $reader->setReadDataOnly(true);
            $spreadsheet = $reader->load($request->file('file')->getPathname());
            $sheet = $spreadsheet->getActiveSheet();

            // Baca header tanggal di baris 11 (kolom K..AO) → mapping kolom => tanggal
            $colToTanggal = [];
            $startColIdx = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString(self::SHIFT_START_COL);
            $endColIdx   = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString(self::SHIFT_END_COL);

            for ($c = $startColIdx; $c <= $endColIdx; $c++) {
                $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($c);
                $headerVal = $sheet->getCell($colLetter . self::HEADER_ROW)->getValue();
                if (is_numeric($headerVal) && $headerVal >= 1 && $headerVal <= 31) {
                    $colToTanggal[$colLetter] = (int) $headerVal;
                }
            }

            if (empty($colToTanggal)) {
                return back()->with('error',
                    'Format Excel tidak sesuai. Header tanggal (1-31) harus berada di baris ' .
                    self::HEADER_ROW . ', kolom ' . self::SHIFT_START_COL . ' hingga ' . self::SHIFT_END_COL . '.');
            }

            // Iterasi baris pegawai mulai DATA_START_ROW, berhenti otomatis saat ID kosong/invalid
            $jadwalBatch = [];
            $errors = [];
            $skippedShiftCodes = []; // kode shift yang tidak terdaftar
            $totalPegawai = 0;
            $totalEntri = 0;

            $maxRow = self::DATA_START_ROW + self::MAX_SCAN_ROWS;
            for ($row = self::DATA_START_ROW; $row <= $maxRow; $row++) {
                $idPegawai = $sheet->getCell(self::ID_COLUMN . $row)->getValue();

                // STOP CONDITION: ID kosong, atau bukan angka (misal "Total"), atau 0
                if ($idPegawai === null || $idPegawai === '' ||
                    !is_numeric($idPegawai) || (int)$idPegawai < 1) {
                    break;
                }

                $idPegawai = (int) $idPegawai;
                $totalPegawai++;
                $namaPegawai = (string) ($sheet->getCell(self::NAMA_COLUMN . $row)->getValue() ?? '');

                // Iterasi kolom shift untuk pegawai ini
                foreach ($colToTanggal as $colLetter => $tgl) {
                    // Skip tanggal di luar bulan ini (misal bulan Februari, kolom 30/31 diabaikan)
                    if ($tgl > $jumlahHari) continue;

                    $kodeShiftRaw = $sheet->getCell($colLetter . $row)->getValue();
                    if ($kodeShiftRaw === null || $kodeShiftRaw === '') continue;

                    $kodeShift = strtoupper(trim((string) $kodeShiftRaw));
                    if (!isset($shiftMap[$kodeShift])) {
                        $skippedShiftCodes[$kodeShift] = ($skippedShiftCodes[$kodeShift] ?? 0) + 1;
                        continue;
                    }

                    $tanggalFull = sprintf('%04d-%02d-%02d', $tahun, $bulan, $tgl);

                    $jadwalBatch[] = [
                        'id_pegawai' => $idPegawai,
                        'tanggal'    => $tanggalFull,
                        'id_shift'   => $shiftMap[$kodeShift],
                    ];
                    $totalEntri++;
                }
            }

            // Free memory
            $spreadsheet->disconnectWorksheets();
            unset($spreadsheet, $sheet);

            if (empty($jadwalBatch)) {
                $hint = !empty($skippedShiftCodes)
                    ? ' Kode shift tidak dikenal: ' . implode(', ', array_keys($skippedShiftCodes))
                    : '';
                return back()->with('error',
                    'Tidak ada jadwal valid yang dapat diimport.' . $hint);
            }

            // Kirim batch ke API (chunked untuk hindari payload terlalu besar)
            $chunks = array_chunk($jadwalBatch, 500);
            foreach ($chunks as $chunk) {
                $this->api->post('/admin/jadwal/batch', ['jadwal' => $chunk]);
            }

            // Susun pesan sukses
            $msg = "Berhasil import $totalEntri jadwal untuk $totalPegawai pegawai " .
                   "(bulan " . $this->namaBulan($bulan) . " $tahun).";

            if (!empty($skippedShiftCodes)) {
                arsort($skippedShiftCodes);
                $top = array_slice($skippedShiftCodes, 0, 5, true);
                $kodeStr = [];
                foreach ($top as $k => $cnt) $kodeStr[] = "$k ($cnt)";
                $msg .= ' Kode shift yang dilewati: ' . implode(', ', $kodeStr);
                if (count($skippedShiftCodes) > 5) $msg .= '...';
            }

            return redirect()->route('jadwal.index', ['bulan' => $bulan, 'tahun' => $tahun])
                             ->with('success', $msg);

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }

    /**
     * Download template Excel sesuai format RS (matriks kode shift).
     * Berisi header di baris 11, contoh data di baris 12-13, dan sheet referensi shift.
     */
    

    /**
     * Hapus jadwal berdasarkan id_pegawai + tanggal.
     */
    public function destroy(Request $request)
    {
        $idPegawai = (int) $request->input('id_pegawai');
        $tanggal   = $request->input('tanggal');

        if (!$idPegawai || !$tanggal) {
            return back()->with('error', 'Parameter tidak lengkap.');
        }

        try {
            $this->api->delete("/admin/jadwal?id_pegawai={$idPegawai}&tanggal={$tanggal}");
            return back()->with('success', 'Jadwal berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus jadwal: ' . $e->getMessage());
        }
    }

    /** Helper: nama bulan Indonesia */
    protected function namaBulan(int $bulan): string
    {
        $names = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                  'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        return $names[$bulan] ?? '';
    }
}
