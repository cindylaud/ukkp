<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class TopikKhotbah extends Model
{
    protected $table = 'topik_khotbahs';
    protected $primaryKey = 'id_topik_khotbah';
    protected $guarded = [];

    public function khotbahs(): BelongsToMany
    {
        return $this->belongsToMany(
            Khotbah::class,
            'khotbah_topiks',
            'id_topik_khotbah',
            'id_khotbah'
        );
    }
}