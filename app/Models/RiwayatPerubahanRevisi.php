<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatPerubahanRevisi extends Model
{
    protected $table = 'riwayat_perubahan_revisi';

    protected $primaryKey = 'id_riwayat';

    public $timestamps = false;

    protected $fillable = [
        'id_revisi',
        'id_user',
        'aksi',
        'detail_perubahan',
        'created_at',
    ];

    protected $casts = [
        'detail_perubahan' => 'array',
        'created_at' => 'datetime',
    ];

    public function revisi(): BelongsTo
    {
        return $this->belongsTo(
            Revisi::class,
            'id_revisi',
            'id_revisi'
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
}