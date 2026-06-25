@extends('layouts.app')
@section('title', 'Data Barang')

@section('content')
<div class="page-header">
    <div class="page-title">📦 Data Barang</div>
    <button class="btn btn-primary" onclick="openModal('modal-tambah')">
        <i class="bi bi-plus-lg"></i> Tambah Barang
    </button>
</div>

<div class="card">
    <div class="table-controls">
        <div class="entries-info">Menampilkan <strong>{{ $barangs->count() }}</strong> dari <strong>{{ $barangs->total() }}</strong> data</div>
        <form method="GET" action="{{ route('barang.index') }}" class="table-search">
            <label>Cari:</label>
            <input type="text" name="search" value="{{ $search }}" placeholder="Nama / Kode barang...">
            <button class="btn btn-secondary btn-sm" type="submit"><i class="bi bi-search"></i></button>
            @if($search)<a href="{{ route('barang.index') }}" class="btn btn-secondary btn-sm">✕</a>@endif
        </form>
    </div>

    <div style="overflow-x:auto;">
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Jenis</th>
                <th>Satuan</th>
                <th>Stok</th>
                <th>Stok Min</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($barangs as $i => $b)
            <tr>
                <td style="color:var(--text-muted);">{{ $barangs->firstItem() + $i }}</td>
                <td><code>{{ $b->kode_barang }}</code></td>
                <td>
                    <div style="font-weight:600;">{{ $b->nama_barang }}</div>
                    @if($b->deskripsi)<div style="font-size:11.5px;color:var(--text-muted);">{{ $b->deskripsi }}</div>@endif
                </td>
                <td>{{ $b->jenis?->jenis_barang ?? '-' }}</td>
                <td>{{ $b->satuan?->satuan ?? '-' }}</td>
                <td style="font-weight:700;font-size:15px;color:{{ $b->stok <= 0 ? 'var(--danger)' : ($b->stok < $b->stok_minimum ? 'var(--warning)' : 'var(--success)') }}">
                    {{ $b->stok }}
                </td>
                <td style="color:var(--text-muted);">{{ $b->stok_minimum }}</td>
                <td><span class="badge {{ $b->badgeStok() }}">{{ $b->statusStok() }}</span></td>
                <td>
                    <div class="flex gap-2">
                        <button class="btn btn-warning btn-sm btn-icon" title="Edit"
                            onclick="openEditModal('modal-edit', {
                                id: {{ $b->id }},
                                kode_barang: '{{ addslashes($b->kode_barang) }}',
                                nama_barang: '{{ addslashes($b->nama_barang) }}',
                                deskripsi: '{{ addslashes($b->deskripsi) }}',
                                stok: {{ $b->stok }},
                                stok_minimum: {{ $b->stok_minimum }},
                                jenis_id: '{{ $b->jenis_id }}',
                                satuan_id: '{{ $b->satuan_id }}'
                            })">
                            <i class="bi bi-pencil-fill"></i>
                        </button>
                        <form id="del-{{ $b->id }}" action="{{ route('barang.destroy', $b) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="button" class="btn btn-danger btn-sm btn-icon" title="Hapus"
                                onclick="confirmDelete('del-{{ $b->id }}', 'Hapus barang {{ addslashes($b->nama_barang) }}?')">
                                <i class="bi bi-trash3-fill"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="9" class="text-center" style="padding:32px;color:var(--text-muted);">Belum ada data barang.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>

    {{-- Pagination --}}
    @if($barangs->hasPages())
    <div class="table-footer">
        <span>Halaman {{ $barangs->currentPage() }} dari {{ $barangs->lastPage() }}</span>
        <div class="pagination">
            @if($barangs->onFirstPage())
                <span class="page-btn disabled">‹</span>
            @else
                <a href="{{ $barangs->previousPageUrl() }}" class="page-btn">‹</a>
            @endif
            @foreach($barangs->getUrlRange(1, $barangs->lastPage()) as $page => $url)
                <a href="{{ $url }}" class="page-btn {{ $page == $barangs->currentPage() ? 'active' : '' }}">{{ $page }}</a>
            @endforeach
            @if($barangs->hasMorePages())
                <a href="{{ $barangs->nextPageUrl() }}" class="page-btn">›</a>
            @else
                <span class="page-btn disabled">›</span>
            @endif
        </div>
    </div>
    @endif
</div>

{{-- Modal Tambah --}}
<div class="modal-overlay" id="modal-tambah">
    <div class="modal-box">
        <div class="modal-header">
            <span class="modal-title">➕ Tambah Barang</span>
            <button class="modal-close" onclick="closeModal('modal-tambah')">✕</button>
        </div>
        <form method="POST" action="{{ route('barang.store') }}">
            @csrf
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label>Kode Barang *</label>
                        <input type="text" name="kode_barang" class="form-control @error('kode_barang') is-invalid @enderror"
                               value="{{ old('kode_barang') }}" placeholder="MBG-xxxxx" required>
                        @error('kode_barang')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label>Nama Barang *</label>
                        <input type="text" name="nama_barang" class="form-control @error('nama_barang') is-invalid @enderror"
                               value="{{ old('nama_barang') }}" placeholder="Nama barang" required>
                        @error('nama_barang')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <input type="text" name="deskripsi" class="form-control" value="{{ old('deskripsi') }}" placeholder="Opsional">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Jenis Barang</label>
                        <select name="jenis_id" class="form-control">
                            <option value="">-- Pilih Jenis --</option>
                            @foreach($jenisList as $j)
                            <option value="{{ $j->id }}" {{ old('jenis_id') == $j->id ? 'selected' : '' }}>
                                {{ $j->jenis_barang }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Satuan</label>
                        <select name="satuan_id" class="form-control">
                            <option value="">-- Pilih Satuan --</option>
                            @foreach($satuanList as $s)
                            <option value="{{ $s->id }}" {{ old('satuan_id') == $s->id ? 'selected' : '' }}>
                                {{ $s->satuan }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Stok Awal *</label>
                        <input type="number" name="stok" class="form-control" value="{{ old('stok', 0) }}" min="0" required>
                    </div>
                    <div class="form-group">
                        <label>Stok Minimum *</label>
                        <input type="number" name="stok_minimum" class="form-control" value="{{ old('stok_minimum', 10) }}" min="0" required>
                    </div>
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
            <span class="modal-title">✏️ Edit Barang</span>
            <button class="modal-close" onclick="closeModal('modal-edit')">✕</button>
        </div>
        <form method="POST" id="form-edit-barang">
            @csrf @method('PUT')
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label>Kode Barang *</label>
                        <input type="text" name="kode_barang" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Barang *</label>
                        <input type="text" name="nama_barang" class="form-control" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <input type="text" name="deskripsi" class="form-control">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Jenis Barang</label>
                        <select name="jenis_id" class="form-control">
                            <option value="">-- Pilih Jenis --</option>
                            @foreach($jenisList as $j)
                            <option value="{{ $j->id }}">{{ $j->jenis_barang }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Satuan</label>
                        <select name="satuan_id" class="form-control">
                            <option value="">-- Pilih Satuan --</option>
                            @foreach($satuanList as $s)
                            <option value="{{ $s->id }}">{{ $s->satuan }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Stok *</label>
                        <input type="number" name="stok" class="form-control" min="0" required>
                    </div>
                    <div class="form-group">
                        <label>Stok Minimum *</label>
                        <input type="number" name="stok_minimum" class="form-control" min="0" required>
                    </div>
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
function openEditModal(modalId, data) {
    const modal = document.getElementById(modalId);
    const form  = document.getElementById('form-edit-barang');
    form.action = `/barang/${data.id}`;
    Object.keys(data).forEach(k => {
        const el = form.querySelector(`[name="${k}"]`);
        if (el) el.value = data[k];
    });
    modal.classList.add('open');
}
</script>
@endpush
