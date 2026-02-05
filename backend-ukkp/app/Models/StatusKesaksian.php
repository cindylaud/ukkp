<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StatusKesaksian extends Model
{
    protected $table = 'status_kesaksians';
    protected $primaryKey = 'id_status_kesaksian';
    protected $guarded = [];

    public function kesaksians(): HasMany
    {
        return $this->hasMany(Kesaksian::class, 'id_status_kesaksian', 'id_status_kesaksian');
    }
}