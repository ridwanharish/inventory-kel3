<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Barang;
use App\Models\JenisBarang;
use App\Models\Satuan;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $search  = $request->get('search');
        $barangs = Barang::with(['jenis', 'satuan'])
            ->when($search, fn($q) => $q->where('nama_barang', 'like', "%$search%")
                ->orWhere('kode_barang', 'like', "%$search%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $jenisList  = JenisBarang::orderBy('jenis_barang')->get();
        $satuanList = Satuan::orderBy('satuan')->get();

        return view('barang.index', compact('barangs', 'jenisList', 'satuanList', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_barang'  => 'required|string|unique:barangs,kode_barang',
            'nama_barang'  => 'required|string|max:255',
            'stok'         => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
        ], [
            'kode_barang.required'  => 'Kode barang wajib diisi.',
            'kode_barang.unique'    => 'Kode barang sudah digunakan.',
            'nama_barang.required'  => 'Nama barang wajib diisi.',
        ]);

        Barang::create([
            'kode_barang'  => $request->kode_barang,
            'nama_barang'  => $request->nama_barang,
            'deskripsi'    => $request->deskripsi,
            'stok'         => $request->stok,
            'stok_minimum' => $request->stok_minimum,
            'jenis_id'     => $request->jenis_id ?: null,
            'satuan_id'    => $request->satuan_id ?: null,
            'user_id'      => auth()->id(),
        ]);

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'log_name'    => 'Data Barang',
            'description' => 'Tambah barang: ' . $request->nama_barang,
            'ip_address'  => $request->ip(),
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'kode_barang'  => 'required|string|unique:barangs,kode_barang,' . $barang->id,
            'nama_barang'  => 'required|string|max:255',
            'stok'         => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
        ]);

        $barang->update([
            'kode_barang'  => $request->kode_barang,
            'nama_barang'  => $request->nama_barang,
            'deskripsi'    => $request->deskripsi,
            'stok'         => $request->stok,
            'stok_minimum' => $request->stok_minimum,
            'jenis_id'     => $request->jenis_id ?: null,
            'satuan_id'    => $request->satuan_id ?: null,
        ]);

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'log_name'    => 'Data Barang',
            'description' => 'Edit barang: ' . $barang->nama_barang,
            'ip_address'  => $request->ip(),
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui!');
    }

    public function destroy(Request $request, Barang $barang)
    {
        $nama = $barang->nama_barang;
        $barang->delete();

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'log_name'    => 'Data Barang',
            'description' => 'Hapus barang: ' . $nama,
            'ip_address'  => $request->ip(),
        ]);

        return redirect()->route('barang.index')->with('success', "Barang \"$nama\" berhasil dihapus!");
    }
}
