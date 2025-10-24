<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DoneKhotbah extends Model
{
    protected $table = 'done_khotbah';
    protected $primaryKey = 'id_done_khotbah';
    protected $guarded = [];

    public function khotbah(): BelongsTo
    {
        return $this->belongsTo(Khotbah::class, 'id_khotbah');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function kesaksians(): HasMany
    {
        return $this->hasMany(Kesaksian::class, 'id_done_khotbah');
    }
}