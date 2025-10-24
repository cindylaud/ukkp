<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatValidasi extends Model
{
    protected $table = 'riwayat_validasi';
    protected $primaryKey = 'id_riwayat_validasi';
    protected $guarded = [];

    public function kesaksian(): BelongsTo
    {
        return $this->belongsTo(Kesaksian::class, 'id_kesaksian');
    }

    public function validator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_validator');
    }
}