<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ayat extends Model
{
    protected $table = 'ayats';
    protected $guarded = [];

    public function pasal(): BelongsTo
    {
        return $this->belongsTo(Pasal::class, 'pasal_id');
    }
}
