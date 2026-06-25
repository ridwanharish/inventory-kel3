<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Stok Barang — Inventory Gudang</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; font-size: 13px; color: #1a1a2e; background: #fff; padding: 32px; }
        .print-header { text-align: center; margin-bottom: 28px; border-bottom: 3px solid #1a1a2e; padding-bottom: 18px; }
        .print-header h1 { font-size: 20px; font-weight: 800; color: #1a1a2e; }
        .print-header p { font-size: 12px; color: #555; margin-top: 4px; }
        .print-header .meta { display: flex; justify-content: space-between; margin-top: 12px; font-size: 12px; color: #555; }
        .summary-row { display: flex; gap: 16px; margin-bottom: 22px; }
        .summary-item { flex: 1; border: 1px solid #dee2e6; border-radius: 8px; padding: 12px 16px; text-align: center; }
        .summary-item .val { font-size: 22px; font-weight: 800; }
        .summary-item .lbl { font-size: 11px; color: #777; margin-top: 4px; }
        .ok { color: #28a745; } .kritis { color: #fd7e14; } .habis { color: #dc3545; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        thead { background: #1a1a2e; color: #fff; }
        th { padding: 10px 10px; text-align: left; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.4px; }
        td { padding: 9px 10px; border-bottom: 1px solid #f0f0f0; font-size: 12px; vertical-align: middle; }
        tr:nth-child(even) td { background: #f8f9fa; }
        .badge { display: inline-block; padding: 2px 10px; border-radius: 20px; font-size: 10px; font-weight: 700; }
        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-danger { background: #fde8e8; color: #991b1b; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .print-footer { margin-top: 40px; display: flex; justify-content: space-between; font-size: 12px; }
        .ttd-box { text-align: center; width: 200px; }
        .ttd-box .ttd-line { border-bottom: 1px solid #333; margin-top: 60px; margin-bottom: 6px; }
        @media print {
            body { padding: 20px; }
            .no-print { display: none; }
            @page { size: A4 landscape; margin: 15mm; }
        }
    </style>
</head>
<body>

<div class="no-print" style="text-align:center;margin-bottom:20px;">
    <button onclick="window.print()" style="padding:10px 24px;background:#0d6efd;color:#fff;border:none;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;">
        🖨️ Cetak / Simpan PDF
    </button>
    <button onclick="window.close()" style="padding:10px 24px;background:#6c757d;color:#fff;border:none;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;margin-left:8px;">
        ✕ Tutup
    </button>
</div>

<div class="print-header">
    <h1>📦 LAPORAN STOK BARANG</h1>
    <p>Sistem Informasi Persediaan Barang — Inventory Gudang</p>
    <div class="meta">
        <span>Tanggal Cetak: {{ now()->format('d F Y, H:i') }} WIB</span>
        <span>Dicetak Oleh: {{ auth()->user()->name }}</span>
    </div>
</div>

{{-- Summary --}}
<div class="summary-row">
    <div class="summary-item">
        <div class="val">{{ $barangs->count() }}</div>
        <div class="lbl">Total Jenis Barang</div>
    </div>
    <div class="summary-item">
        <div class="val ok">{{ $barangs->filter(fn($b) => $b->stok >= $b->stok_minimum)->count() }}</div>
        <div class="lbl">Stok Aman</div>
    </div>
    <div class="summary-item">
        <div class="val kritis">{{ $barangs->filter(fn($b) => $b->stok > 0 && $b->stok < $b->stok_minimum)->count() }}</div>
        <div class="lbl">Stok Kritis</div>
    </div>
    <div class="summary-item">
        <div class="val habis">{{ $barangs->filter(fn($b) => $b->stok <= 0)->count() }}</div>
        <div class="lbl">Stok Habis</div>
    </div>
</div>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Kode Barang</th>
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
            <td>{{ $i + 1 }}</td>
            <td><strong>{{ $b->kode_barang }}</strong></td>
            <td>{{ $b->nama_barang }}</td>
            <td>{{ $b->jenis?->jenis_barang ?? '-' }}</td>
            <td>{{ $b->satuan?->satuan ?? '-' }}</td>
            <td style="color:#28a745;font-weight:700;">{{ $b->total_masuk }}</td>
            <td style="color:#dc3545;font-weight:700;">{{ $b->total_keluar }}</td>
            <td style="font-weight:800;font-size:14px;color:{{ $b->stok <= 0 ? '#dc3545' : ($b->stok < $b->stok_minimum ? '#fd7e14' : '#28a745') }}">
                {{ $b->stok }}
            </td>
            <td>{{ $b->stok_minimum }}</td>
            <td>
                @if($b->stok <= 0)
                    <span class="badge badge-danger">Habis</span>
                @elseif($b->stok < $b->stok_minimum)
                    <span class="badge badge-warning">Kritis</span>
                @else
                    <span class="badge badge-success">Aman</span>
                @endif
            </td>
        </tr>
        @empty
        <tr><td colspan="10" style="text-align:center;padding:20px;color:#999;">Tidak ada data barang.</td></tr>
        @endforelse
    </tbody>
</table>

<div class="print-footer">
    <div class="ttd-box">
        <div>Mengetahui,</div>
        <div class="ttd-line"></div>
        <div>Pemilik Toko</div>
    </div>
    <div class="ttd-box">
        <div>Dibuat Oleh,</div>
        <div class="ttd-line"></div>
        <div>Admin Gudang</div>
    </div>
</div>

</body>
</html>
