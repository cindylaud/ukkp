<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== CHECK MYSQL EVENTS ===\n\n";

try {
    $events = DB::select("SHOW EVENTS FROM dbukkp");
    
    if (count($events) > 0) {
        echo "❌ FOUND SCHEDULED EVENTS:\n";
        foreach ($events as $event) {
            echo "Event: {$event->Name}\n";
            echo "  Definer: {$event->Definer}\n";
            echo "  Interval: {$event->{'Interval Value'}} {$event->{'Interval Field'}}\n";
            echo "  Starts: {$event->Starts}\n";
            echo "  Status: {$event->Status}\n\n";
        }
    } else {
        echo "✅ No scheduled events\n";
    }
} catch (\Exception $e) {
    echo "Error: {$e->getMessage()}\n";
}

echo "\n=== CHECK EVENT SCHEDULER STATUS ===\n";
$scheduler = DB::select("SHOW VARIABLES LIKE 'event_scheduler'");
foreach ($scheduler as $var) {
    echo "{$var->Variable_name}: {$var->Value}\n";
}

echo "\n=== CHECK PROCESSLIST (running queries) ===\n";
$processes = DB::select("SHOW FULL PROCESSLIST");
foreach ($processes as $proc) {
    if (stripos($proc->Info, 'khotbah') !== false || stripos($proc->Info, 'topik') !== false) {
        echo "Process #{$proc->Id}: {$proc->User}@{$proc->Host}\n";
        echo "  DB: {$proc->db}\n";
        echo "  Command: {$proc->Command}\n";
        echo "  State: {$proc->State}\n";
        echo "  Info: {$proc->Info}\n\n";
    }
}
