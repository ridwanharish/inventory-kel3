<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'deskripsi',
        'gambar',
        'stok',
        'stok_minimum',
        'jenis_id',
        'satuan_id',
        'user_id',
    ];

    public function jenis(): BelongsTo
    {
        return $this->belongsTo(JenisBarang::class, 'jenis_id');
    }

    public function satuan(): BelongsTo
    {
        return $this->belongsTo(Satuan::class, 'satuan_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function barangMasuks(): HasMany
    {
        return $this->hasMany(BarangMasuk::class);
    }

    public function barangKeluars(): HasMany
    {
        return $this->hasMany(BarangKeluar::class);
    }

    // Helper: status stok
    public function statusStok(): string
    {
        if ($this->stok <= 0) return 'Habis';
        if ($this->stok < $this->stok_minimum) return 'Kritis';
        return 'Aman';
    }

    // Helper: badge class status
    public function badgeStok(): string
    {
        if ($this->stok <= 0) return 'badge-danger';
        if ($this->stok < $this->stok_minimum) return 'badge-warning';
        return 'badge-success';
    }
}
