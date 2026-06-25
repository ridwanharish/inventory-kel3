@extends('layouts.app')
@section('title', 'Data Customer')

@section('content')
<div class="page-header">
    <div class="page-title">👥 Data Customer</div>
    <button class="btn btn-primary" onclick="openModal('modal-tambah')">
        <i class="bi bi-plus-lg"></i> Tambah Customer
    </button>
</div>

<div class="card">
    <div class="table-controls">
        <div class="entries-info">Total <strong>{{ $customers->total() }}</strong> customer</div>
        <form method="GET" action="{{ route('customer.index') }}" class="table-search">
            <label>Cari:</label>
            <input type="text" name="search" value="{{ $search }}" placeholder="Nama customer...">
            <button class="btn btn-secondary btn-sm" type="submit"><i class="bi bi-search"></i></button>
            @if($search)<a href="{{ route('customer.index') }}" class="btn btn-secondary btn-sm">✕</a>@endif
        </form>
    </div>

    <div style="overflow-x:auto;">
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Customer</th>
                <th>Kontak</th>
                <th>Email</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($customers as $i => $c)
            <tr>
                <td style="color:var(--text-muted);">{{ $customers->firstItem() + $i }}</td>
                <td style="font-weight:600;">{{ $c->customer }}</td>
                <td>{{ $c->kontak ?? '-' }}</td>
                <td>{{ $c->email ?? '-' }}</td>
                <td style="max-width:180px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $c->alamat ?? '-' }}</td>
                <td>
                    <div class="flex gap-2">
                        <button class="btn btn-warning btn-sm btn-icon" title="Edit"
                            onclick="openEditCustomer({{ $c->id }}, '{{ addslashes($c->customer) }}', '{{ addslashes($c->kontak) }}', '{{ addslashes($c->email) }}', '{{ addslashes($c->alamat) }}')">
                            <i class="bi bi-pencil-fill"></i>
                        </button>
                        <form id="del-cus-{{ $c->id }}" action="{{ route('customer.destroy', $c) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="button" class="btn btn-danger btn-sm btn-icon" title="Hapus"
                                onclick="confirmDelete('del-cus-{{ $c->id }}', 'Hapus customer {{ addslashes($c->customer) }}?')">
                                <i class="bi bi-trash3-fill"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center" style="padding:32px;color:var(--text-muted);">Belum ada data customer.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>

    @if($customers->hasPages())
    <div class="table-footer">
        <span>Halaman {{ $customers->currentPage() }} dari {{ $customers->lastPage() }}</span>
        <div class="pagination">
            @if(!$customers->onFirstPage())<a href="{{ $customers->previousPageUrl() }}" class="page-btn">‹</a>@else<span class="page-btn disabled">‹</span>@endif
            @foreach($customers->getUrlRange(1, $customers->lastPage()) as $page => $url)
                <a href="{{ $url }}" class="page-btn {{ $page == $customers->currentPage() ? 'active' : '' }}">{{ $page }}</a>
            @endforeach
            @if($customers->hasMorePages())<a href="{{ $customers->nextPageUrl() }}" class="page-btn">›</a>@else<span class="page-btn disabled">›</span>@endif
        </div>
    </div>
    @endif
</div>

{{-- Modal Tambah --}}
<div class="modal-overlay" id="modal-tambah">
    <div class="modal-box">
        <div class="modal-header">
            <span class="modal-title">➕ Tambah Customer</span>
            <button class="modal-close" onclick="closeModal('modal-tambah')">✕</button>
        </div>
        <form method="POST" action="{{ route('customer.store') }}">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Customer *</label>
                    <input type="text" name="customer" class="form-control @error('customer') is-invalid @enderror"
                           value="{{ old('customer') }}" placeholder="Nama customer" required>
                    @error('customer')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Kontak</label>
                        <input type="text" name="kontak" class="form-control" value="{{ old('kontak') }}" placeholder="No. HP / Telp">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="email@customer.com">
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
            <span class="modal-title">✏️ Edit Customer</span>
            <button class="modal-close" onclick="closeModal('modal-edit')">✕</button>
        </div>
        <form method="POST" id="form-edit-customer">
            @csrf @method('PUT')
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Customer *</label>
                    <input type="text" name="customer" class="form-control" required>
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
function openEditCustomer(id, customer, kontak, email, alamat) {
    const form = document.getElementById('form-edit-customer');
    form.action = `/customer/${id}`;
    form.querySelector('[name="customer"]').value = customer;
    form.querySelector('[name="kontak"]').value = kontak;
    form.querySelector('[name="email"]').value = email;
    form.querySelector('[name="alamat"]').value = alamat;
    openModal('modal-edit');
}
</script>
@endpush
