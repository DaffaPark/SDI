@extends('layouts.admin')

@section('title', 'Kategori Cuti')

@push('styles')
<style>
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
        box-shadow: 0 4px 12px rgba(37,99,235,0.25);
        transition: transform 0.15s, box-shadow 0.15s;
    }
    .btn-add:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(37,99,235,0.35);
        color: #fff;
    }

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
    .table-wrap tbody tr:hover { background: #f8fafc; }
    .table-wrap tbody tr:last-child td { border-bottom: none; }

    .pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 50px;
        font-size: 11.5px;
        font-weight: 700;
    }
    .pill.cuti  { background: #dbeafe; color: #1e40af; }
    .pill.izin  { background: #fef3c7; color: #92400e; }
    .pill.sakit { background: #ede9fe; color: #6d28d9; }

    .id-cell { font-weight: 700; color: #64748b; }

    .action-group { display: flex; gap: 6px; }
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
    }
    .btn-act.edit   { background: #fef3c7; color: #92400e; }
    .btn-act.edit:hover   { background: #f59e0b; color: #fff; }
    .btn-act.delete { background: #fee2e2; color: #991b1b; }
    .btn-act.delete:hover { background: #dc2626; color: #fff; }

    .empty-state {
        padding: 60px 20px;
        text-align: center;
        color: #94a3b8;
    }
    .empty-state i { font-size: 48px; display: block; margin-bottom: 12px; opacity: 0.5; }
    .empty-state h5 { font-size: 15px; font-weight: 700; color: #475569; margin-bottom: 4px; }
    .empty-state p { font-size: 13px; margin: 0 0 14px 0; }

    .alert-modern {
        padding: 12px 16px;
        border-radius: 10px;
        font-size: 13px;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .alert-modern.success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
    .alert-modern.danger  { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

    /* Confirm modal */
    .confirm-overlay {
        position: fixed; inset: 0;
        background: rgba(15,23,42,0.55);
        display: none;
        align-items: center; justify-content: center;
        z-index: 1050; padding: 16px;
    }
    .confirm-overlay.show { display: flex; }
    .confirm-box {
        background: #fff; border-radius: 14px;
        max-width: 420px; width: 100%; padding: 24px;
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
</style>
@endpush

@section('content')

<div class="page-head">
    <div>
        <h1><i class="bi bi-tags-fill"></i> Kategori Cuti</h1>
        <div class="sub">Atur jenis kategori untuk pengajuan cuti, izin, dan sakit</div>
    </div>
    <a href="{{ route('kategori-cuti.create') }}" class="btn-add">
        <i class="bi bi-plus-lg"></i> Tambah Kategori
    </a>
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

<div class="data-card">
    <div class="data-card-head">
        <h5><i class="bi bi-list-ul"></i> Daftar Kategori</h5>
        <span style="font-size:12px; color:#64748b">
            Total: <strong>{{ count($kategori ?? []) }}</strong>
        </span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th style="width:80px">ID</th>
                    <th>Nama Kategori</th>
                    <th style="width:160px">Jenis</th>
                    <th style="width:200px; text-align:right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategori as $k)
                @php
                    $j = (int) ($k['jenis'] ?? 0);
                    $jenisMap = [
                        1 => ['Cuti',  'cuti',  'bi-airplane'],
                        2 => ['Izin',  'izin',  'bi-envelope-paper'],
                        3 => ['Sakit', 'sakit', 'bi-thermometer-half'],
                    ];
                    $jenisData = $jenisMap[$j] ?? ['—', 'cuti', 'bi-question'];
                @endphp
                <tr>
                    <td><span class="id-cell">#{{ $k['id_kategori'] }}</span></td>
                    <td style="font-weight:600; color:#0f172a">{{ $k['nama'] }}</td>
                    <td>
                        <span class="pill {{ $jenisData[1] }}">
                            <i class="bi {{ $jenisData[2] }}"></i> {{ $jenisData[0] }}
                        </span>
                    </td>
                    <td style="text-align:right">
                        <div class="action-group" style="justify-content:flex-end">
                            <a href="{{ route('kategori-cuti.edit', $k['id_kategori']) }}" class="btn-act edit">
                                <i class="bi bi-pencil-fill"></i> Edit
                            </a>
                            <button type="button" class="btn-act delete"
                                    data-delete="{{ route('kategori-cuti.destroy', $k['id_kategori']) }}"
                                    data-nama="{{ $k['nama'] }}">
                                <i class="bi bi-trash-fill"></i> Hapus
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4">
                        <div class="empty-state">
                            <i class="bi bi-tags"></i>
                            <h5>Belum ada kategori</h5>
                            <p>Mulai dengan menambahkan kategori cuti pertama Anda</p>
                            <a href="{{ route('kategori-cuti.create') }}" class="btn-add" style="margin-top:8px">
                                <i class="bi bi-plus-lg"></i> Tambah Kategori
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Hidden form untuk delete --}}
<form id="deleteForm" method="POST" style="display:none">
    @csrf
    @method('DELETE')
</form>

{{-- Modal konfirmasi --}}
<div class="confirm-overlay" id="confirmModal">
    <div class="confirm-box">
        <div class="ico"><i class="bi bi-exclamation-triangle-fill"></i></div>
        <h4>Hapus Kategori?</h4>
        <p id="confirmMsg"></p>
        <div class="actions">
            <button type="button" class="cancel" id="confirmCancel">Batal</button>
            <button type="button" class="ok-delete" id="confirmOk">
                <i class="bi bi-trash-fill"></i> Ya, Hapus
            </button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
(function() {
    'use strict';
    const modal      = document.getElementById('confirmModal');
    const msgEl      = document.getElementById('confirmMsg');
    const okBtn      = document.getElementById('confirmOk');
    const cancelBtn  = document.getElementById('confirmCancel');
    const deleteForm = document.getElementById('deleteForm');
    let pendingUrl   = null;

    document.querySelectorAll('[data-delete]').forEach(btn => {
        btn.addEventListener('click', () => {
            pendingUrl = btn.dataset.delete;
            const nama = btn.dataset.nama || 'kategori ini';
            msgEl.innerHTML = 'Kategori <strong>' + nama + '</strong> akan dihapus permanen. Pengajuan yang sudah menggunakan kategori ini tidak akan terhapus.';
            modal.classList.add('show');
        });
    });

    cancelBtn.addEventListener('click', () => modal.classList.remove('show'));
    modal.addEventListener('click', (e) => {
        if (e.target === modal) modal.classList.remove('show');
    });
    okBtn.addEventListener('click', () => {
        if (!pendingUrl) return;
        deleteForm.action = pendingUrl;
        deleteForm.submit();
    });
})();
</script>
@endpush
