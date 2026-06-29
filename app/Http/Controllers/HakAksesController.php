<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Role;
use Illuminate\Http\Request;

class HakAksesController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $roles  = Role::withCount('users')
            ->when($search, fn($q) => $q->where('role', 'like', "%$search%"))
            ->latest()->paginate(10)->withQueryString();
        return view('hak-akses.index', compact('roles', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'role'      => 'required|string|max:255|unique:roles,role',
            'deskripsi' => 'nullable|string',
        ], ['role.required' => 'Nama role wajib diisi.', 'role.unique' => 'Role ini sudah ada.']);

        Role::create(['role' => $request->role, 'deskripsi' => $request->deskripsi]);

        ActivityLog::create(['user_id' => auth()->id(), 'log_name' => 'Hak Akses', 'description' => 'Tambah role: ' . $request->role, 'ip_address' => $request->ip()]);

        return redirect()->route('hak-akses.index')->with('success', 'Role berhasil ditambahkan!');
    }

    public function update(Request $request, Role $hakAkse)
    {
        $request->validate([
            'role'      => 'required|string|max:255|unique:roles,role,' . $hakAkse->id,
            'deskripsi' => 'nullable|string',
        ]);

        $hakAkse->update(['role' => $request->role, 'deskripsi' => $request->deskripsi]);

        ActivityLog::create(['user_id' => auth()->id(), 'log_name' => 'Hak Akses', 'description' => 'Edit role: ' . $request->role, 'ip_address' => $request->ip()]);

        return redirect()->route('hak-akses.index')->with('success', 'Role berhasil diperbarui!');
    }

    public function destroy(Request $request, Role $hakAkse)
    {
        if ($hakAkse->users()->count() > 0) {
            return redirect()->route('hak-akses.index')
                ->with('error', "Role \"{$hakAkse->role}\" tidak bisa dihapus karena masih digunakan oleh {$hakAkse->users()->count()} pengguna.");
        }

        $nama = $hakAkse->role;
        $hakAkse->delete();

        ActivityLog::create(['user_id' => auth()->id(), 'log_name' => 'Hak Akses', 'description' => 'Hapus role: ' . $nama, 'ip_address' => $request->ip()]);

        return redirect()->route('hak-akses.index')->with('success', "Role \"$nama\" berhasil dihapus!");
    }
}
