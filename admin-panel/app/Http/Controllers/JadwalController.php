<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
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

    /** TTL cache master data (detik) — sinkron dengan PegawaiController */
    protected const MASTER_CACHE_TTL = 300;

    /**
     * Konfigurasi format template Excel jadwal (matriks).
     */
    protected const HEADER_ROW       = 11;
    protected const DATA_START_ROW   = 12;
    protected const ID_COLUMN        = 'A';
    protected const NAMA_COLUMN      = 'C';
    protected const SHIFT_START_COL  = 'K';
    protected const SHIFT_END_COL    = 'AO';
    protected const MAX_SCAN_ROWS    = 500;

    /**
     * Kandidat endpoint untuk setiap master data (sama dengan PegawaiController).
     */
    protected const MASTER_ENDPOINTS = [
        'units' => [
            '/admin/pegawai-unit',
            '/admin/unit',
            '/master/pegawai-unit',
            '/master/unit',
            '/pegawai-unit',
        ],
        'jabatans' => [
            '/admin/jabatan',
            '/admin/pegawai-jabatan',
            '/master/jabatan',
            '/jabatan',
        ],
        'bidangs' => [
            '/admin/bidang',
            '/admin/pegawai-bidang',
            '/master/bidang',
            '/bidang',
        ],
        'departemens' => [
            '/admin/departemen',
            '/admin/pegawai-departemen',
            '/master/departemen',
            '/departemen',
        ],
        'statusKerjas' => [
            '/admin/status-kerja',
            '/admin/pegawai-status-kerja',
            '/master/status-kerja',
            '/status-kerja',
        ],
    ];

    protected const MASTER_ID_KEYS = [
        'units'        => 'id_unit',
        'jabatans'     => 'id_jabatan',
        'bidangs'      => 'id_bidang',
        'departemens'  => 'id_departemen',
        'statusKerjas' => 'id_status_kerja',
    ];

    public function __construct(ApiService $api)
    {
        $this->api = $api;
    }

    public function index(Request $request)
    {
        $bulan   = (int) $request->input('bulan', date('m'));
        $tahun   = (int) $request->input('tahun', date('Y'));
        $idUnit  = 0;
        $cari    = '';
        $halaman = 1;
        $view    = $request->input('view', 'list');

        if ($bulan < 1 || $bulan > 12) $bulan = (int) date('m');
        if ($tahun < 2020 || $tahun > (int) date('Y') + 1) $tahun = (int) date('Y');

        // ── Ambil jadwal dari API ──
        // Ambil semua data jadwal yang cocok periode/filter agar tampilan grup pegawai
        // tidak terpotong oleh pagination di layer API/gateway.
        $response = $this->api->getWithQuery('/admin/jadwal', [
            'bulan' => $bulan,
            'tahun' => $tahun,
        ]);

        if (is_array($response) && isset($response['data'])) {
            $jadwal       = $response['data'] ?? [];
            $totalData    = (int) ($response['total'] ?? count($jadwal));
            $totalHalaman = 1;
        } else {
            $jadwal       = is_array($response) ? $response : [];
            $totalData    = count($jadwal);
            $totalHalaman = 1;
        }

        // ── Ambil master shifts & hydrate jadwal ──
        $shifts = $this->api->get('/admin/shift') ?? [];
        $shiftLookup = [];
        foreach ($shifts as $s) {
            $shiftLookup[(int) ($s['id_shift'] ?? 0)] = $s;
        }

        // ── Ambil & cache list pegawai master (untuk lookup nama + NIK + field master) ──
        $pegawaiAll = $this->fetchAllPegawai();
        $pegawaiLookup = [];
        foreach ($pegawaiAll as $p) {
            if (!empty($p['id_pegawai'])) {
                $pegawaiLookup[(int) $p['id_pegawai']] = $p;
            }
        }

        // ── Normalisasi & enrich setiap row jadwal ──
        foreach ($jadwal as $i => $row) {
            // Tanggal
            if (!isset($jadwal[$i]['tanggal']) && isset($row['tgl_jadwal'])) {
                $jadwal[$i]['tanggal'] = $row['tgl_jadwal'];
            }

            // id_shift
            $idShift = $row['id_shift'] ?? $row['id_shift_int'] ?? null;
            if ($idShift !== null) {
                $jadwal[$i]['id_shift'] = (int) $idShift;
                $shiftFromMaster = $shiftLookup[(int) $idShift] ?? null;
                if ($shiftFromMaster) {
                    $jadwal[$i]['shift'] = array_merge(
                        is_array($row['shift'] ?? null) ? $row['shift'] : [],
                        $shiftFromMaster
                    );
                }
            }

            // Enrich pegawai info — INI YANG PENTING UNTUK TAMPILAN NAMA + NIK
            $idPegawai = (int) ($row['id_pegawai'] ?? 0);
            if ($idPegawai && isset($pegawaiLookup[$idPegawai])) {
                $p = $pegawaiLookup[$idPegawai];
                $jadwal[$i]['nama_pegawai']    = $p['nama_pegawai']    ?? null;
                $jadwal[$i]['nik']             = $p['nik']             ?? null;
                $jadwal[$i]['no_ktp']          = $p['no_ktp']          ?? null;
                $jadwal[$i]['jk']              = $p['jk']              ?? null;
                $jadwal[$i]['id_unit']         = $p['id_unit']         ?? null;
                $jadwal[$i]['id_jabatan']      = $p['id_jabatan']      ?? null;
                $jadwal[$i]['id_bidang']       = $p['id_bidang']       ?? null;
                $jadwal[$i]['id_departemen']   = $p['id_departemen']   ?? null;
                $jadwal[$i]['id_status_kerja'] = $p['id_status_kerja'] ?? null;
            }
        }

        $units  = $this->api->get('/admin/unit') ?? [];

        // ── Pegawai list khusus untuk modal tambah (filtered per unit jika ada) ──
        $pegawai = $pegawaiAll;
        if ($idUnit > 0) {
            $pegawai = array_values(array_filter($pegawaiAll, fn($p) =>
                (int) ($p['id_unit'] ?? 0) === $idUnit
            ));
        }

        // ── Master data untuk filter (sinkron dengan PegawaiController) ──
        $masters = $this->getMasterData();
        $unitMap        = $this->buildLookupMap($masters['units'],        'id_unit',         ['nama_unit']);
        $jabatanMap     = $this->buildLookupMap($masters['jabatans'],     'id_jabatan',      ['nama_jabatan']);
        $bidangMap      = $this->buildLookupMap($masters['bidangs'],      'id_bidang',       ['nama_bidang']);
        $departemanMap  = $this->buildLookupMap($masters['departemens'],  'id_departemen',   ['nama_departemen']);
        $statusKerjaMap = $this->buildLookupMap($masters['statusKerjas'], 'id_status_kerja', ['nama_status_kerja']);

        $jumlahHari = (int) date('t', mktime(0, 0, 0, $bulan, 1, $tahun));

        // Group record per pegawai untuk halaman index baru
        $jadwalGrouped = [];
        foreach ($jadwal as $row) {
            $idPegawai = (int) ($row['id_pegawai'] ?? 0);
            if ($idPegawai < 1) continue;

            if (!isset($jadwalGrouped[$idPegawai])) {
                $jadwalGrouped[$idPegawai] = [
                    'id_pegawai'   => $idPegawai,
                    'nama_pegawai' => $row['nama_pegawai'] ?? ('ID: ' . $idPegawai),
                    'nik'          => $row['nik'] ?? '-',
                ];
            }
        }
        $jadwalGrouped = array_values($jadwalGrouped);

        return view('jadwal.index', compact(
            'jadwal', 'jadwalGrouped', 'units', 'shifts', 'pegawai',
            'bulan', 'tahun', 'idUnit', 'cari',
            'halaman', 'totalHalaman', 'totalData',
            'view', 'jumlahHari',
            'unitMap', 'jabatanMap', 'bidangMap', 'departemanMap', 'statusKerjaMap'
        ));
    }

    /**
     * Tambah jadwal dari modal (single/multi tanggal).
     */
    public function editByPegawai(Request $request, $id_pegawai)
    {
        $idPegawai = (int) $id_pegawai;
        $bulan = (int) $request->input('bulan', date('m'));
        $tahun = (int) $request->input('tahun', date('Y'));

        if ($bulan < 1 || $bulan > 12) $bulan = (int) date('m');
        if ($tahun < 2020 || $tahun > (int) date('Y') + 1) $tahun = (int) date('Y');

        $response = $this->api->getWithQuery('/admin/jadwal', [
            'bulan' => $bulan,
            'tahun' => $tahun,
            'id_pegawai' => $idPegawai,
            'limit' => 1000,
        ]);

        $jadwal = (is_array($response) && isset($response['data'])) ? ($response['data'] ?? []) : (is_array($response) ? $response : []);

        $shifts = $this->api->get('/admin/shift') ?? [];
        $shiftLookup = [];
        foreach ($shifts as $s) {
            $shiftLookup[(int) ($s['id_shift'] ?? 0)] = $s;
        }

        $pegawaiAll = $this->fetchAllPegawai();
        $pegawaiLookup = [];
        foreach ($pegawaiAll as $p) {
            if (!empty($p['id_pegawai'])) {
                $pegawaiLookup[(int) $p['id_pegawai']] = $p;
            }
        }

        $pegawaiNama = 'ID: ' . $idPegawai;
        $pegawaiNik = '-';
        if (isset($pegawaiLookup[$idPegawai])) {
            $pegawaiNama = $pegawaiLookup[$idPegawai]['nama_pegawai'] ?? $pegawaiNama;
            $pegawaiNik = $pegawaiLookup[$idPegawai]['nik'] ?? '-';
        }

        $jadwalPegawai = [];
        foreach ($jadwal as $row) {
            $rowIdPegawai = (int) ($row['id_pegawai'] ?? 0);
            if ($rowIdPegawai !== $idPegawai) continue;

            $tanggal = $row['tanggal'] ?? $row['tgl_jadwal'] ?? null;
            if (!$tanggal) continue;

            $idShift = (int) ($row['id_shift'] ?? $row['id_shift_int'] ?? 0);
            $shift = $shiftLookup[$idShift] ?? ($row['shift'] ?? null);

            $jadwalPegawai[] = [
                'tanggal' => $tanggal,
                'id_shift' => $idShift ?: null,
                'shift' => $shift,
            ];
        }

        usort($jadwalPegawai, fn($a, $b) => strcmp($a['tanggal'], $b['tanggal']));

        return view('jadwal.edit', [
            'idPegawai' => $idPegawai,
            'pegawaiNama' => $pegawaiNama,
            'pegawaiNik' => $pegawaiNik,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'jadwalPegawai' => $jadwalPegawai,
            'shifts' => $shifts,
        ]);
    }

    public function storeSingle(Request $request)
    {
        $idPegawai = (int) $request->input('id_pegawai');
        if ($idPegawai < 1) {
            return back()->with('error', 'Pegawai wajib dipilih.')->withInput();
        }

        $entries = $this->extractBatchEntriesFromRequest($request, $idPegawai);
        if (empty($entries)) {
            return back()->with('error', 'Minimal isi 1 baris tanggal dan shift yang valid.')->withInput();
        }

        try {
            $this->api->post('/admin/jadwal/batch', ['jadwal' => $entries]);
            return back()->with('success', 'Jadwal berhasil ditambahkan.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Update jadwal existing (edit shift dari modal).
     *
     * Strategi: DELETE jadwal lama + INSERT jadwal baru.
     * - Lebih reliable daripada UPSERT karena endpoint update tidak konsisten antar API
     * - Logic sama persis dengan storeSingle setelah delete
     * - Format tanggal di-normalize ke Y-m-d untuk hindari konversi otomatis ke ISO 8601
     *   yang menyebabkan error "Format tanggal salah: ...T00:00:00+08:00"
     */
    public function updateSingle(Request $request)
    {
        $idPegawai = (int) $request->input('id_pegawai');
        if ($idPegawai < 1) {
            return back()->with('error', 'Pegawai tidak valid.')->withInput();
        }

        $entries = $this->extractBatchEntriesFromRequest($request, $idPegawai);
        if (empty($entries)) {
            return back()->with('error', 'Minimal isi 1 baris tanggal dan shift yang valid.')->withInput();
        }

        // Kumpulkan tanggal lama yang akan dihapus (baris edit existing)
        $oldDates = $request->input('old_tanggal', []);
        if (!is_array($oldDates)) $oldDates = [$oldDates];

        try {
            // Hapus tanggal lama yang unik
            $uniqueOld = [];
            foreach ($oldDates as $old) {
                $norm = $this->normalizeTanggal($old);
                if ($norm) $uniqueOld[$norm] = true;
            }

            foreach (array_keys($uniqueOld) as $oldTanggal) {
                try {
                    $this->api->delete("/admin/jadwal?id_pegawai={$idPegawai}&tanggal={$oldTanggal}&tgl_jadwal={$oldTanggal}");
                } catch (\Exception $deleteEx) {
                    Log::warning('[JadwalController::updateSingle] Delete old jadwal warning: ' . $deleteEx->getMessage());
                }
            }

            // Simpan batch baru
            $this->api->post('/admin/jadwal/batch', ['jadwal' => $entries]);

            return back()->with('success', 'Jadwal berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memperbarui: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Normalisasi nilai tanggal apapun ke format Y-m-d murni (tanpa T, timezone, dll).
     * Memastikan kompatibilitas dengan API yang strict Y-m-d.
     */
    protected function normalizeTanggal($value): ?string
    {
        if (empty($value)) return null;

        // Jika sudah ada substring YYYY-MM-DD, pakai itu dulu (paling aman)
        if (preg_match('/(\d{4})-(\d{2})-(\d{2})/', (string) $value, $m)) {
            return $m[1] . '-' . $m[2] . '-' . $m[3];
        }

        // Format umum UI datepicker m/d/Y atau d/m/Y
        $str = trim((string) $value);

        // m/d/Y (contoh: 06/17/2026)
        if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $str, $m)) {
            $a = (int) $m[1];
            $b = (int) $m[2];
            $y = (int) $m[3];

            // Heuristik:
            // - jika segmen pertama > 12, anggap d/m/Y
            // - selain itu anggap m/d/Y (sesuai input browser Anda: 06/17/2026)
            if ($a > 12) {
                $day = $a; $mon = $b;
            } else {
                $mon = $a; $day = $b;
            }

            if (checkdate($mon, $day, $y)) {
                return sprintf('%04d-%02d-%02d', $y, $mon, $day);
            }
        }

        try {
            return \Carbon\Carbon::parse($str)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Import jadwal dari Excel format matriks RS.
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
        ]);

        $bulan = (int) $validated['bulan'];
        $tahun = (int) $validated['tahun'];
        $jumlahHari = (int) date('t', mktime(0, 0, 0, $bulan, 1, $tahun));

        try {
            $shifts = $this->api->get('/admin/shift') ?? [];
            $shiftMap = [];
            foreach ($shifts as $s) {
                $kode = strtoupper(trim($s['kode_shift'] ?? ''));
                if ($kode !== '') {
                    $shiftMap[$kode] = (int) $s['id_shift'];
                }
            }

            if (empty($shiftMap)) {
                return back()->with('error', 'Master data shift kosong. Tambah data shift terlebih dahulu.');
            }

            $reader = IOFactory::createReaderForFile($request->file('file')->getPathname());
            $reader->setReadDataOnly(true);
            $spreadsheet = $reader->load($request->file('file')->getPathname());
            $sheet = $spreadsheet->getActiveSheet();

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
                    'Format Excel tidak sesuai. Header tanggal harus di baris ' . self::HEADER_ROW .
                    ', kolom ' . self::SHIFT_START_COL . ' hingga ' . self::SHIFT_END_COL . '.');
            }

            $jadwalBatch = [];
            $skippedShiftCodes = [];
            $totalPegawai = 0;
            $totalEntri = 0;

            $maxRow = self::DATA_START_ROW + self::MAX_SCAN_ROWS;
            for ($row = self::DATA_START_ROW; $row <= $maxRow; $row++) {
                $idPegawai = $sheet->getCell(self::ID_COLUMN . $row)->getValue();
                if ($idPegawai === null || $idPegawai === '' ||
                    !is_numeric($idPegawai) || (int)$idPegawai < 1) {
                    break;
                }
                $idPegawai = (int) $idPegawai;
                $totalPegawai++;

                foreach ($colToTanggal as $colLetter => $tgl) {
                    if ($tgl > $jumlahHari) continue;

                    $kodeShiftRaw = $sheet->getCell($colLetter . $row)->getValue();
                    if ($kodeShiftRaw === null || $kodeShiftRaw === '') continue;

                    $kodeShift = strtoupper(trim((string) $kodeShiftRaw));
                    if (!isset($shiftMap[$kodeShift])) {
                        $skippedShiftCodes[$kodeShift] = ($skippedShiftCodes[$kodeShift] ?? 0) + 1;
                        continue;
                    }

                    $tanggalFull = sprintf('%04d-%02d-%02d', $tahun, $bulan, $tgl);
                    $jadwalBatch[] = $this->buildJadwalEntry($idPegawai, $tanggalFull, $shiftMap[$kodeShift]);
                    $totalEntri++;
                }
            }

            $spreadsheet->disconnectWorksheets();
            unset($spreadsheet, $sheet);

            if (empty($jadwalBatch)) {
                $hint = !empty($skippedShiftCodes)
                    ? ' Kode shift tidak dikenal: ' . implode(', ', array_keys($skippedShiftCodes))
                    : '';
                return back()->with('error', 'Tidak ada jadwal valid yang dapat diimport.' . $hint);
            }

            $chunks = array_chunk($jadwalBatch, 500);
            foreach ($chunks as $chunk) {
                $this->api->post('/admin/jadwal/batch', ['jadwal' => $chunk]);
            }

            $msg = "Berhasil import $totalEntri jadwal untuk $totalPegawai pegawai (bulan " .
                   $this->namaBulan($bulan) . " $tahun).";
            if (!empty($skippedShiftCodes)) {
                arsort($skippedShiftCodes);
                $top = array_slice($skippedShiftCodes, 0, 5, true);
                $kodeStr = [];
                foreach ($top as $k => $cnt) $kodeStr[] = "$k ($cnt)";
                $msg .= ' Kode shift dilewati: ' . implode(', ', $kodeStr);
                if (count($skippedShiftCodes) > 5) $msg .= '...';
            }

            return redirect()->route('jadwal.index', ['bulan' => $bulan, 'tahun' => $tahun])
                             ->with('success', $msg);
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }

    /**
     * Download template Excel.
     */
    public function downloadTemplate(Request $request)
    {
        $bulan = (int) $request->input('bulan', date('m'));
        $tahun = (int) $request->input('tahun', date('Y'));
        if ($bulan < 1 || $bulan > 12) $bulan = (int) date('m');
        if ($tahun < 2020 || $tahun > (int) date('Y') + 1) $tahun = (int) date('Y');

        $jumlahHari = (int) date('t', mktime(0, 0, 0, $bulan, 1, $tahun));
        $shifts = $this->api->get('/admin/shift') ?? [];

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('JADWAL');

        $sheet->setCellValue('A2', 'JADWAL ' . strtoupper($this->namaBulan($bulan)) . ' ' . $tahun);
        $sheet->mergeCells('A2:J2');
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $headers = ['ID', 'NIK', 'NAMA', 'P', 'S', 'M', 'C', 'L', 'IZIN', 'JAM KERJA'];
        $col = 1;
        foreach ($headers as $h) {
            $sheet->setCellValueByColumnAndRow($col, self::HEADER_ROW, $h);
            $col++;
        }
        $startColIdx = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString(self::SHIFT_START_COL);
        for ($d = 1; $d <= $jumlahHari; $d++) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($startColIdx + $d - 1);
            $sheet->setCellValue($colLetter . self::HEADER_ROW, $d);
        }

        $endColIdxHeader = $startColIdx + $jumlahHari - 1;
        $endColLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($endColIdxHeader);
        $sheet->getStyle('A' . self::HEADER_ROW . ':' . $endColLetter . self::HEADER_ROW)->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '2563EB']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ]);

        foreach (['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J'] as $c) {
            $sheet->getColumnDimension($c)->setAutoSize(true);
        }
        for ($d = 1; $d <= $jumlahHari; $d++) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($startColIdx + $d - 1);
            $sheet->getColumnDimension($colLetter)->setWidth(5);
        }

        // Sheet daftar shift
        $sheetShift = $spreadsheet->createSheet();
        $sheetShift->setTitle('DAFTAR SHIFT');
        $sheetShift->setCellValue('A1', 'KODE');
        $sheetShift->setCellValue('B1', 'NAMA SHIFT');
        $sheetShift->setCellValue('C1', 'JAM MASUK');
        $sheetShift->setCellValue('D1', 'JAM PULANG');
        $sheetShift->setCellValue('E1', 'KETERANGAN');
        $sheetShift->getStyle('A1:E1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '2563EB']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ]);
        $row = 2;
        foreach ($shifts as $s) {
            $ket = '';
            if (!empty($s['is_libur'])) $ket = 'LIBUR';
            elseif (!empty($s['is_kuliah'])) $ket = 'KULIAH';
            elseif (!empty($s['is_skorsing'])) $ket = 'SKORSING';
            $sheetShift->setCellValue("A$row", $s['kode_shift'] ?? '');
            $sheetShift->setCellValue("B$row", $s['nama_shift'] ?? '');
            $sheetShift->setCellValue("C$row", $s['jam_masuk'] ?? '');
            $sheetShift->setCellValue("D$row", $s['jam_pulang'] ?? '');
            $sheetShift->setCellValue("E$row", $ket);
            $row++;
        }
        foreach (['A', 'B', 'C', 'D', 'E'] as $c) {
            $sheetShift->getColumnDimension($c)->setAutoSize(true);
        }

        $spreadsheet->setActiveSheetIndex(0);
        $writer = new Xlsx($spreadsheet);
        $filename = 'template_jadwal_' . strtolower($this->namaBulan($bulan)) . '_' . $tahun . '.xlsx';

        return Response::stream(function () use ($writer) {
            $writer->save('php://output');
        }, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Cache-Control' => 'max-age=0',
        ]);
    }

    public function destroy(Request $request)
    {
        $idPegawai = (int) $request->input('id_pegawai');
        $tanggal   = $request->input('tanggal');

        if (!$idPegawai || !$tanggal) {
            return back()->with('error', 'Parameter tidak lengkap.');
        }

        try {
            $this->api->delete("/admin/jadwal?id_pegawai={$idPegawai}&tanggal={$tanggal}&tgl_jadwal={$tanggal}");
            return back()->with('success', 'Jadwal berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus jadwal: ' . $e->getMessage());
        }
    }

    // ──────────────────────────────────────────────
    // HELPERS
    // ──────────────────────────────────────────────

    /**
     * Helper utama: bangun struktur entry jadwal yang dikirim ke API.
     *
     * Format tanggal di-normalize ke Y-m-d murni sebagai safety net terakhir,
     * agar tidak ada cara field tanggal lolos ke API dalam format ISO 8601.
     *
     * Kirim kedua varian nama field (id_shift + id_shift_int, tanggal + tgl_jadwal)
     * agar kompatibel kedua schema mapping (Laravel convention vs schema DB).
     */
    protected function buildJadwalEntry(int $idPegawai, string $tanggal, int $idShift): array
    {
        $normalizedTanggal = $this->normalizeTanggal($tanggal) ?? $tanggal;

        return [
            'id_pegawai' => $idPegawai,
            'tanggal'    => $normalizedTanggal,
            'id_shift'   => $idShift,
        ];
    }

    /**
     * Ekstrak data batch dari request:
     * - mode lama: tanggal + id_shift (single row)
     * - mode baru: tanggal[] + id_shift[] (multi row)
     */
    protected function extractBatchEntriesFromRequest(Request $request, int $idPegawai): array
    {
        $entries = [];

        $tanggalArr = $request->input('tanggal');
        $shiftArr   = $request->input('id_shift');

        // Multi-row mode
        if (is_array($tanggalArr) || is_array($shiftArr)) {
            $tanggalArr = is_array($tanggalArr) ? $tanggalArr : [];
            $shiftArr   = is_array($shiftArr) ? $shiftArr : [];

            $max = max(count($tanggalArr), count($shiftArr));
            for ($i = 0; $i < $max; $i++) {
                $tanggalRaw = $tanggalArr[$i] ?? null;
                $idShiftRaw = $shiftArr[$i] ?? null;

                $tanggal = $this->normalizeTanggal($tanggalRaw);
                $idShift = (int) $idShiftRaw;

                if (!$tanggal || $idShift < 1) {
                    continue;
                }

                $entries[] = $this->buildJadwalEntry($idPegawai, $tanggal, $idShift);
            }
        } else {
            // Single-row mode (backward compatible)
            $tanggal = $this->normalizeTanggal($request->input('tanggal'));
            $idShift = (int) $request->input('id_shift');

            if ($tanggal && $idShift > 0) {
                $entries[] = $this->buildJadwalEntry($idPegawai, $tanggal, $idShift);
            }
        }

        // Dedup by tanggal (last write wins)
        $dedup = [];
        foreach ($entries as $e) {
            $dedup[$e['tanggal']] = $e;
        }

        return array_values($dedup);
    }

    /**
     * Ambil semua pegawai dengan caching.
     * Cache pendek 5 menit untuk efisiensi (data pegawai jarang berubah).
     */
    protected function fetchAllPegawai(): array
    {
        return Cache::remember('jadwal_pegawai_all', self::MASTER_CACHE_TTL, function () {
            $variations = ['?batas=1000', ''];
            foreach ($variations as $params) {
                try {
                    $raw = $this->api->get('/pegawai' . $params);
                    $data = $this->extractDataArray($raw);
                    if (count($data) > 10) return $data;
                } catch (\Exception $e) {
                    continue;
                }
            }

            try {
                $raw = $this->api->get('/pegawai');
                return $this->extractDataArray($raw);
            } catch (\Exception $e) {
                Log::error('[JadwalController] Gagal ambil pegawai: ' . $e->getMessage());
                return [];
            }
        });
    }

    /**
     * Ambil semua master data dengan multi-endpoint fallback (sinkron PegawaiController).
     */
    protected function getMasterData(): array
    {
        return Cache::remember('jadwal_master_data_v1', self::MASTER_CACHE_TTL, function () {
            $result = [];
            foreach (self::MASTER_ENDPOINTS as $key => $endpoints) {
                $idKey = self::MASTER_ID_KEYS[$key] ?? null;
                $result[$key] = $this->tryFetchMaster($key, $endpoints, $idKey);
            }
            return $result;
        });
    }

    protected function tryFetchMaster(string $name, array $endpoints, ?string $idKey): array
    {
        foreach ($endpoints as $endpoint) {
            try {
                $raw = $this->api->get($endpoint);
                $data = $this->extractDataArray($raw);
                if (empty($data)) continue;
                if ($idKey && isset($data[0]) && is_array($data[0]) && !array_key_exists($idKey, $data[0])) {
                    continue;
                }
                return $data;
            } catch (\Exception $e) {
                continue;
            }
        }
        return [];
    }

    protected function buildLookupMap(array $items, string $idField, array $nameFields)
    {
        $result = [];
        foreach ($items as $item) {
            if (!is_array($item)) continue;
            $id = $item[$idField] ?? $item['id'] ?? null;
            if ($id === null || $id === '') continue;
            $nama = null;
            foreach ($nameFields as $f) {
                if (isset($item[$f]) && $item[$f] !== '') { $nama = $item[$f]; break; }
            }
            if ($nama === null) $nama = $item['nama'] ?? '#' . $id;
            $result[(string) $id] = $nama;
        }
        return collect($result);
    }

    protected function extractDataArray($raw): array
    {
        if (!is_array($raw)) return [];
        if (array_keys($raw) !== range(0, count($raw) - 1)) {
            foreach (['data', 'result', 'items', 'rows'] as $key) {
                if (isset($raw[$key]) && is_array($raw[$key])) return $raw[$key];
            }
            return [];
        }
        return $raw;
    }

    protected function namaBulan(int $bulan): string
    {
        $names = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                  'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        return $names[$bulan] ?? '';
    }
}
