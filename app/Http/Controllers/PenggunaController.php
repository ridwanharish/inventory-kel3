<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PenggunaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $users  = User::with('role')
            ->when($search, fn($q) => $q->where('name', 'like', "%$search%")->orWhere('email', 'like', "%$search%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $roles = Role::all();

        return view('pengguna.index', compact('users', 'roles', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'role_id'  => 'required|exists:roles,id',
            'password' => 'required|string|min:8',
        ], [
            'name.required'     => 'Nama wajib diisi.',
            'email.required'    => 'Email wajib diisi.',
            'email.unique'      => 'Email sudah digunakan.',
            'role_id.required'  => 'Pilih role terlebih dahulu.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 8 karakter.',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role_id'  => $request->role_id,
        ]);

        ActivityLog::create(['user_id' => auth()->id(), 'log_name' => 'Manajemen User', 'description' => 'Tambah pengguna: ' . $request->name, 'ip_address' => $request->ip()]);

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil ditambahkan!');
    }

    public function update(Request $request, User $pengguna)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:users,email,' . $pengguna->id,
            'role_id' => 'required|exists:roles,id',
        ]);

        $data = [
            'name'    => $request->name,
            'email'   => $request->email,
            'role_id' => $request->role_id,
        ];

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:8']);
            $data['password'] = Hash::make($request->password);
        }

        $pengguna->update($data);

        ActivityLog::create(['user_id' => auth()->id(), 'log_name' => 'Manajemen User', 'description' => 'Edit pengguna: ' . $request->name, 'ip_address' => $request->ip()]);

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil diperbarui!');
    }

    public function destroy(Request $request, User $pengguna)
    {
        if ($pengguna->id === auth()->id()) {
            return redirect()->route('pengguna.index')->with('error', 'Tidak dapat menghapus akun sendiri!');
        }

        $nama = $pengguna->name;
        $pengguna->delete();

        ActivityLog::create(['user_id' => auth()->id(), 'log_name' => 'Manajemen User', 'description' => 'Hapus pengguna: ' . $nama, 'ip_address' => $request->ip()]);

        return redirect()->route('pengguna.index')->with('success', "Pengguna \"$nama\" berhasil dihapus!");
    }
}
