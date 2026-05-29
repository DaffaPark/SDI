@extends('layouts.admin')

@section('title', 'Manajemen Akun')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Manajemen Akun Pegawai</h1>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Filter --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <input type="text" name="cari" class="form-control"
                       placeholder="Cari NIK atau Username"
                       value="{{ $cari }}">
            </div>
            <div class="col-auto">
                <button class="btn btn-primary">Cari</button>
                @if($cari)
                    <a href="{{ route('akun.index') }}" class="btn btn-secondary">Reset</a>
                @endif
            </div>
            <div class="col-auto ms-auto text-muted small">
                Total: {{ $total }} akun
            </div>
        </form>
    </div>
</div>

{{-- Tabel --}}
<div class="card">
    <div class="card-body p-0">
        <table class="table table-bordered table-striped table-hover table-sm mb-0">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Username</th>
                    <th>NIK</th>
                    <th>ID Pegawai</th>
                    <th>Level</th>
                    <th>ID Unit</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $i => $u)
                <tr>
                    <td>{{ ($page - 1) * $perPage + $i + 1 }}</td>
                    <td>{{ $u['username'] ?? '-' }}</td>
                    <td>{{ $u['NIK'] ?? '-' }}</td>
                    <td>{{ $u['id_pegawai'] ?? '-' }}</td>
                    <td>
                        <span class="badge bg-secondary">
                            {{ $levels[$u['id_level']] ?? 'Level ' . $u['id_level'] }}
                        </span>
                    </td>
                    <td>{{ $u['id_unit'] ?? '-' }}</td>
                    <td>
                        @if($u['login_online'] == 1)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-danger">Nonaktif</span>
                        @endif
                    </td>
                    <td class="text-nowrap">
                        {{-- Tombol Edit → buka modal --}}
                        <button class="btn btn-sm btn-warning"
                                onclick="bukaModalEdit({{ json_encode($u) }})">
                            Edit
                        </button>

                        {{-- Toggle Status --}}
                        <form action="{{ route('akun.toggle-status', $u['id_user']) }}"
                              method="POST" class="d-inline">
                            @csrf @method('PUT')
                            @if($u['login_online'] == 1)
                                <button class="btn btn-sm btn-danger"
                                        onclick="return confirm('Nonaktifkan akun ini?')">
                                    Nonaktifkan
                                </button>
                            @else
                                <button class="btn btn-sm btn-success">Aktifkan</button>
                            @endif
                        </form>

                        {{-- Hapus --}}
                        <form action="{{ route('akun.destroy', $u['id_user']) }}"
                              method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Hapus akun ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-4">Tidak ada data akun</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Pagination --}}
@if($totalHalaman > 1)
<nav class="mt-3">
    <ul class="pagination pagination-sm justify-content-center flex-wrap">
        {{-- Prev --}}
        <li class="page-item {{ $page <= 1 ? 'disabled' : '' }}">
            <a class="page-link"
               href="{{ request()->fullUrlWithQuery(['page' => $page - 1]) }}">
                &laquo;
            </a>
        </li>

        {{-- Nomor halaman --}}
        @for($i = max(1, $page - 2); $i <= min($totalHalaman, $page + 2); $i++)
        <li class="page-item {{ $i == $page ? 'active' : '' }}">
            <a class="page-link"
               href="{{ request()->fullUrlWithQuery(['page' => $i]) }}">
                {{ $i }}
            </a>
        </li>
        @endfor

        {{-- Next --}}
        <li class="page-item {{ $page >= $totalHalaman ? 'disabled' : '' }}">
            <a class="page-link"
               href="{{ request()->fullUrlWithQuery(['page' => $page + 1]) }}">
                &raquo;
            </a>
        </li>
    </ul>
    <p class="text-center text-muted small">
        Halaman {{ $page }} dari {{ $totalHalaman }}
    </p>
</nav>
@endif

{{-- Modal Edit --}}
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formEdit" method="POST">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Akun</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" id="edit_username"
                               class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Level</label>
                        <select name="id_level" id="edit_id_level" class="form-select" required>
                            @foreach($levels as $val => $label)
                                <option value="{{ $val }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ID Unit</label>
                        <input type="text" name="id_unit" id="edit_id_unit"
                               class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reset Password <small class="text-muted">(kosongkan jika tidak diubah)</small></label>
                        <input type="text" name="password" id="edit_password"
                               class="form-control" placeholder="Password baru">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function bukaModalEdit(user) {
    document.getElementById('edit_username').value  = user.username  ?? '';
    document.getElementById('edit_id_level').value  = user.id_level  ?? '';
    document.getElementById('edit_id_unit').value   = user.id_unit   ?? '';
    document.getElementById('edit_password').value  = '';

    // Set action form ke route update
    document.getElementById('formEdit').action =
        '/akun/' + user.id_user;

    new bootstrap.Modal(document.getElementById('modalEdit')).show();
}
</script>
@endpush
@endsection