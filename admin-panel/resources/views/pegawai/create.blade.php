@extends('layouts.admin')

@section('title', 'Tambah Pegawai')

@push('styles')
<style>
    .form-card {
        background: var(--card-bg);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        overflow: hidden;
    }

    .form-section {
        padding: 20px 24px;
        border-bottom: 1px solid var(--border);
    }

    .form-section:last-of-type { border-bottom: none; }

    .section-title {
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: var(--text-secondary);
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .section-title i { font-size: 15px; }

    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .form-row.three { grid-template-columns: 1fr 1fr 1fr; }
    .form-row.single { grid-template-columns: 1fr; }

    .form-group { display: flex; flex-direction: column; gap: 6px; }
    .form-group.full-span { grid-column: 1 / -1; }

    .form-label {
        font-size: 12px;
        font-weight: 600;
        color: var(--text-secondary);
        letter-spacing: 0.3px;
    }

    .form-label .required { color: #ef4444; }

    .form-control-modern {
        height: 40px;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 0 14px;
        font-size: 13.5px;
        font-family: inherit;
        color: var(--text-primary);
        background: #fff;
        transition: border-color var(--transition), box-shadow var(--transition);
        outline: none;
        width: 100%;
    }

    .form-control-modern:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
    }

    textarea.form-control-modern {
        height: auto;
        min-height: 80px;
        padding: 10px 14px;
        resize: vertical;
    }

    .form-footer {
        background: #f8fafc;
        padding: 16px 24px;
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: flex-end;
        border-top: 1px solid var(--border);
    }

    @media (max-width: 767.98px) {
        .form-row, .form-row.three { grid-template-columns: 1fr; }
        .form-section { padding: 16px; }
        .form-footer { padding: 14px 16px; }
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Tambah Pegawai</h1>
        <p class="page-subtitle">Isi data pegawai baru</p>
    </div>
    <a href="{{ route('pegawai.index') }}" class="btn-outline-modern">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<form action="{{ route('pegawai.store') }}" method="POST" id="pegawaiForm">
    @csrf
    <div class="form-card">

        <!-- IDENTITAS -->
        <div class="form-section">
            <div class="section-title"><i class="bi bi-person-badge"></i> Identitas Diri</div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">NIK</label>
                    <input type="text" name="nik" class="form-control-modern" placeholder="Nomor Induk Karyawan">
                </div>
                <div class="form-group">
                    <label class="form-label">No. KTP <span class="required">*</span></label>
                    <input type="text" name="no_ktp" class="form-control-modern" placeholder="16 digit NIK KTP" maxlength="17" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Lengkap <span class="required">*</span></label>
                    <input type="text" name="nama_pegawai" class="form-control-modern" placeholder="Nama sesuai KTP" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="jk" class="form-control-modern">
                        <option value="1">Laki-laki</option>
                        <option value="0">Perempuan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Tempat Lahir</label>
                    <input type="text" name="tmp_lahir" class="form-control-modern" placeholder="Kota kelahiran">
                </div>
                <div class="form-group">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tgl_lahir" class="form-control-modern">
                </div>
                <div class="form-group">
                    <label class="form-label">Telepon</label>
                    <input type="text" name="telpon" class="form-control-modern" placeholder="08xx-xxxx-xxxx">
                </div>
                <div class="form-group">
                    <label class="form-label">Golongan Darah</label>
                    <input type="number" name="id_golongan_darah" class="form-control-modern" value="1" min="1">
                </div>
                <div class="form-group full-span">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control-modern" placeholder="Alamat lengkap tempat tinggal"></textarea>
                </div>
            </div>
        </div>

        <!-- KEPEGAWAIAN -->
        <div class="form-section">
            <div class="section-title"><i class="bi bi-briefcase"></i> Data Kepegawaian</div>
            <div class="form-row three">
                <div class="form-group">
                    <label class="form-label">Unit</label>
                    <select name="id_unit" class="form-control-modern">
                        <option value="">-- Pilih Unit --</option>
                        @foreach($units as $u)
                        <option value="{{ $u['id_unit'] }}">{{ $u['nama_unit'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Jabatan</label>
                    <select name="id_jabatan" class="form-control-modern">
                        <option value="">-- Pilih Jabatan --</option>
                        @foreach($jabatans as $j)
                        <option value="{{ $j['id_jabatan'] }}">{{ $j['nama_jabatan'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Bidang</label>
                    <select name="id_bidang" class="form-control-modern">
                        <option value="">-- Pilih Bidang --</option>
                        @foreach($bidangs as $b)
                        <option value="{{ $b['id_bidang'] }}">{{ $b['nama_bidang'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Departemen</label>
                    <select name="id_departemen" class="form-control-modern">
                        <option value="">-- Pilih Departemen --</option>
                        @foreach($departemens as $d)
                        <option value="{{ $d['id_departemen'] }}">{{ $d['nama_departemen'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Status Kerja</label>
                    <select name="id_status_kerja" class="form-control-modern">
                        <option value="">-- Pilih Status --</option>
                        @foreach($statusKerjas as $s)
                        <option value="{{ $s['id_status_kerja'] }}">{{ $s['nama_status_kerja'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Gaji Pokok</label>
                    <input type="number" name="gajih_pokok" class="form-control-modern" value="0" min="0" step="1000">
                </div>
            </div>
        </div>

        <div class="form-footer">
            <a href="{{ route('pegawai.index') }}" class="btn-outline-modern">
                <i class="bi bi-x-lg"></i> Batal
            </a>
            <button type="submit" class="btn-primary-modern">
                <i class="bi bi-check-lg"></i> Simpan Pegawai
            </button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    document.getElementById('pegawaiForm').addEventListener('submit', function() {
        ['tgl_lahir', 'tmt', 'pensiun'].forEach(field => {
            const input = this.querySelector(`[name="${field}"]`);
            if (input && input.value && !input.value.includes('T')) {
                input.value = input.value + 'T00:00:00Z';
            }
        });
    });
</script>
@endpush
