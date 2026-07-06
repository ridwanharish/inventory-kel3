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
            'gambar'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'kode_barang.required'  => 'Kode barang wajib diisi.',
            'kode_barang.unique'    => 'Kode barang sudah digunakan.',
            'nama_barang.required'  => 'Nama barang wajib diisi.',
            'gambar.image'          => 'File gambar tidak valid.',
            'gambar.mimes'          => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max'            => 'Ukuran gambar maksimal 2MB.',
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('barang', 'public');
        }

        $barang = Barang::create([
            'kode_barang'  => $request->kode_barang,
            'nama_barang'  => $request->nama_barang,
            'deskripsi'    => $request->deskripsi,
            'gambar'       => $gambarPath,
            'stok'         => $request->stok,
            'stok_minimum' => $request->stok_minimum,
            'jenis_id'     => $request->jenis_id ?: null,
            'satuan_id'    => $request->satuan_id ?: null,
            'user_id'      => auth()->id(),
        ]);

        // Otomatis buat transaksi masuk jika stok awal > 0
        if ($request->stok > 0) {
            $kode = 'TRX-IN-' . now()->format('Y-n-j') . '-' . rand(1000, 9999);
            while (\App\Models\BarangMasuk::where('kode_transaksi', $kode)->exists()) {
                $kode = 'TRX-IN-' . now()->format('Y-n-j') . '-' . rand(1000, 9999);
            }
            \App\Models\BarangMasuk::create([
                'kode_transaksi' => $kode,
                'tanggal_masuk'  => now()->format('Y-m-d'),
                'barang_id'      => $barang->id,
                'nama_barang'    => $barang->nama_barang,
                'jumlah_masuk'   => $request->stok,
                'supplier_id'    => null,
                'user_id'        => auth()->id(),
            ]);
        }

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
            'gambar'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $updateData = [
            'kode_barang'  => $request->kode_barang,
            'nama_barang'  => $request->nama_barang,
            'deskripsi'    => $request->deskripsi,
            'stok'         => $request->stok,
            'stok_minimum' => $request->stok_minimum,
            'jenis_id'     => $request->jenis_id ?: null,
            'satuan_id'    => $request->satuan_id ?: null,
        ];

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama
            if ($barang->gambar) {
                \Storage::disk('public')->delete($barang->gambar);
            }
            $updateData['gambar'] = $request->file('gambar')->store('barang', 'public');
        }

        // Hapus gambar jika user centang hapus gambar
        if ($request->has('hapus_gambar') && $request->hapus_gambar) {
            if ($barang->gambar) {
                \Storage::disk('public')->delete($barang->gambar);
            }
            $updateData['gambar'] = null;
        }

        $barang->update($updateData);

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

        // Cegah penghapusan jika barang sudah memiliki riwayat transaksi masuk/keluar
        if ($barang->barangMasuks()->exists() || $barang->barangKeluars()->exists()) {
            return redirect()->route('barang.index')->with('error', "Barang \"$nama\" tidak dapat dihapus karena sudah memiliki riwayat transaksi masuk/keluar!");
        }

        // Hapus file gambar dari storage
        if ($barang->gambar) {
            \Storage::disk('public')->delete($barang->gambar);
        }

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
