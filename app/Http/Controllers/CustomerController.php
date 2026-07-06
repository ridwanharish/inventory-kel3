<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $search    = $request->get('search');
        $customers = Customer::when($search, fn($q) => $q->where('customer', 'like', "%$search%"))
            ->latest()->paginate(10)->withQueryString();

        return view('customer.index', compact('customers', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate(['customer' => 'required|string|max:255'], ['customer.required' => 'Nama customer wajib diisi.']);

        $customer = Customer::create([
            'customer' => $request->customer,
            'kontak'   => $request->kontak,
            'email'    => $request->email,
            'alamat'   => $request->alamat,
            'user_id'  => auth()->id(),
        ]);

        ActivityLog::create(['user_id' => auth()->id(), 'log_name' => 'Customer', 'description' => 'Tambah customer: ' . $request->customer, 'ip_address' => $request->ip()]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $customer,
                'message' => 'Customer berhasil ditambahkan!'
            ]);
        }

        return redirect()->route('customer.index')->with('success', 'Customer berhasil ditambahkan!');
    }

    public function update(Request $request, Customer $customer)
    {
        $request->validate(['customer' => 'required|string|max:255']);

        $customer->update([
            'customer' => $request->customer,
            'kontak'   => $request->kontak,
            'email'    => $request->email,
            'alamat'   => $request->alamat,
        ]);

        ActivityLog::create(['user_id' => auth()->id(), 'log_name' => 'Customer', 'description' => 'Edit customer: ' . $request->customer, 'ip_address' => $request->ip()]);

        return redirect()->route('customer.index')->with('success', 'Customer berhasil diperbarui!');
    }

    public function destroy(Request $request, Customer $customer)
    {
        $nama = $customer->customer;

        // Cegah jika ada riwayat transaksi
        if (\App\Models\BarangKeluar::where('customer_id', $customer->id)->exists()) {
            return redirect()->route('customer.index')->with('error', "Customer \"$nama\" tidak dapat dihapus karena sudah memiliki riwayat transaksi keluar!");
        }

        $customer->delete();

        ActivityLog::create(['user_id' => auth()->id(), 'log_name' => 'Customer', 'description' => 'Hapus customer: ' . $nama, 'ip_address' => $request->ip()]);

        return redirect()->route('customer.index')->with('success', "Customer \"$nama\" berhasil dihapus!");
    }
}
