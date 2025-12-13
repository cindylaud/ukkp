<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Kitab;
use App\Models\AyatReferensi;
use Illuminate\Support\Facades\DB;

echo "=== KITABS ===\n";
$kitabs = Kitab::all(['nama', 'nama_lengkap'])->toArray();
foreach ($kitabs as $k) {
    echo "  {$k['nama']} => {$k['nama_lengkap']}\n";
}

echo "\n=== SAMPLE AYATS (First 10) ===\n";
$ayats = AyatReferensi::limit(10)->get(['kitab', 'pasal', 'ayat', 'firman']);
foreach ($ayats as $a) {
    echo "  {$a->kitab} {$a->pasal}:{$a->ayat} => " . substr($a->firman, 0, 50) . "...\n";
}

echo "\n=== DISTINCT KITABS IN AYAT_REFERENSIS ===\n";
$distinctKitabs = DB::table('ayat_referensis')->select('kitab')->distinct()->orderBy('kitab')->pluck('kitab')->toArray();
foreach ($distinctKitabs as $kitab) {
    $count = DB::table('ayat_referensis')->where('kitab', $kitab)->count();
    echo "  $kitab: $count ayats\n";
}

echo "\n=== CHECK FOR '1 YOHANES' (Long Name) ===\n";
$hasLong = DB::table('ayat_referensis')->where('kitab', '1 Yohanes')->count();
echo "  '1 Yohanes' count: $hasLong\n";

echo "\n=== CHECK FOR '1Yo' (Abbreviation) ===\n";
$hasAbbrev = DB::table('ayat_referensis')->where('kitab', '1Yo')->count();
echo "  '1Yo' count: $hasAbbrev\n";

echo "\n=== CHECK 1Yo 2:15-17 ===\n";
$check = DB::table('ayat_referensis')
    ->where('kitab', '1Yo')
    ->where('pasal', '2')
    ->whereBetween('ayat', [15, 17])
    ->get(['pasal', 'ayat', 'firman']);
echo "  Records found: " . count($check) . "\n";
foreach ($check as $c) {
    echo "    {$c->pasal}:{$c->ayat}\n";
}
