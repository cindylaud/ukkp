<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReviewKesaksian extends Model
{
    use SoftDeletes;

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
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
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

    // Helper method untuk cek apakah ini komentar
    public function isKomentar(): bool
    {
        return !empty($this->komentar);
    }

    // Scope untuk ambil hanya komentar aktif (not deleted)
    public function scopeKomentar($query)
    {
        return $query->whereNotNull('komentar');
    }

    // Scope untuk ambil hanya laporan aktif (not deleted)
    public function scopeLaporan($query)
    {
        return $query->whereNotNull('laporan');
    }

    // Scope untuk ambil yang belum dihapus
    public function scopeAktif($query)
    {
        return $query->whereNull('deleted_at');
    }
}
