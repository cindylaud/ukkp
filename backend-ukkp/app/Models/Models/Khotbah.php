<?php

namespace App\Models\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Khotbah extends Model
{
    protected $table = 'khotbah';
    protected $primaryKey = 'id_khotbah';
    public $timestamps = true;

    protected $fillable = [
        'judul',
        'nama_pengkhotbah',
        'audio_file',
        'durasi',
        'tanggal',
        'transkrip_awal',
        'transkrip_final',
        'ringkasan_awal',
        'ringkasan_final',
        'estimasi',
        'id_user',
        'id_status_khotbah',
        'tanggal_upload',
        'jumlah_like',
        'jumlah_share'
    ];

    protected $casts = [
        'tanggal_upload' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relasi ke User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    // Relasi ke StatusKhotbah
    public function status(): BelongsTo
    {
        return $this->belongsTo(StatusKhotbah::class, 'id_status_khotbah', 'id_status_khotbah');
    }

    // Relasi ke TopikKhotbah (many-to-many melalui khotbah_topik)
    public function topiks()
    {
        return $this->belongsToMany(TopikKhotbah::class, 'khotbah_topik', 'id_khotbah', 'id_topik_khotbah');
    }

    // Relasi ke LikeKhotbah
    public function likes(): HasMany
    {
        return $this->hasMany(LikeKhotbah::class, 'id_khotbah', 'id_khotbah');
    }

    // Relasi ke BookmarkKhotbah
    public function bookmarks(): HasMany
    {
        return $this->hasMany(BookmarkKhotbah::class, 'id_khotbah', 'id_khotbah');
    }

    // Relasi ke DoneKhotbah
    public function doneKhotbahs(): HasMany
    {
        return $this->hasMany(DoneKhotbah::class, 'id_khotbah', 'id_khotbah');
    }

    // Relasi ke AyatReferensi (many-to-many)
    public function ayatReferensis(): BelongsToMany
    {
        return $this->belongsToMany(AyatReferensi::class, 'ayat_referensi_khotbah', 'id_khotbah', 'id_ayat_referensi');
    }

    // Relasi ke Refleksi
    public function refleksis(): HasMany
    {
        return $this->hasMany(Refleksi::class, 'id_khotbah', 'id_khotbah');
    }

    // Relasi ke RiwayatValidasi
    public function riwayatValidasis(): HasMany
    {
        return $this->hasMany(RiwayatValidasi::class, 'id_khotbah', 'id_khotbah');
    }
}
