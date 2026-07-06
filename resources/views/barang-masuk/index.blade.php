@extends('layouts.app')
@section('title', 'Barang Masuk')

@section('content')
<div class="page-header">
    <div class="page-title">⬇️ Barang Masuk</div>
    <button class="btn btn-success" onclick="openModal('modal-tambah')">
        <i class="bi bi-plus-lg"></i> Tambah Barang Masuk
    </button>
</div>

<div class="card">
    <div class="table-controls">
        <div class="entries-info">Total <strong>{{ $transaksi->total() }}</strong> transaksi</div>
        <form method="GET" action="{{ route('barang-masuk.index') }}" class="table-search">
            <label>Cari:</label>
            <input type="text" name="search" value="{{ $search }}" placeholder="Kode / nama barang...">
            <button class="btn btn-secondary btn-sm" type="submit"><i class="bi bi-search"></i></button>
            @if($search)<a href="{{ route('barang-masuk.index') }}" class="btn btn-secondary btn-sm">✕</a>@endif
        </form>
    </div>

    <div style="overflow-x:auto;">
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Kode Transaksi</th>
                <th>Tanggal</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Supplier</th>
                <th>Diinput Oleh</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksi as $i => $t)
            <tr>
                <td style="color:var(--text-muted);">{{ $transaksi->firstItem() + $i }}</td>
                <td><code>{{ $t->kode_transaksi }}</code></td>
                <td>{{ $t->tanggal_masuk->format('d M Y') }}</td>
                <td style="font-weight:600;">{{ $t->nama_barang }}</td>
                <td><span style="color:var(--success);font-weight:700;font-size:15px;">+{{ $t->jumlah_masuk }}</span></td>
                <td>
                    @if($t->supplier)
                        {{ $t->supplier->supplier }}
                    @else
                        <span class="badge badge-secondary">Stok Awal</span>
                    @endif
                </td>
                <td style="color:var(--text-muted);font-size:12px;">{{ $t->user?->name ?? '-' }}</td>
                <td>
                    <form id="del-masuk-{{ $t->id }}" action="{{ route('barang-masuk.destroy', $t) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="button" class="btn btn-danger btn-sm btn-icon" title="Hapus"
                            onclick="confirmDelete('del-masuk-{{ $t->id }}', 'Hapus transaksi ini? Stok barang akan dikembalikan.')">
                            <i class="bi bi-trash3-fill"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" class="text-center" style="padding:32px;color:var(--text-muted);">Belum ada transaksi barang masuk.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>

    @if($transaksi->hasPages())
    <div class="table-footer">
        <span>Halaman {{ $transaksi->currentPage() }} dari {{ $transaksi->lastPage() }}</span>
        <div class="pagination">
            @if(!$transaksi->onFirstPage())<a href="{{ $transaksi->previousPageUrl() }}" class="page-btn">‹</a>@else<span class="page-btn disabled">‹</span>@endif
            @foreach($transaksi->getUrlRange(1, $transaksi->lastPage()) as $page => $url)
                <a href="{{ $url }}" class="page-btn {{ $page == $transaksi->currentPage() ? 'active' : '' }}">{{ $page }}</a>
            @endforeach
            @if($transaksi->hasMorePages())<a href="{{ $transaksi->nextPageUrl() }}" class="page-btn">›</a>@else<span class="page-btn disabled">›</span>@endif
        </div>
    </div>
    @endif
</div>

{{-- Modal Tambah --}}
<div class="modal-overlay" id="modal-tambah">
    <div class="modal-box">
        <div class="modal-header">
            <span class="modal-title">➕ Tambah Barang Masuk</span>
            <button class="modal-close" onclick="closeModal('modal-tambah')">✕</button>
        </div>
        <form method="POST" action="{{ route('barang-masuk.store') }}">
            @csrf
            <div class="modal-body">
                <div style="background:#d1fae5;border-radius:8px;padding:10px 14px;margin-bottom:16px;font-size:12.5px;color:#065f46;">
                    <i class="bi bi-info-circle-fill"></i>
                    Stok barang akan <strong>bertambah</strong> sesuai jumlah yang diinput.
                    Kode transaksi dibuat otomatis.
                </div>
                <div class="form-group">
                    <label>Barang *</label>
                    <select name="barang_id" class="form-control @error('barang_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach($barangs as $b)
                        <option value="{{ $b->id }}" {{ old('barang_id') == $b->id ? 'selected' : '' }}>
                            {{ $b->nama_barang }} (Stok: {{ $b->stok }})
                        </option>
                        @endforeach
                    </select>
                    @error('barang_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Jumlah Masuk *</label>
                        <input type="number" name="jumlah_masuk" class="form-control @error('jumlah_masuk') is-invalid @enderror"
                               value="{{ old('jumlah_masuk') }}" min="1" placeholder="0" required>
                        @error('jumlah_masuk')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label>Tanggal Masuk *</label>
                        <input type="date" name="tanggal_masuk" class="form-control"
                               value="{{ old('tanggal_masuk', now()->format('Y-m-d')) }}" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Supplier *</label>
                    <div style="display: flex; gap: 8px;">
                        <select name="supplier_id" id="select-supplier" class="form-control @error('supplier_id') is-invalid @enderror" style="flex: 1;" required>
                            <option value="">-- Pilih Supplier --</option>
                            @foreach($suppliers as $s)
                            <option value="{{ $s->id }}" {{ old('supplier_id') == $s->id ? 'selected' : '' }}>
                                {{ $s->supplier }}
                            </option>
                            @endforeach
                        </select>
                        <button type="button" class="btn btn-secondary btn-icon" style="padding: 9px 12px;" onclick="openQuickAddModal('supplier')" title="Tambah Supplier Baru">
                            <i class="bi bi-plus-lg"></i>
                        </button>
                    </div>
                    @error('supplier_id')<span class="invalid-feedback" style="display:block;">{{ $message }}</span>@enderror
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-tambah')">Batal</button>
                <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Quick Add Supplier --}}
<div class="modal-overlay" id="modal-quick-supplier" style="z-index: 9500;" onclick="closeQuickAddModal('supplier')">
    <div class="modal-box" style="max-width: 420px; margin-top: 10vh;" onclick="event.stopPropagation()">
        <div class="modal-header">
            <span class="modal-title">➕ Tambah Supplier Baru</span>
            <button type="button" class="modal-close" onclick="closeQuickAddModal('supplier')">✕</button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label>Nama Supplier *</label>
                <input type="text" id="quick-input-supplier" class="form-control" placeholder="Nama Supplier / Toko" required>
                <span class="invalid-feedback" id="quick-error-supplier" style="display:none;"></span>
            </div>
            <div class="form-group">
                <label>Kontak / Telp</label>
                <input type="text" id="quick-input-kontak" class="form-control" placeholder="Contoh: 0812xxxxxxxx">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" id="quick-input-email" class="form-control" placeholder="Contoh: supplier@mail.com">
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea id="quick-input-alamat" class="form-control" rows="2" placeholder="Alamat lengkap..."></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeQuickAddModal('supplier')">Batal</button>
            <button type="button" class="btn btn-success" onclick="submitQuickAdd('supplier')"><i class="bi bi-save"></i> Simpan</button>
        </div>
    </div>
</div>

@if($errors->any())
<script>document.addEventListener('DOMContentLoaded', () => openModal('modal-tambah'));</script>
@endif
@endsection

@push('scripts')
<script>
function openQuickAddModal(type) {
    const modal = document.getElementById(`modal-quick-${type}`);
    const input = document.getElementById(`quick-input-${type}`);
    const errorSpan = document.getElementById(`quick-error-${type}`);
    
    input.value = '';
    input.classList.remove('is-invalid');
    errorSpan.textContent = '';
    errorSpan.style.display = 'none';
    
    // Clear other fields
    const kontak = document.getElementById('quick-input-kontak');
    const email = document.getElementById('quick-input-email');
    const alamat = document.getElementById('quick-input-alamat');
    if (kontak) kontak.value = '';
    if (email) email.value = '';
    if (alamat) alamat.value = '';
    
    modal.classList.add('open');
}

function closeQuickAddModal(type) {
    const modal = document.getElementById(`modal-quick-${type}`);
    modal.classList.remove('open');
}

function submitQuickAdd(type) {
    const input = document.getElementById(`quick-input-${type}`);
    const errorSpan = document.getElementById(`quick-error-${type}`);
    const val = input.value.trim();
    
    if (!val) {
        input.classList.add('is-invalid');
        errorSpan.textContent = 'Nama supplier wajib diisi.';
        errorSpan.style.display = 'block';
        return;
    }
    
    const kontak = document.getElementById('quick-input-kontak').value.trim();
    const email = document.getElementById('quick-input-email').value.trim();
    const alamat = document.getElementById('quick-input-alamat').value.trim();
    
    fetch('{{ route("supplier.store") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            supplier: val,
            kontak: kontak,
            email: email,
            alamat: alamat
        })
    })
    .then(response => {
        if (!response.ok) {
            return response.json().then(err => { throw err; });
        }
        return response.json();
    })
    .then(result => {
        if (result.success) {
            const select = document.getElementById('select-supplier');
            const optVal = result.data.id;
            const optText = result.data.supplier;
            
            const newOpt = new Option(optText, optVal, true, true);
            select.add(newOpt);
            
            closeQuickAddModal('supplier');
            
            if (typeof showToast === 'function') {
                showToast(result.message, 'success');
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        let msg = 'Terjadi kesalahan.';
        if (error.errors) {
            const firstKey = Object.keys(error.errors)[0];
            msg = error.errors[firstKey][0];
        } else if (error.message) {
            msg = error.message;
        }
        input.classList.add('is-invalid');
        errorSpan.textContent = msg;
        errorSpan.style.display = 'block';
    });
}
</script>
@endpush
