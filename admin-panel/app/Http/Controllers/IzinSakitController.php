<?php

namespace App\Http\Controllers;

use App\Models\PengajuanIzinSakit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class IzinSakitController extends Controller
{
    private function jenisLabel(int $jenis): string
    {
        return (int) $jenis === 2 ? 'Sakit' : 'Izin';
    }

    private function jenisShift(int $jenis): int
    {
        return (int) $jenis === 2 ? 59 : 4;
    }

    private function resolveJenis(int $shiftId): int
    {
        return (int) $shiftId === 59 ? 2 : 1;
    }

    private function ensureLogin()
    {
        if (!Auth::check() || !session('id_pegawai')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        return null;
    }

    public function index()
    {
        if ($redirect = $this->ensureLogin()) {
            return $redirect;
        }

        $idPegawai = (int) session('id_pegawai');

        $pengajuan = PengajuanIzinSakit::query()
            ->where('id_pegawai', $idPegawai)
            ->orderByDesc('tgl_pengajuan')
            ->orderByDesc('id_pengajuan_izin_sakit')
            ->get();

        $stats = [
            'total' => $pengajuan->count(),
            'pending' => $pengajuan->where('status', 'pending')->count(),
            'disetujui' => $pengajuan->where('status', 'disetujui')->count(),
            'ditolak' => $pengajuan->where('status', 'ditolak')->count(),
        ];

        return view('karyawan.izin-sakit', [
            'pengajuan' => $pengajuan,
            'stats' => $stats,
            'namaPegawai' => session('nama') ?? 'Karyawan',
        ]);
    }

    public function store(Request $request)
    {
        if ($redirect = $this->ensureLogin()) {
            return $redirect;
        }

        $validated = $request->validate([
            'tgl_pengajuan' => 'required|date',
            'jenis_pengajuan' => 'required|in:4,59',
            'alasan' => 'required|string|max:1000',
            'surat_sakit' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $jenis = $this->resolveJenis((int) $validated['jenis_pengajuan']);
        $suratPath = null;

        if ($jenis === 2 && $request->hasFile('surat_sakit')) {
            $suratPath = $request->file('surat_sakit')->store('izin-sakit', 'local');
        }

        PengajuanIzinSakit::create([
            'id_pegawai' => (int) session('id_pegawai'),
            'tgl_pengajuan' => $validated['tgl_pengajuan'],
            'jenis' => $jenis,
            'id_shift' => $this->jenisShift($jenis),
            'alasan' => $validated['alasan'],
            'surat_sakit' => $suratPath,
            'status' => 'pending',
            'dibuat' => now(),
        ]);

        return redirect()->route('izin-sakit.index')->with('success', 'Pengajuan ' . $this->jenisLabel($jenis) . ' berhasil dikirim dan menunggu konfirmasi admin.');
    }

    public function adminIndex(Request $request)
    {
        $status = (string) $request->query('status', 'pending');
        if (!in_array($status, ['pending', 'disetujui', 'ditolak', 'all'], true)) {
            $status = 'pending';
        }

        $query = PengajuanIzinSakit::query()->orderByDesc('tgl_pengajuan')->orderByDesc('id_pengajuan_izin_sakit');
        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $pengajuan = $query->get();

        $stats = [
            'total' => PengajuanIzinSakit::count(),
            'pending' => PengajuanIzinSakit::where('status', 'pending')->count(),
            'disetujui' => PengajuanIzinSakit::where('status', 'disetujui')->count(),
            'ditolak' => PengajuanIzinSakit::where('status', 'ditolak')->count(),
        ];

        return view('admin.izin-sakit.index', compact('pengajuan', 'stats', 'status'));
    }

    public function updateStatus(Request $request, int $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:disetujui,ditolak',
            'catatan' => 'nullable|string|max:500',
        ]);

        $pengajuan = PengajuanIzinSakit::findOrFail($id);
        $pengajuan->status = $validated['status'];
        $pengajuan->catatan = $validated['catatan'] ?? null;
        $pengajuan->save();

        return back()->with('success', 'Status pengajuan berhasil diperbarui.');
    }

    public function downloadSurat(int $id)
    {
        if ($redirect = $this->ensureLogin()) {
            return $redirect;
        }

        $pengajuan = PengajuanIzinSakit::findOrFail($id);
        $idPegawai = (int) session('id_pegawai');
        $isAdmin = (int) session('id_level') >= 7;

        if (!$isAdmin && (int) $pengajuan->id_pegawai !== $idPegawai) {
            abort(403, 'Anda tidak memiliki akses ke lampiran ini.');
        }

        if (!$pengajuan->surat_sakit || !Storage::disk('local')->exists($pengajuan->surat_sakit)) {
            abort(404, 'Lampiran tidak ditemukan.');
        }

        return Storage::disk('local')->download($pengajuan->surat_sakit, basename($pengajuan->surat_sakit));
    }
}