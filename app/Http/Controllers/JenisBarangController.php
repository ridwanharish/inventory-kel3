<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\JenisBarang;
use Illuminate\Http\Request;

class JenisBarangController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $jenis  = JenisBarang::when($search, fn($q) => $q->where('jenis_barang', 'like', "%$search%"))
            ->latest()->paginate(10)->withQueryString();
        return view('jenis.index', compact('jenis', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate(['jenis_barang' => 'required|string|max:255|unique:jenis,jenis_barang'],
            ['jenis_barang.required' => 'Nama jenis wajib diisi.', 'jenis_barang.unique' => 'Jenis ini sudah ada.']);

        $jenis = JenisBarang::create(['jenis_barang' => $request->jenis_barang, 'user_id' => auth()->id()]);

        ActivityLog::create(['user_id' => auth()->id(), 'log_name' => 'Jenis Barang', 'description' => 'Tambah jenis: ' . $request->jenis_barang, 'ip_address' => $request->ip()]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $jenis,
                'message' => 'Jenis barang berhasil ditambahkan!'
            ]);
        }

        return redirect()->route('jenis.index')->with('success', 'Jenis barang berhasil ditambahkan!');
    }

    public function update(Request $request, JenisBarang $jeni)
    {
        $request->validate(['jenis_barang' => 'required|string|max:255|unique:jenis,jenis_barang,' . $jeni->id]);

        $jeni->update(['jenis_barang' => $request->jenis_barang]);

        ActivityLog::create(['user_id' => auth()->id(), 'log_name' => 'Jenis Barang', 'description' => 'Edit jenis: ' . $request->jenis_barang, 'ip_address' => $request->ip()]);

        return redirect()->route('jenis.index')->with('success', 'Jenis barang berhasil diperbarui!');
    }

    public function destroy(Request $request, JenisBarang $jeni)
    {
        $nama = $jeni->jenis_barang;

        // Cegah penghapusan jika masih digunakan oleh barang
        if (\App\Models\Barang::where('jenis_id', $jeni->id)->exists()) {
            return redirect()->route('jenis.index')->with('error', "Jenis \"$nama\" tidak dapat dihapus karena masih digunakan oleh beberapa data barang!");
        }

        $jeni->delete();

        ActivityLog::create(['user_id' => auth()->id(), 'log_name' => 'Jenis Barang', 'description' => 'Hapus jenis: ' . $nama, 'ip_address' => $request->ip()]);

        return redirect()->route('jenis.index')->with('success', "Jenis \"$nama\" berhasil dihapus!");
    }
}
