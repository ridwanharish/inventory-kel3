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
                <th>Gambar</th>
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
                <td>
                    @if($b->gambar)
                        <img src="{{ asset('storage/' . $b->gambar) }}"
                             alt="{{ $b->nama_barang }}"
                             style="width:72px;height:72px;object-fit:cover;border-radius:10px;cursor:pointer;border:2px solid var(--border);transition:transform 0.15s,box-shadow 0.15s;"
                             onmouseover="this.style.transform='scale(1.08)';this.style.boxShadow='0 4px 16px rgba(0,0,0,0.18)'"
                             onmouseout="this.style.transform='scale(1)';this.style.boxShadow='none'"
                             onclick="showImagePreview('{{ asset('storage/' . $b->gambar) }}', '{{ addslashes($b->nama_barang) }}')">
                    @else
                        <div style="width:72px;height:72px;border-radius:10px;background:#f1f3f5;display:flex;align-items:center;justify-content:center;color:var(--text-muted);font-size:26px;border:2px dashed var(--border);">📦</div>
                    @endif
                </td>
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
                                satuan_id: '{{ $b->satuan_id }}',
                                gambar_url: '{{ $b->gambar ? asset('storage/' . $b->gambar) : '' }}'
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
            <tr><td colspan="10" class="text-center" style="padding:32px;color:var(--text-muted);">Belum ada data barang.</td></tr>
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
        <form method="POST" action="{{ route('barang.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="modal-body">
                {{-- Preview & Upload Gambar --}}
                <div class="form-group">
                    <label>Gambar Barang</label>
                    <div class="image-upload-area" id="upload-area-tambah" onclick="document.getElementById('gambar-tambah').click()">
                        <img id="preview-tambah" src="" alt="" style="display:none;width:100%;height:100%;object-fit:cover;border-radius:10px;">
                        <div id="placeholder-tambah" style="display:flex;flex-direction:column;align-items:center;gap:6px;color:var(--text-muted);">
                            <span style="font-size:36px;">📷</span>
                            <span style="font-size:13px;font-weight:500;">Klik untuk pilih gambar</span>
                            <span style="font-size:11px;">JPG, PNG, WebP • Maks 2MB</span>
                        </div>
                    </div>
                    <input type="file" id="gambar-tambah" name="gambar" accept="image/*" style="display:none;"
                           onchange="previewImage(this, 'preview-tambah', 'placeholder-tambah', 'upload-area-tambah')">
                    @error('gambar')<span class="invalid-feedback" style="display:block;">{{ $message }}</span>@enderror
                </div>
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
                        <div style="display: flex; gap: 8px;">
                            <select name="jenis_id" id="select-jenis" class="form-control" style="flex: 1;">
                                <option value="">-- Pilih Jenis --</option>
                                @foreach($jenisList as $j)
                                <option value="{{ $j->id }}" {{ old('jenis_id') == $j->id ? 'selected' : '' }}>
                                    {{ $j->jenis_barang }}
                                </option>
                                @endforeach
                            </select>
                            <button type="button" class="btn btn-secondary btn-icon" style="padding: 9px 12px;" onclick="openQuickAddModal('jenis')" title="Tambah Jenis Baru">
                                <i class="bi bi-plus-lg"></i>
                            </button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Satuan</label>
                        <div style="display: flex; gap: 8px;">
                            <select name="satuan_id" id="select-satuan" class="form-control" style="flex: 1;">
                                <option value="">-- Pilih Satuan --</option>
                                @foreach($satuanList as $s)
                                <option value="{{ $s->id }}" {{ old('satuan_id') == $s->id ? 'selected' : '' }}>
                                    {{ $s->satuan }}
                                </option>
                                @endforeach
                            </select>
                            <button type="button" class="btn btn-secondary btn-icon" style="padding: 9px 12px;" onclick="openQuickAddModal('satuan')" title="Tambah Satuan Baru">
                                <i class="bi bi-plus-lg"></i>
                            </button>
                        </div>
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
        <form method="POST" id="form-edit-barang" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="modal-body">
                {{-- Preview & Upload Gambar --}}
                <div class="form-group">
                    <label>Gambar Barang</label>
                    <div class="image-upload-area" id="upload-area-edit" onclick="document.getElementById('gambar-edit').click()">
                        <img id="preview-edit" src="" alt="" style="display:none;width:100%;height:100%;object-fit:cover;border-radius:10px;">
                        <div id="placeholder-edit" style="display:flex;flex-direction:column;align-items:center;gap:6px;color:var(--text-muted);">
                            <span style="font-size:36px;">📷</span>
                            <span style="font-size:13px;font-weight:500;">Klik untuk ganti gambar</span>
                            <span style="font-size:11px;">JPG, PNG, WebP • Maks 2MB</span>
                        </div>
                    </div>
                    <input type="file" id="gambar-edit" name="gambar" accept="image/*" style="display:none;"
                           onchange="previewImage(this, 'preview-edit', 'placeholder-edit', 'upload-area-edit')">
                    <div id="hapus-gambar-wrap" style="display:none;margin-top:8px;">
                        <label style="display:flex;align-items:center;gap:8px;font-size:13px;cursor:pointer;color:var(--danger);">
                            <input type="checkbox" name="hapus_gambar" id="hapus_gambar" value="1"
                                   onchange="toggleHapusGambar(this)">
                            Hapus gambar saat ini
                        </label>
                    </div>
                </div>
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
                        <div style="display: flex; gap: 8px;">
                            <select name="jenis_id" id="select-edit-jenis" class="form-control" style="flex: 1;">
                                <option value="">-- Pilih Jenis --</option>
                                @foreach($jenisList as $j)
                                <option value="{{ $j->id }}">{{ $j->jenis_barang }}</option>
                                @endforeach
                            </select>
                            <button type="button" class="btn btn-secondary btn-icon" style="padding: 9px 12px;" onclick="openQuickAddModal('jenis')" title="Tambah Jenis Baru">
                                <i class="bi bi-plus-lg"></i>
                            </button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Satuan</label>
                        <div style="display: flex; gap: 8px;">
                            <select name="satuan_id" id="select-edit-satuan" class="form-control" style="flex: 1;">
                                <option value="">-- Pilih Satuan --</option>
                                @foreach($satuanList as $s)
                                <option value="{{ $s->id }}">{{ $s->satuan }}</option>
                                @endforeach
                            </select>
                            <button type="button" class="btn btn-secondary btn-icon" style="padding: 9px 12px;" onclick="openQuickAddModal('satuan')" title="Tambah Satuan Baru">
                                <i class="bi bi-plus-lg"></i>
                            </button>
                        </div>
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

{{-- Modal Lihat Gambar --}}
<div class="modal-overlay" id="modal-gambar" onclick="closeModal('modal-gambar')">
    <div class="modal-box" style="max-width:480px;text-align:center;" onclick="event.stopPropagation()">
        <div class="modal-header">
            <span class="modal-title" id="modal-gambar-title">Gambar Barang</span>
            <button class="modal-close" onclick="closeModal('modal-gambar')">✕</button>
        </div>
        <div style="padding:16px;">
            <img id="modal-gambar-img" src="" alt="" style="max-width:100%;border-radius:12px;">
        </div>
    </div>
</div>

{{-- Modal Quick Add Jenis --}}
<div class="modal-overlay" id="modal-quick-jenis" style="z-index: 9500;" onclick="closeQuickAddModal('jenis')">
    <div class="modal-box" style="max-width: 400px; margin-top: 10vh;" onclick="event.stopPropagation()">
        <div class="modal-header">
            <span class="modal-title">➕ Tambah Jenis Barang Baru</span>
            <button type="button" class="modal-close" onclick="closeQuickAddModal('jenis')">✕</button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label>Nama Jenis Barang *</label>
                <input type="text" id="quick-input-jenis" class="form-control" placeholder="Contoh: Elektronik">
                <span class="invalid-feedback" id="quick-error-jenis" style="display:none;"></span>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeQuickAddModal('jenis')">Batal</button>
            <button type="button" class="btn btn-primary" onclick="submitQuickAdd('jenis')"><i class="bi bi-save"></i> Simpan</button>
        </div>
    </div>
</div>

{{-- Modal Quick Add Satuan --}}
<div class="modal-overlay" id="modal-quick-satuan" style="z-index: 9500;" onclick="closeQuickAddModal('satuan')">
    <div class="modal-box" style="max-width: 400px; margin-top: 10vh;" onclick="event.stopPropagation()">
        <div class="modal-header">
            <span class="modal-title">➕ Tambah Satuan Baru</span>
            <button type="button" class="modal-close" onclick="closeQuickAddModal('satuan')">✕</button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label>Nama Satuan *</label>
                <input type="text" id="quick-input-satuan" class="form-control" placeholder="Contoh: Pcs, Box, Kg">
                <span class="invalid-feedback" id="quick-error-satuan" style="display:none;"></span>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeQuickAddModal('satuan')">Batal</button>
            <button type="button" class="btn btn-primary" onclick="submitQuickAdd('satuan')"><i class="bi bi-save"></i> Simpan</button>
        </div>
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

    // Reset gambar edit
    const previewEdit    = document.getElementById('preview-edit');
    const placeholderEdit = document.getElementById('placeholder-edit');
    const hapusWrap      = document.getElementById('hapus-gambar-wrap');
    const hapusCheckbox  = document.getElementById('hapus_gambar');
    const fileInput      = document.getElementById('gambar-edit');

    fileInput.value = '';
    hapusCheckbox.checked = false;

    if (data.gambar_url) {
        previewEdit.src = data.gambar_url;
        previewEdit.style.display = 'block';
        placeholderEdit.style.display = 'none';
        hapusWrap.style.display = 'block';
    } else {
        previewEdit.src = '';
        previewEdit.style.display = 'none';
        placeholderEdit.style.display = 'flex';
        hapusWrap.style.display = 'none';
    }

    // Isi field lainnya
    Object.keys(data).forEach(k => {
        if (k === 'gambar_url') return;
        const el = form.querySelector(`[name="${k}"]`);
        if (el) el.value = data[k];
    });

    modal.classList.add('open');
}

function previewImage(input, previewId, placeholderId, areaId) {
    const preview     = document.getElementById(previewId);
    const placeholder = document.getElementById(placeholderId);
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            preview.style.display = 'block';
            placeholder.style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
        // Jika edit, tampilkan wrap hapus dan uncheck hapus
        const hapusWrap = document.getElementById('hapus-gambar-wrap');
        if (hapusWrap) {
            hapusWrap.style.display = 'block';
            document.getElementById('hapus_gambar').checked = false;
        }
    }
}

function toggleHapusGambar(checkbox) {
    const previewEdit     = document.getElementById('preview-edit');
    const placeholderEdit = document.getElementById('placeholder-edit');
    const fileInput       = document.getElementById('gambar-edit');
    if (checkbox.checked) {
        previewEdit.style.display = 'none';
        placeholderEdit.style.display = 'flex';
        fileInput.value = '';
    } else {
        if (previewEdit.src && previewEdit.src !== window.location.href) {
            previewEdit.style.display = 'block';
            placeholderEdit.style.display = 'none';
        }
    }
}

function showImagePreview(url, nama) {
    document.getElementById('modal-gambar-img').src = url;
    document.getElementById('modal-gambar-title').textContent = nama;
    document.getElementById('modal-gambar').classList.add('open');
}

// Quick Add Functions
function openQuickAddModal(type) {
    const modal = document.getElementById(`modal-quick-${type}`);
    const input = document.getElementById(`quick-input-${type}`);
    const errorSpan = document.getElementById(`quick-error-${type}`);
    
    input.value = '';
    input.classList.remove('is-invalid');
    errorSpan.textContent = '';
    errorSpan.style.display = 'none';
    
    modal.classList.add('open');
}

// Menutup modal quick add
function closeQuickAddModal(type) {
    const modal = document.getElementById(`modal-quick-${type}`);
    modal.classList.remove('open');
}

// Mengirim fetch POST request untuk quick add data jenis/satuan
function submitQuickAdd(type) {
    const input = document.getElementById(`quick-input-${type}`);
    const errorSpan = document.getElementById(`quick-error-${type}`);
    const val = input.value.trim();
    
    if (!val) {
        input.classList.add('is-invalid');
        errorSpan.textContent = 'Field wajib diisi.';
        errorSpan.style.display = 'block';
        return;
    }
    
    const url = type === 'jenis' ? '{{ route("jenis.store") }}' : '{{ route("satuan.store") }}';
    const bodyData = type === 'jenis' ? { jenis_barang: val } : { satuan: val };
    
    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify(bodyData)
    })
    .then(response => {
        if (!response.ok) {
            return response.json().then(err => { throw err; });
        }
        return response.json();
    })
    .then(result => {
        if (result.success) {
            // Dapatkan select elements untuk add dan edit modal
            const selectAddId = type === 'jenis' ? 'select-jenis' : 'select-satuan';
            const selectEditId = type === 'jenis' ? 'select-edit-jenis' : 'select-edit-satuan';
            
            const selectAdd = document.getElementById(selectAddId);
            const selectEdit = document.getElementById(selectEditId);
            
            const optVal = result.data.id;
            const optText = type === 'jenis' ? result.data.jenis_barang : result.data.satuan;
            
            // Tambahkan option baru di select modal tambah dan langsung select
            const newOptAdd = new Option(optText, optVal, true, true);
            selectAdd.add(newOptAdd);
            
            // Tambahkan option baru di select modal edit
            if (selectEdit) {
                const newOptEdit = new Option(optText, optVal);
                selectEdit.add(newOptEdit);
            }
            
            closeQuickAddModal(type);
            
            // Tampilkan notifikasi toast sukses bawaan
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
