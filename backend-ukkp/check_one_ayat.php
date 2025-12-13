<?php
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\AyatReferensi;

$a = AyatReferensi::where('kitab','1Yo')->where('pasal','2')->where('ayat','15')->first();
var_dump($a ? $a->toArray() : null);
