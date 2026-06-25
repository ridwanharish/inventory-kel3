<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\Supplier;
use Illuminate\Http\Request;

class BarangMasukController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $transaksi = BarangMasuk::with(['barang', 'supplier', 'user'])
            ->when($search, fn($q) => $q->where('kode_transaksi', 'like', "%$search%")
                ->orWhere('nama_barang', 'like', "%$search%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $barangs   = Barang::orderBy('nama_barang')->get();
        $suppliers = Supplier::orderBy('supplier')->get();

        return view('barang-masuk.index', compact('transaksi', 'barangs', 'suppliers', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_masuk' => 'required|date',
            'barang_id'     => 'required|exists:barangs,id',
            'jumlah_masuk'  => 'required|integer|min:1',
            'supplier_id'   => 'required|exists:suppliers,id',
        ], [
            'barang_id.required'    => 'Pilih barang terlebih dahulu.',
            'jumlah_masuk.required' => 'Jumlah masuk wajib diisi.',
            'jumlah_masuk.min'      => 'Jumlah masuk minimal 1.',
            'supplier_id.required'  => 'Pilih supplier terlebih dahulu.',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        // Generate kode transaksi unik
        $kode = 'TRX-IN-' . now()->format('Y-n-j') . '-' . rand(1000, 9999);
        while (BarangMasuk::where('kode_transaksi', $kode)->exists()) {
            $kode = 'TRX-IN-' . now()->format('Y-n-j') . '-' . rand(1000, 9999);
        }

        BarangMasuk::create([
            'kode_transaksi' => $kode,
            'tanggal_masuk'  => $request->tanggal_masuk,
            'barang_id'      => $barang->id,
            'nama_barang'    => $barang->nama_barang,
            'jumlah_masuk'   => $request->jumlah_masuk,
            'supplier_id'    => $request->supplier_id,
            'user_id'        => auth()->id(),
        ]);

        // Update stok barang
        $barang->increment('stok', $request->jumlah_masuk);

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'log_name'    => 'Barang Masuk',
            'description' => "Tambah barang masuk: $kode ({$barang->nama_barang} +{$request->jumlah_masuk})",
            'ip_address'  => $request->ip(),
        ]);

        return redirect()->route('barang-masuk.index')
            ->with('success', "Berhasil! Stok {$barang->nama_barang} bertambah {$request->jumlah_masuk}.");
    }

    public function destroy(Request $request, BarangMasuk $barangMasuk)
    {
        $kode = $barangMasuk->kode_transaksi;

        // Kembalikan stok barang
        $barang = Barang::find($barangMasuk->barang_id);
        if ($barang) {
            $barang->decrement('stok', $barangMasuk->jumlah_masuk);
        }

        $barangMasuk->delete();

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'log_name'    => 'Barang Masuk',
            'description' => "Hapus transaksi masuk: $kode",
            'ip_address'  => $request->ip(),
        ]);

        return redirect()->route('barang-masuk.index')->with('success', "Transaksi $kode berhasil dihapus.");
    }
}
