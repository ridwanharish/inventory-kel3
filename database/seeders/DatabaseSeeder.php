<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\Customer;
use App\Models\JenisBarang;
use App\Models\Role;
use App\Models\Satuan;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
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
        // 2. USERS
        // =============================================
        $pemilik = User::create([
            'name'     => 'Pemilik Toko',
            'email'    => 'pemiliktoko@gmail.com',
            'password' => Hash::make('password'),
            'role_id'  => $rolePemilik->id,
        ]);

        $admin = User::create([
            'name'     => 'Admin Gudang',
            'email'    => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role_id'  => $roleAdmin->id,
        ]);

        // =============================================
        // 3. JENIS BARANG
        // =============================================
        $jenis1 = JenisBarang::create(['jenis_barang' => 'Sembako',      'user_id' => $pemilik->id]);
        $jenis2 = JenisBarang::create(['jenis_barang' => 'Bahan Pokok',  'user_id' => $pemilik->id]);
        $jenis3 = JenisBarang::create(['jenis_barang' => 'Bumbu Dapur',  'user_id' => $pemilik->id]);
        $jenis4 = JenisBarang::create(['jenis_barang' => 'Minuman',      'user_id' => $pemilik->id]);

        // =============================================
        // 4. SATUANS
        // =============================================
        $sat1 = Satuan::create(['satuan' => 'Kg',     'user_id' => $pemilik->id]);
        $sat2 = Satuan::create(['satuan' => 'Liter',  'user_id' => $pemilik->id]);
        $sat3 = Satuan::create(['satuan' => 'Pcs',    'user_id' => $pemilik->id]);
        $sat4 = Satuan::create(['satuan' => 'Karung', 'user_id' => $pemilik->id]);
        $sat5 = Satuan::create(['satuan' => 'Dus',    'user_id' => $pemilik->id]);

        // =============================================
        // 5. SUPPLIERS
        // =============================================
        $sup1 = Supplier::create([
            'supplier' => 'PT. Tiga Pilar Sejahtera Food Tbk',
            'kontak'   => '021-5551234',
            'email'    => 'info@tigapilar.co.id',
            'alamat'   => 'Jakarta Selatan',
            'user_id'  => $pemilik->id,
        ]);
        $sup2 = Supplier::create([
            'supplier' => 'PT. Indofood Sukses Makmur Tbk',
            'kontak'   => '021-5552345',
            'email'    => 'info@indofood.com',
            'alamat'   => 'Jakarta Pusat',
            'user_id'  => $pemilik->id,
        ]);
        $sup3 = Supplier::create([
            'supplier' => 'PT. Khida Global Indonesia',
            'kontak'   => '0812-9876543',
            'email'    => 'khida@global.co.id',
            'alamat'   => 'Salatiga',
            'user_id'  => $pemilik->id,
        ]);

        // =============================================
        // 6. CUSTOMERS
        // =============================================
        $cus1 = Customer::create(['customer' => 'Bpk. Gunawan',  'kontak' => '0812-1111111', 'alamat' => 'Salatiga',  'user_id' => $pemilik->id]);
        $cus2 = Customer::create(['customer' => 'Bpk. Rafi',     'kontak' => '0812-2222222', 'alamat' => 'Salatiga',  'user_id' => $pemilik->id]);
        $cus3 = Customer::create(['customer' => 'Bpk. Tony',     'kontak' => '0812-3333333', 'alamat' => 'Ambarawa', 'user_id' => $pemilik->id]);
        $cus4 = Customer::create(['customer' => 'Bpk. Jerianto', 'kontak' => '0812-4444444', 'alamat' => 'Salatiga',  'user_id' => $pemilik->id]);
        $cus5 = Customer::create(['customer' => 'Ibu Crafter',   'kontak' => '0813-5555555', 'alamat' => 'Salatiga',  'user_id' => $pemilik->id]);
        $cus6 = Customer::create(['customer' => 'Ibu Soffea',    'kontak' => '0813-6666666', 'alamat' => 'Salatiga',  'user_id' => $pemilik->id]);

        // =============================================
        // 7. BARANGS
        // =============================================
        $b1 = Barang::create(['kode_barang' => 'MBG-03370', 'nama_barang' => 'Beras',        'deskripsi' => 'Beras premium kualitas A',   'stok' => 45, 'stok_minimum' => 10, 'jenis_id' => $jenis1->id, 'satuan_id' => $sat1->id, 'user_id' => $pemilik->id]);
        $b2 = Barang::create(['kode_barang' => 'MBG-03863', 'nama_barang' => 'Tepung Terigu', 'deskripsi' => 'Tepung terigu protein tinggi', 'stok' => 28, 'stok_minimum' => 10, 'jenis_id' => $jenis2->id, 'satuan_id' => $sat1->id, 'user_id' => $pemilik->id]);
        $b3 = Barang::create(['kode_barang' => 'MBG-04102', 'nama_barang' => 'Gula Pasir',   'deskripsi' => 'Gula pasir putih bersih',     'stok' => 60, 'stok_minimum' => 10, 'jenis_id' => $jenis1->id, 'satuan_id' => $sat1->id, 'user_id' => $pemilik->id]);
        $b4 = Barang::create(['kode_barang' => 'MBG-04215', 'nama_barang' => 'Minyak Goreng', 'deskripsi' => 'Minyak goreng 2L',            'stok' => 5,  'stok_minimum' => 10, 'jenis_id' => $jenis2->id, 'satuan_id' => $sat2->id, 'user_id' => $pemilik->id]);
        $b5 = Barang::create(['kode_barang' => 'MBG-04387', 'nama_barang' => 'Garam',        'deskripsi' => 'Garam beryodium',             'stok' => 3,  'stok_minimum' => 10, 'jenis_id' => $jenis3->id, 'satuan_id' => $sat3->id, 'user_id' => $pemilik->id]);
        $b6 = Barang::create(['kode_barang' => 'MBG-04501', 'nama_barang' => 'Kecap Manis',  'deskripsi' => 'Kecap manis 600ml',           'stok' => 37, 'stok_minimum' => 10, 'jenis_id' => $jenis3->id, 'satuan_id' => $sat3->id, 'user_id' => $pemilik->id]);

        // =============================================
        // 8. BARANG MASUK
        // =============================================
        BarangMasuk::create(['kode_transaksi' => 'TRX-IN-2025-3-6-2118', 'tanggal_masuk' => '2025-03-04', 'barang_id' => $b1->id, 'nama_barang' => $b1->nama_barang, 'jumlah_masuk' => 50, 'supplier_id' => $sup1->id, 'user_id' => $admin->id]);
        BarangMasuk::create(['kode_transaksi' => 'TRX-IN-2025-3-6-8075', 'tanggal_masuk' => '2025-03-04', 'barang_id' => $b2->id, 'nama_barang' => $b2->nama_barang, 'jumlah_masuk' => 40, 'supplier_id' => $sup2->id, 'user_id' => $admin->id]);
        BarangMasuk::create(['kode_transaksi' => 'TRX-IN-2025-3-6-3508', 'tanggal_masuk' => '2025-03-04', 'barang_id' => $b3->id, 'nama_barang' => $b3->nama_barang, 'jumlah_masuk' => 40, 'supplier_id' => $sup3->id, 'user_id' => $admin->id]);
        BarangMasuk::create(['kode_transaksi' => 'TRX-IN-2025-3-7-1123', 'tanggal_masuk' => '2025-03-07', 'barang_id' => $b4->id, 'nama_barang' => $b4->nama_barang, 'jumlah_masuk' => 24, 'supplier_id' => $sup1->id, 'user_id' => $admin->id]);
        BarangMasuk::create(['kode_transaksi' => 'TRX-IN-2025-3-8-5631', 'tanggal_masuk' => '2025-03-08', 'barang_id' => $b5->id, 'nama_barang' => $b5->nama_barang, 'jumlah_masuk' => 12, 'supplier_id' => $sup2->id, 'user_id' => $admin->id]);

        // =============================================
        // 9. BARANG KELUAR
        // =============================================
        BarangKeluar::create(['kode_transaksi' => 'TRX-OUT-2025-3-6-3301', 'tanggal_keluar' => '2025-03-06', 'barang_id' => $b1->id, 'nama_barang' => $b1->nama_barang, 'jumlah_keluar' => 5,  'customer_id' => $cus1->id, 'user_id' => $admin->id]);
        BarangKeluar::create(['kode_transaksi' => 'TRX-OUT-2025-3-7-4421', 'tanggal_keluar' => '2025-03-07', 'barang_id' => $b2->id, 'nama_barang' => $b2->nama_barang, 'jumlah_keluar' => 12, 'customer_id' => $cus2->id, 'user_id' => $admin->id]);
        BarangKeluar::create(['kode_transaksi' => 'TRX-OUT-2025-3-8-2211', 'tanggal_keluar' => '2025-03-08', 'barang_id' => $b3->id, 'nama_barang' => $b3->nama_barang, 'jumlah_keluar' => 20, 'customer_id' => $cus3->id, 'user_id' => $admin->id]);
        BarangKeluar::create(['kode_transaksi' => 'TRX-OUT-2025-3-9-9901', 'tanggal_keluar' => '2025-03-09', 'barang_id' => $b6->id, 'nama_barang' => $b6->nama_barang, 'jumlah_keluar' => 3,  'customer_id' => $cus4->id, 'user_id' => $pemilik->id]);

        // =============================================
        // 10. ACTIVITY LOGS
        // =============================================
        ActivityLog::create(['user_id' => $admin->id,   'log_name' => 'Login',          'description' => 'Login ke sistem',                             'ip_address' => '192.168.1.10']);
        ActivityLog::create(['user_id' => $admin->id,   'log_name' => 'Barang Masuk',   'description' => 'Tambah barang masuk: TRX-IN-2025-3-6-2118',   'ip_address' => '192.168.1.10']);
        ActivityLog::create(['user_id' => $pemilik->id, 'log_name' => 'Login',          'description' => 'Login ke sistem',                             'ip_address' => '192.168.1.5']);
        ActivityLog::create(['user_id' => $pemilik->id, 'log_name' => 'Laporan',        'description' => 'Cetak laporan stok',                          'ip_address' => '192.168.1.5']);
        ActivityLog::create(['user_id' => $admin->id,   'log_name' => 'Barang Keluar',  'description' => 'Tambah barang keluar: TRX-OUT-2025-3-9-9901', 'ip_address' => '192.168.1.10']);
    }
}
