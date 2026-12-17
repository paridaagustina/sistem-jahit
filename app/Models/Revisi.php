<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Revisi extends Model
{
    protected $table = 'revisi';

    protected $primaryKey = 'id_revisi';

    public $timestamps = false;

    protected $fillable = [
        'id_pesanan',
        'id_user',
        'keterangan',
        'tanggal_revisi',
        'biaya_revisi',
        'batas_waktu_revisi',
        'status_revisi',
        'alasan_revisi',
        'foto_sebelum',
        'foto_sesudah',
        'konfirmasi_pelanggan',
        'tanggal_konfirmasi',
        'notifikasi_mendekati_terkirim_at',
        'notifikasi_terlambat_terkirim_at',
        'notifikasi_foto_terkirim_at',
    ];

    protected $casts = [
        'tanggal_revisi' => 'datetime',
        'batas_waktu_revisi' => 'date',
        'tanggal_konfirmasi' => 'datetime',
        'notifikasi_mendekati_terkirim_at' => 'datetime',
        'notifikasi_terlambat_terkirim_at' => 'datetime',
        'notifikasi_foto_terkirim_at' => 'datetime',
        'biaya_revisi' => 'decimal:2',
    ];

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(
            Pesanan::class,
            'id_pesanan',
            'id_pesanan'
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'id_user',
            'id_user'
        );
    }

    public function riwayatPerubahan(): HasMany
    {
        return $this->hasMany(
            RiwayatPerubahanRevisi::class,
            'id_revisi',
            'id_revisi'
        )->orderBy('created_at', 'desc');
    }
}