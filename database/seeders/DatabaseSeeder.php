<?php

namespace Database\Seeders;

use App\Models\JenisBarang;
use App\Models\Role;
use App\Models\Satuan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed database ke kondisi FRESH / RESET.
     *
     * Yang diisi:
     *  ✅ 2 Role  : pemiliktoko, admin-gudang
     *  ✅ 2 User  : Pemilik Toko + Admin Gudang
     *  ✅ 10 Jenis Barang (umum)
     *  ✅ 10 Satuan Barang (umum)
     *
     * Yang DIKOSONGKAN (fresh):
     *  ❌ Barang
     *  ❌ Supplier
     *  ❌ Customer
     *  ❌ Barang Masuk
     *  ❌ Barang Keluar
     *  ❌ Activity Log
     *
     * Cara reset: php artisan migrate:fresh --seed
     */
    public function run(): void
    {
        // Nonaktifkan foreign key check sementara
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Bersihkan semua tabel
        DB::table('activity_logs')->truncate();
        DB::table('barang_keluars')->truncate();
        DB::table('barang_masuks')->truncate();
        DB::table('barangs')->truncate();
        DB::table('customers')->truncate();
        DB::table('suppliers')->truncate();
        DB::table('jenis')->truncate();
        DB::table('satuans')->truncate();
        DB::table('users')->truncate();
        DB::table('roles')->truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // =============================================
        // 1. ROLES
        // =============================================
        $rolePemilik = Role::create([
            'role'      => 'pemiliktoko',
            'deskripsi' => 'Pemilik Toko — akses penuh ke semua fitur termasuk manajemen user, hak akses, dan aktivitas log.',
        ]);

        $roleAdmin = Role::create([
            'role'      => 'admin-gudang',
            'deskripsi' => 'Admin Gudang — akses ke data master, transaksi, dan laporan stok.',
        ]);

        // =============================================
        // 2. USERS (2 akun default)
        // =============================================
        $pemilik = User::create([
            'name'     => 'Pemilik Toko',
            'email'    => 'pemiliktoko@gmail.com',
            'password' => Hash::make('password'),
            'role_id'  => $rolePemilik->id,
        ]);

        User::create([
            'name'     => 'Admin Gudang',
            'email'    => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role_id'  => $roleAdmin->id,
        ]);

        // =============================================
        // 3. JENIS BARANG (10 jenis umum)
        // =============================================
        $jenisBarang = [
            'Sembako',          // beras, gula, minyak, dll
            'Bahan Pokok',      // tepung, garam, kecap, dll
            'Bumbu Dapur',      // merica, cabai, bawang, dll
            'Minuman',          // air mineral, jus, kopi, teh
            'Makanan Ringan',   // snack, keripik, biscuit
            'Produk Susu',      // susu, keju, mentega, yogurt
            'Kebersihan',       // sabun, detergen, pembersih lantai
            'Peralatan Dapur',  // panci, sendok, pisau, dll
            'Elektronik',       // baterai, lampu, kabel, dll
            'Lain-lain',        // barang yang tidak masuk kategori di atas
        ];

        foreach ($jenisBarang as $jenis) {
            JenisBarang::create([
                'jenis_barang' => $jenis,
                'user_id'      => $pemilik->id,
            ]);
        }

        // =============================================
        // 4. SATUAN BARANG (10 satuan umum)
        // =============================================
        $satuanBarang = [
            'Pcs',      // per satuan/buah
            'Kg',       // kilogram
            'Gram',     // gram (untuk berat kecil)
            'Liter',    // liter (cairan)
            'Ml',       // mililiter (cairan kecil)
            'Dus',      // per kardus/box
            'Karung',   // per karung (beras, tepung)
            'Lusin',    // per 12 buah
            'Pack',     // per paket/bungkus
            'Botol',    // per botol
        ];

        foreach ($satuanBarang as $satuan) {
            Satuan::create([
                'satuan'  => $satuan,
                'user_id' => $pemilik->id,
            ]);
        }
    }
}
