@extends('layouts.app')
@section('title', 'Manajemen Pengguna')

@section('content')
<div class="page-header">
    <div class="page-title">👤 Manajemen Pengguna</div>
    <button class="btn btn-primary" onclick="openModal('modal-tambah')">
        <i class="bi bi-plus-lg"></i> Tambah Pengguna
    </button>
</div>

<div class="card">
    <div class="table-controls">
        <div class="entries-info">Total <strong>{{ $users->total() }}</strong> pengguna</div>
        <form method="GET" action="{{ route('pengguna.index') }}" class="table-search">
            <label>Cari:</label>
            <input type="text" name="search" value="{{ $search }}" placeholder="Nama / email...">
            <button class="btn btn-secondary btn-sm" type="submit"><i class="bi bi-search"></i></button>
            @if($search)<a href="{{ route('pengguna.index') }}" class="btn btn-secondary btn-sm">✕</a>@endif
        </form>
    </div>

    <div style="overflow-x:auto;">
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Bergabung</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $i => $u)
            <tr>
                <td style="color:var(--text-muted);">{{ $users->firstItem() + $i }}</td>
                <td>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:34px;height:34px;border-radius:50%;background:var(--primary);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:14px;flex-shrink:0;">
                            {{ strtoupper(substr($u->name, 0, 1)) }}
                        </div>
                        <span style="font-weight:600;">{{ $u->name }}</span>
                        @if($u->id === auth()->id())
                            <span class="badge badge-primary" style="font-size:10px;">Saya</span>
                        @endif
                    </div>
                </td>
                <td>{{ $u->email }}</td>
                <td>
                    <span class="badge {{ $u->role?->role === 'pemiliktoko' ? 'badge-primary' : 'badge-secondary' }}">
                        {{ $u->role?->role ?? '-' }}
                    </span>
                </td>
                <td style="color:var(--text-muted);font-size:12px;">{{ $u->created_at->format('d M Y') }}</td>
                <td>
                    <div class="flex gap-2">
                        <button class="btn btn-warning btn-sm btn-icon" title="Edit"
                            onclick="openEditPengguna({{ $u->id }}, '{{ addslashes($u->name) }}', '{{ addslashes($u->email) }}', '{{ $u->role_id }}')">
                            <i class="bi bi-pencil-fill"></i>
                        </button>
                        @if($u->id !== auth()->id())
                        <form id="del-user-{{ $u->id }}" action="{{ route('pengguna.destroy', $u) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="button" class="btn btn-danger btn-sm btn-icon" title="Hapus"
                                onclick="confirmDelete('del-user-{{ $u->id }}', 'Hapus pengguna {{ addslashes($u->name) }}?')">
                                <i class="bi bi-trash3-fill"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center" style="padding:32px;color:var(--text-muted);">Belum ada pengguna.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>

    @if($users->hasPages())
    <div class="table-footer">
        <span>Halaman {{ $users->currentPage() }} dari {{ $users->lastPage() }}</span>
        <div class="pagination">
            @if(!$users->onFirstPage())<a href="{{ $users->previousPageUrl() }}" class="page-btn">‹</a>@else<span class="page-btn disabled">‹</span>@endif
            @foreach($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                <a href="{{ $url }}" class="page-btn {{ $page == $users->currentPage() ? 'active' : '' }}">{{ $page }}</a>
            @endforeach
            @if($users->hasMorePages())<a href="{{ $users->nextPageUrl() }}" class="page-btn">›</a>@else<span class="page-btn disabled">›</span>@endif
        </div>
    </div>
    @endif
</div>

{{-- Modal Tambah --}}
<div class="modal-overlay" id="modal-tambah">
    <div class="modal-box">
        <div class="modal-header">
            <span class="modal-title">➕ Tambah Pengguna</span>
            <button class="modal-close" onclick="closeModal('modal-tambah')">✕</button>
        </div>
        <form method="POST" action="{{ route('pengguna.store') }}">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Lengkap *</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}" placeholder="Nama pengguna" required>
                    @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}" placeholder="email@domain.com" required>
                    @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label>Role *</label>
                    <select name="role_id" class="form-control @error('role_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Role --</option>
                        @foreach($roles as $r)
                        <option value="{{ $r->id }}" {{ old('role_id') == $r->id ? 'selected' : '' }}>
                            {{ $r->role }}
                        </option>
                        @endforeach
                    </select>
                    @error('role_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label>Password *</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                           placeholder="Minimal 8 karakter" required>
                    @error('password')<span class="invalid-feedback">{{ $message }}</span>@enderror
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
    <div class="modal-box">
        <div class="modal-header">
            <span class="modal-title">✏️ Edit Pengguna</span>
            <button class="modal-close" onclick="closeModal('modal-edit')">✕</button>
        </div>
        <form method="POST" id="form-edit-pengguna">
            @csrf @method('PUT')
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Lengkap *</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Role *</label>
                    <select name="role_id" class="form-control" required>
                        @foreach($roles as $r)
                        <option value="{{ $r->id }}">{{ $r->role }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Password Baru <small style="color:var(--text-muted);font-weight:400;">(kosongkan jika tidak diubah)</small></label>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter">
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
function openEditPengguna(id, name, email, role_id) {
    const form = document.getElementById('form-edit-pengguna');
    form.action = `/pengguna/${id}`;
    form.querySelector('[name="name"]').value = name;
    form.querySelector('[name="email"]').value = email;
    form.querySelector('[name="role_id"]').value = role_id;
    form.querySelector('[name="password"]').value = '';
    openModal('modal-edit');
}
</script>
@endpush
