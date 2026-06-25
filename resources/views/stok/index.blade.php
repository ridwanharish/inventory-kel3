@extends('layouts.app')
@section('title', 'Laporan Stok')

@section('content')
<div class="page-header">
    <div class="page-title">📊 Laporan Stok Barang</div>
    <a href="{{ route('stok.cetak') }}" target="_blank" class="btn btn-primary">
        <i class="bi bi-printer-fill"></i> Cetak Laporan PDF
    </a>
</div>

{{-- Summary --}}
<div class="report-summary">
    <div class="report-summary-item">
        <div class="val text-success">{{ $stokAman }}</div>
        <div class="lbl">Stok Aman</div>
    </div>
    <div class="report-summary-item">
        <div class="val text-warning">{{ $stokKritis }}</div>
        <div class="lbl">Stok Kritis</div>
    </div>
    <div class="report-summary-item">
        <div class="val text-danger">{{ $stokHabis }}</div>
        <div class="lbl">Stok Habis</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-table"></i> Rekap Stok Seluruh Barang
        <span style="margin-left:auto;font-size:12px;color:var(--text-muted);">
            Total stok keseluruhan: <strong>{{ $totalStok }}</strong> unit
        </span>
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
                <th>Total Masuk</th>
                <th>Total Keluar</th>
                <th>Stok Saat Ini</th>
                <th>Stok Min</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($barangs as $i => $b)
            <tr>
                <td style="color:var(--text-muted);">{{ $i + 1 }}</td>
                <td><code>{{ $b->kode_barang }}</code></td>
                <td style="font-weight:600;">{{ $b->nama_barang }}</td>
                <td>{{ $b->jenis?->jenis_barang ?? '-' }}</td>
                <td>{{ $b->satuan?->satuan ?? '-' }}</td>
                <td style="color:var(--success);font-weight:700;">+{{ $b->total_masuk }}</td>
                <td style="color:var(--danger);font-weight:700;">-{{ $b->total_keluar }}</td>
                <td style="font-size:16px;font-weight:800;color:{{ $b->stok <= 0 ? 'var(--danger)' : ($b->stok < $b->stok_minimum ? 'var(--warning)' : 'var(--success)') }}">
                    {{ $b->stok }}
                </td>
                <td style="color:var(--text-muted);">{{ $b->stok_minimum }}</td>
                <td><span class="badge {{ $b->badgeStok() }}">{{ $b->statusStok() }}</span></td>
            </tr>
            @empty
            <tr><td colspan="10" class="text-center" style="padding:32px;color:var(--text-muted);">Belum ada data barang.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>
@endsection
