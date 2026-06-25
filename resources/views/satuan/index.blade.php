@extends('layouts.app')
@section('title', 'Satuan Barang')

@section('content')
<div class="page-header">
    <div class="page-title">📏 Satuan Barang</div>
    <button class="btn btn-primary" onclick="openModal('modal-tambah')">
        <i class="bi bi-plus-lg"></i> Tambah Satuan
    </button>
</div>

<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Satuan</th>
                <th>Ditambahkan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($satuans as $i => $s)
            <tr>
                <td style="color:var(--text-muted);">{{ $satuans->firstItem() + $i }}</td>
                <td style="font-weight:600;">{{ $s->satuan }}</td>
                <td style="color:var(--text-muted);font-size:12px;">{{ $s->created_at->format('d M Y') }}</td>
                <td>
                    <div class="flex gap-2">
                        <button class="btn btn-warning btn-sm btn-icon" title="Edit"
                            onclick="openEditSatuan({{ $s->id }}, '{{ addslashes($s->satuan) }}')">
                            <i class="bi bi-pencil-fill"></i>
                        </button>
                        <form id="del-satuan-{{ $s->id }}" action="{{ route('satuan.destroy', $s) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="button" class="btn btn-danger btn-sm btn-icon" title="Hapus"
                                onclick="confirmDelete('del-satuan-{{ $s->id }}', 'Hapus satuan {{ addslashes($s->satuan) }}?')">
                                <i class="bi bi-trash3-fill"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="text-center" style="padding:32px;color:var(--text-muted);">Belum ada data satuan.</td></tr>
            @endforelse
        </tbody>
    </table>

    @if($satuans->hasPages())
    <div class="table-footer">
        <span>Halaman {{ $satuans->currentPage() }} dari {{ $satuans->lastPage() }}</span>
        <div class="pagination">
            @if(!$satuans->onFirstPage())<a href="{{ $satuans->previousPageUrl() }}" class="page-btn">‹</a>@else<span class="page-btn disabled">‹</span>@endif
            @foreach($satuans->getUrlRange(1, $satuans->lastPage()) as $page => $url)
                <a href="{{ $url }}" class="page-btn {{ $page == $satuans->currentPage() ? 'active' : '' }}">{{ $page }}</a>
            @endforeach
            @if($satuans->hasMorePages())<a href="{{ $satuans->nextPageUrl() }}" class="page-btn">›</a>@else<span class="page-btn disabled">›</span>@endif
        </div>
    </div>
    @endif
</div>

{{-- Modal Tambah --}}
<div class="modal-overlay" id="modal-tambah">
    <div class="modal-box" style="max-width:400px;">
        <div class="modal-header">
            <span class="modal-title">➕ Tambah Satuan</span>
            <button class="modal-close" onclick="closeModal('modal-tambah')">✕</button>
        </div>
        <form method="POST" action="{{ route('satuan.store') }}">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Satuan *</label>
                    <input type="text" name="satuan" class="form-control @error('satuan') is-invalid @enderror"
                           value="{{ old('satuan') }}" placeholder="cth: Kg, Liter, Pcs..." required>
                    @error('satuan')<span class="invalid-feedback">{{ $message }}</span>@enderror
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
            <span class="modal-title">✏️ Edit Satuan</span>
            <button class="modal-close" onclick="closeModal('modal-edit')">✕</button>
        </div>
        <form method="POST" id="form-edit-satuan">
            @csrf @method('PUT')
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Satuan *</label>
                    <input type="text" name="satuan" class="form-control" required>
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
function openEditSatuan(id, satuan) {
    const form = document.getElementById('form-edit-satuan');
    form.action = `/satuan/${id}`;
    form.querySelector('[name="satuan"]').value = satuan;
    openModal('modal-edit');
}
</script>
@endpush
