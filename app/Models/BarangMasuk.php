<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BarangMasuk extends Model
{
    protected $fillable = [
        'kode_transaksi',
        'tanggal_masuk',
        'barang_id',
        'nama_barang',
        'jumlah_masuk',
        'supplier_id',
        'user_id',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
    ];

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
