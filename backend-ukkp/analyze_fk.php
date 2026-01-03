<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== ANALISIS FOREIGN KEY CONSTRAINTS ===\n\n";

$tables = [
    'bagi_kesaksians',
    'bagi_khotbahs',
    'kesaksians',
    'kesaksian_panduans',
    'khotbahs',
    'refleksis',
    'review_kesaksians',
    'riwayat_validasis',
    'selesai_khotbahs',
    'simpan_khotbahs',
    'suka_kesaksians',
    'suka_khotbahs',
    'khotbah_topiks',
    'ayat_referensi_khotbahs',
];

foreach ($tables as $table) {
    $fks = DB::select("
        SELECT 
            CONSTRAINT_NAME,
            COLUMN_NAME,
            REFERENCED_TABLE_NAME,
            REFERENCED_COLUMN_NAME
        FROM information_schema.KEY_COLUMN_USAGE
        WHERE TABLE_SCHEMA = 'dbukkp'
        AND TABLE_NAME = ?
        AND REFERENCED_TABLE_NAME IS NOT NULL
    ", [$table]);
    
    if (count($fks) > 0) {
        echo "📌 {$table}:\n";
        foreach ($fks as $fk) {
            echo "  - {$fk->COLUMN_NAME} → {$fk->REFERENCED_TABLE_NAME}.{$fk->REFERENCED_COLUMN_NAME}\n";
        }
        echo "\n";
    }
}

echo "\n=== YANG MEREFERENSI KHOTBAHS ===\n";
$refs = DB::select("
    SELECT 
        TABLE_NAME,
        COLUMN_NAME
    FROM information_schema.KEY_COLUMN_USAGE
    WHERE TABLE_SCHEMA = 'dbukkp'
    AND REFERENCED_TABLE_NAME = 'khotbahs'
");

foreach ($refs as $ref) {
    echo "- {$ref->TABLE_NAME}.{$ref->COLUMN_NAME} → khotbahs\n";
}

echo "\n=== YANG MEREFERENSI KESAKSIANS ===\n";
$refs2 = DB::select("
    SELECT 
        TABLE_NAME,
        COLUMN_NAME
    FROM information_schema.KEY_COLUMN_USAGE
    WHERE TABLE_SCHEMA = 'dbukkp'
    AND REFERENCED_TABLE_NAME = 'kesaksians'
");

foreach ($refs2 as $ref) {
    echo "- {$ref->TABLE_NAME}.{$ref->COLUMN_NAME} → kesaksians\n";
}
