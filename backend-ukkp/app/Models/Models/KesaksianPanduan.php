<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KesaksianPanduan extends Model
{
    protected $table = 'kesaksian_panduan';
    protected $primaryKey = 'id_kesaksian_panduan';
    public $timestamps = false;

    protected $fillable = [
        'id_kesaksian',
        'kondisi_sebelum',
        'perjumpaan',
        'kehidupan_sesudah'
    ];

    // Relasi ke Kesaksian
    public function kesaksian(): BelongsTo
    {
        return $this->belongsTo(Kesaksian::class, 'id_kesaksian', 'id_kesaksian');
    }

    // Helper method untuk cek apakah semua bagian diisi
    public function isLengkap(): bool
    {
        return !empty($this->kondisi_sebelum) && 
               !empty($this->perjumpaan) && 
               !empty($this->kehidupan_sesudah);
    }
}
