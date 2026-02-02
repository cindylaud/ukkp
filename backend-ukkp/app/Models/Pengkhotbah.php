<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengkhotbah extends Model
{
    protected $table = 'pengkhotbahs';
    protected $primaryKey = 'id_pengkhotbah';
    protected $guarded = [];
    
    protected $fillable = [
        'nama_pengkhotbah',
    ];

    /**
     * Relasi ke khotbah (one to many)
     * Satu pengkhotbah bisa memiliki banyak khotbah
     */
    public function khotbahs(): HasMany
    {
        return $this->hasMany(Khotbah::class, 'id_pengkhotbah', 'id_pengkhotbah');
    }

    /**
     * Get khotbah count untuk statistik
     */
    public function getKhotbahCountAttribute(): int
    {
        return $this->khotbahs()->count();
    }

    /**
     * Scope untuk pencarian nama pengkhotbah
     */
    public function scopeSearch($query, $keyword)
    {
        return $query->where('nama_pengkhotbah', 'like', "%{$keyword}%");
    }

    /**
     * Order by nama secara default
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('nama_pengkhotbah');
    }
}
