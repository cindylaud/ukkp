<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Kitab;

$k = Kitab::where('nama', '1Yo')->first();
echo "1Yo:\n";
echo "  nama: [" . $k->nama . "]\n";
echo "  nama_lengkap: [" . $k->nama_lengkap . "]\n";
echo "  nama_lengkap length: " . strlen($k->nama_lengkap) . "\n";
