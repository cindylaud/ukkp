<?php

namespace App\Models\Models;

use App\Models\User;
use App\Models\Models\Khotbah;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class DoneKhotbah extends Model
{
    protected $table = 'done_khotbah';
    protected $primaryKey = 'id_done';
    
    protected $fillable = [
        'id_user',
        'id_khotbah',
        'mulai',
        'selesai',
        'durasi'
    ];

    protected $casts = [
        'mulai' => 'datetime',
        'selesai' => 'datetime',
        'durasi' => 'integer' // dalam detik
    ];

    // Relasi ke User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    // Relasi ke Khotbah
    public function khotbah(): BelongsTo
    {
        return $this->belongsTo(Khotbah::class, 'id_khotbah', 'id_khotbah');
    }

    // Method untuk menghitung durasi membaca
    public function hitungDurasi(): int
    {
        if ($this->mulai && $this->selesai) {
            return $this->selesai->diffInSeconds($this->mulai);
        }
        return 0;
    }

    // Method untuk memulai membaca
    public function mulaiMembaca(): void
    {
        $this->mulai = now();
        $this->save();
    }

    // Method untuk menyelesaikan membaca
    public function selesaiMembaca(): void
    {
        $this->selesai = now();
        $this->durasi = $this->hitungDurasi();
        $this->save();
    }

    // Method untuk mendapatkan durasi dalam format yang mudah dibaca
    public function getDurasiFormatted(): string
    {
        $durasi = $this->durasi ?? 0;
        $menit = floor($durasi / 60);
        $detik = $durasi % 60;
        
        return sprintf("%d menit %d detik", $menit, $detik);
    }

    // Method untuk membandingkan dengan estimasi
    public function bandingkanDenganEstimasi(): array
    {
        $estimasi = $this->khotbah->estimasi ?? 0; // dalam detik
        $durasi = $this->durasi ?? 0;
        
        $selisih = abs($durasi - $estimasi);
        $status = $durasi < $estimasi ? 'lebih cepat' : 'lebih lama';
        
        return [
            'estimasi' => $estimasi,
            'aktual' => $durasi,
            'selisih' => $selisih,
            'status' => $status,
            'pesan' => sprintf(
                "Anda membaca %s dari estimasi. Durasi baca: %s, Estimasi: %s",
                $status,
                $this->getDurasiFormatted(),
                sprintf("%d menit %d detik", floor($estimasi/60), $estimasi%60)
            )
        ];
    }
}
