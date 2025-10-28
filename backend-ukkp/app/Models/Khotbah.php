<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Khotbah extends Model
{
    protected $table = 'khotbah';
    protected $primaryKey = 'id_khotbah';
    protected $guarded = [];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(StatusKhotbah::class, 'id_status_khotbah');
    }

    public function doneKhotbahs(): HasMany
    {
        return $this->hasMany(DoneKhotbah::class, 'id_khotbah');
    }

    public function likes(): HasMany
    {
        return $this->hasMany(LikeKhotbah::class, 'id_khotbah');
    }

    public function bookmarks(): HasMany
    {
        return $this->hasMany(BookmarkKhotbah::class, 'id_khotbah');
    }

    public function topiks(): BelongsToMany
    {
        return $this->belongsToMany(
            TopikKhotbah::class,
            'khotbah_topik',
            'id_khotbah',
            'id_topik_khotbah'
        );
    }

    public function ayatReferensis(): BelongsToMany
    {
        return $this->belongsToMany(
            AyatReferensi::class,
            'khotbah_ayat',
            'id_khotbah',
            'id_ayat_referensi'
        );
    }
}