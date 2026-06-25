<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Satuan;
use Illuminate\Http\Request;

class SatuanController extends Controller
{
    public function index()
    {
        $satuans = Satuan::latest()->paginate(10);
        return view('satuan.index', compact('satuans'));
    }

    public function store(Request $request)
    {
        $request->validate(['satuan' => 'required|string|max:255|unique:satuans,satuan'],
            ['satuan.required' => 'Nama satuan wajib diisi.', 'satuan.unique' => 'Satuan ini sudah ada.']);

        Satuan::create(['satuan' => $request->satuan, 'user_id' => auth()->id()]);

        ActivityLog::create(['user_id' => auth()->id(), 'log_name' => 'Satuan', 'description' => 'Tambah satuan: ' . $request->satuan, 'ip_address' => $request->ip()]);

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
        $satuan->delete();

        ActivityLog::create(['user_id' => auth()->id(), 'log_name' => 'Satuan', 'description' => 'Hapus satuan: ' . $nama, 'ip_address' => $request->ip()]);

        return redirect()->route('satuan.index')->with('success', "Satuan \"$nama\" berhasil dihapus!");
    }
}
