<?php

namespace App\Models\Models;

use App\Models\User;
use App\Models\Models\Khotbah;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatValidasi extends Model
{
    protected $table = 'riwayat_validasi';
    protected $primaryKey = 'id_riwayat_validasi';
    
    protected $fillable = [
        'id_khotbah',
        'id_user',
        'catatan',
        'validasi_transkrip',
        'validasi_ringkasan'
    ];

    protected $casts = [
        'validasi_transkrip' => 'string',
        'validasi_ringkasan' => 'string',
        'created_at' => 'datetime'
    ];

    // Konstanta untuk nilai enum
    const STATUS_SETUJU = 'setuju';
    const STATUS_REVISI = 'revisi';

    // Relasi ke Khotbah
    public function khotbah(): BelongsTo
    {
        return $this->belongsTo(Khotbah::class, 'id_khotbah', 'id_khotbah');
    }

    // Relasi ke User (Gembala)
    public function gembala(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    // Accessor untuk mengecek apakah transkrip disetujui
    public function isTranskripDisetujui(): bool
    {
        return $this->validasi_transkrip === self::STATUS_SETUJU;
    }

    // Accessor untuk mengecek apakah ringkasan disetujui
    public function isRingkasanDisetujui(): bool
    {
        return $this->validasi_ringkasan === self::STATUS_SETUJU;
    }

    // Accessor untuk mengecek apakah keduanya disetujui
    public function isFullyValidated(): bool
    {
        return $this->isTranskripDisetujui() && $this->isRingkasanDisetujui();
    }
}
