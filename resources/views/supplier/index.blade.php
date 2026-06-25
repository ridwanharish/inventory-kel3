@extends('layouts.app')
@section('title', 'Data Supplier')

@section('content')
<div class="page-header">
    <div class="page-title">🚚 Data Supplier</div>
    <button class="btn btn-primary" onclick="openModal('modal-tambah')">
        <i class="bi bi-plus-lg"></i> Tambah Supplier
    </button>
</div>

<div class="card">
    <div class="table-controls">
        <div class="entries-info">Total <strong>{{ $suppliers->total() }}</strong> supplier</div>
        <form method="GET" action="{{ route('supplier.index') }}" class="table-search">
            <label>Cari:</label>
            <input type="text" name="search" value="{{ $search }}" placeholder="Nama supplier...">
            <button class="btn btn-secondary btn-sm" type="submit"><i class="bi bi-search"></i></button>
            @if($search)<a href="{{ route('supplier.index') }}" class="btn btn-secondary btn-sm">✕</a>@endif
        </form>
    </div>

    <div style="overflow-x:auto;">
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Supplier</th>
                <th>Kontak</th>
                <th>Email</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($suppliers as $i => $sup)
            <tr>
                <td style="color:var(--text-muted);">{{ $suppliers->firstItem() + $i }}</td>
                <td style="font-weight:600;">{{ $sup->supplier }}</td>
                <td>{{ $sup->kontak ?? '-' }}</td>
                <td>{{ $sup->email ?? '-' }}</td>
                <td style="max-width:180px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $sup->alamat ?? '-' }}</td>
                <td>
                    <div class="flex gap-2">
                        <button class="btn btn-warning btn-sm btn-icon" title="Edit"
                            onclick="openEditSupplier({{ $sup->id }}, '{{ addslashes($sup->supplier) }}', '{{ addslashes($sup->kontak) }}', '{{ addslashes($sup->email) }}', '{{ addslashes($sup->alamat) }}')">
                            <i class="bi bi-pencil-fill"></i>
                        </button>
                        <form id="del-sup-{{ $sup->id }}" action="{{ route('supplier.destroy', $sup) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="button" class="btn btn-danger btn-sm btn-icon" title="Hapus"
                                onclick="confirmDelete('del-sup-{{ $sup->id }}', 'Hapus supplier {{ addslashes($sup->supplier) }}?')">
                                <i class="bi bi-trash3-fill"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center" style="padding:32px;color:var(--text-muted);">Belum ada data supplier.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>

    @if($suppliers->hasPages())
    <div class="table-footer">
        <span>Halaman {{ $suppliers->currentPage() }} dari {{ $suppliers->lastPage() }}</span>
        <div class="pagination">
            @if(!$suppliers->onFirstPage())<a href="{{ $suppliers->previousPageUrl() }}" class="page-btn">‹</a>@else<span class="page-btn disabled">‹</span>@endif
            @foreach($suppliers->getUrlRange(1, $suppliers->lastPage()) as $page => $url)
                <a href="{{ $url }}" class="page-btn {{ $page == $suppliers->currentPage() ? 'active' : '' }}">{{ $page }}</a>
            @endforeach
            @if($suppliers->hasMorePages())<a href="{{ $suppliers->nextPageUrl() }}" class="page-btn">›</a>@else<span class="page-btn disabled">›</span>@endif
        </div>
    </div>
    @endif
</div>

{{-- Modal Tambah --}}
<div class="modal-overlay" id="modal-tambah">
    <div class="modal-box">
        <div class="modal-header">
            <span class="modal-title">➕ Tambah Supplier</span>
            <button class="modal-close" onclick="closeModal('modal-tambah')">✕</button>
        </div>
        <form method="POST" action="{{ route('supplier.store') }}">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Supplier *</label>
                    <input type="text" name="supplier" class="form-control @error('supplier') is-invalid @enderror"
                           value="{{ old('supplier') }}" placeholder="Nama perusahaan/supplier" required>
                    @error('supplier')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Kontak</label>
                        <input type="text" name="kontak" class="form-control" value="{{ old('kontak') }}" placeholder="No. HP / Telp">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="email@supplier.com">
                    </div>
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat lengkap">{{ old('alamat') }}</textarea>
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
            <span class="modal-title">✏️ Edit Supplier</span>
            <button class="modal-close" onclick="closeModal('modal-edit')">✕</button>
        </div>
        <form method="POST" id="form-edit-supplier">
            @csrf @method('PUT')
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Supplier *</label>
                    <input type="text" name="supplier" class="form-control" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Kontak</label>
                        <input type="text" name="kontak" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-edit')">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openEditSupplier(id, supplier, kontak, email, alamat) {
    const form = document.getElementById('form-edit-supplier');
    form.action = `/supplier/${id}`;
    form.querySelector('[name="supplier"]').value = supplier;
    form.querySelector('[name="kontak"]').value = kontak;
    form.querySelector('[name="email"]').value = email;
    form.querySelector('[name="alamat"]').value = alamat;
    openModal('modal-edit');
}
</script>
@endpush
