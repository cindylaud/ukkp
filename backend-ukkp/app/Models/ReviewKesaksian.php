<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReviewKesaksian extends Model
{
    protected $table = 'review_kesaksians';
    protected $primaryKey = 'id_review';

    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    protected $fillable = [
        'id_kesaksian',
        'id_user',
        'laporan',
        'komentar'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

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

    // Helper method untuk cek apakah ini laporan
    public function isLaporan(): bool
    {
           return !empty($this->laporan);
    }
}
