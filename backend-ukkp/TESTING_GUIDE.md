# 🧪 TESTING GUIDE - Summary Khotbah System

## ✅ Pre-Test Checklist

- [ ] FastAPI running: `cd ml-ukkp && .\start_fastapi.bat`
- [ ] MySQL running
- [ ] Laravel migration done: `php artisan migrate`
- [ ] Queue worker ready: `php artisan queue:work`
- [ ] `.env` configured with correct endpoints
- [ ] Khotbah with transkrip_awal exists in database

---

## 🔍 Test 1: Service Level Testing

### Test SummarizationService Directly

```bash
php artisan tinker
```

```php
use App\Services\SummarizationService;

$service = new SummarizationService();

$text = "Pada hari ini kita akan mempelajari tentang iman. Iman adalah kepercayaan kepada Tuhan. Iman yang kuat akan membuat kita kuat menghadapi tantangan hidup. Dengan iman, kita dapat mengatasi segala kesulitan yang datang. Oleh karena itu, kita perlu terus menguatkan iman kita setiap hari.";

$result = $service->summarize($text);

// Check result
echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
```

Expected output:
```json
{
    "summary": "Iman adalah kepercayaan kepada Tuhan...",
    "main_message": "Iman adalah kepercayaan kepada Tuhan."
}
```

### Test TranscriptFormatter

```php
use App\Services\TranscriptFormatter;

$dirty = "Jadi gitu ya, khotbah hari ini gitu ya tentang iman nah misalnya oke kita harus percaya sama Tuhan nah gitu doang....";

$clean = TranscriptFormatter::format($dirty);

echo $clean;
```

---

## 🚀 Test 2: Job Dispatch Testing

### Dispatch Job Manually

```bash
php artisan tinker
```

```php
use App\Jobs\SummarizeKhotbahJob;
use App\Models\Khotbah;

// Get a khotbah with transkrip_awal
$khotbah = Khotbah::whereNotNull('transkrip_awal')->first();

if ($khotbah) {
    echo "Dispatching job for khotbah ID: {$khotbah->id_khotbah}";
    
    SummarizeKhotbahJob::dispatch($khotbah->id_khotbah);
    
    echo "Job dispatched!";
} else {
    echo "No khotbah with transkrip_awal found";
}
```

### Monitor Queue in Another Terminal

```bash
php artisan queue:work --verbose
```

Watch for output:
```
Processing: App\Jobs\SummarizeKhotbahJob
  ID: 123
  Khotbah ID: 456
Status updated to: processing
Summary generated successfully
Event broadcasted: KhotbahSummaryFinished
Processed: App\Jobs\SummarizeKhotbahJob
```

### Check Database

```bash
php artisan tinker
```

```php
use App\Models\Khotbah;

$khotbah = Khotbah::find(456); // Use your khotbah ID

// Check status
echo "Status: {$khotbah->summary_status}\n";
echo "Summary:\n{$khotbah->ringkasan_awal}\n";
echo "Updated at: {$khotbah->updated_at}\n";
```

---

## 🌐 Test 3: HTTP Endpoint Testing

### Using Postman or cURL

```bash
# Trigger summarization via API
curl -X POST http://localhost/api/khotbah/123/summarize \
  -H "Content-Type: application/json" \
  -H "X-CSRF-TOKEN: your_csrf_token" \
  -d '{}'
```

Or in Blade:
```blade
<form action="/khotbah/123/summarize" method="POST">
    @csrf
    <button type="submit">Buat Ringkasan</button>
</form>
```

---

## 📊 Test 4: Database Status Verification

```bash
mysql -u root dbukkp
```

```sql
-- Check summary_status column exists
DESCRIBE khotbahs;

-- Check recent summaries
SELECT id_khotbah, judul, summary_status, 
       SUBSTRING(ringkasan_awal, 1, 100) AS summary_preview,
       updated_at
FROM khotbahs
WHERE summary_status IN ('pending', 'processing', 'done', 'failed')
ORDER BY updated_at DESC
LIMIT 10;

-- Check failed ones
SELECT * FROM khotbahs 
WHERE summary_status = 'failed';
```

---

## 🔊 Test 5: Broadcasting & Event Testing

### Check Log Broadcasting
```bash
tail -f storage/logs/laravel.log | grep -i "broadcast\|echo\|summary"
```

Expected log entries:
```
[2024-12-08 10:30:46] local.INFO: Event broadcasted: KhotbahSummaryFinished
[2024-12-08 10:30:46] local.DEBUG: Broadcasting [summary.finished] on private channel [private-khotbah.123]
```

### Test Echo Frontend Listener

Add this to browser console:
```javascript
// Verify Echo is initialized
console.log(window.Echo);

// Listen for specific khotbah (replace 123 with real ID)
window.Echo.private('khotbah.123')
    .listen('summary.finished', (data) => {
        console.log('Received summary event:', data);
        alert('Summary received: ' + data.summary.substring(0, 50));
    });
```

Then trigger summarization and watch for console output.

---

## 🐛 Test 6: Error Handling Testing

### Test with Empty Transcript
```php
use App\Models\Khotbah;
use App\Jobs\SummarizeKhotbahJob;

$khotbah = Khotbah::find(123);
$khotbah->update(['transkrip_awal' => null]);

SummarizeKhotbahJob::dispatch($khotbah->id_khotbah);
```

Queue worker should handle gracefully with fallback.

### Test with Invalid FastAPI URL
```env
FASTAPI_SUMMARIZE_URL=http://127.0.0.1:9999/summarize
```

Job should:
- Retry 3 times automatically
- Use fallback summary on all failures
- Update status to `done` (not `failed`)

### Test with Very Long Text
```php
$khotbah = Khotbah::find(123);
$longText = str_repeat("Lorem ipsum dolor sit amet. ", 1000);
$khotbah->update(['transkrip_awal' => $longText]);

SummarizeKhotbahJob::dispatch($khotbah->id_khotbah);
```

Should handle large texts without timeout.

---

## 📈 Test 7: Performance Testing

### Test with Multiple Concurrent Jobs

```bash
php artisan tinker
```

```php
use App\Jobs\SummarizeKhotbahJob;
use App\Models\Khotbah;

$khotbahs = Khotbah::limit(5)->get();

foreach ($khotbahs as $khotbah) {
    SummarizeKhotbahJob::dispatch($khotbah->id_khotbah);
}

echo "Dispatched " . count($khotbahs) . " jobs";
```

Monitor queue worker for performance:
```bash
php artisan queue:work --verbose
```

Check timing in logs.

---

## 🎯 Test 8: UI Component Testing

### In Blade View
```blade
<div class="row">
    <div class="col-md-8">
        <x-summary-progress :khotbah-id="$khotbah->id_khotbah" />
    </div>
</div>

<!-- Ensure Alpine.js is loaded -->
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
```

### Interact with Component
1. Click "Buat Ringkasan" button
2. Observe:
   - Button becomes disabled
   - Progress bar animates 0→90%
   - "Sedang merangkum..." text shows
   - Loading spinner visible

3. When job completes (monitor queue worker):
   - Progress bar jumps to 100%
   - Spinner hides
   - Summary content displays
   - Results auto-scroll into view

---

## ✨ Validation Checklist

Run through this before claiming success:

### Service Layer
- [ ] `SummarizationService::summarize()` returns array
- [ ] Never throws exception (only returns fallback)
- [ ] Retries on connection errors (check logs)
- [ ] JSON parsing handles malformed responses

### Job Processing
- [ ] `SummarizeKhotbahJob` completes without errors
- [ ] Status changes: pending → processing → done
- [ ] Database ringkasan_awal field populated
- [ ] Event KhotbahSummaryFinished broadcasted

### Broadcasting
- [ ] Log shows event being broadcasted
- [ ] Event data includes: summary, main_message, khotbah_id
- [ ] Channel name format: `private-khotbah.{id}`

### Frontend UI
- [ ] Component renders without JS errors
- [ ] Progress bar animation smooth
- [ ] Summary displays with correct content
- [ ] Main message extracted correctly

---

## 🔧 Common Issues & Solutions

| Issue | Solution |
|-------|----------|
| Queue worker not processing | Restart: `php artisan queue:restart` |
| Event not received | Check `BROADCAST_DRIVER` in `.env` |
| Summary_status column not found | Run: `php artisan migrate` |
| FastAPI timeout | Increase timeout: `timeout => 300` in SummarizationService |
| Fallback used every time | Check FastAPI `/summarize` endpoint logs |
| Component not updating | Verify Alpine.js loaded + Echo initialized |

---

## 📋 Sample Test Data

If you need test khotbah with transkrip:

```sql
INSERT INTO khotbahs (
    judul, 
    nama_pengkhotbah, 
    tanggal_khotbah, 
    transkrip_awal,
    summary_status,
    created_at,
    updated_at
) VALUES (
    'Khotbah Percobaan',
    'Hamba Tuhan',
    '2024-12-08',
    'Pada hari ini kita akan mempelajari tentang iman dan kepercayaan kepada Tuhan. Iman adalah fondasi dari kehidupan kerohanian kita. Dengan iman yang kuat, kita dapat menghadapi segala tantangan hidup dengan percaya diri. Ayat yang kita pelajari hari ini dari surat Roma pasal 3 ayat 28 yang mengatakan bahwa manusia dibenarkan karena iman. Oleh sebab itu, kita harus terus menguatkan iman kita melalui doa dan pembacaan Alkitab.',
    'pending',
    NOW(),
    NOW()
);
```

---

## 🎉 Success Criteria

All tests pass when:
1. ✅ Summary generated from Gemini (or fallback if unavailable)
2. ✅ Job completes without permanent failure
3. ✅ Database updated with ringkasan_awal
4. ✅ status changes from pending → processing → done
5. ✅ Event broadcasted to frontend
6. ✅ UI updates with summary (no page refresh needed)
7. ✅ Logs show all operations clearly

---

Happy testing! 🎉
