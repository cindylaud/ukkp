<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kesaksian extends Model
{
    protected $table = 'kesaksians';
    protected $primaryKey = 'id_kesaksian';
    protected $guarded = [];
    public $timestamps = false; // only created_at exists, no updated_at
    protected $appends = ['display_nama'];
    
    protected $casts = [
        'created_at' => 'datetime',
        // no special casts now
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id_user', 'id_user');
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

    public function kategoriKesaksian(): BelongsTo
    {
        return $this->belongsTo(KategoriKesaksian::class, 'kategori_kesaksian_id_kategori', 'id_kategori_kesaksian');
    }

    public function panduan(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(KesaksianPanduan::class, 'id_kesaksian', 'id_kesaksian');
    }

    public function likes(): HasMany
    {
        return $this->hasMany(LikeKesaksian::class, 'id_kesaksian', 'id_kesaksian');
    }

    /**
     * Attribute accessor untuk nama yang ditampilkan.
     * Jika anonim = 'yes' maka generate masked username on-the-fly, kalau tidak pakai username asli.
     */
    public function getDisplayNamaAttribute(): string
    {
        if ($this->anonim === 'yes') {
            // Generate masked username dari user terkait
            if ($this->user) {
                $username = $this->user->username ?? $this->user->name ?? 'user';
                $len = mb_strlen($username);
                
                if ($len <= 2) {
                    return str_repeat('*', $len) . '****';
                } elseif ($len <= 4) {
                    return mb_substr($username, 0, 1) . '***' . mb_substr($username, -1) . '****';
                } else {
                    return mb_substr($username, 0, 2) . '***' . mb_substr($username, -2) . '****';
                }
            }
            return 'Anonim';
        }
        // Tidak anonim: tampilkan username asli
        return optional($this->user)->username ?: 'Tanpa Nama';
    }
}