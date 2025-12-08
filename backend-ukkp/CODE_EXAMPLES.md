# 💻 CODE EXAMPLES & USAGE

## 1️⃣ Using SummarizationService

### Basic Usage
```php
use App\Services\SummarizationService;

class MyController extends Controller
{
    public function getSummary(SummarizationService $service)
    {
        $text = "Long transcript text here...";
        
        $result = $service->summarize($text);
        
        // Result is always an array, never null
        echo "Summary: " . $result['summary'];
        echo "Main: " . $result['main_message'];
    }
}
```

### With Dependency Injection
```php
use App\Services\SummarizationService;

class SummarizeKhotbahJob implements ShouldQueue
{
    public function handle(SummarizationService $service)
    {
        $khotbah = Khotbah::find($this->khotbahId);
        
        $result = $service->summarize($khotbah->transkrip_final);
        
        $khotbah->update([
            'ringkasan_awal' => $result['summary'],
            'pesan_utama' => $result['main_message'],
        ]);
    }
}
```

### Error-Safe Usage
```php
// Service NEVER throws exception
// Always returns array with valid keys
$result = $service->summarize($text);

// Safe to use directly
$summary = $result['summary'] ?? '[No summary]';
$message = $result['main_message'] ?? '[No message]';

// Both variables are guaranteed to have string values
echo $summary;  // Will never be null
echo $message;  // Will never be null
```

---

## 2️⃣ Using TranscriptFormatter

### Complete Formatting
```php
use App\Services\TranscriptFormatter;

$dirtyTranscript = <<<'TEXT'
Jadi gitu ya, hari ini kita ngomongin tentang iman nah misalnya gitu ya, 
iman itu penting gitu ya gitu ya. Oke hmm kalau kita percaya sama Tuhan
nah gitu doang, kita akan kuat menghadapi tantangan... tantangan... hidup.
TEXT;

$clean = TranscriptFormatter::format($dirtyTranscript);

echo $clean;
// Output:
// Jadi hari ini kita ngomongin tentang iman, misalnya iman itu penting. 
// Kalau kita percaya sama Tuhan, kita akan kuat menghadapi tantangan 
// hidup.
```

### Partial Cleaning
```php
// Just remove fillers
$noFillers = TranscriptFormatter::removeFillerWords($text);

// Just remove duplicate words
$noDuplicates = TranscriptFormatter::removeDuplicateWords($text);

// Just clean punctuation
$cleanPunct = TranscriptFormatter::cleanPunctuation($text);

// Remove short noise lines
$noNoise = TranscriptFormatter::removeNoise($text, 10); // min 10 chars
```

---

## 3️⃣ Dispatching Jobs

### Simple Job Dispatch
```php
use App\Jobs\SummarizeKhotbahJob;

// Dispatch immediately (or queue if using queue worker)
SummarizeKhotbahJob::dispatch($khotbah->id_khotbah);
```

### With Delay
```php
// Dispatch after 5 minutes
SummarizeKhotbahJob::dispatch($khotbah->id_khotbah)
    ->delay(now()->addMinutes(5));
```

### In Controller
```php
use App\Jobs\SummarizeKhotbahJob;

class AdminKhotbahController extends Controller
{
    public function summarize(Request $request, Khotbah $khotbah)
    {
        if (empty($khotbah->transkrip_awal)) {
            return back()->with('error', 'No transcript');
        }
        
        SummarizeKhotbahJob::dispatch($khotbah->id_khotbah);
        
        return back()->with('success', 'Processing...');
    }
}
```

---

## 4️⃣ Broadcasting Events

### Manual Event Dispatch
```php
use App\Events\KhotbahSummaryFinished;
use App\Models\Khotbah;

$khotbah = Khotbah::find(123);

KhotbahSummaryFinished::dispatch(
    $khotbah,
    'Summary text here...',
    'Main message here...',
    null // no error
);
```

### In Job (Automatic)
```php
class SummarizeKhotbahJob implements ShouldQueue
{
    public function handle(SummarizationService $service)
    {
        // ... summarization logic ...
        
        // Automatic broadcast when job completes
        KhotbahSummaryFinished::dispatch(
            $khotbah,
            $summary,
            $mainMessage,
            null
        );
    }
}
```

### Listening in JavaScript
```javascript
// In your component or JS file
window.Echo.private('khotbah.123')
    .listen('summary.finished', (data) => {
        console.log('Summary received:', data.summary);
        console.log('Main message:', data.main_message);
        console.log('Error:', data.error);
        console.log('Completed at:', data.completed_at);
    })
    .error((error) => {
        console.error('Channel error:', error);
    });
```

---

## 5️⃣ Blade Component Usage

### Simple Usage
```blade
<x-summary-progress :khotbah-id="$khotbah->id_khotbah" />
```

### In Admin View
```blade
@extends('admin.layout')

@section('content')
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5>{{ $khotbah->judul }}</h5>
                    </div>
                    
                    <div class="card-body">
                        <h6>Transkrip Awal</h6>
                        <p>{{ $khotbah->transkrip_awal }}</p>
                        
                        <hr>
                        
                        <h6>Ringkasan Otomatis</h6>
                        <!-- Component here -->
                        <x-summary-progress :khotbah-id="$khotbah->id_khotbah" />
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Ensure Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/laravel-echo@1.14/dist/echo.iife.js"></script>
@endsection
```

---

## 6️⃣ API Logging

### Using ApiLogger Helper
```php
use App\Helpers\ApiLogger;
use Illuminate\Support\Facades\Http;

$startTime = microtime(true);

try {
    $response = Http::post('http://api.example.com/data', [
        'field' => 'value'
    ]);
    
    $duration = (microtime(true) - $startTime) * 1000;
    
    ApiLogger::log(
        'POST',
        'http://api.example.com/data',
        ['field' => 'value'],
        $response->status(),
        $response->body(),
        (int)$duration,
        null
    );
    
} catch (Exception $e) {
    ApiLogger::log(
        'POST',
        'http://api.example.com/data',
        ['field' => 'value'],
        0,
        '',
        (int)((microtime(true) - $startTime) * 1000),
        $e->getMessage()
    );
}
```

### Quick Summary Logging
```php
use App\Helpers\ApiLogger;

ApiLogger::summary('FastAPI', 'POST', '/summarize', 200, 850);
// Output: [FastAPI] POST /summarize → 200 (850ms)
```

---

## 7️⃣ Database Queries

### Check Summary Status
```php
use App\Models\Khotbah;

// Get all pending summaries
$pending = Khotbah::where('summary_status', 'pending')->get();

// Get completed summaries
$done = Khotbah::where('summary_status', 'done')->get();

// Get failed summaries
$failed = Khotbah::where('summary_status', 'failed')->get();

// Get with summary content
$withSummary = Khotbah::where('summary_status', 'done')
    ->whereNotNull('ringkasan_awal')
    ->get();
```

### Update Status
```php
$khotbah = Khotbah::find(123);

// Mark as processing
$khotbah->update(['summary_status' => 'processing']);

// Mark as done
$khotbah->update([
    'summary_status' => 'done',
    'ringkasan_awal' => $summaryText,
]);

// Mark as failed
$khotbah->update([
    'summary_status' => 'failed',
    'ringkasan_awal' => '[ERROR] ' . $errorMessage,
]);
```

### Bulk Operations
```php
// Reset all pending to try again
Khotbah::where('summary_status', 'pending')
    ->update(['summary_status' => 'pending']);

// Delete all failed summaries
Khotbah::where('summary_status', 'failed')
    ->update(['ringkasan_awal' => null]);
```

---

## 8️⃣ Testing Examples

### Unit Test Service
```php
use Tests\TestCase;
use App\Services\SummarizationService;

class SummarizationServiceTest extends TestCase
{
    public function test_summarize_returns_array()
    {
        $service = new SummarizationService();
        $text = "Long text here...";
        
        $result = $service->summarize($text);
        
        $this->assertIsArray($result);
        $this->assertArrayHasKey('summary', $result);
        $this->assertArrayHasKey('main_message', $result);
        $this->assertIsString($result['summary']);
        $this->assertIsString($result['main_message']);
    }
    
    public function test_summarize_never_returns_null()
    {
        $service = new SummarizationService();
        
        $result = $service->summarize("short");
        
        $this->assertNotNull($result['summary']);
        $this->assertNotNull($result['main_message']);
    }
}
```

### Feature Test Job
```php
use Tests\TestCase;
use App\Jobs\SummarizeKhotbahJob;
use App\Models\Khotbah;
use Illuminate\Support\Facades\Queue;

class SummarizeKhotbahJobTest extends TestCase
{
    public function test_job_saves_summary_to_database()
    {
        Queue::fake();
        
        $khotbah = Khotbah::factory()->create([
            'transkrip_awal' => 'Test transcript content...',
        ]);
        
        SummarizeKhotbahJob::dispatch($khotbah->id_khotbah);
        
        // Verify job was dispatched
        Queue::assertPushed(SummarizeKhotbahJob::class);
    }
}
```

---

## 9️⃣ Migration Example

### Creating the Migration
```bash
php artisan make:migration add_summary_status_to_khotbahs
```

### Migration File
```php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('khotbahs', function (Blueprint $table) {
            $table->enum('summary_status', ['pending', 'processing', 'done', 'failed'])
                ->default('pending')
                ->after('ringkasan_final');
        });
    }

    public function down(): void
    {
        Schema::table('khotbahs', function (Blueprint $table) {
            $table->dropColumn('summary_status');
        });
    }
};
```

### Running Migration
```bash
php artisan migrate

# Rollback if needed
php artisan migrate:rollback
```

---

## 🔟 Troubleshooting Examples

### Check If Service Works
```bash
php artisan tinker

$service = new \App\Services\SummarizationService();
$result = $service->summarize("Test text with at least 100 characters to meet minimum length requirement for summarization processing...");
dd($result);
```

### Check Job Manually
```bash
php artisan tinker

use App\Jobs\SummarizeKhotbahJob;
use App\Models\Khotbah;

$khotbah = Khotbah::first();
SummarizeKhotbahJob::dispatch($khotbah->id_khotbah);

// Then run worker in another terminal:
// php artisan queue:work --verbose
```

### Check Database State
```bash
php artisan tinker

use App\Models\Khotbah;

$khotbah = Khotbah::find(123);
echo "Status: " . $khotbah->summary_status . "\n";
echo "Summary: " . substr($khotbah->ringkasan_awal, 0, 100) . "...\n";
echo "Updated: " . $khotbah->updated_at . "\n";
```

### Check Logs
```bash
# Watch logs in real-time
tail -f storage/logs/laravel.log

# Filter for summary-related logs
tail -f storage/logs/laravel.log | grep -i summary

# Show last 100 lines
tail -100 storage/logs/laravel.log
```

---

## ✨ Complete Example: From Start to Finish

```php
// 1. In Controller: Dispatch Job
class AdminKhotbahController extends Controller
{
    public function summarize(Khotbah $khotbah)
    {
        if (empty($khotbah->transkrip_final)) {
            return back()->with('error', 'No transcript');
        }
        
        // Update status to pending
        $khotbah->update(['summary_status' => 'pending']);
        
        // Dispatch job
        SummarizeKhotbahJob::dispatch($khotbah->id_khotbah);
        
        return response()->json(['success' => true]);
    }
}

// 2. In Queue Worker: Process Job
class SummarizeKhotbahJob implements ShouldQueue
{
    public function handle(SummarizationService $service)
    {
        $khotbah = Khotbah::find($this->khotbahId);
        
        // Update to processing
        $khotbah->update(['summary_status' => 'processing']);
        
        // Get summary (with retry & fallback)
        $result = $service->summarize($khotbah->transkrip_final);
        
        // Save to DB
        $khotbah->update([
            'ringkasan_awal' => $result['summary'],
            'pesan_utama' => $result['main_message'],
            'summary_status' => 'done',
        ]);
        
        // Broadcast to frontend
        KhotbahSummaryFinished::dispatch(
            $khotbah,
            $result['summary'],
            $result['main_message'],
            null
        );
    }
}

// 3. In Blade: Show Component
<x-summary-progress :khotbah-id="$khotbah->id_khotbah" />

// 4. In JavaScript: Listen to Event
window.Echo.private('khotbah.' + khotbahId)
    .listen('summary.finished', (data) => {
        // Update UI with summary
        console.log(data.summary);
    });
```

---

Happy coding! 🚀
