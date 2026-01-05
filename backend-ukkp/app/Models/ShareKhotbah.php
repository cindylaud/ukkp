<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShareKhotbah extends Model
{
    protected $table = 'bagi_khotbahs';
    protected $primaryKey = 'id_bagi';
    public $timestamps = false;

    // const CREATED_AT = 'created_at';
    // const UPDATED_AT = null;

    protected $fillable = [
        'id_user',
        'id_khotbah',
        'tanggal_bagi',
        'url'
    ];

    protected $casts = [
        'tanggal_bagi' => 'datetime'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function khotbah(): BelongsTo
    {
        return $this->belongsTo(Khotbah::class, 'id_khotbah', 'id_khotbah');
    }
}
