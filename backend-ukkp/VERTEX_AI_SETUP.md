# 🔧 Vertex AI Setup & Troubleshooting

## ❌ Problem: HTTP 404 Error saat akses Vertex AI

Error ini terjadi karena:
1. **Vertex AI API belum di-enable** di Google Cloud Project
2. **Service Account belum punya permission** yang tepat
3. **Project ID salah** atau tidak match dengan credentials

---

## ✅ Solusi Lengkap (Step-by-Step)

### **Step 1: Cek Project ID yang Benar**

1. Buka Google Cloud Console: https://console.cloud.google.com
2. Klik dropdown project di atas (sebelah logo Google Cloud)
3. Lihat **Project ID** yang aktif
4. Cocokkan dengan file `.env`:
   ```
   GOOGLE_PROJECT_ID=peaceful-bruin-479114-h0
   ```
5. Jika beda, update `.env` dengan Project ID yang benar

---

### **Step 2: Enable Vertex AI API**

1. Buka Google Cloud Console
2. Pilih project: `peaceful-bruin-479114-h0`
3. Masuk ke: **APIs & Services** > **Library**
4. Search: `Vertex AI API`
5. Klik dan pilih **ENABLE**
6. Tunggu 1-2 menit sampai API aktif

**Alternative via gcloud CLI:**
```bash
gcloud services enable aiplatform.googleapis.com --project=peaceful-bruin-479114-h0
```

---

### **Step 3: Grant Permission ke Service Account**

Service account Anda: `ukkp-speech-service@peaceful-bruin-479114-h0.iam.gserviceaccount.com`

**Via Console:**
1. Buka: **IAM & Admin** > **IAM**
2. Cari service account: `ukkp-speech-service@...`
3. Klik **Edit** (icon pensil)
4. Klik **+ ADD ANOTHER ROLE**
5. Tambahkan role:
   - ✅ `Vertex AI User` (roles/aiplatform.user)
   - ✅ `Service Usage Consumer` (roles/serviceusage.serviceUsageConsumer)
6. Klik **SAVE**

**Via gcloud CLI:**
```bash
gcloud projects add-iam-policy-binding peaceful-bruin-479114-h0 \
  --member="serviceAccount:ukkp-speech-service@peaceful-bruin-479114-h0.iam.gserviceaccount.com" \
  --role="roles/aiplatform.user"

gcloud projects add-iam-policy-binding peaceful-bruin-479114-h0 \
  --member="serviceAccount:ukkp-speech-service@peaceful-bruin-479114-h0.iam.gserviceaccount.com" \
  --role="roles/serviceusage.serviceUsageConsumer"
```

---

### **Step 4: Test Koneksi Vertex AI**

Jalankan command berikut di terminal:

```powershell
cd c:\Users\Cindy\ukkp\backend-ukkp
php artisan vertex:models
```

**Expected Output (Sukses):**
```
Publisher models available:
- projects/.../gemini-1.5-flash-001 | Gemini 1.5 Flash | modalities: text,image
- projects/.../gemini-1.5-flash-8b-001 | Gemini 1.5 Flash 8B | modalities: text
```

**Jika masih 404:**
- Tunggu 5-10 menit setelah enable API
- Clear cache: `php artisan config:clear`
- Restart queue worker: `php artisan queue:restart`

---

### **Step 5: Verifikasi Model Names**

Model yang tersedia di Vertex AI **us-central1**:
- ✅ `gemini-1.5-flash-001` (recommended)
- ✅ `gemini-1.5-flash-8b-001` (lightweight)
- ✅ `gemini-1.5-pro-001` (most capable)
- ❌ `gemini-1.5-flash` (tanpa -001 kadang tidak tersedia)

Update `.env` jika perlu:
```env
VERTEX_CLEANING_MODEL=gemini-1.5-flash-001
VERTEX_SUMMARY_MODEL=gemini-1.5-flash-8b-001
```

---

## 🔍 Debugging Commands

### **Test Auth Token:**
```powershell
cd c:\Users\Cindy\ukkp\backend-ukkp
php artisan tinker
```
```php
$auth = new \App\Services\VertexAuthService();
$token = $auth->getAccessToken();
echo $token; // Should print long JWT token
```

### **Test API Manually (via curl):**
```bash
# Get token first
curl -X POST https://oauth2.googleapis.com/token \
  -d "grant_type=urn:ietf:params:oauth:grant-type:jwt-bearer" \
  -d "assertion=YOUR_JWT_HERE"

# Then test Vertex AI
curl -H "Authorization: Bearer YOUR_ACCESS_TOKEN" \
  https://aiplatform.googleapis.com/v1/projects/peaceful-bruin-479114-h0/locations/us-central1/publishers/google/models
```

---

## 🌍 Alternative Regions (Jika us-central1 tidak work)

Coba region lain di `.env`:
```env
VERTEX_LOCATION=us-east1
# atau
VERTEX_LOCATION=europe-west1
# atau
VERTEX_LOCATION=asia-southeast1
```

Lalu test lagi: `php artisan vertex:models`

---

## 📞 Masih Error?

Check Laravel logs:
```powershell
Get-Content c:\Users\Cindy\ukkp\backend-ukkp\storage\logs\laravel.log -Tail 50
```

Check queue jobs:
```powershell
cd c:\Users\Cindy\ukkp\backend-ukkp
php artisan queue:failed
```

Retry failed jobs:
```powershell
php artisan queue:retry all
```

---

## ✅ Success Checklist

- [ ] Vertex AI API sudah di-enable di Google Cloud Console
- [ ] Service account punya role `Vertex AI User`
- [ ] Project ID di `.env` match dengan Google Cloud Console
- [ ] `php artisan vertex:models` berhasil list models
- [ ] Credentials path benar: `C:\Users\Cindy\ukkp\ml-ukkp\credentials.json`
- [ ] Queue worker jalan: `php artisan queue:work`

Setelah semua checklist ✅, coba upload audio lagi dan tekan "Mulai Proses"!
