@extends('karyawan.layout')

@section('title', 'Permohonan Cuti Tahunan')

@push('styles')
<style>
    .surat-container {
        max-width: 900px;
        margin: 0 auto;
        background: white;
        padding: 30px 35px;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        font-family: 'Times New Roman', Times, serif;
        font-size: 14px;
        line-height: 1.5;
    }
    .kop {
        text-align: center;
        margin-bottom: 25px;
        border-bottom: 2px solid #0f172a;
        padding-bottom: 10px;
    }
    .kop h2 {
        margin: 0;
        font-size: 20px;
        font-weight: bold;
    }
    .kop p {
        margin: 3px 0;
        font-size: 12px;
    }
    .perihal {
        margin: 20px 0;
        font-weight: bold;
        text-decoration: underline;
    }
    .hormat {
        margin-top: 20px;
    }
    table.data-pegawai {
        width: 100%;
        margin: 15px 0;
        border-collapse: collapse;
    }
    table.data-pegawai td {
        padding: 6px 8px;
        vertical-align: top;
    }
    table.data-pegawai td:first-child {
        width: 130px;
        font-weight: bold;
    }
    .ttd-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
        margin-top: 40px;
        margin-bottom: 20px;
        text-align: center;
    }
    .ttd-item {
        line-height: 1.6;
    }
    .form-group {
        margin-bottom: 15px;
    }
    .form-label {
        font-weight: 600;
        margin-bottom: 4px;
        display: block;
    }
    .form-control {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
    }
    .btn-submit {
        background: #2563eb;
        color: white;
        border: none;
        padding: 10px 24px;
        border-radius: 8px;
        font-weight: bold;
        cursor: pointer;
        margin-top: 20px;
        width: 100%;
    }
    .info-text {
        font-size: 12px;
        color: #64748b;
        margin-top: 5px;
    }
    @media print {
        .btn-submit, .navbar, .footer, .breadcrumb, .alert {
            display: none !important;
        }
        .surat-container {
            padding: 0;
            box-shadow: none;
        }
        body {
            background: white;
        }
    }
</style>
@endpush

@section('content')
<div class="container py-4">
    <div class="surat-container">
        <div class="kop">
            <h2>RUMAH SAKIT ISLAM BANJARMASIN</h2>
            <p>Jl. Teluk Tiram Darat No. 1 Banjarmasin 70125 Telp. (0511) 3366288</p>
            <p><strong>Sumber Daya Insani</strong></p>
        </div>

        <div class="perihal">Perihal : Permohonan Pengambilan Cuti Tahunan {{ date('Y') }}</div>

        <p>Yth.<br>Direktur RS Islam Banjarmasin<br>(CQ. SDI RSIB)<br>di Tempat</p>
        <p>Assalamu’alaikum Wr.Wb.</p>
        <p>Saya yang bertanda tangan dibawah ini:</p>

        <form action="{{ route('cuti.store-tahunan') }}" method="POST">
            @csrf

            <table class="data-pegawai">
                <tr><td>Nama</td><td>: <strong>{{ $dataPegawai['nama'] }}</strong></td></tr>
                <tr><td>NIK</td><td>: <strong>{{ $dataPegawai['nik'] }}</strong></td></tr>
                <tr><td>TMT</td><td>: <strong>{{ $dataPegawai['tmt'] }}</strong></td></tr>
                <tr><td>Unit / Jabatan</td><td>: <strong>{{ $dataPegawai['unit'] }} / {{ $dataPegawai['jabatan'] }}</strong></td></tr>
                <tr><td>HP</td><td>: <strong>{{ $dataPegawai['hp'] }}</strong></td></tr>
            </table>

            <div class="form-group">
                <label class="form-label">Tanggal Mulai Cuti *</label>
                <input type="date" name="tanggal_mulai" class="form-control" required value="{{ old('tanggal_mulai') }}">
            </div>
            <div class="form-group">
                <label class="form-label">Tanggal Selesai Cuti *</label>
                <input type="date" name="tanggal_selesai" class="form-control" required value="{{ old('tanggal_selesai') }}">
                <div class="info-text">Jumlah hari akan dihitung otomatis.</div>
            </div>
            <div class="form-group">
                <label class="form-label">Alasan / Keterangan (opsional)</label>
                <textarea name="alasan" class="form-control" rows="3">{{ old('alasan') }}</textarea>
            </div>

            <p>Demikian permohonan ini disampaikan, atas persetujuannya saya ucapkan terimakasih.</p>
            <p>Wassalamu’alaikum Wr.Wb.</p>

            <div class="ttd-grid">
                <div class="ttd-item">Kabag/Kabid<br><br><br>(........................)</div>
                <div class="ttd-item">Kasubag/Kasie<br><br><br>(........................)</div>
                <div class="ttd-item">Ka. Unit<br><br><br>(........................)</div>
                <div class="ttd-item">Yang Memohon<br><br><br>({{ $dataPegawai['nama'] }})</div>
            </div>

            <div style="text-align: right; margin-top: 10px;">Menyetujui Direktur,</div>
            <div style="text-align: right; margin-top: 30px;">(........................)</div>

            <button type="submit" class="btn-submit"><i class="bi bi-send"></i> Kirim Permohonan</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Opsional: hitung hari otomatis
    document.querySelector('input[name="tanggal_mulai"]').addEventListener('change', hitungHari);
    document.querySelector('input[name="tanggal_selesai"]').addEventListener('change', hitungHari);
    function hitungHari() {
        let mulai = document.querySelector('input[name="tanggal_mulai"]').value;
        let selesai = document.querySelector('input[name="tanggal_selesai"]').value;
        if (mulai && selesai) {
            let hari = (new Date(selesai) - new Date(mulai)) / (1000*3600*24) + 1;
            if (hari > 0) {
                // Tampilkan informasi di dekat tombol (opsional)
                let info = document.querySelector('.info-text');
                if (info) info.innerHTML = `Jumlah hari: ${hari} hari cuti.`;
            }
        }
    }
</script>
@endpush