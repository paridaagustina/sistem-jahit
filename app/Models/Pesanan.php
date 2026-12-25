<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $primaryKey = 'id_pesanan';

    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'id_karyawan',
        'jenis_pakaian',
        'model_pakaian',
        'referensi_model',
        'ukuran',
        'catatan',
        'jumlah',
        'tanggal_pesan',
        'tanggal_harapan',
        'estimasi_selesai',
        'status',
        'total_harga',
        'besaran_dp',
        'status_pembayaran',
        'status_pengerjaan',
        'tanggal_pengambilan',
    ];

    protected $casts = [
        'total_harga' => 'decimal:2',
        'besaran_dp' => 'decimal:2',
        'tanggal_pesan' => 'datetime',
        'tanggal_pengambilan' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'id_user',
            'id_user'
        );
    }

    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'id_karyawan',
            'id_user'
        );
    }

    public function revisi(): HasMany
    {
        return $this->hasMany(
            Revisi::class,
            'id_pesanan',
            'id_pesanan'
        );
    }

    public function rating(): HasOne
    {
        return $this->hasOne(
            Rating::class,
            'id_pesanan',
            'id_pesanan'
        );
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(
            Pembayaran::class,
            'id_pesanan',
            'id_pesanan'
        );
    }

    public function riwayatStatus(): HasMany
    {
        return $this->hasMany(
            StatusPengerjaan::class,
            'id_pesanan',
            'id_pesanan'
        )->orderByDesc('tanggal_status');
    }

    /**
     * Total seluruh transaksi pembayaran yang berhasil.
     */
    public function totalPembayaranBerhasil(): float
    {
        return (float) $this->pembayaran()
            ->where('status_pembayaran', 'Berhasil')
            ->sum('jumlah');
    }

    /**
     * Menghitung sisa tagihan pesanan.
     */
    public function sisaPembayaran(): float
    {
        $totalHarga = (float) ($this->total_harga ?? 0);

        $totalTerbayar = $this->totalPembayaranBerhasil();

        return max(0, $totalHarga - $totalTerbayar);
    }

    /**
     * Memeriksa apakah seluruh tagihan sudah dibayar.
     */
    public function sudahLunas(): bool
    {
        $totalHarga = (float) ($this->total_harga ?? 0);

        if ($totalHarga <= 0) {
            return false;
        }

        return $this->totalPembayaranBerhasil() >= $totalHarga;
    }
}