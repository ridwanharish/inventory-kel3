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
            <div class="sidebar-brand-icon">
                <i class="bi bi-boxes" style="font-size:17px;"></i>
            </div>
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

            <form class="topbar-search" id="global-search-form" onsubmit="submitGlobalSearch(event)">
                <i class="bi bi-search" style="cursor:pointer;" onclick="submitGlobalSearch(event)"></i>
                <input type="text" placeholder="Cari di halaman ini..." id="global-search"
                       autocomplete="off" value="{{ request('search') }}">
                @if(request('search'))
                <button type="button" title="Hapus pencarian"
                        onclick="clearGlobalSearch()"
                        style="background:none;border:none;color:rgba(255,255,255,0.5);cursor:pointer;font-size:14px;padding:0 4px;line-height:1;">✕</button>
                @endif
            </form>

            <div class="topbar-spacer"></div>

            {{-- User Dropdown --}}
            <div class="topbar-user" id="userDropdownTrigger" onclick="toggleUserDropdown()" title="Klik untuk menu akun">
                <div class="topbar-user-info">
                    <div class="name">{{ auth()->user()->name }}</div>
                    <div class="role">{{ auth()->user()->role?->role ?? '-' }}</div>
                </div>
                <div class="topbar-avatar" style="position:relative;flex-shrink:0;">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    <span style="position:absolute;bottom:1px;right:1px;width:9px;height:9px;background:#22c55e;border-radius:50%;border:2px solid var(--sidebar-bg);"></span>
                </div>
                <i class="bi bi-chevron-down" id="userDropdownChevron"
                   style="color:#fff;font-size:11px;background:rgba(255,255,255,0.2);border-radius:50%;width:22px;height:22px;display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:transform 0.25s ease;"></i>
                <div class="user-dropdown" id="userDropdown">
                    {{-- Header info user --}}
                    <div style="display:flex;align-items:center;gap:12px;padding:14px 16px;background:linear-gradient(135deg,#f0f4ff 0%,#e8f0fe 100%);border-bottom:1px solid #e2e8f0;">
                        <div style="width:42px;height:42px;border-radius:50%;background:var(--primary);display:flex;align-items:center;justify-content:center;color:#fff;font-size:18px;font-weight:700;flex-shrink:0;">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div style="min-width:0;">
                            <div style="font-weight:700;font-size:13px;color:#1a202c;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ auth()->user()->name }}</div>
                            <div style="font-size:11px;color:#6c757d;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ auth()->user()->email }}</div>
                            <span style="display:inline-block;margin-top:4px;padding:2px 8px;border-radius:20px;background:#dbeafe;color:#1e40af;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;">
                                {{ auth()->user()->role?->role ?? 'User' }}
                            </span>
                        </div>
                    </div>
                    {{-- Logout --}}
                    <a href="{{ route('logout') }}" id="logout-btn"
                       style="color:#dc3545;font-weight:600;"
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
    const dd = document.getElementById('userDropdown');
    const chevron = document.getElementById('userDropdownChevron');
    const trigger = document.getElementById('userDropdownTrigger');
    const isOpen = dd.classList.toggle('open');
    chevron.style.transform = isOpen ? 'rotate(180deg)' : 'rotate(0deg)';
    trigger.classList.toggle('active', isOpen);
}
document.addEventListener('click', function(e) {
    const trigger = document.getElementById('userDropdownTrigger');
    const dropdown = document.getElementById('userDropdown');
    const chevron  = document.getElementById('userDropdownChevron');
    if (trigger && !trigger.contains(e.target)) {
        dropdown.classList.remove('open');
        chevron.style.transform = 'rotate(0deg)';
        trigger.classList.remove('active');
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

// =============================================
// Global Search Bar
// =============================================
(function () {
    // Peta route name → URL dengan ?search=
    const routeMap = {
        'barang':        '/barang',
        'jenis':         '/jenis',
        'satuan':        '/satuan',
        'supplier':      '/supplier',
        'customer':      '/customer',
        'barang-masuk':  '/barang-masuk',
        'barang-keluar': '/barang-keluar',
        'stok':          '/stok',
        'pengguna':      '/pengguna',
        'aktivitas':     '/aktivitas',
        'hak-akses':     '/hak-akses',
    };

    function detectCurrentRoute() {
        const path = window.location.pathname.replace(/\/$/, '');
        for (const [key, base] of Object.entries(routeMap)) {
            if (path === base || path.startsWith(base + '/') || path.startsWith(base + '?')) {
                return base;
            }
        }
        return null; // dashboard / halaman tanpa search
    }

    window.submitGlobalSearch = function (e) {
        if (e) e.preventDefault();
        const q = document.getElementById('global-search').value.trim();
        const base = detectCurrentRoute();
        if (!base) {
            // Dari dashboard: redirect ke barang dengan search
            window.location.href = `/barang?search=${encodeURIComponent(q)}`;
            return;
        }
        window.location.href = `${base}?search=${encodeURIComponent(q)}`;
    };

    window.clearGlobalSearch = function () {
        const base = detectCurrentRoute();
        window.location.href = base || '/barang';
    };

    // Tombol ESC bersihkan input tapi tidak navigasi
    document.addEventListener('keydown', function (e) {
        const input = document.getElementById('global-search');
        if (e.key === 'Escape' && document.activeElement === input) {
            input.value = '';
            input.blur();
        }
    });
})();
</script>

@stack('scripts')
</body>
</html>
