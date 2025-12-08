# 🔥 MASTER PROMPT UNTUK GITHUB COPILOT
## Perbaikan FastAPI /summarize Endpoint

> **Instruksi:** Copy-paste SELURUH teks di bawah ini ke **GitHub Copilot Chat di VSCode**. Copilot akan auto-generate kode yang benar.

---

## 📋 KONTEKS LENGKAP PROJECT

### 1️⃣ **Struktur Project**
```
ukkp/
├── ml-ukkp/                    # Python FastAPI microservice
│   ├── main.py                 # ❌ PERLU DIPERBAIKI (endpoint /summarize)
│   ├── requirements.txt         # Need: google-genai, ffmpeg-python
│   ├── sermon_cleaner.py        # ✅ Working (clean text)
│   ├── transcript_formatter.py  # ✅ Working (format paragraphs)
│   ├── .env                     # GOOGLE_API_KEY, VERTEX_SUMMARY_MODEL
│   └── ...
└── backend-ukkp/               # Laravel backend
    └── Calls: POST /summarize via HTTP
```

---

### 2️⃣ **MASALAH SAAT INI**

**Endpoint:** `POST /summarize`

**Gejala:**
- Response selalu berisi `[Fallback]` prefix
- Gemini client tidak pernah return response normal
- Error terjadi di line:
  ```python
  response = client.models.generate_content(
      model=MODEL_ID,
      contents=[prompt],  # ❌ SALAH FORMAT
      config=types.GenerateContentConfig(...)
  )
  ```

**Root cause:**
1. ❌ `contents=[prompt]` adalah string, bukan list of dicts dengan role/parts
2. ❌ Import struktur Google GenAI lama (bukan v1.53+)
3. ❌ Fallback terlalu mudah trigger (error handling terlalu permissive)
4. ❌ Logging tidak jelas — developer tidak tahu error apa

**Akibat:**
- Summarization API selalu fail
- Laravel backend dapat `[Fallback]` summary
- User tidak dapat ringkasan khotbah yang berkualitas

---

### 3️⃣ **CURRENT CODE (main.py - bagian yang perlu diperbaiki)**

```python
@app.post("/summarize", response_model=SummarizeResponse)
async def summarize(req: SummarizeRequest):

    text = req.text.strip()
    original_length = len(text)

    if original_length < 100:
        return {
            "summary": "Teks terlalu pendek untuk diringkas.",
            "original_length": original_length,
            "summary_length": 27,
            "reduction_percent": 0.0
        }

    MODEL_ID = os.getenv("VERTEX_SUMMARY_MODEL", "gemini-3.0-pro-preview")

    prompt = f"""
Ringkas teks khotbah berikut menjadi **1 paragraf** (4–5 kalimat).
Gunakan bahasa Indonesia formal, TIDAK boleh copy-paste.
Fokus pada:
- pesan utama
- ayat kunci
- aplikasi praktis

TEKS:
{text[:4000]}

TULIS RINGKASAN:
"""

    try:
        response = client.models.generate_content(
            model=MODEL_ID,
            contents=[prompt],  # ❌ SALAH
            config=types.GenerateContentConfig(
                temperature=0.2,
                max_output_tokens=500,
            )
        )

        summary = response.text.strip()

        return {
            "summary": summary,
            "original_length": original_length,
            "summary_length": len(summary),
            "reduction_percent": round((original_length - len(summary)) / original_length * 100, 1)
        }

    except Exception as e:
        # ❌ FALLBACK TERLALU MUDAH
        sent = text.split(". ")
        fb = ". ".join(sent[:3]).strip() + "."

        return {
            "summary": "[Fallback] " + fb,
            "original_length": original_length,
            "summary_length": len(fb),
            "reduction_percent": 0.0
        }
```

---

### 4️⃣ **REQUIREMENTS.TXT SAAT INI**
```
fastapi
uvicorn[standard]
google-cloud-speech>=2.26.0
google-cloud-storage
google-cloud-aiplatform>=1.63.0
python-dotenv
python-multipart
transformers
torch
summa==1.2.0
nltk
```

**⚠️ Missing:** `google-genai` dan `ffmpeg-python`

---

### 5️⃣ **ENVIRONMENT VARIABLES YANG DIHARAPKAN (.env)**
```
GOOGLE_API_KEY=xxx_your_api_key_xxx
VERTEX_SUMMARY_MODEL=gemini-1.5-flash
# atau:
# VERTEX_SUMMARY_MODEL=models/gemini-3.0-pro-preview
```

---

### 6️⃣ **PYDANTIC MODELS (OK, tidak perlu ubah)**
```python
class SummarizeRequest(BaseModel):
    text: str

class SummarizeResponse(BaseModel):
    summary: str
    original_length: int
    summary_length: int
    reduction_percent: float
```

---

### 7️⃣ **RESPONS YANG DIHARAPKAN**

**Request:**
```json
{
  "text": "Selamat pagi semua, hari ini kita akan membahas kasih Allah. Dalam Yohanes 3:16, Tuhan Yesus memberikan pesan yang sangat penting tentang bagaimana Allah mengasihi dunia ini dengan kasih yang sempurna..."
}
```

**Expected Response (✅ CORRECT):**
```json
{
  "summary": "Kasih Allah adalah dasar iman Kristen yang ditunjukkan melalui pengorbanan Yesus di kayu salib. Setiap orang percaya dipanggil untuk mengalami dan membagikan kasih ini kepada sesama dalam kehidupan sehari-hari.",
  "original_length": 215,
  "summary_length": 145,
  "reduction_percent": 32.6
}
```

**WRONG (❌ FALLBACK):**
```json
{
  "summary": "[Fallback] Selamat pagi semua, hari ini kita akan membahas kasih Allah.",
  "original_length": 215,
  "summary_length": 73,
  "reduction_percent": 0.0
}
```

---

## 🎯 **OBJECTIVE UNTUK COPILOT**

Copilot harus:

1. ✅ **Fix `contents` parameter** — ubah dari `[prompt_string]` menjadi format yang benar:
   ```python
   contents=[{
       "role": "user",
       "parts": [{"text": prompt}]
   }]
   ```

2. ✅ **Validate model name** — pastikan model ID benar dan gunakan model terbaru (misal: `gemini-1.5-flash`, `gemini-2.0-flash`, dll)

3. ✅ **Improve prompt engineering** — pastikan Gemini TIDAK copy-paste, harus rewrite:
   - Gunakan vocabulary berbeda
   - Ubah struktur kalimat
   - Tetap theological formal bahasa Indonesia

4. ✅ **Add robust error handling** — log error DETAIL, bukan silent fallback:
   - Log API response (jika ada)
   - Log exact error message
   - Log model_id yang digunakan
   - Raise exception jika benar-benar fail (jangan fallback)

5. ✅ **Update requirements.txt** — tambah `google-genai>=1.53.0` dan `ffmpeg-python`

6. ✅ **Provide complete working code** — bukan pseudo-code, harus bisa langsung run

---

## 📐 **SPEC TEKNIS UNTUK COPILOT**

### Python Version
- Python 3.13

### Google GenAI SDK Version
- `google-genai>=1.53.0` (latest)

### Supported Models (from .env)
```
VERTEX_SUMMARY_MODEL=gemini-1.5-flash
VERTEX_SUMMARY_MODEL=gemini-2.0-flash
VERTEX_SUMMARY_MODEL=models/gemini-3.0-pro-preview
```

### Summarization Rules
- ❌ NO extractive summary (jangan ambil kalimat dari source)
- ✅ YES abstractive summary (tulis ulang dengan kata sendiri)
- ✅ Output: 1 paragraf, 4–6 kalimat
- ✅ Language: Bahasa Indonesia, gaya formal liturgis
- ✅ Content: Pesan utama + aplikasi praktis

### Error Handling
- Log semua error sebelum return
- Do NOT use fallback sebagai "success path"
- If Gemini fails → raise HTTPException 500, bukan return fallback

---

## 🛠️ **DELIVERABLES YANG DIHARAPKAN DARI COPILOT**

### 1. **Updated `main.py` - /summarize endpoint**
   - Full corrected function
   - Proper GenAI client usage
   - Improved prompt
   - Better error handling
   - Full logging

### 2. **Helper functions (jika perlu)**
   - `validate_model_id(model_id: str) -> str`
   - `build_summarize_prompt(text: str) -> str`
   - `sanitize_long_text(text: str) -> str`

### 3. **Updated requirements.txt**
   - Add `google-genai>=1.53.0`
   - Add `ffmpeg-python`

### 4. **.env template**
   ```
   GOOGLE_API_KEY=your_api_key_here
   VERTEX_SUMMARY_MODEL=gemini-1.5-flash
   ```

### 5. **Testing example**
   - Contoh curl atau Python request untuk test endpoint
   - Expected response JSON

---

## 🎁 **PROMPT AKHIR UNTUK COPILOT (COPY-PASTE INI)**

```
You are assisting a Python FastAPI project that integrates with Google GenAI API for sermon summarization.

**CURRENT PROBLEM:**
The POST /summarize endpoint always returns [Fallback] summaries because the Gemini API call fails.

**ROOT CAUSE:**
- contents parameter is wrong format: contents=[prompt_string] instead of contents=[{"role": "user", "parts": [{"text": prompt}]}]
- Using old google-genai SDK format
- Error handling is too permissive

**REQUIREMENTS:**

1. Fix the /summarize function to use correct google-genai SDK v1.53+ format
2. Model ID from VERTEX_SUMMARY_MODEL env var (default: gemini-1.5-flash)
3. Prompt must enforce REWRITE (no copy-paste) of input text
4. Add detailed logging for debugging
5. Remove fallback mechanism (raise errors instead)
6. Return valid SummarizeResponse JSON
7. Update requirements.txt (add google-genai, ffmpeg-python)
8. Support multiple model names (gemini-1.5-flash, gemini-2.0-flash, etc.)

**CURRENT CODE SECTION:**
```python
@app.post("/summarize", response_model=SummarizeResponse)
async def summarize(req: SummarizeRequest):
    text = req.text.strip()
    original_length = len(text)
    if original_length < 100:
        return {
            "summary": "Teks terlalu pendek untuk diringkas.",
            "original_length": original_length,
            "summary_length": 27,
            "reduction_percent": 0.0
        }
    MODEL_ID = os.getenv("VERTEX_SUMMARY_MODEL", "gemini-3.0-pro-preview")
    prompt = f"""Ringkas teks khotbah berikut menjadi 1 paragraf (4–5 kalimat)..."""
    try:
        response = client.models.generate_content(
            model=MODEL_ID,
            contents=[prompt],  # WRONG FORMAT
            config=types.GenerateContentConfig(temperature=0.2, max_output_tokens=500)
        )
        summary = response.text.strip()
        return {...}
    except Exception as e:
        # WRONG: fallback returns input copy
        return {...}
```

**DELIVERABLES:**
1. Full corrected /summarize function
2. Helper functions for validation, prompt building, error handling
3. Updated requirements.txt
4. .env template
5. Working code (NOT pseudo-code)

**LANGUAGE:** Bahasa Indonesia formal, theological style.

**OUTPUT FORMAT:** 1 paragraph, 4-6 sentences, rewritten (not extracted).

Please provide complete, production-ready code.
```

---

## 🎬 **HOW TO USE THIS PROMPT**

1. **Open VSCode**
2. **Open GitHub Copilot Chat** (`Ctrl+Shift+I` atau `Cmd+Shift+I`)
3. **Paste SEMUA text di bagian "🎁 PROMPT AKHIR"** ke Copilot input
4. **Click "Send"**
5. **Copilot akan generate lengkap:**
   - Fixed `main.py`
   - Helper functions
   - Updated `requirements.txt`
   - Test examples
6. **Copy-paste Copilot's response** ke file Anda
7. **Run:** `pip install -r requirements.txt`
8. **Test:** `POST http://localhost:8001/summarize`

---

## ⚡ **Quick Checklist Setelah Copilot Generate**

- [ ] `google-genai` terinstall (`pip install google-genai`)
- [ ] `GOOGLE_API_KEY` set di `.env`
- [ ] `VERTEX_SUMMARY_MODEL` set di `.env` (atau default)
- [ ] No `[Fallback]` dalam response
- [ ] Response JSON valid sesuai `SummarizeResponse`
- [ ] Logging menunjukkan Gemini call berhasil
- [ ] Summary adalah rewrite (bukan extracted text)

---

## 📚 **Reference**

- **Google GenAI SDK Docs:** https://ai.google.dev/
- **FastAPI Docs:** https://fastapi.tiangolo.com/
- **Pydantic Docs:** https://docs.pydantic.dev/
- **Python 3.13 Docs:** https://docs.python.org/3.13/

---

**Sudah siap? Paste ke Copilot dan dapatkan kode yang sempurna! 🚀**
