<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== CHECK khotbah_topiks TABLE STRUCTURE ===\n\n";

$columns = DB::select("DESCRIBE khotbah_topiks");

foreach ($columns as $col) {
    echo "Column: {$col->Field}\n";
    echo "  Type: {$col->Type}\n";
    echo "  Null: {$col->Null}\n";
    echo "  Key: {$col->Key}\n";
    echo "  Default: " . ($col->Default ?? 'NULL') . "\n";
    echo "  Extra: {$col->Extra}\n\n";
}

// Check if there are any foreign key constraints with CASCADE
echo "=== FOREIGN KEY CONSTRAINTS ===\n\n";
$fks = DB::select("
    SELECT 
        CONSTRAINT_NAME,
        TABLE_NAME,
        COLUMN_NAME,
        REFERENCED_TABLE_NAME,
        REFERENCED_COLUMN_NAME,
        UPDATE_RULE,
        DELETE_RULE
    FROM information_schema.KEY_COLUMN_USAGE
    JOIN information_schema.REFERENTIAL_CONSTRAINTS USING (CONSTRAINT_NAME, CONSTRAINT_SCHEMA)
    WHERE TABLE_SCHEMA = 'dbukkp'
    AND (TABLE_NAME = 'khotbah_topiks' OR REFERENCED_TABLE_NAME = 'khotbahs')
");

foreach ($fks as $fk) {
    echo "FK: {$fk->CONSTRAINT_NAME}\n";
    echo "  {$fk->TABLE_NAME}.{$fk->COLUMN_NAME} -> {$fk->REFERENCED_TABLE_NAME}.{$fk->REFERENCED_COLUMN_NAME}\n";
    echo "  ON UPDATE: {$fk->UPDATE_RULE} | ON DELETE: {$fk->DELETE_RULE}\n\n";
}
