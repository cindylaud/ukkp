<?php
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

$rows = DB::table('ayat_referensis')
    ->where('kitab','1Yo')
    ->whereBetween(DB::raw('CAST(ayat AS UNSIGNED)'), [15,17])
    ->get(['pasal','ayat']);

echo "total rows: " . count($rows) . "\n";

foreach ($rows as $r) {
    echo "pasal:[{$r->pasal}] ayat:[{$r->ayat}] len_pasal=".strlen($r->pasal)." len_ayat=".strlen($r->ayat)."\n";
}
