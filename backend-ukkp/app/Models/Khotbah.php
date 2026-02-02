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
    protected $guarded = [];
    
    protected $fillable = [
        'judul',
        'nama_pengkhotbah',
        'id_pengkhotbah',  // NEW: FK ke tabel pengkhotbahs
        'tanggal_khotbah',
        'audio_file',
        'transkrip_awal',
        'transkrip_final',
        'ringkasan_awal',
        'ringkasan_final',
        'pesan_utama',
        'id_status_khotbah',
        'estimasi',
        'status_highlight',
        'summary_status'
    ];

    protected $casts = [
        'tanggal_khotbah' => 'date',
        'summary_status' => 'string', // Or use enum class if available in Laravel version
    ];

    public function getRouteKeyName()
    {
        return 'id_khotbah';
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(StatusKhotbah::class, 'id_status_khotbah');
    }

    public function statusKhotbah(): BelongsTo
    {
        return $this->belongsTo(StatusKhotbah::class, 'id_status_khotbah');
    }

    /**
     * Relasi ke pengkhotbah (many to one)
     * NEW: Untuk normalisasi data pengkhotbah
     */
    public function pengkhotbah(): BelongsTo
    {
        return $this->belongsTo(Pengkhotbah::class, 'id_pengkhotbah', 'id_pengkhotbah');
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

    /**
     * Get status display with consistent color scheme across all pages
     * SINGLE SOURCE OF TRUTH for status colors
     */
    public function getStatusDisplay(): array
    {
        $statusId = $this->id_status_khotbah;
        $statusLabel = $this->statusKhotbah->nama_status ?? 'Draft';

        return match($statusId) {
            StatusKhotbah::DRAFT => [
                'label' => $statusLabel,
                'bg' => '#E5E7EB',
                'text' => '#374151'
            ],
            StatusKhotbah::EDIT_ADMIN => [
                'label' => $statusLabel,
                'bg' => '#BFDBFE',
                'text' => '#1E3A8A'
            ],
            StatusKhotbah::VALIDASI_GEMBALA => [
                'label' => $statusLabel,
                'bg' => '#E9D5FF',
                'text' => '#6B21A8'
            ],
            StatusKhotbah::SIAP_DIPUBLIKASI => [
                'label' => $statusLabel,
                'bg' => '#FEF3C7',
                'text' => '#92400E'
            ],
            StatusKhotbah::DIPUBLIKASI => [
                'label' => $statusLabel,
                'bg' => '#1E3A8A',
                'text' => '#FFFFFF'
            ],
            default => [
                'label' => $statusLabel,
                'bg' => '#E5E7EB',
                'text' => '#374151'
            ]
        };
    }


    /**
     * Accessor untuk mendapatkan nama pengkhotbah dengan fallback
     * Prioritas:
     * 1. Dari relasi pengkhotbah (normalized)
     * 2. Dari kolom legacy nama_pengkhotbah (backward compatibility)
     */
    public function getNamaPengkhotbahDisplayAttribute(): string
    {
        // Jika ada relasi pengkhotbah, gunakan nama dari sana
        if ($this->pengkhotbah) {
            return $this->pengkhotbah->nama_pengkhotbah;
        }

        // Fallback ke kolom legacy untuk data lama
        return $this->nama_pengkhotbah ?? 'Tidak diketahui';
    }
}