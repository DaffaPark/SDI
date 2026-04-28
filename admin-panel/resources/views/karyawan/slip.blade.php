@extends('karyawan.layout')

@section('title', 'Slip Gaji')

@section('content')
<h1>Slip Gaji</h1>

<form method="GET" class="row g-3 mb-4">
    <div class="col-auto">
        <input type="number" name="tahun" value="{{ $tahun }}" class="form-control" placeholder="Tahun">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-primary">Filter</button>
    </div>
</form>

@if(empty($slip))
    <div class="alert alert-info">Belum ada data slip gaji untuk tahun {{ $tahun }}.</div>
@else
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Bulan</th>
                    <th>Total Pendapatan</th>
                    <th>Total Potongan</th>
                    <th>Gaji Bersih</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($slip as $s)
                <tr>
                    <td>{{ \Carbon\Carbon::createFromDate($s['tahun'], $s['bulan'], 1)->format('F Y') }}</td>
                    <td>Rp {{ number_format($s['total_pendapatan'] ?? 0, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($s['total_potongan'] ?? 0, 0, ',', '.') }}</td>
                    <td><strong>Rp {{ number_format($s['gaji_bersih'] ?? 0, 0, ',', '.') }}</strong></td>
                    <td>
                        <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#slipModal{{ $s['id_slip_gaji'] }}">
                            Detail
                        </button>
                    </td>
                </tr>

                <!-- Modal Detail -->
                <div class="modal fade" id="slipModal{{ $s['id_slip_gaji'] }}" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title">Slip Gaji {{ \Carbon\Carbon::createFromDate($s['tahun'], $s['bulan'], 1)->format('F Y') }}</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <table class="table table-sm">
                                    <tr><th colspan="2" class="bg-light">Pendapatan</th></tr>
                                    <tr><td>Gaji Pokok</td><td class="text-end">Rp {{ number_format($s['gaji_pokok'] ?? 0, 0, ',', '.') }}</td></tr>
                                    <tr><td>Tunjangan Jabatan</td><td class="text-end">Rp {{ number_format($s['tj_jabatan'] ?? 0, 0, ',', '.') }}</td></tr>
                                    <tr><td>Tunjangan Istri/Suami</td><td class="text-end">Rp {{ number_format($s['tj_istri_suami'] ?? 0, 0, ',', '.') }}</td></tr>
                                    <tr><td>Tunjangan Anak</td><td class="text-end">Rp {{ number_format($s['tj_anak'] ?? 0, 0, ',', '.') }}</td></tr>
                                    <tr><td>TKPP</td><td class="text-end">Rp {{ number_format($s['tkpp'] ?? 0, 0, ',', '.') }}</td></tr>
                                    <tr><td>Tunjangan Fungsional</td><td class="text-end">Rp {{ number_format($s['tj_fungsional'] ?? 0, 0, ',', '.') }}</td></tr>
                                    <tr><td>Tunjangan Beras</td><td class="text-end">Rp {{ number_format($s['tj_beras'] ?? 0, 0, ',', '.') }}</td></tr>
                                    <tr><th colspan="2" class="bg-light">Potongan</th></tr>
                                    <tr><td>Koperasi Simpanan Wajib</td><td class="text-end">Rp {{ number_format($s['kop_simp_wajib'] ?? 0, 0, ',', '.') }}</td></tr>
                                    <tr><td>Bank</td><td class="text-end">Rp {{ number_format($s['bank'] ?? 0, 0, ',', '.') }}</td></tr>
                                    <tr><td>Piutang Umum</td><td class="text-end">Rp {{ number_format($s['piutang_umum'] ?? 0, 0, ',', '.') }}</td></tr>
                                    <tr><td>Baju Dinas</td><td class="text-end">Rp {{ number_format($s['baju_kain'] ?? 0, 0, ',', '.') }}</td></tr>
                                    <tr><td>Obat</td><td class="text-end">Rp {{ number_format($s['obat'] ?? 0, 0, ',', '.') }}</td></tr>
                                    <tr><td>Lab</td><td class="text-end">Rp {{ number_format($s['lab'] ?? 0, 0, ',', '.') }}</td></tr>
                                    <tr><td>Zakat</td><td class="text-end">Rp {{ number_format($s['zakat'] ?? 0, 0, ',', '.') }}</td></tr>
                                    <tr><td>Absen</td><td class="text-end">Rp {{ number_format($s['absen'] ?? 0, 0, ',', '.') }}</td></tr>
                                    <tr><td>Angsuran Koperasi</td><td class="text-end">Rp {{ number_format($s['angsuran_pinjaman_kop'] ?? 0, 0, ',', '.') }}</td></tr>
                                    <tr><td>Sumbangan</td><td class="text-end">Rp {{ number_format($s['sumbangan'] ?? 0, 0, ',', '.') }}</td></tr>
                                    <tr><td>Lainnya</td><td class="text-end">Rp {{ number_format($s['lainnya'] ?? 0, 0, ',', '.') }}</td></tr>
                                    <tr><td>Radiologi</td><td class="text-end">Rp {{ number_format($s['radiologi'] ?? 0, 0, ',', '.') }}</td></tr>
                                    <tr><td>JHT JP BPJS</td><td class="text-end">Rp {{ number_format($s['jht_jp_bpjs'] ?? 0, 0, ',', '.') }}</td></tr>
                                    <tr><td>Lain-lain</td><td class="text-end">Rp {{ number_format($s['lain_lain'] ?? 0, 0, ',', '.') }}</td></tr>
                                    <tr class="table-primary"><th>Total Pendapatan</th><th class="text-end">Rp {{ number_format($s['total_pendapatan'] ?? 0, 0, ',', '.') }}</th></tr>
                                    <tr class="table-danger"><th>Total Potongan</th><th class="text-end">Rp {{ number_format($s['total_potongan'] ?? 0, 0, ',', '.') }}</th></tr>
                                    <tr class="table-success"><th>Gaji Bersih</th><th class="text-end">Rp {{ number_format($s['gaji_bersih'] ?? 0, 0, ',', '.') }}</th></tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection