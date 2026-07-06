<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $search    = $request->get('search');
        $suppliers = Supplier::when($search, fn($q) => $q->where('supplier', 'like', "%$search%"))
            ->latest()->paginate(10)->withQueryString();

        return view('supplier.index', compact('suppliers', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate(['supplier' => 'required|string|max:255'], ['supplier.required' => 'Nama supplier wajib diisi.']);

        $supplier = Supplier::create([
            'supplier' => $request->supplier,
            'kontak'   => $request->kontak,
            'email'    => $request->email,
            'alamat'   => $request->alamat,
            'user_id'  => auth()->id(),
        ]);

        ActivityLog::create(['user_id' => auth()->id(), 'log_name' => 'Supplier', 'description' => 'Tambah supplier: ' . $request->supplier, 'ip_address' => $request->ip()]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $supplier,
                'message' => 'Supplier berhasil ditambahkan!'
            ]);
        }

        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil ditambahkan!');
    }

    public function update(Request $request, Supplier $supplier)
    {
        $request->validate(['supplier' => 'required|string|max:255']);

        $supplier->update([
            'supplier' => $request->supplier,
            'kontak'   => $request->kontak,
            'email'    => $request->email,
            'alamat'   => $request->alamat,
        ]);

        ActivityLog::create(['user_id' => auth()->id(), 'log_name' => 'Supplier', 'description' => 'Edit supplier: ' . $request->supplier, 'ip_address' => $request->ip()]);

        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil diperbarui!');
    }

    public function destroy(Request $request, Supplier $supplier)
    {
        $nama = $supplier->supplier;

        // Cegah jika ada riwayat transaksi
        if (\App\Models\BarangMasuk::where('supplier_id', $supplier->id)->exists()) {
            return redirect()->route('supplier.index')->with('error', "Supplier \"$nama\" tidak dapat dihapus karena sudah memiliki riwayat transaksi masuk!");
        }

        $supplier->delete();

        ActivityLog::create(['user_id' => auth()->id(), 'log_name' => 'Supplier', 'description' => 'Hapus supplier: ' . $nama, 'ip_address' => $request->ip()]);

        return redirect()->route('supplier.index')->with('success', "Supplier \"$nama\" berhasil dihapus!");
    }
}
