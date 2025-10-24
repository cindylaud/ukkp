<?php

namespace App\Models\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReviewKesaksian extends Model
{
    protected $table = 'review_kesaksian';
    protected $primaryKey = 'id_review';

    protected $fillable = [
        'id_kesaksian',
        'id_user',
        'report',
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
        return !empty($this->report);
    }
}
