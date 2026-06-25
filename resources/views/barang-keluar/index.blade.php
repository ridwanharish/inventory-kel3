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
                    <select name="customer_id" class="form-control @error('customer_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Customer --</option>
                        @foreach($customers as $c)
                        <option value="{{ $c->id }}" {{ old('customer_id') == $c->id ? 'selected' : '' }}>
                            {{ $c->customer }}
                        </option>
                        @endforeach
                    </select>
                    @error('customer_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-tambah')">Batal</button>
                <button type="submit" class="btn btn-warning"><i class="bi bi-save"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>

@if($errors->any() || session('error'))
<script>document.addEventListener('DOMContentLoaded', () => openModal('modal-tambah'));</script>
@endif
@endsection
