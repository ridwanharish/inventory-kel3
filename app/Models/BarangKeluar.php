<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BarangKeluar extends Model
{
    protected $fillable = [
        'kode_transaksi',
        'tanggal_keluar',
        'barang_id',
        'nama_barang',
        'jumlah_keluar',
        'customer_id',
        'user_id',
    ];

    protected $casts = [
        'tanggal_keluar' => 'date',
    ];

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
