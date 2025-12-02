# ✅ CARA TEST STT ENDPOINT YANG BENAR

## ❌ JANGAN Test dengan GET:
```bash
# SALAH - Akan error 405:
curl http://127.0.0.1:8001/transcribe
# atau buka di browser: http://127.0.0.1:8001/transcribe
```

## ✅ CARA BENAR - Gunakan POST dengan JSON:

### 1. Via PowerShell (curl.exe):
```powershell
$body = @{
    gcs_path = "gs://ukkp-audio/audio/1764574976-eUhtUYYSx71FW6pnUP8s41USLrflVyWcFAhyHSmT.mp3"
} | ConvertTo-Json

curl.exe -X POST http://127.0.0.1:8001/transcribe `
  -H "Content-Type: application/json" `
  -d $body
```

### 2. Via Postman:
```
Method: POST
URL: http://127.0.0.1:8001/transcribe
Headers:
  Content-Type: application/json
Body (raw JSON):
{
  "gcs_path": "gs://ukkp-audio/audio/YOUR-FILE.mp3"
}
```

### 3. Via Thunder Client (VS Code):
```
POST http://127.0.0.1:8001/transcribe
Content-Type: application/json

{
  "gcs_path": "gs://ukkp-audio/audio/YOUR-FILE.mp3"
}
```

### 4. Via Python:
```python
import requests

response = requests.post(
    "http://127.0.0.1:8001/transcribe",
    json={"gcs_path": "gs://ukkp-audio/audio/YOUR-FILE.mp3"}
)
print(response.json())
```

### 5. Via Laravel Test (PHP):
```php
cd c:\Users\Cindy\ukkp\backend-ukkp
php test-full-flow.php
```

---

## 📊 Expected Response:

### Success:
```json
{
  "transcript": "selamat pagi bapak ibu sekalian..."
}
```

### Error:
```json
{
  "error": true,
  "message": "STT failed: Audio file not found"
}
```

---

## 🔍 Check FastAPI Docs:
Buka di browser: http://127.0.0.1:8001/docs

Anda akan lihat:
- `/transcribe` dengan label **POST** (hijau)
- Bisa test langsung dari Swagger UI

---

## ⚠️ Troubleshooting:

### Error 405 Method Not Allowed:
- ❌ Anda menggunakan GET
- ✅ Ganti ke POST dengan JSON body

### Error 422 Unprocessable Entity:
- ❌ JSON body salah format atau missing `gcs_path`
- ✅ Pastikan: `{"gcs_path": "gs://..."}`

### Error Connection Refused:
- ❌ FastAPI tidak running
- ✅ Start: `uvicorn main:app --host 0.0.0.0 --port 8001 --reload`

---

## 🎯 KESIMPULAN:

**Kode Laravel sudah BENAR!** Semua menggunakan POST.
Error 405 terjadi karena manual test dengan GET (browser/curl).

**Test via Admin UI** adalah cara paling mudah:
1. http://localhost/admin/khotbah
2. Pilih khotbah → Klik "Proses"
3. Klik "Mulai Proses (STT + Cleaning)"
4. Tunggu hasil muncul di textarea ✅
