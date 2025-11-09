<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class AyatReferensi extends Model
{
    protected $table = 'ayat_referensis';
    protected $primaryKey = 'id_ayat_referensi';
    protected $guarded = [];

    public function khotbahs(): BelongsToMany
    {
        return $this->belongsToMany(
            Khotbah::class,
            'ayat_referensi_khotbahs',
            'id_ayat_referensi',
            'id_khotbah'
        );
    }
}