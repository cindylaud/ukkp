<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pasal extends Model
{
    protected $table = 'pasals';
    protected $guarded = [];

    public function kitab(): BelongsTo
    {
        return $this->belongsTo(Kitab::class, 'kitab_id');
    }

    public function ayats(): HasMany
    {
        return $this->hasMany(Ayat::class, 'pasal_id');
    }
}
