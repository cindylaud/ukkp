<?php
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Khotbah;
use App\Services\AyatReferensiService;

$k = Khotbah::find(206);
if (!$k) {
    echo "Khotbah 206 not found\n";
    exit;
}

$res = AyatReferensiService::addRange($k, '1Yo', 2, 15, 17);
var_export($res);
echo "\n";
