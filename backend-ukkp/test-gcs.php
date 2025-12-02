<?php
/**
 * Test GCS Connection and Permissions
 */

require __DIR__ . '/vendor/autoload.php';

use Google\Cloud\Storage\StorageClient;

putenv('GOOGLE_APPLICATION_CREDENTIALS=' . __DIR__ . '/storage/app/google/ukkp-gcs.json');
$keyFilePath = __DIR__ . '/storage/app/google/ukkp-gcs.json';

if (!file_exists($keyFilePath)) {
    die("❌ Credentials file not found at: {$keyFilePath}\n");
}

echo "✅ Credentials file found: {$keyFilePath}\n";

$projectId = 'peaceful-bruin-479114-h0';
$bucketName = 'ukkp-audio';

try {
    echo "🔄 Creating StorageClient...\n";
    $gcs = new StorageClient([
        'keyFilePath' => $keyFilePath,
        'projectId'   => $projectId,
    ]);
    echo "✅ StorageClient created\n";

    echo "🔄 Getting bucket: {$bucketName}...\n";
    $bucket = $gcs->bucket($bucketName);
    
    echo "🔄 Checking bucket exists...\n";
    if ($bucket->exists()) {
        echo "✅ Bucket exists: gs://{$bucketName}\n";
    } else {
        die("❌ Bucket does not exist: {$bucketName}\n");
    }

    echo "🔄 Testing bucket permissions (list objects)...\n";
    $objects = $bucket->objects(['prefix' => 'audio/', 'maxResults' => 5]);
    $count = 0;
    foreach ($objects as $object) {
        $count++;
        echo "   - {$object->name()}\n";
    }
    echo "✅ Listed {$count} objects in audio/ folder\n";

    echo "🔄 Testing upload permission (create test file)...\n";
    $testContent = "Test upload at " . date('Y-m-d H:i:s');
    $testObjectName = 'test/test-' . time() . '.txt';
    
    $bucket->upload($testContent, [
        'name' => $testObjectName,
        'metadata' => ['contentType' => 'text/plain']
    ]);
    echo "✅ Upload successful: gs://{$bucketName}/{$testObjectName}\n";

    echo "🔄 Cleaning up test file...\n";
    $bucket->object($testObjectName)->delete();
    echo "✅ Test file deleted\n";

    echo "\n✅ ALL TESTS PASSED! GCS access is working correctly.\n";
    echo "Project: {$projectId}\n";
    echo "Bucket: {$bucketName}\n";
    echo "Credentials: {$keyFilePath}\n";

} catch (\Exception $e) {
    echo "\n❌ ERROR: " . $e->getMessage() . "\n";
    echo "\nStack trace:\n";
    echo $e->getTraceAsString() . "\n";
    exit(1);
}
