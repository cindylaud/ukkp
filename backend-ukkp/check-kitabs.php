<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$kitabs = DB::table('kitabs')->get();
echo "Total: " . $kitabs->count() . "\n";
echo "===========================================\n";

foreach ($kitabs as $k) {
    echo $k->nama . " | " . ($k->nama_lengkap ?? 'NULL') . "\n";
}
