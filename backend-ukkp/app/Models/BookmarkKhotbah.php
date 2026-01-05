<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookmarkKhotbah extends Model
{
    protected $table = 'simpan_khotbahs';
    protected $primaryKey = 'id_simpan';
    public $timestamps = true;
    
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'id_user',
        'id_khotbah'
    ];

    // Relasi ke User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    // Relasi ke Khotbah
    public function khotbah(): BelongsTo
    {
        return $this->belongsTo(Khotbah::class, 'id_khotbah', 'id_khotbah');
    }
}
