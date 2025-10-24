<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Model;

class TopikKhotbah extends Model
{
    protected $table = 'topik_khotbah';
    protected $primaryKey = 'id_topik_khotbah';
    public $timestamps = false;

    protected $fillable = [
        'nama_topik'
    ];

    // Relasi ke Khotbah (many-to-many melalui khotbah_topik)
    public function khotbahs()
    {
        return $this->belongsToMany(Khotbah::class, 'khotbah_topik', 'id_topik_khotbah', 'id_khotbah');
    }
}
