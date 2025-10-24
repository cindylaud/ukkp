<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StatusKhotbah extends Model
{
    protected $table = 'status_khotbah';
    protected $primaryKey = 'id_status_khotbah';
    public $timestamps = false;

    protected $fillable = [
        'nama_status'
    ];

    // Relasi ke Khotbah
    public function khotbahs(): HasMany
    {
        return $this->hasMany(Khotbah::class, 'id_status_khotbah', 'id_status_khotbah');
    }
}
