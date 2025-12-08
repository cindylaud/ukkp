# ⚡ QUICK REFERENCE - SUMMARY KHOTBAH

## 🚀 30-SECOND SETUP

```bash
# 1. Run migration
php artisan migrate

# 2. Update .env with:
BROADCAST_DRIVER=log
FASTAPI_SUMMARIZE_URL=http://127.0.0.1:8001/summarize

# 3. Add to Blade
<x-summary-progress :khotbah-id="$khotbah->id_khotbah" />

# 4. Ensure Alpine.js
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3/dist/cdn.min.js"></script>

# 5. Start queue worker
php artisan queue:work --verbose
```

---

## 📂 CREATED FILES

```
app/Services/
  ├─ SummarizationService.php      ← Main service (retry logic, fallback)
  ├─ TranscriptFormatter.php       ← Format & clean text
  └─ (existing services...)

app/Jobs/
  ├─ SummarizeKhotbahJob.php       ← Queue job (NEVER fails)
  └─ (existing jobs...)

app/Events/
  └─ KhotbahSummaryFinished.php    ← Real-time event

app/Helpers/
  └─ ApiLogger.php                 ← API logging helper

app/Models/
  └─ Khotbah.php                   ← Updated with summary_status

database/migrations/
  └─ 2024_12_08_000001_add_summary_status_to_khotbahs.php

resources/views/components/
  └─ summary-progress.blade.php    ← Progress UI component

resources/js/
  └─ echo-setup.js                 ← Echo listener

config/
  └─ broadcasting.php              ← Broadcast config

Docs/
  ├─ INTEGRATION_GUIDE.md          ← Setup guide
  ├─ ENV_CONFIGURATION.md          ← Env vars reference
  ├─ TESTING_GUIDE.md              ← Testing procedures
  └─ IMPLEMENTATION_SUMMARY.md     ← This project overview
```

---

## 🔗 KEY METHODS

### SummarizationService
```php
use App\Services\SummarizationService;

$service = app(SummarizationService::class);
$result = $service->summarize($text); // ['summary' => ..., 'main_message' => ...]
```

### TranscriptFormatter
```php
use App\Services\TranscriptFormatter;

$clean = TranscriptFormatter::format($text);
$noFillers = TranscriptFormatter::removeFillerWords($text);
$noDupes = TranscriptFormatter::removeDuplicateWords($text);
```

### Dispatch Job
```php
use App\Jobs\SummarizeKhotbahJob;

SummarizeKhotbahJob::dispatch($khotbahId);
```

### Broadcast Event
```php
use App\Events\KhotbahSummaryFinished;

KhotbahSummaryFinished::dispatch($khotbah, $summary, $mainMessage, null);
```

---

## 🌐 DATABASE QUERY

```sql
-- Check status
SELECT id_khotbah, judul, summary_status, 
       SUBSTRING(ringkasan_awal, 1, 100) as preview
FROM khotbahs
ORDER BY updated_at DESC;

-- See failed ones
SELECT * FROM khotbahs WHERE summary_status = 'failed';

-- Retry failed
UPDATE khotbahs 
SET summary_status = 'pending' 
WHERE summary_status = 'failed';
```

---

## 📊 ENV VARIABLES

```env
# Required
BROADCAST_DRIVER=log
FASTAPI_SUMMARIZE_URL=http://127.0.0.1:8001/summarize

# Nice to have
GOOGLE_PROJECT_ID=peaceful-bruin-479114-h0
VERTEX_SUMMARY_MODEL=gemini-1.5-flash-001
```

---

## 🧪 TESTING

```bash
# Test service directly
php artisan tinker
$service = new \App\Services\SummarizationService();
$result = $service->summarize("Test text...");
dd($result);

# Test job
SummarizeKhotbahJob::dispatch(123);

# Watch queue
php artisan queue:work --verbose

# Check logs
tail -f storage/logs/laravel.log | grep -i summary
```

---

## ✅ STATUS FLOW

```
pending
   ↓
processing  
   ↓
done ← SUCCESS (with ringkasan_awal saved)
   ↓
(OR)
   ↓
failed ← FALLBACK (still saved, not failed!)
```

**Note**: Job is marked as FAILED only if it crashes.
Status field 'failed' is for UI display of API failures.

---

## 🎯 USER FLOW

1. User clicks "Buat Ringkasan"
2. Progress bar visible, spinning
3. Queue job processes
4. Event broadcasted
5. UI updates in real-time
6. Summary displayed
7. No page refresh needed

---

## 🔐 IMPORTANT NOTES

- ✅ **Job NEVER throws exception** - always saves something
- ✅ **Always returns array** - never returns null
- ✅ **Fallback always ready** - if Gemini fails, use transcript
- ✅ **Retry automatic** - 3 attempts with delay
- ✅ **Event guaranteed** - broadcasts even on error
- ✅ **UI updates live** - no manual refresh needed

---

## 🆘 COMMON FIXES

| Problem | Fix |
|---------|-----|
| Queue not processing | `php artisan queue:restart` |
| Event not received | Check `BROADCAST_DRIVER=log` |
| Field not found | Run `php artisan migrate` |
| FastAPI unreachable | Check `FASTAPI_SUMMARIZE_URL` in .env |
| Component not showing | Ensure Alpine.js loaded |
| No logs visible | Check `storage/logs/laravel.log` |

---

## 📱 BLADE USAGE

```blade
<!-- Simple usage -->
<x-summary-progress :khotbah-id="123" />

<!-- With styling -->
<div class="card">
    <div class="card-body">
        <x-summary-progress :khotbah-id="$khotbah->id_khotbah" />
    </div>
</div>
```

---

## 🔊 ECHO LISTENER

```javascript
// In component or global script
window.Echo.private('khotbah.123')
    .listen('summary.finished', (data) => {
        console.log('Summary:', data.summary);
        console.log('Main msg:', data.main_message);
        console.log('Error:', data.error);
    });
```

---

## 📞 SUPPORT

For detailed info, see:
- `INTEGRATION_GUIDE.md` - Full setup
- `ENV_CONFIGURATION.md` - All env vars
- `TESTING_GUIDE.md` - Test procedures
- `IMPLEMENTATION_SUMMARY.md` - Complete overview

---

**Ready to use!** 🚀
