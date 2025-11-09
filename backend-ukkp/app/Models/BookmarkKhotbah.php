<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookmarkKhotbah extends Model
{
    protected $table = 'bookmark_khotbahs';
    protected $primaryKey = 'id_bookmark';
    public $timestamps = true;
    const UPDATED_AT = null; // Disable updated_at

    protected $fillable = [
        'id_user',
        'id_khotbah'
    ];

    protected $casts = [
        'created_at' => 'datetime'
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
