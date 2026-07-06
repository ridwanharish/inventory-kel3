@extends('layouts.app')
@section('title', 'Barang Keluar')

@section('content')
<div class="page-header">
    <div class="page-title">⬆️ Barang Keluar</div>
    <button class="btn btn-warning" onclick="openModal('modal-tambah')">
        <i class="bi bi-plus-lg"></i> Tambah Barang Keluar
    </button>
</div>

<div class="card">
    <div class="table-controls">
        <div class="entries-info">Total <strong>{{ $transaksi->total() }}</strong> transaksi</div>
        <form method="GET" action="{{ route('barang-keluar.index') }}" class="table-search">
            <label>Cari:</label>
            <input type="text" name="search" value="{{ $search }}" placeholder="Kode / nama barang...">
            <button class="btn btn-secondary btn-sm" type="submit"><i class="bi bi-search"></i></button>
            @if($search)<a href="{{ route('barang-keluar.index') }}" class="btn btn-secondary btn-sm">✕</a>@endif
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
                <th>Customer</th>
                <th>Diinput Oleh</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksi as $i => $t)
            <tr>
                <td style="color:var(--text-muted);">{{ $transaksi->firstItem() + $i }}</td>
                <td><code>{{ $t->kode_transaksi }}</code></td>
                <td>{{ $t->tanggal_keluar->format('d M Y') }}</td>
                <td style="font-weight:600;">{{ $t->nama_barang }}</td>
                <td><span style="color:var(--danger);font-weight:700;font-size:15px;">-{{ $t->jumlah_keluar }}</span></td>
                <td>{{ $t->customer?->customer ?? '-' }}</td>
                <td style="color:var(--text-muted);font-size:12px;">{{ $t->user?->name ?? '-' }}</td>
                <td>
                    <form id="del-keluar-{{ $t->id }}" action="{{ route('barang-keluar.destroy', $t) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="button" class="btn btn-danger btn-sm btn-icon" title="Hapus"
                            onclick="confirmDelete('del-keluar-{{ $t->id }}', 'Hapus transaksi ini? Stok barang akan dikembalikan.')">
                            <i class="bi bi-trash3-fill"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" class="text-center" style="padding:32px;color:var(--text-muted);">Belum ada transaksi barang keluar.</td></tr>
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
            <span class="modal-title">➕ Tambah Barang Keluar</span>
            <button class="modal-close" onclick="closeModal('modal-tambah')">✕</button>
        </div>
        <form method="POST" action="{{ route('barang-keluar.store') }}">
            @csrf
            <div class="modal-body">
                <div style="background:#fef3c7;border-radius:8px;padding:10px 14px;margin-bottom:16px;font-size:12.5px;color:#92400e;">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    Stok barang akan <strong>berkurang</strong> sesuai jumlah keluar.
                    Sistem akan memvalidasi stok mencukupi.
                </div>
                <div class="form-group">
                    <label>Barang *</label>
                    <select name="barang_id" class="form-control @error('barang_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach($barangs as $b)
                        <option value="{{ $b->id }}" {{ old('barang_id') == $b->id ? 'selected' : '' }}
                            {{ $b->stok <= 0 ? 'disabled' : '' }}>
                            {{ $b->nama_barang }} (Stok: {{ $b->stok }}){{ $b->stok <= 0 ? ' — Habis' : '' }}
                        </option>
                        @endforeach
                    </select>
                    @error('barang_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Jumlah Keluar *</label>
                        <input type="number" name="jumlah_keluar" class="form-control @error('jumlah_keluar') is-invalid @enderror"
                               value="{{ old('jumlah_keluar') }}" min="1" placeholder="0" required>
                        @error('jumlah_keluar')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label>Tanggal Keluar *</label>
                        <input type="date" name="tanggal_keluar" class="form-control"
                               value="{{ old('tanggal_keluar', now()->format('Y-m-d')) }}" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Customer *</label>
                    <div style="display: flex; gap: 8px;">
                        <select name="customer_id" id="select-customer" class="form-control @error('customer_id') is-invalid @enderror" style="flex: 1;" required>
                            <option value="">-- Pilih Customer --</option>
                            @foreach($customers as $c)
                            <option value="{{ $c->id }}" {{ old('customer_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->customer }}
                            </option>
                            @endforeach
                        </select>
                        <button type="button" class="btn btn-secondary btn-icon" style="padding: 9px 12px;" onclick="openQuickAddModal('customer')" title="Tambah Customer Baru">
                            <i class="bi bi-plus-lg"></i>
                        </button>
                    </div>
                    @error('customer_id')<span class="invalid-feedback" style="display:block;">{{ $message }}</span>@enderror
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-tambah')">Batal</button>
                <button type="submit" class="btn btn-warning"><i class="bi bi-save"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Quick Add Customer --}}
<div class="modal-overlay" id="modal-quick-customer" style="z-index: 9500;" onclick="closeQuickAddModal('customer')">
    <div class="modal-box" style="max-width: 420px; margin-top: 10vh;" onclick="event.stopPropagation()">
        <div class="modal-header">
            <span class="modal-title">➕ Tambah Customer Baru</span>
            <button type="button" class="modal-close" onclick="closeQuickAddModal('customer')">✕</button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label>Nama Customer *</label>
                <input type="text" id="quick-input-customer" class="form-control" placeholder="Nama Customer / Toko" required>
                <span class="invalid-feedback" id="quick-error-customer" style="display:none;"></span>
            </div>
            <div class="form-group">
                <label>Kontak / Telp</label>
                <input type="text" id="quick-input-kontak" class="form-control" placeholder="Contoh: 0812xxxxxxxx">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" id="quick-input-email" class="form-control" placeholder="Contoh: customer@mail.com">
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea id="quick-input-alamat" class="form-control" rows="2" placeholder="Alamat lengkap..."></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeQuickAddModal('customer')">Batal</button>
            <button type="button" class="btn btn-warning" onclick="submitQuickAdd('customer')"><i class="bi bi-save"></i> Simpan</button>
        </div>
    </div>
</div>

@if($errors->any() || session('error'))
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
        errorSpan.textContent = 'Nama customer wajib diisi.';
        errorSpan.style.display = 'block';
        return;
    }
    
    const kontak = document.getElementById('quick-input-kontak').value.trim();
    const email = document.getElementById('quick-input-email').value.trim();
    const alamat = document.getElementById('quick-input-alamat').value.trim();
    
    fetch('{{ route("customer.store") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            customer: val,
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
            const select = document.getElementById('select-customer');
            const optVal = result.data.id;
            const optText = result.data.customer;
            
            const newOpt = new Option(optText, optVal, true, true);
            select.add(newOpt);
            
            closeQuickAddModal('customer');
            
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
