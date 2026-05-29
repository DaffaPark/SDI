@extends('layouts.admin')

@section('title', 'Unit Kerja')

@push('styles')
<style>
    /* ── PAGE HEADER ── */
    .page-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 12px;
    }
    .page-head h1 {
        font-size: 22px;
        font-weight: 800;
        margin: 0;
        color: #0f172a;
        display: flex; align-items: center; gap: 10px;
    }
    .page-head h1 i { color: #2563eb; }
    .page-head .sub {
        font-size: 13px;
        color: #64748b;
        margin-top: 2px;
    }

    .btn-add {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #fff;
        border: none;
        padding: 9px 18px;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(37,99,235,0.25);
        transition: transform 0.15s, box-shadow 0.15s;
    }
    .btn-add:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(37,99,235,0.35);
        color: #fff;
    }

    /* ── SEARCH BAR ── */
    .search-bar {
        position: relative;
        max-width: 360px;
        margin-bottom: 16px;
    }
    .search-bar input {
        width: 100%;
        padding: 10px 14px 10px 38px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 13.5px;
        background: #fff;
        transition: border-color 0.15s, box-shadow 0.15s;
    }
    .search-bar input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.15);
        outline: none;
    }
    .search-bar i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 16px;
    }

    /* ── DATA CARD ── */
    .data-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
    }
    .data-card-head {
        padding: 14px 18px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #f8fafc;
    }
    .data-card-head h5 {
        margin: 0;
        font-size: 14px;
        font-weight: 700;
        display: flex; align-items: center; gap: 8px;
    }
    .table-wrap { overflow-x: auto; }
    .table-wrap table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
    }
    .table-wrap thead th {
        background: #f8fafc;
        padding: 12px 16px;
        text-align: left;
        font-weight: 700;
        font-size: 11.5px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #475569;
        border-bottom: 1px solid #e2e8f0;
    }
    .table-wrap tbody td {
        padding: 14px 16px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .table-wrap tbody tr { transition: background 0.1s; }
    .table-wrap tbody tr:hover { background: #f8fafc; }
    .table-wrap tbody tr:last-child td { border-bottom: none; }
    .table-wrap tbody tr.hidden { display: none; }

    .id-cell { font-weight: 700; color: #64748b; }
    .unit-name {
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 600;
        color: #0f172a;
    }
    .unit-icon {
        width: 34px; height: 34px;
        border-radius: 8px;
        background: #dbeafe;
        color: #1e40af;
        display: flex; align-items: center; justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    /* ── ACTION BUTTONS ── */
    .action-group { display: flex; gap: 6px; justify-content: flex-end; }
    .btn-act {
        padding: 6px 12px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: all 0.15s;
        white-space: nowrap;
    }
    .btn-act.detail { background: #e0e7ff; color: #4338ca; }
    .btn-act.detail:hover { background: #4f46e5; color: #fff; }
    .btn-act.edit   { background: #fef3c7; color: #92400e; }
    .btn-act.edit:hover   { background: #f59e0b; color: #fff; }
    .btn-act.delete { background: #fee2e2; color: #991b1b; }
    .btn-act.delete:hover { background: #dc2626; color: #fff; }

    /* ── EMPTY ── */
    .empty-state {
        padding: 60px 20px;
        text-align: center;
        color: #94a3b8;
    }
    .empty-state i { font-size: 48px; display: block; margin-bottom: 12px; opacity: 0.5; }
    .empty-state h5 { font-size: 15px; font-weight: 700; color: #475569; margin-bottom: 4px; }
    .empty-state p { font-size: 13px; margin: 0 0 14px 0; }

    /* ── ALERT ── */
    .alert-modern {
        padding: 12px 16px;
        border-radius: 10px;
        font-size: 13px;
        margin-bottom: 16px;
        display: flex;
        align-items: flex-start;
        gap: 8px;
    }
    .alert-modern.success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
    .alert-modern.danger  { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
    .alert-modern ul { margin: 4px 0 0 0; padding-left: 18px; }

    /* ────────── MODAL ────────── */
    .modal-overlay {
        position: fixed; inset: 0;
        background: rgba(15,23,42,0.55);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 1050;
        padding: 16px;
        overflow-y: auto;
    }
    .modal-overlay.show { display: flex; }

    .modal-box {
        background: #fff;
        border-radius: 14px;
        max-width: 480px;
        width: 100%;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        overflow: hidden;
        margin: auto;
    }
    .modal-head {
        padding: 16px 22px;
        background: linear-gradient(135deg, #1e40af, #2563eb);
        color: #fff;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .modal-head.warning  { background: linear-gradient(135deg, #b45309, #f59e0b); }
    .modal-head h4 {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        display: flex; align-items: center; gap: 8px;
    }
    .modal-head .close-btn {
        background: rgba(255,255,255,0.2);
        color: #fff;
        border: none;
        width: 30px; height: 30px;
        border-radius: 50%;
        cursor: pointer;
        font-size: 14px;
        display: flex; align-items: center; justify-content: center;
        transition: background 0.15s;
    }
    .modal-head .close-btn:hover { background: rgba(255,255,255,0.35); }

    .modal-body { padding: 22px; }

    /* form */
    .form-group { margin-bottom: 16px; }
    .form-group:last-child { margin-bottom: 0; }
    .form-group label {
        display: block;
        font-size: 12.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #475569;
        margin-bottom: 6px;
    }
    .form-group label .req { color: #dc2626; }
    .form-control {
        width: 100%;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 10px 14px;
        font-size: 14px;
        background: #fff;
        transition: border-color 0.15s, box-shadow 0.15s;
    }
    .form-control:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.15);
        outline: none;
    }
    .form-help {
        font-size: 12px;
        color: #94a3b8;
        margin-top: 4px;
    }

    .modal-footer {
        padding: 14px 22px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        display: flex;
        gap: 8px;
        justify-content: flex-end;
    }
    .modal-footer button,
    .modal-footer .btn-link {
        padding: 8px 18px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        text-decoration: none;
    }
    .btn-modal-cancel { background: #f1f5f9; color: #475569; }
    .btn-modal-cancel:hover { background: #e2e8f0; }
    .btn-modal-submit { background: linear-gradient(135deg, #16a34a, #15803d); color: #fff; }
    .btn-modal-submit:hover { background: #15803d; }
    .btn-modal-delete { background: #dc2626; color: #fff; }
    .btn-modal-delete:hover { background: #b91c1c; }

    /* Detail content */
    .detail-section {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px;
        background: #f8fafc;
        border-radius: 10px;
        margin-bottom: 14px;
    }
    .detail-section .av {
        width: 52px; height: 52px;
        border-radius: 10px;
        background: linear-gradient(135deg, #3b82f6, #1e40af);
        color: #fff;
        display: flex; align-items: center; justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }
    .detail-section .info { flex: 1; min-width: 0; }
    .detail-section .info .id {
        font-size: 11px;
        color: #94a3b8;
        font-weight: 600;
        margin-bottom: 2px;
    }
    .detail-section .info .nm {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        word-break: break-word;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
    .detail-item {
        padding: 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
    }
    .detail-item .lbl {
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        margin-bottom: 4px;
    }
    .detail-item .val {
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
    }

    /* Confirm modal (delete) */
    .confirm-box {
        background: #fff;
        border-radius: 14px;
        max-width: 420px;
        width: 100%;
        padding: 24px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    }
    .confirm-box .ico {
        width: 56px; height: 56px;
        border-radius: 50%;
        background: #fee2e2; color: #dc2626;
        display: flex; align-items: center; justify-content: center;
        font-size: 28px;
        margin: 0 auto 14px;
    }
    .confirm-box h4 { text-align: center; font-size: 17px; font-weight: 700; margin-bottom: 6px; }
    .confirm-box p  { text-align: center; font-size: 13.5px; color: #64748b; margin-bottom: 18px; }
    .confirm-box .actions { display: flex; gap: 10px; }
    .confirm-box .actions button {
        flex: 1; padding: 10px;
        border-radius: 8px; font-size: 13.5px; font-weight: 600;
        border: none; cursor: pointer;
    }
    .confirm-box .cancel { background: #f1f5f9; color: #475569; }
    .confirm-box .ok-delete { background: #dc2626; color: #fff; }

    /* Responsive */
    @media (max-width: 575.98px) {
        .detail-grid { grid-template-columns: 1fr; }
        .modal-footer { flex-direction: column-reverse; }
        .modal-footer button, .modal-footer .btn-link { width: 100%; justify-content: center; }
    }
</style>
@endpush

@section('content')

<div class="page-head">
    <div>
        <h1><i class="bi bi-building-fill"></i> Unit Kerja</h1>
        <div class="sub">Kelola daftar unit/departemen kerja di organisasi</div>
    </div>
    <button type="button" class="btn-add" id="btnTambahUnit">
        <i class="bi bi-plus-lg"></i> Tambah Unit
    </button>
</div>

@if(session('success'))
    <div class="alert-modern success">
        <i class="bi bi-check-circle-fill"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif
@if(session('error'))
    <div class="alert-modern danger">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <span>{{ session('error') }}</span>
    </div>
@endif
@if($errors->any())
    <div class="alert-modern danger">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div>
            <strong>Periksa kembali isian Anda:</strong>
            <ul>
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

{{-- ── SEARCH ── --}}
<div class="search-bar">
    <i class="bi bi-search"></i>
    <input type="text" id="searchInput" placeholder="Cari unit berdasarkan nama atau ID...">
</div>

{{-- ── DATA TABLE ── --}}
<div class="data-card">
    <div class="data-card-head">
        <h5><i class="bi bi-list-ul"></i> Daftar Unit Kerja</h5>
        <span style="font-size:12px; color:#64748b">
            Total: <strong id="unitCount">{{ count($units ?? []) }}</strong>
        </span>
    </div>
    <div class="table-wrap">
        <table id="unitTable">
            <thead>
                <tr>
                    <th style="width:100px">ID</th>
                    <th>Nama Unit</th>
                    <th style="width:280px; text-align:right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($units as $u)
                <tr data-search="{{ strtolower($u['nama_unit'] . ' ' . $u['id_unit']) }}">
                    <td><span class="id-cell">#{{ $u['id_unit'] }}</span></td>
                    <td>
                        <div class="unit-name">
                            <div class="unit-icon"><i class="bi bi-building"></i></div>
                            <span>{{ $u['nama_unit'] }}</span>
                        </div>
                    </td>
                    <td style="text-align:right">
                        <div class="action-group">
                            <button type="button" class="btn-act detail"
                                    data-detail='@json($u)'>
                                <i class="bi bi-eye-fill"></i> Detail
                            </button>
                            <button type="button" class="btn-act edit"
                                    data-edit='@json($u)'>
                                <i class="bi bi-pencil-fill"></i> Edit
                            </button>
                            <button type="button" class="btn-act delete"
                                    data-delete="{{ route('unit.destroy', $u['id_unit']) }}"
                                    data-nama="{{ $u['nama_unit'] }}">
                                <i class="bi bi-trash-fill"></i> Hapus
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3">
                        <div class="empty-state">
                            <i class="bi bi-buildings"></i>
                            <h5>Belum ada unit</h5>
                            <p>Mulai dengan menambahkan unit kerja pertama Anda</p>
                            <button type="button" class="btn-add" id="btnTambahUnitEmpty" style="margin-top:8px">
                                <i class="bi bi-plus-lg"></i> Tambah Unit
                            </button>
                        </div>
                    </td>
                </tr>
                @endforelse
                <tr id="noResultRow" style="display:none">
                    <td colspan="3">
                        <div class="empty-state">
                            <i class="bi bi-search"></i>
                            <h5>Tidak ditemukan</h5>
                            <p>Tidak ada unit yang cocok dengan pencarian Anda</p>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

{{-- ───────── MODAL CREATE / EDIT ───────── --}}
<div class="modal-overlay" id="formModal">
    <div class="modal-box">
        <div class="modal-head" id="formModalHead">
            <h4 id="formModalTitle"><i class="bi bi-plus-square-fill"></i> Tambah Unit</h4>
            <button type="button" class="close-btn" data-close-form><i class="bi bi-x-lg"></i></button>
        </div>
        <form id="unitForm" method="POST">
            @csrf
            <span id="methodSlot"></span>
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Unit <span class="req">*</span></label>
                    <input type="text" name="nama_unit" id="namaUnitInput"
                           class="form-control"
                           placeholder="Contoh: Poliklinik Anak, Rawat Inap Lt 2"
                           maxlength="128"
                           autocomplete="off"
                           required>
                    <div class="form-help">Maksimal 128 karakter.</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" data-close-form>
                    <i class="bi bi-x-lg"></i> Batal
                </button>
                <button type="submit" class="btn-modal-submit">
                    <i class="bi bi-check-lg"></i> <span id="submitLabel">Simpan</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ───────── MODAL DETAIL ───────── --}}
<div class="modal-overlay" id="detailModal">
    <div class="modal-box">
        <div class="modal-head">
            <h4><i class="bi bi-info-circle-fill"></i> Detail Unit</h4>
            <button type="button" class="close-btn" data-close-detail><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="modal-body">
            <div class="detail-section">
                <div class="av"><i class="bi bi-building"></i></div>
                <div class="info">
                    <div class="id" id="dtId"></div>
                    <div class="nm" id="dtNama"></div>
                </div>
            </div>
            <div class="detail-grid">
                <div class="detail-item">
                    <div class="lbl"><i class="bi bi-hash"></i> ID Unit</div>
                    <div class="val" id="dtIdVal"></div>
                </div>
                <div class="detail-item">
                    <div class="lbl"><i class="bi bi-card-text"></i> Nama Unit</div>
                    <div class="val" id="dtNamaVal" style="font-size:13.5px"></div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-modal-cancel" data-close-detail>
                <i class="bi bi-x-lg"></i> Tutup
            </button>
            <button type="button" class="btn-modal-submit" id="dtEditBtn" style="background:linear-gradient(135deg,#f59e0b,#b45309)">
                <i class="bi bi-pencil-fill"></i> Edit
            </button>
        </div>
    </div>
</div>

{{-- ───────── MODAL CONFIRM DELETE ───────── --}}
<div class="modal-overlay" id="confirmModal">
    <div class="confirm-box">
        <div class="ico"><i class="bi bi-exclamation-triangle-fill"></i></div>
        <h4>Hapus Unit?</h4>
        <p id="confirmMsg"></p>
        <div class="actions">
            <button type="button" class="cancel" id="confirmCancel">Batal</button>
            <button type="button" class="ok-delete" id="confirmOk">
                <i class="bi bi-trash-fill"></i> Ya, Hapus
            </button>
        </div>
    </div>
</div>

{{-- Hidden form untuk delete --}}
<form id="deleteForm" method="POST" style="display:none">
    @csrf
    @method('DELETE')
</form>

@endsection

@push('scripts')
<script>
(function() {
    'use strict';

    // Routes (untuk JS)
    const ROUTE_STORE  = "{{ route('unit.store') }}";
    const ROUTE_UPDATE = "{{ url('admin/unit') }}"; // append /{id}

    /* ── CREATE/EDIT MODAL ── */
    const formModal      = document.getElementById('formModal');
    const formModalTitle = document.getElementById('formModalTitle');
    const formModalHead  = document.getElementById('formModalHead');
    const unitForm       = document.getElementById('unitForm');
    const namaInput      = document.getElementById('namaUnitInput');
    const methodSlot     = document.getElementById('methodSlot');
    const submitLabel    = document.getElementById('submitLabel');

    function openCreate() {
        formModalTitle.innerHTML = '<i class="bi bi-plus-square-fill"></i> Tambah Unit';
        formModalHead.classList.remove('warning');
        unitForm.action = ROUTE_STORE;
        methodSlot.innerHTML = ''; // POST default
        namaInput.value = '';
        submitLabel.textContent = 'Simpan';
        formModal.classList.add('show');
        setTimeout(() => namaInput.focus(), 50);
    }

    function openEdit(unit) {
        formModalTitle.innerHTML = '<i class="bi bi-pencil-square"></i> Edit Unit #' + unit.id_unit;
        formModalHead.classList.add('warning');
        unitForm.action = ROUTE_UPDATE + '/' + unit.id_unit;
        methodSlot.innerHTML = '<input type="hidden" name="_method" value="PUT">';
        namaInput.value = unit.nama_unit || '';
        submitLabel.textContent = 'Simpan Perubahan';
        formModal.classList.add('show');
        setTimeout(() => namaInput.focus(), 50);
    }

    document.getElementById('btnTambahUnit')?.addEventListener('click', openCreate);
    document.getElementById('btnTambahUnitEmpty')?.addEventListener('click', openCreate);

    document.querySelectorAll('[data-edit]').forEach(btn => {
        btn.addEventListener('click', () => {
            try { openEdit(JSON.parse(btn.dataset.edit)); } catch (e) {}
        });
    });

    document.querySelectorAll('[data-close-form]').forEach(btn => {
        btn.addEventListener('click', () => formModal.classList.remove('show'));
    });
    formModal.addEventListener('click', (e) => {
        if (e.target === formModal) formModal.classList.remove('show');
    });

    /* ── DETAIL MODAL ── */
    const detailModal = document.getElementById('detailModal');
    const dtId        = document.getElementById('dtId');
    const dtNama      = document.getElementById('dtNama');
    const dtIdVal     = document.getElementById('dtIdVal');
    const dtNamaVal   = document.getElementById('dtNamaVal');
    const dtEditBtn   = document.getElementById('dtEditBtn');

    document.querySelectorAll('[data-detail]').forEach(btn => {
        btn.addEventListener('click', () => {
            let u;
            try { u = JSON.parse(btn.dataset.detail); } catch (e) { return; }
            dtId.textContent     = 'ID #' + u.id_unit;
            dtNama.textContent   = u.nama_unit || '-';
            dtIdVal.textContent  = '#' + u.id_unit;
            dtNamaVal.textContent= u.nama_unit || '-';
            dtEditBtn.onclick = () => {
                detailModal.classList.remove('show');
                openEdit(u);
            };
            detailModal.classList.add('show');
        });
    });

    document.querySelectorAll('[data-close-detail]').forEach(btn => {
        btn.addEventListener('click', () => detailModal.classList.remove('show'));
    });
    detailModal.addEventListener('click', (e) => {
        if (e.target === detailModal) detailModal.classList.remove('show');
    });

    /* ── DELETE CONFIRM ── */
    const confirmModal = document.getElementById('confirmModal');
    const confirmMsg   = document.getElementById('confirmMsg');
    const confirmOk    = document.getElementById('confirmOk');
    const confirmCancel= document.getElementById('confirmCancel');
    const deleteForm   = document.getElementById('deleteForm');
    let pendingDelete  = null;

    document.querySelectorAll('[data-delete]').forEach(btn => {
        btn.addEventListener('click', () => {
            pendingDelete = btn.dataset.delete;
            const nama = btn.dataset.nama || 'unit ini';
            confirmMsg.innerHTML = 'Unit <strong>' + nama + '</strong> akan dihapus permanen. Pastikan tidak ada pegawai aktif yang masih menggunakan unit ini.';
            confirmModal.classList.add('show');
        });
    });
    confirmCancel.addEventListener('click', () => confirmModal.classList.remove('show'));
    confirmModal.addEventListener('click', (e) => {
        if (e.target === confirmModal) confirmModal.classList.remove('show');
    });
    confirmOk.addEventListener('click', () => {
        if (!pendingDelete) return;
        deleteForm.action = pendingDelete;
        deleteForm.submit();
    });

    /* ── SEARCH (client-side, instant) ── */
    const searchInput = document.getElementById('searchInput');
    const rows        = document.querySelectorAll('#unitTable tbody tr[data-search]');
    const noResult    = document.getElementById('noResultRow');
    const countEl     = document.getElementById('unitCount');
    const totalCount  = rows.length;

    searchInput?.addEventListener('input', (e) => {
        const q = e.target.value.toLowerCase().trim();
        let visible = 0;
        rows.forEach(row => {
            const match = !q || row.dataset.search.includes(q);
            row.classList.toggle('hidden', !match);
            if (match) visible++;
        });
        noResult.style.display = (visible === 0 && totalCount > 0) ? '' : 'none';
        countEl.textContent = q ? (visible + ' / ' + totalCount) : totalCount;
    });

    /* ── ESC untuk tutup semua modal ── */
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            formModal.classList.remove('show');
            detailModal.classList.remove('show');
            confirmModal.classList.remove('show');
        }
    });
})();
</script>
@endpush
