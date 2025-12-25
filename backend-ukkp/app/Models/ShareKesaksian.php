<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShareKesaksian extends Model
{
    protected $table = 'bagi_kesaksians';
    protected $primaryKey = 'id_bagi_kesaksian';

    protected $fillable = [
        'id_user',
        'id_kesaksian',
        'platform'
    ];

    protected $casts = [
        'tanggal_bagi' => 'datetime'
    ];

    public $timestamps = false;

    // Relasi ke User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    // Relasi ke Kesaksian
    public function kesaksian(): BelongsTo
    {
        return $this->belongsTo(Kesaksian::class, 'id_kesaksian', 'id_kesaksian');
    }
}
