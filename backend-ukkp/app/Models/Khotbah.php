<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Khotbah extends Model
{
    protected $table = 'khotbahs';
    protected $primaryKey = 'id_khotbah';
    // Use guarded empty to allow mass assignment of all valid columns
    protected $guarded = [];
    // Align fillable with actual migration columns (optional clarity)
    protected $fillable = [
        'judul',
        'nama_pengkhotbah',
        'tanggal_khotbah',
        'audio_file',
        'transkrip_awal',
        'transkrip_final',
        'ringkasan_awal',
        'ringkasan_final',
        'processing_status',
        'processing_percent',
        'processing_message',
        'id_status_khotbah',
        'estimasi',
        'status_highlight'
    ];

    protected $casts = [
        'tanggal_khotbah' => 'date',
        'processing_percent' => 'integer',
    ];

    public function getRouteKeyName()
    {
        return 'id_khotbah';
    }

    // Note: khotbahs table doesn't have id_user FK, uses nama_pengkhotbah string instead
    // public function user(): BelongsTo
    // {
    //     return $this->belongsTo(User::class, 'id_user');
    // }

    public function status(): BelongsTo
    {
        return $this->belongsTo(StatusKhotbah::class, 'id_status_khotbah');
    }

    public function statusKhotbah(): BelongsTo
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

    public function refleksis(): HasMany
    {
        return $this->hasMany(Refleksi::class, 'id_khotbah');
    }

    public function topiks(): BelongsToMany
    {
        return $this->belongsToMany(
            TopikKhotbah::class,
            'khotbah_topiks',
            'id_khotbah',
            'id_topik_khotbah'
        );
    }

    public function ayatReferensis(): BelongsToMany
    {
        return $this->belongsToMany(
            AyatReferensi::class,
            'ayat_referensi_khotbahs',
            'id_khotbah',
            'id_ayat_referensi'
        );
    }
}