@extends('layouts.app')
@section('title', 'Jenis Barang')

@section('content')
<div class="page-header">
    <div class="page-title">🏷️ Jenis Barang</div>
    <button class="btn btn-primary" onclick="openModal('modal-tambah')">
        <i class="bi bi-plus-lg"></i> Tambah Jenis
    </button>
</div>

<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Jenis Barang</th>
                <th>Ditambahkan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($jenis as $i => $j)
            <tr>
                <td style="color:var(--text-muted);">{{ $jenis->firstItem() + $i }}</td>
                <td style="font-weight:600;">{{ $j->jenis_barang }}</td>
                <td style="color:var(--text-muted);font-size:12px;">{{ $j->created_at->format('d M Y') }}</td>
                <td>
                    <div class="flex gap-2">
                        <button class="btn btn-warning btn-sm btn-icon" title="Edit"
                            onclick="openEditJenis({{ $j->id }}, '{{ addslashes($j->jenis_barang) }}')">
                            <i class="bi bi-pencil-fill"></i>
                        </button>
                        <form id="del-jenis-{{ $j->id }}" action="{{ route('jenis.destroy', $j) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="button" class="btn btn-danger btn-sm btn-icon" title="Hapus"
                                onclick="confirmDelete('del-jenis-{{ $j->id }}', 'Hapus jenis {{ addslashes($j->jenis_barang) }}?')">
                                <i class="bi bi-trash3-fill"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="text-center" style="padding:32px;color:var(--text-muted);">Belum ada data jenis barang.</td></tr>
            @endforelse
        </tbody>
    </table>

    @if($jenis->hasPages())
    <div class="table-footer">
        <span>Halaman {{ $jenis->currentPage() }} dari {{ $jenis->lastPage() }}</span>
        <div class="pagination">
            @if(!$jenis->onFirstPage())<a href="{{ $jenis->previousPageUrl() }}" class="page-btn">‹</a>@else<span class="page-btn disabled">‹</span>@endif
            @foreach($jenis->getUrlRange(1, $jenis->lastPage()) as $page => $url)
                <a href="{{ $url }}" class="page-btn {{ $page == $jenis->currentPage() ? 'active' : '' }}">{{ $page }}</a>
            @endforeach
            @if($jenis->hasMorePages())<a href="{{ $jenis->nextPageUrl() }}" class="page-btn">›</a>@else<span class="page-btn disabled">›</span>@endif
        </div>
    </div>
    @endif
</div>

{{-- Modal Tambah --}}
<div class="modal-overlay" id="modal-tambah">
    <div class="modal-box" style="max-width:400px;">
        <div class="modal-header">
            <span class="modal-title">➕ Tambah Jenis Barang</span>
            <button class="modal-close" onclick="closeModal('modal-tambah')">✕</button>
        </div>
        <form method="POST" action="{{ route('jenis.store') }}">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Jenis Barang *</label>
                    <input type="text" name="jenis_barang" class="form-control @error('jenis_barang') is-invalid @enderror"
                           value="{{ old('jenis_barang') }}" placeholder="cth: Sembako, Minuman..." required>
                    @error('jenis_barang')<span class="invalid-feedback">{{ $message }}</span>@enderror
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
    <div class="modal-box" style="max-width:400px;">
        <div class="modal-header">
            <span class="modal-title">✏️ Edit Jenis Barang</span>
            <button class="modal-close" onclick="closeModal('modal-edit')">✕</button>
        </div>
        <form method="POST" id="form-edit-jenis">
            @csrf @method('PUT')
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Jenis Barang *</label>
                    <input type="text" name="jenis_barang" class="form-control" required>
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
function openEditJenis(id, nama) {
    const form = document.getElementById('form-edit-jenis');
    form.action = `/jenis/${id}`;
    form.querySelector('[name="jenis_barang"]').value = nama;
    openModal('modal-edit');
}
</script>
@endpush
