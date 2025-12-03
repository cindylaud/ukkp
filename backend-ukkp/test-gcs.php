<?php

require __DIR__ . '/vendor/autoload.php';
use Google\Cloud\Storage\StorageClient;

$credentials = realpath(__DIR__ . '/storage/app/google/ukkp-gcs.json');
putenv("GOOGLE_APPLICATION_CREDENTIALS=$credentials");

echo "\n🔍 Credentials: $credentials\n";

// Load JSON
$json = json_decode(file_get_contents($credentials), true);
echo "🔍 project_id in JSON: {$json['project_id']}\n";
echo "🔍 client_email: {$json['client_email']}\n\n";

$projectId  = $json['project_id'];
$bucketName = 'ukkp-audio';

try {
    echo "🚀 Creating StorageClient...\n";
    $storage = new StorageClient([
        'projectId' => $projectId,
        'keyFilePath' => $credentials
    ]);

    echo "📦 Fetching bucket: $bucketName...\n";
    $bucket = $storage->bucket($bucketName);

    echo "🔎 Checking bucket exists...\n";
    if (!$bucket->exists()) {
        die("❌ Bucket NOT FOUND in project $projectId\n");
    }

    echo "✅ Bucket exists!\n";
    
    echo "🔄 Listing objects...\n";
    $objects = $bucket->objects(['maxResults' => 5]);
    foreach ($objects as $obj) {
        echo "   - " . $obj->name() . "\n";
    }

    echo "🎉 SUCCESS — GCS connection works!\n";

} catch (Exception $e) {
    echo "\n❌ ERROR:\n";
    echo $e->getMessage() . "\n\n";
    echo $e->getTraceAsString();
}
