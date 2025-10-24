<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class AyatReferensi extends Model
{
    protected $table = 'ayat_referensi';
    protected $primaryKey = 'id_ayat_referensi';
    public $timestamps = false;

    protected $fillable = [
        'kitab',
        'pasal',
        'ayat',
        'firman'
    ];

    // Relasi ke Khotbah (many-to-many)
    public function khotbahs(): BelongsToMany
    {
        return $this->belongsToMany(Khotbah::class, 'ayat_referensi_khotbah', 'id_ayat_referensi', 'id_khotbah');
    }

    // Helper method untuk mendapatkan referensi lengkap
    public function getReferensiLengkap(): string
    {
        return "{$this->kitab} {$this->pasal}:{$this->ayat}";
    }
}
