# 🚀 QUICK IMPLEMENTATION GUIDE

## Step 1: Verify All Changes Are Applied

Run these commands to verify:

```bash
# 1. Check SummarizeKhotbahJob (should NOT have "throw $e")
grep -n "throw \$e" backend-ukkp/app/Jobs/SummarizeKhotbahJob.php
# Result: NO MATCH (good!)

# 2. Check model name in main.py
grep "models/gemini-1.5-flash-001" ml-ukkp/main.py
# Result: 1 match (good!)

# 3. Check getSummaryStatus method exists
grep -n "getSummaryStatus" backend-ukkp/app/Http/Controllers/KhotbahController.php
# Result: 1 match (good!)

# 4. Check status route
grep "/status" backend-ukkp/routes/api.php
# Result: 2 matches (status endpoint + kesaksian) (good!)
```

## Step 2: Run Database Migration

```bash
cd backend-ukkp
php artisan migrate
# Output: Migrated: XXXX_add_summary_status_to_khotbahs
```

## Step 3: Update show.blade.php (Admin Khotbah Detail)

Find the section "Ringkasan Awal" di `backend-ukkp/resources/views/admin/khotbah/show.blade.php` 

**BEFORE** (around line 165):
```blade
<div class="col-md-6">
    <div class="card h-100">
        <div class="card-header bg-secondary text-white">
            <h6 class="mb-0">Ringkasan Awal (Admin)</h6>
        </div>
        <div class="card-body" style="max-height: 400px; overflow-y: auto;">
            <p style="white-space: pre-wrap; font-family: monospace; font-size: 13px;">{{ $khotbah->ringkasan_awal ?: 'Belum tersedia' }}</p>
        </div>
    </div>
</div>
```

**AFTER** (add progress component):
```blade
<div class="col-md-6">
    <div class="card h-100">
        <div class="card-header bg-secondary text-white">
            <h6 class="mb-0">Ringkasan Awal (Admin)</h6>
        </div>
        <div class="card-body" style="max-height: 400px; overflow-y: auto;">
            @if(!$khotbah->ringkasan_awal)
                <!-- Show progress component if no summary yet -->
                <x-summary-progress :khotbah-id="$khotbah->id_khotbah" />
            @else
                <p style="white-space: pre-wrap; font-family: monospace; font-size: 13px;">{{ $khotbah->ringkasan_awal }}</p>
            @endif
        </div>
    </div>
</div>
```

## Step 4: Start Services

```bash
# Terminal 1: Laravel queue worker
cd backend-ukkp
php artisan queue:work --verbose

# Terminal 2: FastAPI server
cd ml-ukkp
python main.py
# Output: INFO:     Uvicorn running on http://127.0.0.1:8001

# Terminal 3: Laravel dev server (if needed)
cd backend-ukkp
php artisan serve
```

## Step 5: Test the Feature

1. Open browser: `http://localhost:8000/admin/khotbah` (or your Laravel URL)
2. Click on any khotbah to view details
3. Go to "Ringkasan Awal" section
4. If ringkasan is empty, you'll see "📝 Buat Ringkasan" button
5. Click the button
6. Watch the loading overlay with progress bar
7. After 30-60 seconds, see ringkasan auto-display

## Step 6: Error Scenario Testing

**Test 1: FastAPI Failure**
1. Stop FastAPI server
2. Click "Buat Ringkasan"
3. Verify:
   - Job does NOT fail (status remains in queue)
   - Fallback ringkasan created
   - Database shows summary_status = 'done'

**Test 2: Multiple Summaries**
1. Summarize once
2. Try summarizing again
3. Verify fallback ringkasan from previous attempt remains

## Step 3.5: Environment Variables Check

Make sure these are set in `.env`:

```
GOOGLE_PROJECT_ID=peaceful-bruin-479114-h0
VERTEX_LOCATION=us-central1
FASTAPI_SUMMARIZE_URL=http://127.0.0.1:8001/summarize
GOOGLE_APPLICATION_CREDENTIALS=/path/to/ukkp-gcs.json
QUEUE_DRIVER=database
```

## Troubleshooting

### Ringkasan tidak muncul
- Check: `php artisan queue:work --verbose` output
- Check: `storage/logs/laravel.log`
- Check: FastAPI console logs
- Check: `/api/khotbah/{id}/status` endpoint response

### Progress bar stuck at 85%
- Check: Polling is working (network tab in DevTools)
- Check: `/api/khotbah/{id}/status` returns `summary_status: done`
- Check: Queue worker is processing job

### Page doesn't reload automatically
- Check: Browser console for JS errors
- Check: Component is included in show.blade.php
- Check: CSRF token meta tag exists in layout

### Job fails (old behavior)
- Verify: `SummarizeKhotbahJob.php` line 65-85 has NO `throw $e`
- Verify: File modification was applied correctly
- Clear: `php artisan cache:clear` (in case cached old version)

## Success Indicators

✅ All indicators should show:

1. Queue table has entries with "SummarizeKhotbahJob"
2. `summary_status` field in khotbahs table shows "done"
3. `ringkasan_awal` field has content
4. `storage/logs/laravel.log` shows "✅ Ringkasan berhasil disimpan"
5. No errors in FastAPI console
6. Loading overlay appears → progress bar animates → auto-reload
7. Ringkasan displays with proper formatting

---

## Common Issues & Solutions

| Issue | Solution |
|-------|----------|
| 404 on `/api/khotbah/{id}/status` | Run `php artisan route:cache` then clear |
| Job in failed state | Remove `throw $e;` from catch block again |
| Progress bar doesn't animate | Check polling interval in component (3000ms) |
| Ringkasan shows "Fallback" | FastAPI error - check console logs |
| Component not showing | Add `<x-summary-progress>` to show.blade.php |
| CSRF token missing | Verify `@csrf` in layout or meta tag |

---

## Files Modified Summary

```
✅ backend-ukkp/app/Jobs/SummarizeKhotbahJob.php
   - Removed: throw $e; (line 65)
   - Added: graceful fallback error handling

✅ ml-ukkp/main.py
   - Changed: "gemini-1.5-flash" → "models/gemini-1.5-flash-001"

✅ backend-ukkp/app/Http/Controllers/KhotbahController.php
   - Added: getSummaryStatus($id) method

✅ backend-ukkp/routes/api.php
   - Added: Route::get('/khotbah/{id}/status', ...)

✅ backend-ukkp/resources/views/components/summary-progress.blade.php
   - Updated: Complete UI component with loading, progress, polling

⚠️  backend-ukkp/resources/views/admin/khotbah/show.blade.php
   - MANUAL: Add <x-summary-progress> component (not auto-updated)
```

---

## Quick Copy-Paste Commands

```bash
# 1. Migrate database
cd backend-ukkp && php artisan migrate

# 2. Clear cache
cd backend-ukkp && php artisan cache:clear && php artisan route:cache

# 3. Start queue worker
cd backend-ukkp && php artisan queue:work --verbose

# 4. Check logs
tail -f backend-ukkp/storage/logs/laravel.log

# 5. Check status of a khotbah
# Replace 1 with actual ID
curl http://localhost:8000/api/khotbah/1/status
```

You're all set! 🎉
