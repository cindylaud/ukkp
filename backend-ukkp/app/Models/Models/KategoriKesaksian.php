<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriKesaksian extends Model
{
    protected $table = 'kategori_kesaksian';
    protected $primaryKey = 'id_kategori_kesaksian';
    public $timestamps = false;

    protected $fillable = [
        'nama_kategori'
    ];

    // Relasi ke Kesaksian
    public function kesaksians(): HasMany
    {
        return $this->hasMany(Kesaksian::class, 'id_kategori_kesaksian', 'id_kategori_kesaksian');
    }
}
