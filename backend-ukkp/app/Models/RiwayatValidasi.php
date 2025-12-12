<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatValidasi extends Model
{
    protected $table = 'riwayat_validasis';
    protected $primaryKey = 'id_riwayat_validasi';
    protected $guarded = [];
    public $timestamps = false;

    protected $casts = [
        'tanggal_validasi' => 'datetime',
    ];

    // Relasi ke Khotbah (sesuai migrasi: id_khotbah)
    public function khotbah(): BelongsTo
    {
        return $this->belongsTo(Khotbah::class, 'id_khotbah', 'id_khotbah');
    }

    // Relasi ke User yang melakukan validasi (sesuai migrasi: id_user)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}