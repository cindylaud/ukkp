<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StatusKhotbah extends Model
{
    protected $table = 'status_khotbah';
    protected $primaryKey = 'id_status_khotbah';
    protected $guarded = [];

    public function khotbahs(): HasMany
    {
        return $this->hasMany(Khotbah::class, 'id_status_khotbah');
    }
}