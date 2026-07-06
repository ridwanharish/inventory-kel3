<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Satuan;
use Illuminate\Http\Request;

class SatuanController extends Controller
{
    public function index(Request $request)
    {
        $search  = $request->get('search');
        $satuans = Satuan::when($search, fn($q) => $q->where('satuan', 'like', "%$search%"))
            ->latest()->paginate(10)->withQueryString();
        return view('satuan.index', compact('satuans', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate(['satuan' => 'required|string|max:255|unique:satuans,satuan'],
            ['satuan.required' => 'Nama satuan wajib diisi.', 'satuan.unique' => 'Satuan ini sudah ada.']);

        $satuan = Satuan::create(['satuan' => $request->satuan, 'user_id' => auth()->id()]);

        ActivityLog::create(['user_id' => auth()->id(), 'log_name' => 'Satuan', 'description' => 'Tambah satuan: ' . $request->satuan, 'ip_address' => $request->ip()]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $satuan,
                'message' => 'Satuan berhasil ditambahkan!'
            ]);
        }

        return redirect()->route('satuan.index')->with('success', 'Satuan berhasil ditambahkan!');
    }

    public function update(Request $request, Satuan $satuan)
    {
        $request->validate(['satuan' => 'required|string|max:255|unique:satuans,satuan,' . $satuan->id]);

        $satuan->update(['satuan' => $request->satuan]);

        ActivityLog::create(['user_id' => auth()->id(), 'log_name' => 'Satuan', 'description' => 'Edit satuan: ' . $request->satuan, 'ip_address' => $request->ip()]);

        return redirect()->route('satuan.index')->with('success', 'Satuan berhasil diperbarui!');
    }

    public function destroy(Request $request, Satuan $satuan)
    {
        $nama = $satuan->satuan;

        // Cegah penghapusan jika masih digunakan oleh barang
        if (\App\Models\Barang::where('satuan_id', $satuan->id)->exists()) {
            return redirect()->route('satuan.index')->with('error', "Satuan \"$nama\" tidak dapat dihapus karena masih digunakan oleh beberapa data barang!");
        }

        $satuan->delete();

        ActivityLog::create(['user_id' => auth()->id(), 'log_name' => 'Satuan', 'description' => 'Hapus satuan: ' . $nama, 'ip_address' => $request->ip()]);

        return redirect()->route('satuan.index')->with('success', "Satuan \"$nama\" berhasil dihapus!");
    }
}
