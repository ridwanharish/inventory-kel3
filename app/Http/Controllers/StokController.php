<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\BarangMasuk;

class StokController extends Controller
{
    public function index()
    {
        $barangs = Barang::with(['jenis', 'satuan'])
            ->orderBy('nama_barang')
            ->get()
            ->map(function ($barang) {
                $barang->total_masuk  = BarangMasuk::where('barang_id', $barang->id)->sum('jumlah_masuk');
                $barang->total_keluar = BarangKeluar::where('barang_id', $barang->id)->sum('jumlah_keluar');
                return $barang;
            });

        $totalStok   = $barangs->sum('stok');
        $stokAman    = $barangs->filter(fn($b) => $b->stok >= $b->stok_minimum)->count();
        $stokKritis  = $barangs->filter(fn($b) => $b->stok > 0 && $b->stok < $b->stok_minimum)->count();
        $stokHabis   = $barangs->filter(fn($b) => $b->stok <= 0)->count();

        return view('stok.index', compact('barangs', 'totalStok', 'stokAman', 'stokKritis', 'stokHabis'));
    }

    public function cetak()
    {
        $barangs = Barang::with(['jenis', 'satuan'])
            ->orderBy('nama_barang')
            ->get()
            ->map(function ($barang) {
                $barang->total_masuk  = BarangMasuk::where('barang_id', $barang->id)->sum('jumlah_masuk');
                $barang->total_keluar = BarangKeluar::where('barang_id', $barang->id)->sum('jumlah_keluar');
                return $barang;
            });

        return view('stok.cetak', compact('barangs'));
    }
}
