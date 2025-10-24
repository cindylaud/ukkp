<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class TopikKhotbah extends Model
{
    protected $table = 'topik_khotbah';
    protected $primaryKey = 'id_topik_khotbah';
    protected $guarded = [];

    public function khotbahs(): BelongsToMany
    {
        return $this->belongsToMany(
            Khotbah::class,
            'khotbah_topik',
            'id_topik_khotbah',
            'id_khotbah'
        );
    }
}