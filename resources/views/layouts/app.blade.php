<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Inventory Gudang</title>
    <meta name="description" content="Sistem Informasi Persediaan Barang — Inventory Gudang">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('css/inventory.css') }}">

    @stack('styles')
</head>
<body>
<div class="app-layout">

    {{-- ====================== SIDEBAR ====================== --}}
    <nav class="sidebar" id="sidebar">
        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <div class="sidebar-brand-icon">📦</div>
            <span>Inventory</span>
        </a>

        {{-- Menu Utama --}}
        <div class="sidebar-section-label">Menu Utama</div>
        <a href="{{ route('dashboard') }}"
           class="nav-item @if(request()->routeIs('dashboard')) active @endif">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>

        {{-- Data Master --}}
        <div class="sidebar-section-label">Data Master</div>
        <a href="{{ route('barang.index') }}"
           class="nav-item @if(request()->routeIs('barang.*')) active @endif">
            <i class="bi bi-box-seam-fill"></i> Data Barang
        </a>
        <div class="nav-group-toggle @if(request()->routeIs('jenis.*') || request()->routeIs('satuan.*')) open @endif"
             onclick="toggleGroup(this, 'group-master')">
            <i class="bi bi-collection-fill"></i>
            <span>Kategori</span>
            <i class="bi bi-chevron-down chevron"></i>
        </div>
        <div class="nav-sub @if(request()->routeIs('jenis.*') || request()->routeIs('satuan.*')) open @endif" id="group-master">
            <a href="{{ route('jenis.index') }}"
               class="nav-item @if(request()->routeIs('jenis.*')) active @endif">
                <i class="bi bi-tags-fill"></i> Jenis Barang
            </a>
            <a href="{{ route('satuan.index') }}"
               class="nav-item @if(request()->routeIs('satuan.*')) active @endif">
                <i class="bi bi-rulers"></i> Satuan
            </a>
        </div>

        {{-- Perusahaan --}}
        <div class="sidebar-section-label">Perusahaan</div>
        <a href="{{ route('supplier.index') }}"
           class="nav-item @if(request()->routeIs('supplier.*')) active @endif">
            <i class="bi bi-truck"></i> Supplier
        </a>
        <a href="{{ route('customer.index') }}"
           class="nav-item @if(request()->routeIs('customer.*')) active @endif">
            <i class="bi bi-people-fill"></i> Customer
        </a>

        {{-- Transaksi --}}
        <div class="sidebar-section-label">Transaksi</div>
        <a href="{{ route('barang-masuk.index') }}"
           class="nav-item @if(request()->routeIs('barang-masuk.*')) active @endif">
            <i class="bi bi-arrow-down-circle-fill"></i> Barang Masuk
        </a>
        <a href="{{ route('barang-keluar.index') }}"
           class="nav-item @if(request()->routeIs('barang-keluar.*')) active @endif">
            <i class="bi bi-arrow-up-circle-fill"></i> Barang Keluar
        </a>

        {{-- Laporan --}}
        <div class="sidebar-section-label">Laporan</div>
        <a href="{{ route('stok.index') }}"
           class="nav-item @if(request()->routeIs('stok.*')) active @endif">
            <i class="bi bi-bar-chart-fill"></i> Laporan Stok
        </a>

        {{-- Manajemen User (Pemilik Toko only) --}}
        @if(auth()->user()->isPemilikToko())
        <div class="sidebar-section-label">Manajemen</div>
        <a href="{{ route('pengguna.index') }}"
           class="nav-item @if(request()->routeIs('pengguna.*')) active @endif">
            <i class="bi bi-person-badge-fill"></i> Pengguna
        </a>
        <a href="{{ route('hak-akses.index') }}"
           class="nav-item @if(request()->routeIs('hak-akses.*')) active @endif">
            <i class="bi bi-shield-lock-fill"></i> Hak Akses
        </a>
        <a href="{{ route('aktivitas.index') }}"
           class="nav-item @if(request()->routeIs('aktivitas.*')) active @endif">
            <i class="bi bi-clock-history"></i> Aktivitas
        </a>
        @endif
    </nav>

    {{-- ====================== MAIN AREA ====================== --}}
    <div class="main-area">

        {{-- TOPBAR --}}
        <header class="topbar">
            <button class="topbar-toggle" onclick="toggleSidebar()" title="Toggle Sidebar">
                <i class="bi bi-list"></i>
            </button>

            <div class="topbar-search">
                <i class="bi bi-search"></i>
                <input type="text" placeholder="Cari..." id="global-search" autocomplete="off">
            </div>

            <div class="topbar-spacer"></div>

            {{-- User Dropdown --}}
            <div class="topbar-user" id="userDropdownTrigger" onclick="toggleUserDropdown()">
                <div class="topbar-user-info">
                    <div class="name">{{ auth()->user()->name }}</div>
                    <div class="role">{{ auth()->user()->role?->role ?? '-' }}</div>
                </div>
                <div class="topbar-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="user-dropdown" id="userDropdown">
                    <a href="#"><i class="bi bi-person-circle"></i> Profil Saya</a>
                    <div class="divider"></div>
                    <a href="{{ route('logout') }}" id="logout-btn"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </div>
            </div>

            {{-- Logout form --}}
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                @csrf
            </form>
        </header>

        {{-- CONTENT --}}
        <main class="content">
            @yield('content')
        </main>
    </div>
</div>

{{-- Toast Notification --}}
<div class="toast-container" id="toast-container"></div>

{{-- Session Flash --}}
@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', () => showToast('{{ addslashes(session('success')) }}', 'success'));
</script>
@endif
@if(session('error'))
<script>
    document.addEventListener('DOMContentLoaded', () => showToast('{{ addslashes(session('error')) }}', 'error'));
</script>
@endif
@if(session('warning'))
<script>
    document.addEventListener('DOMContentLoaded', () => showToast('{{ addslashes(session('warning')) }}', 'warning'));
</script>
@endif

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

{{-- Base JS --}}
<script>
// Sidebar toggle
function toggleSidebar() {
    const s = document.getElementById('sidebar');
    s.style.display = s.style.display === 'none' ? '' : 'none';
}

// Accordion nav group
function toggleGroup(el, groupId) {
    const sub = document.getElementById(groupId);
    el.classList.toggle('open');
    sub.classList.toggle('open');
}

// User dropdown
function toggleUserDropdown() {
    document.getElementById('userDropdown').classList.toggle('open');
}
document.addEventListener('click', function(e) {
    const trigger = document.getElementById('userDropdownTrigger');
    const dropdown = document.getElementById('userDropdown');
    if (trigger && !trigger.contains(e.target)) {
        dropdown.classList.remove('open');
    }
});

// Toast
function showToast(msg, type = 'success') {
    const c = document.getElementById('toast-container');
    const icons = { success: '✅', error: '❌', warning: '⚠️' };
    const t = document.createElement('div');
    t.className = 'toast ' + (type === 'error' ? 'error' : type === 'warning' ? 'warning' : '');
    t.innerHTML = `<span>${icons[type] || '✅'}</span><span>${msg}</span>`;
    c.appendChild(t);
    setTimeout(() => { t.style.opacity = '0'; t.style.transform = 'translateX(30px)'; t.style.transition = '0.3s'; setTimeout(() => t.remove(), 300); }, 4000);
}

// Modal
function openModal(id) { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }

// Delete confirmation
function confirmDelete(formId, message = 'Yakin ingin menghapus data ini?') {
    if (confirm(message)) {
        document.getElementById(formId).submit();
    }
}

// Close modal on overlay click
document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', function(e) {
        if (e.target === this) this.classList.remove('open');
    });
});

// Open edit modal with data
function openEditModal(modalId, data) {
    const modal = document.getElementById(modalId);
    Object.keys(data).forEach(key => {
        const el = modal.querySelector(`[name="${key}"]`);
        if (el) el.value = data[key];
    });
    modal.classList.add('open');
}
</script>

@stack('scripts')
</body>
</html>
