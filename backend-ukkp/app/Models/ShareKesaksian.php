<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShareKesaksian extends Model
{
    protected $table = 'bagi_kesaksians';
    protected $primaryKey = 'id_bagi_kesaksian';
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'id_kesaksian',
        'url',
        'tanggal_bagi',
    ];

    protected $casts = [
        'tanggal_bagi' => 'datetime'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function kesaksian(): BelongsTo
    {
        return $this->belongsTo(Kesaksian::class, 'id_kesaksian', 'id_kesaksian');
    }
}
