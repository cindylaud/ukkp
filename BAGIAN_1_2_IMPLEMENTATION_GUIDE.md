# 📋 BAGIAN 1 & 2 - Implementation Guide

## Overview

Kami telah membuat 2 fitur major:

### **BAGIAN 1: Transcript Formatter**
- File: `transcript_formatter.py`
- Fitur: Membuat paragraf otomatis, menambahkan tanda baca, format naskah rapi
- Endpoint: `POST /format`

### **BAGIAN 2: Summary Generator**
- File: `FASTAPI_SUMMARIZE_ENDPOINT.py` (untuk FastAPI)
- File: `LARAVEL_SUMMARIZE_SNIPPET.php` (untuk Laravel)
- File: `summary-section.blade.php` (untuk Blade template)
- Fitur: Generate ringkasan otomatis, progress bar, save ke database
- Endpoint: `POST /admin/khotbah/{id}/summarize`, `POST /admin/khotbah/{id}/save-summary`

---

## 🔧 IMPLEMENTASI STEP-BY-STEP

### STEP 1: FastAPI - Update main.py

Tambahkan ke `ml-ukkp/main.py`:

```python
# Import
from transcript_formatter import format_transcript

# Tambah FormatRequest model
class FormatRequest(BaseModel):
    text: str

# Update SttResponse
class SttResponse(BaseModel):
    raw_transcript: str
    cleaned_transcript: str
    formatted_transcript: str  # <-- NEW

# Di /transcribe endpoint, tambah:
formatted = format_transcript(cleaned)

# Add /format endpoint
@app.post("/format")
async def format_text(req: FormatRequest):
    formatted = format_transcript(req.text)
    return {"formatted_transcript": formatted}
```

**Status**: ✅ SUDAH DILAKUKAN (lihat current main.py)

---

### STEP 2: FastAPI - Add /summarize Endpoint

Copy isi `FASTAPI_SUMMARIZE_ENDPOINT.py` ke akhir `ml-ukkp/main.py`:

```python
# Add import
from vertexai.generative_models import GenerativeModel

# Add models
class SummarizeRequest(BaseModel):
    text: str
    max_length: int = 500

class SummarizeResponse(BaseModel):
    summary: str
    original_length: int
    summary_length: int
    reduction_percent: float

# Add endpoint
@app.post("/summarize", response_model=SummarizeResponse)
async def summarize(req: SummarizeRequest):
    # ... implementation (dari FASTAPI_SUMMARIZE_ENDPOINT.py)
```

---

### STEP 3: Laravel - Add Routes

Di `backend-ukkp/routes/web.php`, tambahkan:

```php
Route::middleware(['auth', 'admin'])->group(function () {
    // ... existing routes
    
    Route::post('/admin/khotbah/{khotbah}/summarize', 
        [AdminKhotbahController::class, 'summarize']);
    Route::post('/admin/khotbah/{khotbah}/save-summary', 
        [AdminKhotbahController::class, 'saveSummary']);
});
```

---

### STEP 4: Laravel - Update Controller

Di `backend-ukkp/app/Http/Controllers/Admin/AdminKhotbahController.php`, tambahkan method:

```php
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

public function summarize(Khotbah $khotbah)
{
    // ... implementation (dari LARAVEL_SUMMARIZE_SNIPPET.php)
}

public function saveSummary(Request $request, Khotbah $khotbah)
{
    // ... implementation (dari LARAVEL_SUMMARIZE_SNIPPET.php)
}
```

---

### STEP 5: Laravel - Add Database Columns

Buat migration:

```bash
php artisan make:migration add_ringkasan_columns_to_khotbahs
```

File: `database/migrations/YYYY_MM_DD_add_ringkasan_columns_to_khotbahs.php`

```php
public function up()
{
    Schema::table('khotbahs', function (Blueprint $table) {
        $table->longText('ringkasan')->nullable();
        $table->timestamp('ringkasan_generated_at')->nullable();
    });
}
```

Jalankan:
```bash
php artisan migrate
```

---

### STEP 6: Laravel - Update Environment

Di `.env`:

```
FASTAPI_URL=http://127.0.0.1:8001
```

Di `config/services.php`:

```php
'fastapi' => [
    'url' => env('FASTAPI_URL', 'http://127.0.0.1:8001'),
],
```

---

### STEP 7: Blade Template

Di `backend-ukkp/resources/views/admin/khotbah/process.blade.php`:

Setelah transkrip section, tambahkan:

```blade
@include('components.summary-section')
```

Atau copy-paste isi `summary-section.blade.php` ke file tersebut.

---

## 📊 Alur Kerja

### Full Pipeline: Upload → STT → Clean → Format → Display → Summarize

```
1. Admin upload MP3/M4A
   ↓
2. ProcessKhotbahJob dispatch
   ↓
3. FastAPI: Download → Convert WAV → Google STT
   ↓
4. Hasil STT (raw transkrip)
   ↓
5. sermon_cleaner: Hapus filler, normalisasi
   ↓
6. transcript_formatter: Paragraf, tanda baca, format
   ↓
7. Display di browser dengan 3 versi:
   - raw_transcript (asli dari Google)
   - cleaned_transcript (hasil bersih)
   - formatted_transcript (naskah rapi)
   ↓
8. Admin klik "Buat Ringkasan"
   ↓
9. FastAPI: Gemini generate summary
   ↓
10. Display ringkasan + opsi Salin/Simpan
   ↓
11. Admin klik Simpan → Save ke database
```

---

## 🎯 Files Created/Modified

### New Files Created:

1. **`ml-ukkp/transcript_formatter.py`** (490 lines)
   - Core formatting function
   - Paragraph detection
   - Auto-punctuation
   - Testing function

2. **`backend-ukkp/resources/views/components/summary-section.blade.php`** (220 lines)
   - Summary button & progress bar
   - Result display
   - Error handling
   - JavaScript AJAX

3. **`ml-ukkp/FASTAPI_SUMMARIZE_ENDPOINT.py`** (180 lines)
   - `/summarize` endpoint
   - `/summarize-chunked` endpoint (untuk transkrip panjang)
   - Gemini integration

4. **`backend-ukkp/LARAVEL_SUMMARIZE_SNIPPET.php`** (200 lines)
   - Laravel controller methods
   - Database migration
   - Routes configuration

### Modified Files:

1. **`ml-ukkp/main.py`**
   - Add `transcript_formatter` import
   - Add `FormatRequest` model
   - Update `SttResponse` model
   - Add `formatted_transcript` field
   - Add `/format` endpoint

---

## 🧪 Testing

### Test Formatter

```bash
cd ml-ukkp
python transcript_formatter.py
```

### Test FastAPI Endpoints

```bash
# Test transcribe (returns raw + cleaned + formatted)
curl -X POST "http://127.0.0.1:8001/transcribe" \
  -H "Content-Type: application/json" \
  -d '{"gcs_path": "gs://ukkp-audio/audio/test.m4a"}'

# Test format only
curl -X POST "http://127.0.0.1:8001/format" \
  -H "Content-Type: application/json" \
  -d '{"text": "jadi gitu ya teman-teman kita harus..."}'
```

### Test Laravel Routes

1. Upload khotbah → transkrip muncul
2. Klik "Buat Ringkasan" → progress bar muncul
3. Tunggu 1-3 menit → ringkasan tampil
4. Klik "Simpan" → tersimpan ke database

---

## 📈 Pipeline Workflow

### Transcript Processing:

```
Raw STT Output:
"jadi gitu ya teman-teman kami akan membahas tentang kasih Allah 
di Yohanes pasal 3 ayat 16 gitu ya disitu tertulis bahwa Allah 
itu begitu besar mengasihi dunia ini sampai Dia memberikan 
Anak-Nya yang tunggal jadi pertanyaannya adalah apakah kita..."

        ↓ sermon_cleaner

Cleaned:
"Jadi teman-teman kami akan membahas tentang kasih Allah di 
Yohanes pasal 3 ayat 16 disitu tertulis bahwa Allah itu begitu 
besar mengasihi dunia ini sampai Dia memberikan Anak-Nya yang 
tunggal jadi pertanyaannya adalah apakah kita..."

        ↓ transcript_formatter

Formatted:
"Jadi teman-teman kami akan membahas tentang kasih Allah di 
Yohanes pasal 3 ayat 16.

Disitu tertulis bahwa Allah itu begitu besar mengasihi dunia 
ini sampai Dia memberikan Anak-Nya yang tunggal.

Pertanyaannya adalah: apakah kita benar-benar memahami kasih 
yang sebesar itu?"

        ↓ display in browser

User sees:
- Raw version
- Cleaned version ← most common
- Formatted version ← best for printing
```

### Summary Generation:

```
Admin clicks "Buat Ringkasan"
    ↓
Show progress bar (fake 0-85%, real processing)
Update status: "Mengirim ke AI untuk analisis..."
    ↓
Laravel POST /admin/khotbah/{id}/summarize
    ↓
FastAPI POST /summarize with cleaned_transcript
    ↓
Gemini generates summary (1-3 minutes)
    ↓
FastAPI returns summary
    ↓
Laravel receives summary
    ↓
Blade template shows result
    ↓
Admin can Copy or Save
    ↓
If Save: POST /admin/khotbah/{id}/save-summary
    ↓
Summary saved to database
```

---

## ⚙️ Configuration

### Environment Variables

`.env`:
```
FASTAPI_URL=http://127.0.0.1:8001
GOOGLE_APPLICATION_CREDENTIALS=/path/to/google/credentials.json
```

### Config Files

`config/services.php`:
```php
'fastapi' => [
    'url' => env('FASTAPI_URL', 'http://127.0.0.1:8001'),
],
```

---

## 🚀 Deployment

### 1. Update FastAPI

```bash
# Add to requirements.txt (jika belum ada)
fastapi==0.104.1
uvicorn==0.24.0
google-cloud-speech==2.21.0
vertexai==0.x.x

# Install
pip install -r requirements.txt

# Run
uvicorn main:app --reload --port 8001
```

### 2. Update Laravel

```bash
# Copy files
cp LARAVEL_SUMMARIZE_SNIPPET.php app/Http/Controllers/Admin/AdminKhotbahController.php

# Copy Blade
cp summary-section.blade.php resources/views/components/

# Update routes
# ... edit routes/web.php

# Migrate
php artisan migrate

# Test
php artisan tinker
> \App\Models\Khotbah::first();
```

### 3. Test Full Flow

1. Go to admin panel
2. Upload khotbah → GCS → STT → Clean → Format → Display
3. See transkrip (raw, cleaned, formatted)
4. Click "Buat Ringkasan"
5. Wait for progress
6. See ringkasan
7. Click "Simpan"
8. Verify in database

---

## 🔍 Troubleshooting

### FastAPI /summarize not working

**Error:** `401 Unauthorized`

**Fix:** Check Vertex AI credentials

```bash
# Verify credentials
export GOOGLE_APPLICATION_CREDENTIALS=/path/to/credentials.json
python -c "from vertexai.generative_models import GenerativeModel; print('OK')"
```

### Progress bar not showing

**Error:** Summary starts but no progress

**Fix:** Check browser console (F12 → Console)

Common issues:
- CSRF token missing → add `<meta name="csrf-token">`
- Wrong endpoint → check URL in JS
- Fetch error → check network tab

### Summary timeout

**Error:** Takes >5 minutes or fails

**Fix:** Check Gemini API quota/rate limits

```bash
# Check logs
tail -f storage/logs/laravel.log
```

### Database migration error

**Error:** Column already exists

**Fix:** Check if migration already ran

```bash
php artisan migrate:status
php artisan migrate:refresh --step=1
```

---

## 📝 Notes

### Performance

- **Formatter:** ~100-200ms per 1000 words
- **Summarizer:** 1-3 minutes per khotbah (depends on Gemini)
- **Progress bar:** Fake progress, refreshes every 1s

### Limitations

1. **Gemini quota:** May have rate limits (check GCP Console)
2. **Transkrip panjang:** Use `/summarize-chunked` for >10000 words
3. **Bahasa:** Optimized untuk Bahasa Indonesia

### Future Improvements

- [ ] Streaming progress updates (WebSocket)
- [ ] Summary templates (key points, themes, applications)
- [ ] Multi-language support
- [ ] Summary comparison/versioning
- [ ] Export to PDF/Word

---

## 📞 Support

For issues:

1. Check logs: `tail -f storage/logs/laravel.log`
2. Check FastAPI: `http://127.0.0.1:8001/docs`
3. Check browser console: F12 → Console
4. Check database: `php artisan tinker`

---

## ✅ Checklist

### FastAPI Setup
- [ ] Import `transcript_formatter`
- [ ] Add `FormatRequest` model
- [ ] Update `SttResponse` with `formatted_transcript`
- [ ] Add `/format` endpoint
- [ ] Add `/summarize` endpoint
- [ ] Test `/transcribe` returns all 3 versions

### Laravel Setup
- [ ] Create/copy `summarize()` method
- [ ] Create/copy `saveSummary()` method
- [ ] Add routes
- [ ] Create migration
- [ ] Run `php artisan migrate`
- [ ] Update `.env` with `FASTAPI_URL`
- [ ] Copy `summary-section.blade.php`
- [ ] Include component in `process.blade.php`

### Testing
- [ ] Test `/format` endpoint standalone
- [ ] Test `/transcribe` returns formatted_transcript
- [ ] Upload khotbah → see 3 versions
- [ ] Click "Buat Ringkasan" → see progress
- [ ] Wait for summary → see result
- [ ] Click "Simpan" → verify in database

### Deployment
- [ ] All files copied
- [ ] All routes added
- [ ] Database migrated
- [ ] Environment configured
- [ ] FastAPI running
- [ ] Laravel serving
- [ ] End-to-end test passed

---

**Status**: 🟩 READY FOR IMPLEMENTATION

---

**Last Updated:** December 7, 2025  
**Version:** 1.0.0-BETA
