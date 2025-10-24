<?php

namespace App\Models\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Kesaksian extends Model
{
    protected $table = 'kesaksian';
    protected $primaryKey = 'id_kesaksian';

    protected $fillable = [
        'id_user',
        'id_kategori_kesaksian',
        'judul',
        'isi_kesaksian',
        'tipe_penulisan', // enum: 'panduan' atau 'bebas'
        'sifat_publikasi', // enum: 'anonim' atau 'username'
        'jumlah_like',
        'jumlah_share'
    ];

    protected $casts = [
        'tanggal_upload' => 'datetime',
        'jumlah_like' => 'integer',
        'jumlah_share' => 'integer'
    ];

    // Konstanta untuk tipe penulisan
    const TIPE_PANDUAN = 'panduan';
    const TIPE_BEBAS = 'bebas';

    // Konstanta untuk sifat publikasi
    const PUBLIKASI_ANONIM = 'anonim';
    const PUBLIKASI_USERNAME = 'username';

    // Relasi ke User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    // Relasi ke KategoriKesaksian
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriKesaksian::class, 'id_kategori_kesaksian', 'id_kategori_kesaksian');
    }

    // Relasi ke KesaksianPanduan
    public function panduan(): HasOne
    {
        return $this->hasOne(KesaksianPanduan::class, 'id_kesaksian', 'id_kesaksian');
    }

    // Relasi ke ReviewKesaksian
    public function reviews(): HasMany
    {
        return $this->hasMany(ReviewKesaksian::class, 'id_kesaksian', 'id_kesaksian');
    }

    // Relasi ke ShareKesaksian
    public function shares(): HasMany
    {
        return $this->hasMany(ShareKesaksian::class, 'id_kesaksian', 'id_kesaksian');
    }

    // Helper method untuk cek apakah kesaksian anonim
    public function isAnonim(): bool
    {
        return $this->sifat_publikasi === self::PUBLIKASI_ANONIM;
    }

    // Helper method untuk cek apakah menggunakan panduan
    public function isPanduan(): bool
    {
        return $this->tipe_penulisan === self::TIPE_PANDUAN;
    }

    // Helper method untuk mendapatkan jumlah laporan
    public function getJumlahLaporan(): int
    {
        return $this->reviews()->whereNotNull('report')->count();
    }

    // Helper method untuk cek apakah perlu ditindaklanjuti admin
    public function perluDitindaklanjuti(): bool
    {
        return $this->getJumlahLaporan() > 3;
    }
}
