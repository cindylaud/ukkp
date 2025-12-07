# 🚀 QUICK IMPLEMENTATION CHECKLIST

## ✅ Apa yang sudah SIAP (Done)

### Python / FastAPI:
- ✅ `transcript_formatter.py` - Core formatting function (siap pakai)
- ✅ `main.py` updated - Imports dan endpoints sudah ada
- ✅ `/transcribe` endpoint - Returns raw + cleaned + **formatted** (NEW!)
- ✅ `/format` endpoint - Standalone formatting

### Blade Template:
- ✅ `summary-section.blade.php` - Complete HTML + JavaScript
- ✅ Progress bar dengan animation
- ✅ Error handling
- ✅ Copy & Save buttons

---

## 📋 Yang PERLU Dilakukan (TODO)

### 1️⃣ FastAPI - Add Summary Endpoint

**File:** `ml-ukkp/main.py`

**Copy-paste ke akhir file:**

```python
from vertexai.generative_models import GenerativeModel

class SummarizeRequest(BaseModel):
    text: str
    max_length: int = 500

class SummarizeResponse(BaseModel):
    summary: str
    original_length: int
    summary_length: int
    reduction_percent: float

@app.post("/summarize", response_model=SummarizeResponse)
async def summarize(req: SummarizeRequest):
    try:
        logger.info(f"Summarize request: {len(req.text)} chars")
        
        if len(req.text) < 100:
            raise Exception("Transkrip terlalu pendek")
        
        model = GenerativeModel("gemini-1.5-flash")
        
        prompt = f"""Buatkan ringkasan poin-poin utama dari naskah khotbah berikut:

NASKAH:
{req.text}

RINGKASAN (format poin-poin):"""
        
        response = model.generate_content(prompt)
        summary = response.text.strip()
        
        return {
            "summary": summary,
            "original_length": len(req.text),
            "summary_length": len(summary),
            "reduction_percent": round(((len(req.text) - len(summary)) / len(req.text) * 100), 1)
        }
        
    except Exception as e:
        logger.exception("Summarize error")
        raise HTTPException(status_code=500, detail=str(e))
```

---

### 2️⃣ Laravel - Add Routes

**File:** `backend-ukkp/routes/web.php`

Cari `Route::middleware(['auth', 'admin'])` dan tambahkan:

```php
Route::post('/admin/khotbah/{khotbah}/summarize', [AdminKhotbahController::class, 'summarize']);
Route::post('/admin/khotbah/{khotbah}/save-summary', [AdminKhotbahController::class, 'saveSummary']);
```

---

### 3️⃣ Laravel - Add Controller Methods

**File:** `backend-ukkp/app/Http/Controllers/Admin/AdminKhotbahController.php`

**Di atas class, tambahkan:**

```php
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
```

**Di dalam class, tambahkan method:**

```php
public function summarize(Khotbah $khotbah)
{
    try {
        Log::info("Summarize: {$khotbah->id}");
        
        if (!$khotbah->transkrip) {
            return response()->json([
                'error' => 'Transkrip tidak ada'
            ], 400);
        }
        
        $response = Http::timeout(600)->post(config('services.fastapi.url') . '/summarize', [
            'text' => $khotbah->transkrip,
            'max_length' => 500
        ]);
        
        if (!$response->successful()) {
            return response()->json(['error' => 'Gagal dari FastAPI'], 500);
        }
        
        return response()->json($response->json());
        
    } catch (\Exception $e) {
        Log::error("Summarize error: {$e->getMessage()}");
        return response()->json(['error' => $e->getMessage()], 500);
    }
}

public function saveSummary(Request $request, Khotbah $khotbah)
{
    try {
        $validated = $request->validate([
            'summary' => 'required|string|max:5000'
        ]);
        
        $khotbah->ringkasan = $validated['summary'];
        $khotbah->ringkasan_generated_at = now();
        $khotbah->save();
        
        return response()->json(['status' => 'success']);
        
    } catch (\Exception $e) {
        Log::error("Save summary error: {$e->getMessage()}");
        return response()->json(['error' => $e->getMessage()], 500);
    }
}
```

---

### 4️⃣ Laravel - Create Migration

```bash
php artisan make:migration add_ringkasan_to_khotbahs
```

**File:** `database/migrations/YYYY_MM_DD_add_ringkasan_to_khotbahs.php`

```php
public function up()
{
    Schema::table('khotbahs', function (Blueprint $table) {
        $table->longText('ringkasan')->nullable();
        $table->timestamp('ringkasan_generated_at')->nullable();
    });
}

public function down()
{
    Schema::table('khotbahs', function (Blueprint $table) {
        $table->dropColumn(['ringkasan', 'ringkasan_generated_at']);
    });
}
```

**Jalankan:**
```bash
php artisan migrate
```

---

### 5️⃣ Laravel - Update Environment & Config

**File:** `.env`

```
FASTAPI_URL=http://127.0.0.1:8001
```

**File:** `config/services.php`

```php
'fastapi' => [
    'url' => env('FASTAPI_URL', 'http://127.0.0.1:8001'),
],
```

---

### 6️⃣ Blade - Add Component

**File:** `backend-ukkp/resources/views/admin/khotbah/process.blade.php`

Setelah section transkrip, tambahkan:

```blade
@include('components.summary-section')
```

**OR:** Copy-paste isi `resources/views/components/summary-section.blade.php` langsung ke file process.blade.php

---

## 🧪 Quick Test

### Test 1: Formatter

```bash
cd ml-ukkp
python transcript_formatter.py
```

Expected output: 3 test cases dengan formatted paragraphs

---

### Test 2: FastAPI Endpoints

```bash
# Terminal 1: Start FastAPI
cd ml-ukkp
uvicorn main:app --reload --port 8001

# Terminal 2: Test format endpoint
curl -X POST "http://127.0.0.1:8001/format" \
  -H "Content-Type: application/json" \
  -d '{"text": "jadi gitu ya teman-teman kita harus percaya kepada Tuhan"}'

# Expected: {"formatted_transcript": "Jadi teman-teman kita harus percaya kepada Tuhan."}
```

---

### Test 3: Full Laravel Flow

1. Go to http://admin-panel/khotbah
2. Upload MP3/M4A file
3. Wait for transkrip (see progress bar)
4. See 3 versions: raw, cleaned, formatted
5. Click "Buat Ringkasan"
6. Wait 1-3 minutes
7. See summary
8. Click "Simpan"

---

## 📊 File Summary

### Python Files (FastAPI):
- `transcript_formatter.py` - NEW ✨
- `main.py` - UPDATED (add formatter import, /format endpoint)
- `sermon_cleaner.py` - EXISTING (used by formatter)

### Laravel Files:
- `routes/web.php` - EDIT (add 2 routes)
- `app/Http/Controllers/Admin/AdminKhotbahController.php` - EDIT (add 2 methods)
- `config/services.php` - EDIT (add fastapi config)
- `.env` - EDIT (add FASTAPI_URL)

### Blade Files:
- `resources/views/components/summary-section.blade.php` - NEW ✨
- `resources/views/admin/khotbah/process.blade.php` - EDIT (include component)

### Migration:
- `database/migrations/YYYY_MM_DD_add_ringkasan_to_khotbahs.php` - NEW ✨

---

## 📈 Expected Results

### After Implementation:

1. **STT Output** (unchanged):
   - Raw transkrip dari Google STT

2. **Cleaned** (via sermon_cleaner):
   - Removed filler words
   - Formal words
   - Still one big block

3. **Formatted** (via transcript_formatter) - NEW!
   - Proper paragraphs
   - Auto-punctuation
   - Easy to read
   - **This is the default display**

4. **Summary** (via Gemini) - NEW!
   - Bullet points
   - Key themes
   - Save to database
   - Display with progress bar

---

## ✨ Result Display

**Admin akan melihat:**

```
Transkrip
├─ Raw (accordion)
├─ Cleaned (accordion)
└─ Formatted (default, expanded)

[Buat Ringkasan] ← NEW button

Ringkasan
├─ Progress bar (animated)
├─ Result (dengan copy & save buttons)
└─ Error message (jika ada)
```

---

## ⏱️ Timeline

- **Setup FastAPI:** 5 minutes
- **Setup Laravel routes:** 5 minutes
- **Add controller methods:** 10 minutes
- **Create migration:** 5 minutes
- **Update Blade:** 5 minutes
- **Testing:** 15-30 minutes
- **Total:** ~45 minutes

---

## 🎯 Success Criteria

- [ ] Format endpoint works (`/format`)
- [ ] Summarize endpoint works (`/summarize`)
- [ ] Upload khotbah shows 3 transcript versions
- [ ] Click "Buat Ringkasan" shows progress
- [ ] Summary appears after processing
- [ ] Click "Simpan" saves to database
- [ ] No JavaScript errors in console

---

## 📞 Common Issues & Fixes

### "formatter not found"
```
pip install -r ml-ukkp/requirements.txt
```

### "Gemini API error"
```
export GOOGLE_APPLICATION_CREDENTIALS=/path/to/credentials.json
```

### "FASTAPI_URL not set"
```
Check .env has: FASTAPI_URL=http://127.0.0.1:8001
```

### "Migration error"
```
php artisan migrate:refresh --step=1
```

### "Summary button disabled"
```
Make sure transkrip is not empty
Check browser console for errors
```

---

## 🚀 Next Steps After Implementation

1. ✅ Test all endpoints
2. ✅ Create test data
3. ✅ Share with stakeholders
4. ✅ Gather feedback
5. ✅ Deploy to production

---

**Status: READY FOR IMPLEMENTATION ✅**

**Time Estimate: 45 minutes**

**Difficulty: MEDIUM (mostly copy-paste)**

Good luck! 🎉
