<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DoneKhotbah extends Model
{
    protected $table = 'selesai_khotbahs';
    protected $primaryKey = 'id_selesai';
    protected $guarded = [];
    public $timestamps = false; // Disable timestamps entirely for now

    protected $casts = [
        'mulai' => 'datetime',
        'selesai' => 'datetime',
    ];

    public function khotbah(): BelongsTo
    {
        return $this->belongsTo(Khotbah::class, 'id_khotbah', 'id_khotbah');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function kesaksians(): HasMany
    {
        return $this->hasMany(Kesaksian::class, 'id_done_khotbah');
    }
}