<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Khotbah;
use App\Models\User;
use App\Models\ReviewKhotbah;

echo "Creating test comments for all khotbahs...\n";

$khotbahs = Khotbah::take(5)->get();
$users = User::take(10)->get();

foreach ($khotbahs as $index => $khotbah) {
    for ($i = 0; $i < 3; $i++) {
        $user = $users->random();
        $comments = [
            "Khotbah ini sangat menginspirasi saya untuk lebih dekat dengan Tuhan.",
            "Penjelasan tentang {$khotbah->judul} sungguh membantu pemahaman saya.",
            "Pesan utama dari khotbah ini sangat relevan dengan kehidupan saya hari ini.",
            "Terima kasih telah berbagi firman Tuhan dengan penuh makna.",
            "Khotbah ini memberikan perspektif baru tentang iman saya."
        ];
        
        ReviewKhotbah::create([
            'id_khotbah' => $khotbah->id_khotbah,
            'id_user' => $user->id_user,
            'komentar' => $comments[array_rand($comments)]
        ]);
    }
}

echo "✓ Test comments created!\n";
echo "Total comments: " . ReviewKhotbah::count() . "\n";
echo "With komentar: " . ReviewKhotbah::whereNotNull('komentar')->count() . "\n";
