<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== CHECK DATABASE TRIGGERS ===\n";

$triggers = DB::select("SHOW TRIGGERS FROM dbukkp WHERE `Table` = 'khotbahs'");

if (count($triggers) > 0) {
    echo "❌ TRIGGERS FOUND:\n";
    foreach ($triggers as $trigger) {
        echo "- {$trigger->Trigger}: {$trigger->Event} {$trigger->Timing}\n";
        echo "  Statement: {$trigger->Statement}\n\n";
    }
} else {
    echo "✅ No triggers found on khotbahs table\n";
}

echo "\n=== CHECK STORED PROCEDURES ===\n";
$procedures = DB::select("SHOW PROCEDURE STATUS WHERE Db = 'dbukkp'");

if (count($procedures) > 0) {
    echo "Found procedures:\n";
    foreach ($procedures as $proc) {
        echo "- {$proc->Name}\n";
    }
} else {
    echo "✅ No stored procedures\n";
}
