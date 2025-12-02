<?php
/**
 * Test GCS Upload with Real File (Simulated Controller Environment)
 */

require __DIR__ . '/vendor/autoload.php';

use Google\Cloud\Storage\StorageClient;
use App\Helpers\GCSHelper;

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "🔄 Testing GCS Upload Flow (Controller Simulation)...\n\n";

// Simulate controller environment
$keyFilePath = GCSHelper::resolveCredentials();
$projectId = env('GOOGLE_PROJECT_ID', 'peaceful-bruin-479114-h0');
$bucketName = env('GOOGLE_BUCKET', 'ukkp-audio');

echo "✅ Credentials: {$keyFilePath}\n";
echo "✅ Project ID: {$projectId}\n";
echo "✅ Bucket Name: {$bucketName}\n\n";

if (empty($projectId) || empty($bucketName)) {
    die("❌ GCS configuration missing!\n");
}

try {
    echo "🔄 Creating StorageClient...\n";
            putenv('GOOGLE_APPLICATION_CREDENTIALS=' . __DIR__ . '/storage/app/google/ukkp-gcs.json');
            $gcs = new StorageClient([
                'keyFilePath' => __DIR__ . '/storage/app/google/ukkp-gcs.json',
                'projectId'   => $projectId,
            ]);
    echo "✅ StorageClient created\n";

    echo "🔄 Getting bucket: {$bucketName}...\n";
    $bucket = $gcs->bucket($bucketName);
    echo "✅ Bucket retrieved\n";

    echo "🔄 Testing upload with small test file...\n";
    $testContent = "Test upload from AdminKhotbahController simulation at " . date('Y-m-d H:i:s');
    $testObjectName = 'test/controller-test-' . time() . '.txt';
    
    $bucket->upload($testContent, [
        'name' => $testObjectName,
        'metadata' => ['contentType' => 'text/plain']
    ]);
    echo "✅ Upload successful: gs://{$bucketName}/{$testObjectName}\n";

    echo "🔄 Verifying object exists...\n";
    $object = $bucket->object($testObjectName);
    if ($object->exists()) {
        echo "✅ Object verified: {$testObjectName}\n";
        $info = $object->info();
        echo "   Size: " . $info['size'] . " bytes\n";
        echo "   Content-Type: " . $info['contentType'] . "\n";
    }

    echo "🔄 Cleaning up test file...\n";
    $object->delete();
    echo "✅ Test file deleted\n";

    echo "\n✅✅✅ ALL TESTS PASSED! Controller GCS upload flow is working correctly.\n";
    
} catch (\Exception $e) {
    echo "\n❌ ERROR: " . $e->getMessage() . "\n";
    echo "\nStack trace:\n";
    echo $e->getTraceAsString() . "\n";
    exit(1);
}
