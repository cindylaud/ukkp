<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Refleksi extends Model
{
    protected $table = 'refleksis';
    protected $primaryKey = 'id_refleksi';

    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null; // Disable updated_at; created_at is single source of truth

    protected $fillable = [
        'id_user',
        'id_khotbah',
        'isi_refleksi'
    ];

    protected $casts = [
        'created_at' => 'datetime'
    ];

    // Relasi ke User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    // Relasi ke Khotbah
    public function khotbah(): BelongsTo
    {
        return $this->belongsTo(Khotbah::class, 'id_khotbah', 'id_khotbah');
    }
}
