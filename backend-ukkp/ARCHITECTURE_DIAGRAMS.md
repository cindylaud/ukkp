# 📊 ARCHITECTURE & FLOW DIAGRAMS

## 1️⃣ HIGH-LEVEL ARCHITECTURE

```
┌─────────────────┐
│   FRONTEND      │
│   (Blade + JS)  │
└────────┬────────┘
         │ POST /summarize
         ↓
┌────────────────────────┐
│  LARAVEL CONTROLLER    │
│ AdminKhotbahController │
└────────┬───────────────┘
         │ dispatch job
         ↓
┌────────────────────────────┐
│   LARAVEL QUEUE WORKER     │
│  SummarizeKhotbahJob       │
└────────┬───────────────────┘
         │ calls service
         ↓
┌────────────────────────────┐
│  SummarizationService      │
│  (with retry logic)        │
└────────┬───────────────────┘
         │ POST /summarize
         ↓
   ┌─────────────┐
   │  FastAPI    │
   │  (Python)   │
   └─────────────┘
         │ returns JSON
         ↓
┌────────────────────────────┐
│  SAVE TO DATABASE          │
│  Update ringkasan_awal     │
│  Update summary_status     │
└────────┬───────────────────┘
         │ broadcast event
         ↓
┌────────────────────────────┐
│  Echo/Pusher/Ably          │
│  (Broadcasting Service)    │
└────────┬───────────────────┘
         │ event received
         ↓
┌─────────────────┐
│   FRONTEND      │
│  Update UI      │
│  Show summary   │
└─────────────────┘
```

---

## 2️⃣ DETAILED DATA FLOW

```
USER ACTION: Click "Buat Ringkasan"
│
├─→ POST /api/khotbah/{id}/summarize
│
├─→ AdminKhotbahController::summarize()
│   ├─ Validate transkrip exists
│   └─ SummarizeKhotbahJob::dispatch($id)
│
└─→ Return: {"message": "Processing...", "success": true}

PARALLEL - FRONTEND:
├─ Show progress container
├─ Animate progress bar 0→90%
├─ Show loading spinner
└─ Display "Sedang merangkum..."

PARALLEL - QUEUE WORKER:
├─ Pick up job from queue
├─ Execute SummarizeKhotbahJob::handle()
│  ├─ Find khotbah in DB
│  ├─ Get transkrip
│  ├─ Call SummarizationService::summarize()
│  │  ├─ POST to FastAPI /summarize
│  │  ├─ If error → retry (max 3 times)
│  │  └─ If all fail → return fallback
│  ├─ Save to DB:
│  │  ├─ ringkasan_awal ← summary text
│  │  └─ summary_status ← 'done' or 'failed'
│  └─ Broadcast event KhotbahSummaryFinished
│
└─ Event data:
   {
     "khotbah_id": 123,
     "summary": "Ringkasan teks...",
     "main_message": "Pesan utama...",
     "error": null,
     "completed_at": "2024-12-08T10:30:45Z"
   }

FRONTEND EVENT HANDLER:
├─ Echo listener receives event
├─ Alpine.js callback triggered
├─ Update progress to 100%
├─ Hide spinner
├─ Display summary content
└─ Auto-scroll to results
```

---

## 3️⃣ SERVICE LAYER FLOW

```
SummarizationService::summarize($text)
│
├─ Validate text length
│  └─ If < 100 chars → return fallback
│
├─ RETRY LOOP (max 3 attempts):
│  ├─ POST to FastAPI /summarize
│  │  ├─ Request: {"text": "...", "max_length": 500}
│  │  ├─ Timeout: 300 seconds
│  │  └─ Headers: Content-Type: application/json
│  │
│  ├─ Response handling:
│  │  ├─ Check HTTP status
│  │  ├─ Parse JSON
│  │  ├─ Validate 'summary' field exists
│  │  └─ Check for "Fallback Mode" in response
│  │
│  ├─ If success → return result
│  │
│  └─ If error:
│     ├─ Log error
│     ├─ If attempt < 3 → retry after 30s
│     └─ If attempt = 3 → use fallback
│
└─ Return: 
   {
     "summary": "Text or fallback...",
     "main_message": "First paragraph..."
   }
```

---

## 4️⃣ RETRY LOGIC

```
Attempt 1
    │
    ├─→ POST to FastAPI
    │   ├─ Success ✓ → Return
    │   └─ Error ✗ → Log + Sleep 30s
    │
    ↓
Attempt 2
    │
    ├─→ POST to FastAPI
    │   ├─ Success ✓ → Return
    │   └─ Error ✗ → Log + Sleep 60s
    │
    ↓
Attempt 3
    │
    ├─→ POST to FastAPI
    │   ├─ Success ✓ → Return
    │   └─ Error ✗ → Use Fallback
    │
    ↓
Return fallback:
└─→ First 800 chars of original text
```

---

## 5️⃣ DATABASE STATE TRANSITIONS

```
When job is dispatched:
────────────────────────────
Khotbah {
  summary_status: 'pending',  ← Initial
  ringkasan_awal: null
}

When job starts:
─────────────────
Khotbah {
  summary_status: 'processing',  ← Updated
  ringkasan_awal: null
}

When job completes successfully:
────────────────────────────────
Khotbah {
  summary_status: 'done',        ← Final (success)
  ringkasan_awal: "Ringkasan...",  ← Populated
  updated_at: now()
}

OR

When job falls back to auto-summary:
───────────────────────────────────
Khotbah {
  summary_status: 'done',        ← Still 'done' (not failed)
  ringkasan_awal: "First 800 chars...",  ← Fallback text
  updated_at: now()
}

OR (Rare)

When job completely fails:
──────────────────────────
Khotbah {
  summary_status: 'failed',      ← Only if exception
  ringkasan_awal: "[ERROR]...",
  updated_at: now()
}
```

---

## 6️⃣ REAL-TIME BROADCASTING FLOW

```
Job broadcasts event
    │
    ↓
┌──────────────────────────────────┐
│  KhotbahSummaryFinished event    │
│  channel: private-khotbah.123    │
│  event: summary.finished         │
│  data: {summary, error, ...}     │
└──────────────────────────────────┘
    │
    ↓
┌──────────────────────────────────┐
│  Broadcasting Service            │
│  (Pusher/Ably/Log)               │
└──────────────────────────────────┘
    │
    ↓
┌──────────────────────────────────┐
│  Browser (via JavaScript)        │
│  Echo.private('khotbah.123')     │
│  .listen('summary.finished')     │
└──────────────────────────────────┘
    │
    ↓
┌──────────────────────────────────┐
│  Alpine.js onSummaryFinished()   │
│  Update UI with data             │
└──────────────────────────────────┘
```

---

## 7️⃣ COMPONENT STATE MACHINE

```
IDLE STATE
  ├─ Button enabled
  ├─ No progress visible
  └─ User can click
     │
     ↓
LOADING STATE
  ├─ Button disabled
  ├─ Progress bar visible
  ├─ Spinner animating
  ├─ Progress: 0→90% (animated)
  └─ Status text shown
     │
     ↓ (event received)
     │
SUCCESS STATE
  ├─ Progress: 100%
  ├─ Spinner hidden
  ├─ Summary displayed
  ├─ Main message shown
  └─ Reset button available
     │
     ↓ (click reset)
     │
IDLE STATE (back to start)

OR

ERROR STATE
  ├─ Progress hidden
  ├─ Error message shown
  ├─ Retry button available
  └─ User can retry
```

---

## 8️⃣ ERROR HANDLING FLOW

```
SummarizationService error
    │
    ├─→ Connection Error (timeout, unreachable)
    │   ├─ Log error
    │   └─ Retry? Yes → Sleep + Retry
    │
    ├─→ JSON Parse Error (invalid response)
    │   ├─ Log error
    │   └─ Return fallback
    │
    ├─→ Missing 'summary' field
    │   ├─ Log error
    │   └─ Return fallback
    │
    ├─→ Fallback Mode in response (Gemini error)
    │   ├─ Log warning
    │   └─ Retry? Yes → Sleep + Retry
    │
    └─→ Unexpected Exception
        ├─ Log error
        └─ Return fallback
```

---

## 9️⃣ LOGGING HIERARCHY

```
SummarizationService
  ├─ INFO: "=== SummarizationService: Attempt 1/3 ==="
  ├─ INFO: "Endpoint: http://..."
  ├─ INFO: "Text length: 5000 characters"
  ├─ INFO: "API Response: HTTP 200 | Duration: 850ms"
  ├─ INFO: "Summary generated successfully"
  └─ ERROR: "[on error] JSON Parse Error: ..."

SummarizeKhotbahJob
  ├─ INFO: "=== SummarizeKhotbahJob START ==="
  ├─ INFO: "Status updated to: processing"
  ├─ INFO: "Transcript length: 5000 characters"
  ├─ INFO: "Summary received from service"
  ├─ INFO: "Summary saved to database"
  ├─ INFO: "Event broadcasted: KhotbahSummaryFinished"
  ├─ INFO: "=== SummarizeKhotbahJob COMPLETED ==="
  └─ ERROR: "[on exception] SummarizeKhotbahJob ERROR: ..."
```

---

## 🔟 COMPLETE SYSTEM STACK

```
┌─────────────────────────────────────────────┐
│            FRONTEND (Web Browser)           │
│  Alpine.js Component + Echo Listener        │
│  └─ Blade: summary-progress.blade.php       │
│  └─ JS: resources/js/echo-setup.js          │
└────────────────┬────────────────────────────┘
                 │
┌────────────────────────────────────────────┐
│      LARAVEL APPLICATION (Backend)         │
│  ├─ Controller: AdminKhotbahController     │
│  ├─ Service: SummarizationService          │
│  ├─ Job: SummarizeKhotbahJob               │
│  ├─ Event: KhotbahSummaryFinished          │
│  ├─ Helper: ApiLogger                      │
│  └─ Model: Khotbah (summary_status)        │
└────────────────┬────────────────────────────┘
                 │
┌────────────────────────────────────────────┐
│       QUEUE & BROADCASTING LAYER           │
│  ├─ Queue: database                        │
│  ├─ Broadcaster: Pusher/Ably/Log           │
│  └─ Channel: private-khotbah.{id}          │
└────────────────┬────────────────────────────┘
                 │
┌────────────────────────────────────────────┐
│        EXTERNAL SERVICES                   │
│  ├─ FastAPI: /summarize endpoint           │
│  │  └─ Vertex AI Gemini API (Python)       │
│  └─ Database: MySQL (khotbahs table)       │
└────────────────────────────────────────────┘
```

---

## Summary

Sistem ini didesain dengan:
- ✅ **Reliability** - fallback & retry logic
- ✅ **Real-time** - event broadcasting
- ✅ **Async** - queue-based processing
- ✅ **Logging** - comprehensive tracing
- ✅ **UX** - progress indication & no refresh

Setiap layer terdokumentasi dan testable! 🎯
