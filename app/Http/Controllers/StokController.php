<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use Illuminate\Http\Request;

class StokController extends Controller
{
    public function index(Request $request)
    {
        $search      = $request->get('search');
        $allBarangs  = Barang::with(['jenis', 'satuan'])
            ->when($search, fn($q) => $q->where('nama_barang', 'like', "%$search%")
                ->orWhere('kode_barang', 'like', "%$search%"))
            ->orderBy('nama_barang')
            ->get()
            ->map(function ($barang) {
                $barang->total_masuk  = BarangMasuk::where('barang_id', $barang->id)->sum('jumlah_masuk');
                $barang->total_keluar = BarangKeluar::where('barang_id', $barang->id)->sum('jumlah_keluar');
                return $barang;
            });

        // Summary tetap dari semua barang (tanpa filter)
        $allForSummary = $search ? Barang::all() : $allBarangs;
        $totalStok   = $allForSummary->sum('stok');
        $stokAman    = $allForSummary->filter(fn($b) => $b->stok >= $b->stok_minimum)->count();
        $stokKritis  = $allForSummary->filter(fn($b) => $b->stok > 0 && $b->stok < $b->stok_minimum)->count();
        $stokHabis   = $allForSummary->filter(fn($b) => $b->stok <= 0)->count();

        $barangs = $allBarangs;
        return view('stok.index', compact('barangs', 'totalStok', 'stokAman', 'stokKritis', 'stokHabis', 'search'));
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
