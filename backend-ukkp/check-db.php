<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
$k = App\Models\Khotbah::latest()->first();
if ($k) {
    echo 'ID: ' . $k->id . PHP_EOL;
    echo 'Status: ' . $k->status . PHP_EOL;
    echo 'Audio: ' . $k->audio_file . PHP_EOL;
    echo 'Transkrip length: ' . strlen($k->transkrip_awal ?? '') . ' chars' . PHP_EOL;
    echo 'Ringkasan length: ' . strlen($k->ringkasan_awal ?? '') . ' chars' . PHP_EOL;
    if ($k->transkrip_awal) {
        echo 'Transkrip preview: ' . substr($k->transkrip_awal, 0, 100) . '...' . PHP_EOL;
    }
} else {
    echo 'No khotbah found' . PHP_EOL;
}
