# Setup Guide: STT & Ringkasan System

## 1. Google Cloud Prerequisites

### A. Enable APIs
1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Enable **Cloud Speech-to-Text API v2**
3. Enable **Cloud Storage API**

### B. Service Account & Credentials
1. Go to **IAM & Admin** → **Service Accounts**
2. Create a new service account with these roles:
   - **Cloud Speech Administrator** (for STT API)
   - **Storage Object Viewer** (for reading GCS files)
3. Click **Keys** → **Add Key** → **Create New Key** → **JSON**
4. Download the JSON file
5. Save it as `credentials.json` in the `ml-ukkp` folder

### C. Cloud Storage Bucket
1. Go to **Cloud Storage** → **Buckets**
2. Create a bucket (e.g., `ukkp-audio`)
3. Set **Location**: Choose nearest region (e.g., `asia-southeast1`)
4. Set **Storage class**: Standard
5. Set **Access control**: Uniform
6. Grant your service account **Storage Object Viewer** role

### D. Billing
- Make sure billing is enabled for your Google Cloud project

---

## 2. Environment Variables

### Laravel Backend (.env)
Add these to your `backend-ukkp/.env` file:

```env
# Google Cloud Configuration
GOOGLE_PROJECT_ID=your-gcp-project-id
GOOGLE_APPLICATION_CREDENTIALS=ml-ukkp/credentials.json
GOOGLE_BUCKET=ukkp-audio

# FastAPI Endpoints
FASTAPI_STT_URL=http://127.0.0.1:8001/google-stt
FASTAPI_SUMMARIZE_URL=http://127.0.0.1:8001/summarize

# Queue Configuration
QUEUE_CONNECTION=database
```

**Important**: Replace `your-gcp-project-id` with your actual Google Cloud project ID (found in GCP Console).

### Windows Environment (for FastAPI)
Before running FastAPI, set this in your terminal:

```powershell
set GOOGLE_APPLICATION_CREDENTIALS=C:\Users\Cindy\ukkp\ml-ukkp\credentials.json
set GOOGLE_PROJECT_ID=your-gcp-project-id
```

Or add permanently to Windows environment variables:
1. Search "Environment Variables" in Windows Start
2. Add new System variable:
   - Name: `GOOGLE_APPLICATION_CREDENTIALS`
   - Value: `C:\Users\Cindy\ukkp\ml-ukkp\credentials.json`
3. Add another:
   - Name: `GOOGLE_PROJECT_ID`
   - Value: `your-gcp-project-id`

---

## 3. Installation Steps

### A. Install Python Dependencies
```powershell
cd C:\Users\Cindy\ukkp\ml-ukkp
pip install -r requirements.txt
```

### B. Install Laravel Dependencies (if not done)
```powershell
cd C:\Users\Cindy\ukkp\backend-ukkp
composer install
php artisan migrate
```

---

## 4. Running the Services

### Terminal 1: FastAPI (STT & Summarization)
```powershell
# Set credentials first
set GOOGLE_APPLICATION_CREDENTIALS=C:\Users\Cindy\ukkp\ml-ukkp\credentials.json
set GOOGLE_PROJECT_ID=your-gcp-project-id

# Start FastAPI
cd C:\Users\Cindy\ukkp\ml-ukkp
python -m uvicorn main:app --reload --host 127.0.0.1 --port 8001
```

You should see:
```
INFO:     Uvicorn running on http://127.0.0.1:8001 (Press CTRL+C to quit)
INFO:     Started reloader process
INFO:     Started server process
INFO:     Waiting for application startup.
INFO:     Application startup complete.
```

### Terminal 2: Laravel Queue Worker
```powershell
cd C:\Users\Cindy\ukkp\backend-ukkp
php artisan queue:work -vvv --sleep=3 --tries=3 --timeout=900
```

You should see:
```
INFO  Processing jobs from the [default] queue.
```

### Terminal 3: Laravel Web Server (if not using Apache/Nginx)
```powershell
cd C:\Users\Cindy\ukkp\backend-ukkp
php artisan serve
```

---

## 5. Testing the System

### Step-by-Step Test
1. **Login as Admin** in your web browser
2. **Go to Khotbah** → **Create New**
3. **Upload audio file** (MP3, WAV, or M4A - max 50MB)
4. **Fill in metadata**: Judul, Pengkhotbah, Tanggal
5. **Click Submit**
6. **Watch progress**:
   - Status badge shows "Antrian" → "STT..." → "Ringkasan..." → "Selesai"
   - Progress bar moves from 0% → 10% → 40% → 70% → 100%
   - Takes 3-10 minutes depending on audio length

### Check FastAPI Logs
In Terminal 1 (uvicorn), you should see:
```
[STT v2] Received gcs_path: gs://ukkp-audio/audio/...
[STT v2] Using gcs_path: gs://ukkp-audio/audio/...
[STT v2] Calling batch_recognize (chirp_3) for project your-project-id...
[STT v2] Waiting for operation to complete (timeout: 900s)...
[STT v2] Segment 0: ...
[STT v2] SUCCESS - Transcript length: 5432 characters
```

### Check Laravel Worker Logs
In Terminal 2 (queue worker), you should see:
```
[timestamp] Processing: App\Jobs\ProcessKhotbahJob
[timestamp] ProcessKhotbahJob: Mengirim ke STT API: gs://...
[timestamp] ProcessKhotbahJob: Berhasil memproses khotbah ID X
[timestamp] Processed:  App\Jobs\ProcessKhotbahJob
```

---

## 6. Troubleshooting

### "Permission denied" or 403 errors
- Check service account has correct roles
- Verify credentials.json is valid
- Make sure Speech-to-Text API v2 is enabled

### Empty transcript
- Check audio file is audible (download and play it)
- Verify audio format (prefer WAV/FLAC for best results)
- Make sure audio contains clear speech in Indonesian
- Check GCS URI is correct: `gs://bucket-name/path/file.mp3`

### FastAPI connection refused
- Make sure uvicorn is running on port 8001
- Check `.env` has correct `FASTAPI_STT_URL`
- Run `php artisan config:clear` after changing `.env`

### Job stuck at "Antrian"
- Make sure queue worker is running
- Check `failed_jobs` table for errors: `php artisan tinker` → `\DB::table('failed_jobs')->get()`
- Restart queue worker: `php artisan queue:restart` then start again

### "GOOGLE_PROJECT_ID must be set"
- Set it in Windows environment before starting uvicorn
- Or add to `.env` file and export it

---

## 7. What's Been Upgraded

### Speech-to-Text API v2 Benefits
- ✅ **Better accuracy** with Chirp 3 model (latest Google AI)
- ✅ **Auto-decoding** (handles MP3/WAV/FLAC automatically)
- ✅ **Indonesian language** optimized
- ✅ **Automatic punctuation** for readable transcripts
- ✅ **Batch processing** for long audio files (up to hours)
- ✅ **Clearer error messages** for troubleshooting

### Progress Tracking Features
- ✅ Real-time progress bar (0% → 100%)
- ✅ Status badges on index page
- ✅ Clear status messages at each stage
- ✅ Error messages shown to admin if processing fails

---

## 8. Production Recommendations

### For Stable Operation
1. **Use Supervisor** (Linux) or **Windows Service** to keep queue worker running
2. **Set up monitoring** for FastAPI and queue worker uptime
3. **Add retry logic** for transient API failures
4. **Use Redis** instead of database queue for better performance
5. **Add audio preprocessing** (normalize volume, convert to mono FLAC)

### For Better Accuracy
1. Add **speech contexts** with domain-specific terms (kitab names, church terms)
2. Enable **speaker diarization** if multiple speakers
3. Use **higher quality audio** (48kHz, 16-bit, mono, FLAC)
4. Consider **audio preprocessing** to remove background noise

---

## 9. Support

If you encounter issues:
1. Check all terminals for error messages
2. Verify all environment variables are set
3. Make sure both services (FastAPI + queue worker) are running
4. Check Google Cloud Console for API quotas and billing

For Google Cloud Speech-to-Text documentation:
https://cloud.google.com/speech-to-text/docs/batch-recognize
