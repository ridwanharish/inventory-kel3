@extends('layouts.app')
@section('title', 'Hak Akses / Role')

@section('content')
<div class="page-header">
    <div class="page-title">🛡️ Hak Akses / Role</div>
    <button class="btn btn-primary" onclick="openModal('modal-tambah')">
        <i class="bi bi-plus-lg"></i> Tambah Role
    </button>
</div>

<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Role</th>
                <th>Deskripsi</th>
                <th>Jumlah User</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($roles as $i => $r)
            <tr>
                <td style="color:var(--text-muted);">{{ $roles->firstItem() + $i }}</td>
                <td>
                    <span class="badge {{ $r->role === 'pemiliktoko' ? 'badge-primary' : 'badge-secondary' }}" style="font-size:12px;padding:5px 12px;">
                        {{ $r->role }}
                    </span>
                </td>
                <td style="color:var(--text-muted);">{{ $r->deskripsi ?? '-' }}</td>
                <td>
                    <span style="font-weight:700;">{{ $r->users_count }}</span>
                    <span style="color:var(--text-muted);font-size:12px;"> pengguna</span>
                </td>
                <td>
                    <div class="flex gap-2">
                        <button class="btn btn-warning btn-sm btn-icon" title="Edit"
                            onclick="openEditRole({{ $r->id }}, '{{ addslashes($r->role) }}', '{{ addslashes($r->deskripsi) }}')">
                            <i class="bi bi-pencil-fill"></i>
                        </button>
                        <form id="del-role-{{ $r->id }}" action="{{ route('hak-akses.destroy', $r) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="button" class="btn btn-danger btn-sm btn-icon" title="Hapus"
                                onclick="confirmDelete('del-role-{{ $r->id }}', 'Hapus role {{ addslashes($r->role) }}? Pastikan tidak ada user dengan role ini.')">
                                <i class="bi bi-trash3-fill"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center" style="padding:32px;color:var(--text-muted);">Belum ada role.</td></tr>
            @endforelse
        </tbody>
    </table>

    @if($roles->hasPages())
    <div class="table-footer">
        <span>Halaman {{ $roles->currentPage() }} dari {{ $roles->lastPage() }}</span>
        <div class="pagination">
            @if(!$roles->onFirstPage())<a href="{{ $roles->previousPageUrl() }}" class="page-btn">‹</a>@else<span class="page-btn disabled">‹</span>@endif
            @foreach($roles->getUrlRange(1, $roles->lastPage()) as $page => $url)
                <a href="{{ $url }}" class="page-btn {{ $page == $roles->currentPage() ? 'active' : '' }}">{{ $page }}</a>
            @endforeach
            @if($roles->hasMorePages())<a href="{{ $roles->nextPageUrl() }}" class="page-btn">›</a>@else<span class="page-btn disabled">›</span>@endif
        </div>
    </div>
    @endif
</div>

{{-- Info panel hak akses --}}
<div class="card" style="border-left:4px solid var(--primary);">
    <div class="card-body">
        <div style="font-weight:700;margin-bottom:12px;"><i class="bi bi-info-circle-fill text-primary"></i> Tabel Hak Akses Sistem</div>
        <table class="data-table" style="font-size:12.5px;">
            <thead>
                <tr>
                    <th>Fitur</th>
                    <th>Pemilik Toko</th>
                    <th>Admin Gudang</th>
                </tr>
            </thead>
            <tbody>
                @foreach([
                    ['Dashboard', true, true],
                    ['Data Barang (CRUD)', true, true],
                    ['Jenis & Satuan (CRUD)', true, true],
                    ['Supplier & Customer (CRUD)', true, true],
                    ['Barang Masuk (Tambah+Hapus)', true, true],
                    ['Barang Keluar (Tambah+Hapus)', true, true],
                    ['Laporan Stok & Cetak PDF', true, true],
                    ['Manajemen Pengguna', true, false],
                    ['Hak Akses / Role', true, false],
                    ['Log Aktivitas', true, false],
                ] as [$fitur, $pemilik, $admin])
                <tr>
                    <td>{{ $fitur }}</td>
                    <td>{!! $pemilik ? '<span class="badge badge-success">✓ Akses</span>' : '<span class="badge badge-danger">✗ Tidak</span>' !!}</td>
                    <td>{!! $admin ? '<span class="badge badge-success">✓ Akses</span>' : '<span class="badge badge-danger">✗ Tidak</span>' !!}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Tambah --}}
<div class="modal-overlay" id="modal-tambah">
    <div class="modal-box" style="max-width:440px;">
        <div class="modal-header">
            <span class="modal-title">➕ Tambah Role</span>
            <button class="modal-close" onclick="closeModal('modal-tambah')">✕</button>
        </div>
        <form method="POST" action="{{ route('hak-akses.store') }}">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Role *</label>
                    <input type="text" name="role" class="form-control @error('role') is-invalid @enderror"
                           value="{{ old('role') }}" placeholder="cth: supervisor, kasir..." required>
                    @error('role')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3" placeholder="Penjelasan hak akses role ini...">{{ old('deskripsi') }}</textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-tambah')">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit --}}
<div class="modal-overlay" id="modal-edit">
    <div class="modal-box" style="max-width:440px;">
        <div class="modal-header">
            <span class="modal-title">✏️ Edit Role</span>
            <button class="modal-close" onclick="closeModal('modal-edit')">✕</button>
        </div>
        <form method="POST" id="form-edit-role">
            @csrf @method('PUT')
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Role *</label>
                    <input type="text" name="role" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-edit')">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

@if($errors->any())
<script>document.addEventListener('DOMContentLoaded', () => openModal('modal-tambah'));</script>
@endif
@endsection

@push('scripts')
<script>
function openEditRole(id, role, deskripsi) {
    const form = document.getElementById('form-edit-role');
    form.action = `/hak-akses/${id}`;
    form.querySelector('[name="role"]').value = role;
    form.querySelector('[name="deskripsi"]').value = deskripsi;
    openModal('modal-edit');
}
</script>
@endpush
