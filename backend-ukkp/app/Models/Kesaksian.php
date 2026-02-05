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
    public $timestamps = true;

    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $appends = ['display_nama', 'display_author'];
    
    protected $casts = [
        'created_at' => 'datetime'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function doneKhotbah(): BelongsTo
    {
        return $this->belongsTo(DoneKhotbah::class, 'id_done_khotbah');
    }

    public function statusKesaksian(): BelongsTo
    {
        return $this->belongsTo(StatusKesaksian::class, 'id_status_kesaksian', 'id_status_kesaksian');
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

    // Single category relationship using id_kategori_kesaksian
    public function kategoriKesaksian(): BelongsTo
    {
        return $this->belongsTo(KategoriKesaksian::class, 'id_kategori_kesaksian', 'id_kategori_kesaksian');
    }

    // New many-to-many relationship for multiple categories
    public function kategoris(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(
            KategoriKesaksian::class,
            'kesaksian_kategoris',
            'id_kesaksian',
            'id_kategori_kesaksian',
            'id_kesaksian',
            'id_kategori_kesaksian'
        );
    }

    public function panduan(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(KesaksianPanduan::class, 'id_kesaksian', 'id_kesaksian');
    }

    public function likes(): HasMany
    {
        return $this->hasMany(LikeKesaksian::class, 'id_kesaksian', 'id_kesaksian');
    }

    // Reports relationship (via ReviewKesaksian where laporan is not null)
    public function reports(): HasMany
    {
        return $this->hasMany(ReviewKesaksian::class, 'id_kesaksian', 'id_kesaksian')
                    ->whereNotNull('laporan');
    }

    /**
     * Nama yang ditampilkan di tampilan publik.
     */
    public function getDisplayNamaAttribute(): string
    {
        return $this->displayAuthor; // backward compatibility
    }

    /**
     * Nama penulis untuk tampilan publik (jemaat, landing).
     * - Anonim: masking atau "Anonim" bila kosong.
     * - Non-anonim: username jika ada, fallback ke nama.
     */
    public function getDisplayAuthorAttribute(): string
    {
        $user = $this->user;

        $username = trim((string) ($user?->username ?? ''));
        $nama = trim((string) ($user?->nama ?? ''));

        $isAnon = in_array(strtolower((string) $this->anonim), ['yes', '1', 'true'], true);

        // Non-anonim: username > nama > Tanpa Nama
        if (! $isAnon) {
            if ($username !== '') {
                return $username;
            }
            if ($nama !== '') {
                return $nama;
            }
            return 'Tanpa Nama';
        }

        // Anonim: mask jika ada nama/username, else Anonim
        $base = $username !== '' ? $username : ($nama !== '' ? $nama : 'Anonim');
        $len = mb_strlen($base);

        if ($base === 'Anonim' || $len === 0) {
            return 'Anonim';
        }

        if ($len <= 2) {
            return mb_substr($base, 0, 1) . '*';
        }

        if ($len <= 4) {
            return mb_substr($base, 0, 1) . str_repeat('*', $len - 2) . mb_substr($base, -1);
        }

        return mb_substr($base, 0, 2) . str_repeat('*', $len - 3) . mb_substr($base, -1);
    }
}