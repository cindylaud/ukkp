<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StatusKhotbah extends Model
{
    protected $table = 'status_khotbahs';
    protected $primaryKey = 'id_status_khotbah';
    protected $guarded = [];
    public $timestamps = false;

    // Canonical IDs
    public const DRAFT = 1;
    public const EDIT_ADMIN = 2;
    public const VALIDASI_GEMBALA = 3;
    public const SIAP_DIPUBLIKASI = 4;
    public const DIPUBLIKASI = 5;

    public function khotbahs(): HasMany
    {
        return $this->hasMany(Khotbah::class, 'id_status_khotbah');
    }
}