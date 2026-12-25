<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $primaryKey = 'id_pembayaran';

    public $timestamps = false;

    protected $fillable = [
        'id_pesanan',
        'transaksi_id',
        'jumlah',
        'jenis_pembayaran',
        'tanggal_pembayaran',
        'metode_pembayaran',
        'status_pembayaran',
    ];

    protected $casts = [
        'id_pesanan' => 'integer',
        'jumlah' => 'decimal:2',
        'tanggal_pembayaran' => 'datetime',
    ];

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(
            Pesanan::class,
            'id_pesanan',
            'id_pesanan'
        );
    }

    /**
     * Memeriksa apakah transaksi berhasil.
     */
    public function sudahBerhasil(): bool
    {
        return $this->status_pembayaran === 'Berhasil';
    }
}