<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang   = Barang::count();
        $totalMasuk    = BarangMasuk::count();
        $totalKeluar   = BarangKeluar::count();
        $totalPengguna = User::count();
        $stokMinimal   = Barang::whereColumn('stok', '<', 'stok_minimum')
            ->orWhere('stok', '<=', 0)
            ->get();

        // Data chart per bulan (6 bulan terakhir)
        $chartLabels  = [];
        $chartMasuk   = [];
        $chartKeluar  = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = now()->subMonths($i);
            $chartLabels[] = $bulan->translatedFormat('M Y');
            $chartMasuk[]  = BarangMasuk::whereYear('tanggal_masuk', $bulan->year)
                ->whereMonth('tanggal_masuk', $bulan->month)
                ->sum('jumlah_masuk');
            $chartKeluar[] = BarangKeluar::whereYear('tanggal_keluar', $bulan->year)
                ->whereMonth('tanggal_keluar', $bulan->month)
                ->sum('jumlah_keluar');
        }

        // Transaksi terbaru (gabungan masuk & keluar, 5 terakhir)
        $recentMasuk  = BarangMasuk::latest()->take(3)->get()->map(fn($t) => array_merge($t->toArray(), ['tipe' => 'masuk']));
        $recentKeluar = BarangKeluar::latest()->take(3)->get()->map(fn($t) => array_merge($t->toArray(), ['tipe' => 'keluar']));
        $recentTrx    = $recentMasuk->concat($recentKeluar)
            ->sortByDesc('created_at')
            ->take(5);

        return view('dashboard.index', compact(
            'totalBarang', 'totalMasuk', 'totalKeluar', 'totalPengguna',
            'stokMinimal', 'chartLabels', 'chartMasuk', 'chartKeluar', 'recentTrx'
        ));
    }
}
