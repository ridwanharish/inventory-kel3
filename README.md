# 📦 Inventory Gudang — Sistem Informasi Persediaan Barang

> **Tugas Kelompok | Jurusan Informatika**
> Sistem Informasi Persediaan Barang berbasis Web menggunakan Laravel 13 & MySQL.

---

## 📋 Daftar Isi

1. [Latar Belakang](#latar-belakang)
2. [Tujuan Proyek](#tujuan-proyek)
3. [Tech Stack](#tech-stack)
4. [Fitur Aplikasi](#fitur-aplikasi)
5. [Hak Akses (RBAC)](#hak-akses-rbac)
6. [Struktur Database](#struktur-database)
7. [Cara Instalasi](#cara-instalasi)
8. [Akun Demo](#akun-demo)
9. [Struktur Folder](#struktur-folder)
10. [Alur Penggunaan](#alur-penggunaan)
11. [Catatan Pengembangan](#catatan-pengembangan)

---

## 📖 Latar Belakang

Proyek ini merupakan implementasi dari jurnal penelitian:

> **"Sistem Informasi Inventory Gudang"**
> *Jurnal Algoritma | Vol. 22 No. 2 | November 2025 | Hal 1863–1874*
> *Penulis: Fathoni & Kustiyono*

Sistem ini dibuat untuk menjawab permasalahan pengelolaan persediaan barang di toko/gudang yang masih dilakukan secara manual (catatan buku), yang rentan terhadap kesalahan pencatatan, kehilangan data, dan sulitnya pembuatan laporan stok secara cepat.

Dalam proyek ini, **logika bisnis dari jurnal dikloning ulang**, namun dengan peningkatan signifikan pada **desain UI/UX** menggunakan tampilan modern yang responsif.

---

## 🎯 Tujuan Proyek

- Membangun sistem pencatatan **Barang Masuk** dan **Barang Keluar** secara digital
- Menyediakan **laporan stok barang** real-time yang dapat dicetak (PDF)
- Menerapkan **Role-Based Access Control (RBAC)** untuk dua jenis pengguna
- Mengimplementasikan best practices Laravel (MVC, Eloquent ORM, Middleware)
- Menggantikan pencatatan manual dengan sistem basis data yang terstruktur

---

## 🛠️ Tech Stack

| Komponen | Teknologi |
|---|---|
| **Framework** | Laravel 13 |
| **Template Engine** | Blade Template |
| **Database** | MySQL |
| **Authentication** | Laravel Breeze |
| **CSS** | Vanilla CSS (custom design system) |
| **Icons** | Bootstrap Icons (CDN) |
| **Font** | Inter — Google Fonts (CDN) |
| **Chart** | Chart.js (CDN) |
| **Server Lokal** | Laravel Herd |
| **DB Management** | DBeaver / DBngin |

---

## ✨ Fitur Aplikasi

### 🏠 Dashboard
- Statistik ringkasan: Total Barang, Barang Masuk, Barang Keluar, Pengguna
- Grafik batang Barang Masuk vs Barang Keluar (Chart.js)
- Tabel peringatan stok minimum (stok kritis/habis)
- Tabel transaksi terbaru

### 📦 Data Master
| Sub-Fitur | Operasi |
|---|---|
| Data Barang | Tambah, Lihat, Edit, Hapus |
| Jenis Barang | Tambah, Edit, Hapus |
| Satuan Barang | Tambah, Edit, Hapus |

### 🏢 Perusahaan
| Sub-Fitur | Operasi |
|---|---|
| Supplier | Tambah, Edit, Hapus |
| Customer | Tambah, Edit, Hapus |

### 🔄 Transaksi
| Sub-Fitur | Operasi | Efek pada Stok |
|---|---|---|
| Barang Masuk | Tambah, Hapus | Stok **bertambah** saat tambah |
| Barang Keluar | Tambah, Hapus | Stok **berkurang** saat tambah |

> ⚠️ Transaksi **tidak bisa di-edit** (sesuai jurnal). Jika salah, harus dihapus lalu dibuat ulang.

### 📊 Laporan
- Laporan Stok Barang: Tabel rekap stok per barang (total masuk, total keluar, sisa stok, status)
- Cetak Laporan PDF via `window.print()` (tanpa package tambahan)

### 👥 Manajemen User *(Pemilik Toko only)*
- Data Pengguna: Tambah, Edit, Hapus
- Hak Akses/Role: Tambah, Edit, Hapus role
- Log Aktivitas User: Riwayat aksi semua pengguna

---

## 🔐 Hak Akses (RBAC)

| Fitur | Pemilik Toko | Admin Gudang |
|---|---|---|
| Dashboard | ✅ | ✅ |
| Data Barang (CRUD) | ✅ | ✅ |
| Jenis & Satuan (CRUD) | ✅ | ✅ |
| Supplier & Customer (CRUD) | ✅ | ✅ |
| Barang Masuk (Tambah+Hapus) | ✅ | ✅ |
| Barang Keluar (Tambah+Hapus) | ✅ | ✅ |
| Laporan Stok & Cetak PDF | ✅ | ✅ |
| Manajemen Pengguna | ✅ | ❌ |
| Hak Akses / Role | ✅ | ❌ |
| Log Aktivitas User | ✅ | ❌ |

---

## 🗄️ Struktur Database

### Relasi Antar Tabel

```
roles ──< users
jenis ──< barangs >── satuans
barangs ──< barang_masuks >── suppliers
barangs ──< barang_keluars >── customers
users ──< barang_masuks
users ──< barang_keluars
users ──< activity_logs
```

### Detail Tabel

#### `roles`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint | Primary Key |
| role | varchar(255) | Nama role (pemiliktoko / admin-gudang) |
| deskripsi | text | Deskripsi role |

#### `users`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint | Primary Key |
| name | varchar(255) | Nama lengkap |
| email | varchar(255) | Email (unique) |
| password | varchar(255) | Bcrypt hash |
| role_id | bigint | FK → roles.id |

#### `barangs`
| Kolom | Tipe | Keterangan |
|---|---|---|
| kode_barang | varchar(255) | Kode unik barang (MBG-xxxxx) |
| nama_barang | varchar(255) | Nama barang |
| deskripsi | varchar(255) | Deskripsi opsional |
| gambar | varchar(255) | Path gambar (nullable) |
| stok | int | Stok saat ini |
| stok_minimum | int | Batas stok kritis (default: 10) |
| jenis_id | bigint | FK → jenis.id |
| satuan_id | bigint | FK → satuans.id |

#### `barang_masuks`
| Kolom | Tipe | Keterangan |
|---|---|---|
| kode_transaksi | varchar(255) | Format: TRX-IN-YYYY-M-D-xxxx |
| tanggal_masuk | date | Tanggal transaksi |
| barang_id | bigint | FK → barangs.id |
| nama_barang | varchar(255) | Snapshot nama barang saat transaksi |
| jumlah_masuk | int | Jumlah unit masuk |
| supplier_id | bigint | FK → suppliers.id |
| user_id | bigint | FK → users.id (yang input) |

#### `barang_keluars`
| Kolom | Tipe | Keterangan |
|---|---|---|
| kode_transaksi | varchar(255) | Format: TRX-OUT-YYYY-M-D-xxxx |
| tanggal_keluar | date | Tanggal transaksi |
| barang_id | bigint | FK → barangs.id |
| nama_barang | varchar(255) | Snapshot nama barang saat transaksi |
| jumlah_keluar | int | Jumlah unit keluar |
| customer_id | bigint | FK → customers.id |
| user_id | bigint | FK → users.id (yang input) |

---

## 🚀 Cara Instalasi

### Prasyarat
- PHP >= 8.3
- Composer
- Node.js & NPM
- MySQL (via DBngin)
- Laravel Herd

### Langkah 1 — Clone / Buka Project
```bash
# Project sudah ada di:
# C:\Users\ASUS\Herd\inventory-kel3
```

### Langkah 2 — Install Dependencies
```bash
composer install
npm install
```

### Langkah 3 — Konfigurasi Environment
Buka file `.env` dan pastikan konfigurasi DB:
```env
APP_NAME="Inventory Gudang"
APP_URL=http://inventory-kel3.test

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventory_kel3
DB_USERNAME=root
DB_PASSWORD=
```

### Langkah 4 — Generate App Key
```bash
php artisan key:generate
```

### Langkah 5 — Jalankan Migrasi & Seeder
```bash
# Hapus semua tabel dan buat ulang + isi data awal
php artisan migrate:fresh --seed
```

### Langkah 6 — Build Assets
```bash
npm run build
```

### Langkah 7 — Jalankan Server
Akses via Laravel Herd: **http://inventory-kel3.test**

Atau via artisan:
```bash
php artisan serve
```

---

## 👤 Akun Demo

| Role | Email | Password |
|---|---|---|
| Pemilik Toko | pemiliktoko@gmail.com | password |
| Admin Gudang | admin@gmail.com | password |

---

## 📁 Struktur Folder

```
inventory-kel3/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/              ← Controller login/logout (Breeze)
│   │   │   ├── DashboardController.php
│   │   │   ├── BarangController.php
│   │   │   ├── JenisBarangController.php
│   │   │   ├── SatuanController.php
│   │   │   ├── SupplierController.php
│   │   │   ├── CustomerController.php
│   │   │   ├── BarangMasukController.php
│   │   │   ├── BarangKeluarController.php
│   │   │   ├── StokController.php
│   │   │   ├── PenggunaController.php
│   │   │   ├── HakAksesController.php
│   │   │   └── AktivitasController.php
│   │   └── Middleware/
│   │       └── RoleMiddleware.php  ← Cek role user
│   └── Models/
│       ├── User.php
│       ├── Role.php
│       ├── Barang.php
│       ├── JenisBarang.php
│       ├── Satuan.php
│       ├── Supplier.php
│       ├── Customer.php
│       ├── BarangMasuk.php
│       ├── BarangKeluar.php
│       └── ActivityLog.php
├── database/
│   ├── migrations/                 ← Semua file migrasi tabel
│   └── seeders/
│       └── DatabaseSeeder.php      ← Data awal (roles, users, barang, dll)
├── public/
│   └── css/
│       └── inventory.css           ← CSS custom (dari index.html)
├── resources/
│   ├── design/
│   │   └── index.html              ← File referensi desain (JANGAN HAPUS)
│   └── views/
│       ├── auth/
│       │   └── login.blade.php     ← Halaman login (custom design)
│       ├── layouts/
│       │   └── app.blade.php       ← Layout utama (sidebar + topbar)
│       ├── dashboard/
│       ├── barang/
│       ├── jenis/
│       ├── satuan/
│       ├── supplier/
│       ├── customer/
│       ├── barang-masuk/
│       ├── barang-keluar/
│       ├── stok/
│       ├── pengguna/
│       ├── hak-akses/
│       └── aktivitas/
└── routes/
    └── web.php                     ← Semua route aplikasi
```

---

## 🔄 Alur Penggunaan

### Alur Barang Masuk
```
User klik "Barang Masuk"
  → Klik tombol "+ Barang Masuk"
  → Isi form: Barang, Jumlah, Supplier, Tanggal
  → Klik Simpan
  → Sistem: stok barang += jumlah_masuk
  → Kode transaksi otomatis: TRX-IN-YYYY-M-D-xxxx
  → Log aktivitas tercatat
```

### Alur Barang Keluar
```
User klik "Barang Keluar"
  → Klik tombol "+ Barang Keluar"
  → Isi form: Barang, Jumlah, Customer, Tanggal
  → Klik Simpan
  → Sistem validasi: stok >= jumlah_keluar
  → Jika cukup: stok barang -= jumlah_keluar
  → Jika tidak cukup: error "Stok tidak mencukupi"
  → Kode transaksi otomatis: TRX-OUT-YYYY-M-D-xxxx
  → Log aktivitas tercatat
```

### Alur Cetak Laporan
```
User klik "Laporan Stok"
  → Lihat tabel rekap stok semua barang
  → Klik "Cetak Laporan PDF"
  → Browser buka tab baru dengan layout print
  → Dialog print browser muncul
  → User simpan sebagai PDF atau cetak langsung
```

---

## 📝 Catatan Pengembangan

### Keputusan Desain Penting

1. **Barang Masuk/Keluar tidak bisa di-edit**
   Sesuai jurnal (Black Box Testing). Alasannya: transaksi stok bersifat permanen. Jika salah input, harus dihapus dan dibuat ulang agar history stok tetap akurat.

2. **Nama kolom mengikuti ERD jurnal**
   - `jenis_barang` (bukan `nama_jenis`)
   - `satuan` (bukan `nama_satuan`)
   - `supplier` (bukan `nama_supplier`)
   - `customer` (bukan `nama_customer`)

3. **Roles disimpan di tabel terpisah**
   Sesuai ERD: tabel `roles` + FK `role_id` di `users`. Bukan enum/string kolom langsung. Ini memungkinkan role bisa ditambah/edit/hapus oleh Pemilik Toko.

4. **Admin Gudang BISA cetak laporan**
   Koreksi dari desain awal `index.html`. Sesuai Use Case Diagram, Activity Diagram 7, Flowchart, dan Diagram Konteks jurnal.

5. **Activity Log custom (tanpa Spatie package)**
   Untuk kesederhanaan project kuliah, log aktivitas menggunakan tabel `activity_logs` custom yang menyimpan: user, deskripsi aksi, dan IP address.

6. **CSS murni Vanilla (tanpa Bootstrap/Tailwind)**
   Seluruh styling ada di `public/css/inventory.css` mengikuti design system dari `index.html`. Design tokens (`--primary`, `--sidebar-bg`, dll) terdefinisi di `:root`.

### Troubleshooting Umum

| Masalah | Solusi |
|---|---|
| `SQLSTATE[HY000]` saat migrate | Pastikan DBngin MySQL aktif + credentials `.env` benar |
| Halaman 419 (CSRF Error) | Pastikan `@csrf` ada di setiap form |
| Stok tidak berubah setelah transaksi | Cek method `store()` di BarangMasukController / BarangKeluarController |
| Menu Manajemen User terlihat oleh Admin | Cek `RoleMiddleware` dan kondisi `@if(auth()->user()->role->role === 'pemiliktoko')` di sidebar |
| CSS tidak muncul | Jalankan `npm run build` atau pastikan link ke `/css/inventory.css` benar |

---

## 👨‍💻 Tim Pengembang

> Tugas Kelompok — Jurusan Informatika
> Mengkloning dan meningkatkan sistem dari jurnal: *Fathoni & Kustiyono (2025)*

---

*File ini dibuat sebagai dokumentasi internal project. Simpan dan jaga file ini agar tidak terhapus.*
