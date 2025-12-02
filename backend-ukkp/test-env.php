<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing env() function:\n";
echo "GOOGLE_PROJECT_ID: " . env('GOOGLE_PROJECT_ID') . "\n";
echo "GOOGLE_BUCKET: " . env('GOOGLE_BUCKET') . "\n";
echo "GOOGLE_APPLICATION_CREDENTIALS: " . env('GOOGLE_APPLICATION_CREDENTIALS') . "\n";
echo "\nTesting config() function:\n";
echo "app.name: " . config('app.name') . "\n";
