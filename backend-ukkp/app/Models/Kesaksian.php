<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kesaksian extends Model
{
    protected $table = 'kesaksian';
    protected $primaryKey = 'id_kesaksian';
    protected $guarded = [];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function doneKhotbah(): BelongsTo
    {
        return $this->belongsTo(DoneKhotbah::class, 'id_done_khotbah');
    }

    public function statusKesaksian(): BelongsTo
    {
        return $this->belongsTo(StatusKesaksian::class, 'id_status_kesaksian');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ReviewKesaksian::class, 'id_kesaksian');
    }

    public function shares(): HasMany
    {
        return $this->hasMany(ShareKesaksian::class, 'id_kesaksian');
    }

    public function riwayatValidasi(): HasMany
    {
        return $this->hasMany(RiwayatValidasi::class, 'id_kesaksian');
    }
}