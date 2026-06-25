<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\Customer;
use Illuminate\Http\Request;

class BarangKeluarController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $transaksi = BarangKeluar::with(['barang', 'customer', 'user'])
            ->when($search, fn($q) => $q->where('kode_transaksi', 'like', "%$search%")
                ->orWhere('nama_barang', 'like', "%$search%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $barangs   = Barang::orderBy('nama_barang')->get();
        $customers = Customer::orderBy('customer')->get();

        return view('barang-keluar.index', compact('transaksi', 'barangs', 'customers', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_keluar' => 'required|date',
            'barang_id'      => 'required|exists:barangs,id',
            'jumlah_keluar'  => 'required|integer|min:1',
            'customer_id'    => 'required|exists:customers,id',
        ], [
            'barang_id.required'     => 'Pilih barang terlebih dahulu.',
            'jumlah_keluar.required' => 'Jumlah keluar wajib diisi.',
            'jumlah_keluar.min'      => 'Jumlah keluar minimal 1.',
            'customer_id.required'   => 'Pilih customer terlebih dahulu.',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        // Cek stok mencukupi
        if ($barang->stok < $request->jumlah_keluar) {
            return redirect()->back()
                ->withInput()
                ->with('error', "Stok {$barang->nama_barang} tidak mencukupi! Sisa stok: {$barang->stok}");
        }

        // Generate kode transaksi unik
        $kode = 'TRX-OUT-' . now()->format('Y-n-j') . '-' . rand(1000, 9999);
        while (BarangKeluar::where('kode_transaksi', $kode)->exists()) {
            $kode = 'TRX-OUT-' . now()->format('Y-n-j') . '-' . rand(1000, 9999);
        }

        BarangKeluar::create([
            'kode_transaksi' => $kode,
            'tanggal_keluar' => $request->tanggal_keluar,
            'barang_id'      => $barang->id,
            'nama_barang'    => $barang->nama_barang,
            'jumlah_keluar'  => $request->jumlah_keluar,
            'customer_id'    => $request->customer_id,
            'user_id'        => auth()->id(),
        ]);

        // Kurangi stok barang
        $barang->decrement('stok', $request->jumlah_keluar);

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'log_name'    => 'Barang Keluar',
            'description' => "Tambah barang keluar: $kode ({$barang->nama_barang} -{$request->jumlah_keluar})",
            'ip_address'  => $request->ip(),
        ]);

        return redirect()->route('barang-keluar.index')
            ->with('success', "Berhasil! Stok {$barang->nama_barang} berkurang {$request->jumlah_keluar}.");
    }

    public function destroy(Request $request, BarangKeluar $barangKeluar)
    {
        $kode = $barangKeluar->kode_transaksi;

        // Kembalikan stok barang
        $barang = Barang::find($barangKeluar->barang_id);
        if ($barang) {
            $barang->increment('stok', $barangKeluar->jumlah_keluar);
        }

        $barangKeluar->delete();

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'log_name'    => 'Barang Keluar',
            'description' => "Hapus transaksi keluar: $kode",
            'ip_address'  => $request->ip(),
        ]);

        return redirect()->route('barang-keluar.index')->with('success', "Transaksi $kode berhasil dihapus.");
    }
}
