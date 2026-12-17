<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UkuranRiwayat extends Model
{
    protected $table = 'ukuran_riwayat';

    protected $primaryKey = 'id_riwayat';

    protected $fillable = [
        'id_ukuran',
        'id_user',
        'aksi',
        'data_sebelum',
        'data_sesudah',
    ];

    protected $casts = [
        'data_sebelum' => 'array',
        'data_sesudah' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relasi ke data ukuran.
     * id_ukuran bisa null jika data ukuran sudah dihapus.
     */
    public function ukuran()
    {
        return $this->belongsTo(
            Ukuran::class,
            'id_ukuran',
            'id_ukuran'
        );
    }

    /**
     * Relasi ke pengguna yang melakukan perubahan.
     */
    public function user()
    {
        return $this->belongsTo(
            User::class,
            'id_user',
            'id_user'
        );
    }
}