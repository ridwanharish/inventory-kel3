@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
{{-- Page Header --}}
<div class="page-header">
    <div class="page-title">📊 Dashboard</div>
    <div style="font-size:13px;color:var(--text-muted);">
        <i class="bi bi-calendar3"></i> {{ now()->translatedFormat('l, d F Y') }}
    </div>
</div>

{{-- Stat Cards --}}
<div class="stat-grid">
    <a href="{{ route('barang.index') }}" class="stat-card" style="text-decoration:none;color:inherit;transition:transform 0.15s,box-shadow 0.15s;" onmouseover="this.style.transform='scale(1.02)';this.style.boxShadow='var(--shadow-md)'" onmouseout="this.style.transform='none';this.style.boxShadow='var(--shadow)'">
        <div class="stat-icon blue"><i class="bi bi-box-seam-fill"></i></div>
        <div>
            <div class="stat-value">{{ $totalBarang }}</div>
            <div class="stat-label">Total Barang</div>
        </div>
    </a>
    <a href="{{ route('barang-masuk.index') }}" class="stat-card" style="text-decoration:none;color:inherit;transition:transform 0.15s,box-shadow 0.15s;" onmouseover="this.style.transform='scale(1.02)';this.style.boxShadow='var(--shadow-md)'" onmouseout="this.style.transform='none';this.style.boxShadow='var(--shadow)'">
        <div class="stat-icon green"><i class="bi bi-arrow-down-circle-fill"></i></div>
        <div>
            <div class="stat-value">{{ $totalMasuk }}</div>
            <div class="stat-label">Total Transaksi Masuk</div>
        </div>
    </a>
    <a href="{{ route('barang-keluar.index') }}" class="stat-card" style="text-decoration:none;color:inherit;transition:transform 0.15s,box-shadow 0.15s;" onmouseover="this.style.transform='scale(1.02)';this.style.boxShadow='var(--shadow-md)'" onmouseout="this.style.transform='none';this.style.boxShadow='var(--shadow)'">
        <div class="stat-icon orange"><i class="bi bi-arrow-up-circle-fill"></i></div>
        <div>
            <div class="stat-value">{{ $totalKeluar }}</div>
            <div class="stat-label">Total Transaksi Keluar</div>
        </div>
    </a>
    @if(auth()->user()->isPemilikToko())
    <a href="{{ route('pengguna.index') }}" class="stat-card" style="text-decoration:none;color:inherit;transition:transform 0.15s,box-shadow 0.15s;" onmouseover="this.style.transform='scale(1.02)';this.style.boxShadow='var(--shadow-md)'" onmouseout="this.style.transform='none';this.style.boxShadow='var(--shadow)'">
        <div class="stat-icon red"><i class="bi bi-people-fill"></i></div>
        <div>
            <div class="stat-value">{{ $totalPengguna }}</div>
            <div class="stat-label">Total Pengguna</div>
        </div>
    </a>
    @else
    <div class="stat-card">
        <div class="stat-icon red"><i class="bi bi-people-fill"></i></div>
        <div>
            <div class="stat-value">{{ $totalPengguna }}</div>
            <div class="stat-label">Total Pengguna</div>
        </div>
    </div>
    @endif
</div>

{{-- Chart + Stok Minimal --}}
<div class="chart-grid">
    {{-- Chart --}}
    <div class="card">
        <div class="card-header">
            <i class="bi bi-bar-chart-fill text-primary"></i>
            Statistik Barang Masuk & Keluar (6 Bulan Terakhir)
        </div>
        <div class="card-body" style="padding:16px 20px;">
            <canvas id="chartTransaksi" height="100"></canvas>
        </div>
    </div>

    {{-- Stok Kritis --}}
    <div class="card">
        <div class="card-header">
            <i class="bi bi-exclamation-triangle-fill text-warning"></i>
            Stok Kritis / Habis
            <span class="badge badge-danger" style="margin-left:auto;">{{ $stokMinimal->count() }}</span>
        </div>
        <div style="overflow-y:auto;max-height:240px;">
            @forelse($stokMinimal as $b)
            <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 20px;border-bottom:1px solid #f0f0f0;">
                <div>
                    <div style="font-size:13px;font-weight:600;">{{ $b->nama_barang }}</div>
                    <div style="font-size:11px;color:var(--text-muted);">{{ $b->kode_barang }}</div>
                </div>
                <div style="text-align:right;">
                    <div style="font-size:15px;font-weight:800;color:{{ $b->stok <= 0 ? 'var(--danger)' : 'var(--warning)' }}">
                        {{ $b->stok }}
                    </div>
                    <span class="badge {{ $b->badgeStok() }}">{{ $b->statusStok() }}</span>
                </div>
            </div>
            @empty
            <div style="padding:30px;text-align:center;color:var(--text-muted);">
                <i class="bi bi-check-circle-fill" style="font-size:28px;color:var(--success);"></i>
                <div style="margin-top:8px;font-size:13px;">Semua stok aman!</div>
            </div>
            @endforelse
        </div>
    </div>
</div>

{{-- Transaksi Terbaru --}}
<div class="card">
    <div class="card-header">
        <i class="bi bi-clock-history text-primary"></i> Transaksi Terbaru
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Kode Transaksi</th>
                <th>Barang</th>
                <th>Tipe</th>
                <th>Jumlah</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recentTrx as $trx)
            <tr>
                <td><code>{{ $trx['kode_transaksi'] }}</code></td>
                <td>{{ $trx['nama_barang'] }}</td>
                <td>
                    @if($trx['tipe'] === 'masuk')
                        <span class="badge badge-success"><i class="bi bi-arrow-down-circle"></i> Masuk</span>
                    @else
                        <span class="badge badge-danger"><i class="bi bi-arrow-up-circle"></i> Keluar</span>
                    @endif
                </td>
                <td>
                    @if($trx['tipe'] === 'masuk')
                        <span style="color:var(--success);font-weight:700;">+{{ $trx['jumlah_masuk'] }}</span>
                    @else
                        <span style="color:var(--danger);font-weight:700;">-{{ $trx['jumlah_keluar'] }}</span>
                    @endif
                </td>
                <td style="color:var(--text-muted);font-size:12px;">
                    {{ \Carbon\Carbon::parse($trx['tipe'] === 'masuk' ? $trx['tanggal_masuk'] : $trx['tanggal_keluar'])->format('d M Y') }}
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center" style="padding:24px;color:var(--text-muted);">Belum ada transaksi.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script>
const ctx = document.getElementById('chartTransaksi').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($chartLabels) !!},
        datasets: [
            {
                label: 'Barang Masuk',
                data: {!! json_encode($chartMasuk) !!},
                backgroundColor: 'rgba(40,167,69,0.75)',
                borderRadius: 5,
            },
            {
                label: 'Barang Keluar',
                data: {!! json_encode($chartKeluar) !!},
                backgroundColor: 'rgba(253,126,20,0.75)',
                borderRadius: 5,
            }
        ]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'top' } },
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
    }
});
</script>
@endpush
