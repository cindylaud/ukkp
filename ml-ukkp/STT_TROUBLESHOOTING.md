# 🔍 Troubleshooting Guide: Hasil STT Tidak Sesuai

## ❓ Kemungkinan Penyebab & Solusi

### 1. **Konfigurasi Model Salah**

#### Masalah:
- Menggunakan `model="default"` untuk audio panjang
- Tidak menggunakan `use_enhanced=True`

#### Solusi:
```python
config = speech.RecognitionConfig(
    encoding=speech.RecognitionConfig.AudioEncoding.MP3,
    language_code="id-ID",
    enable_automatic_punctuation=True,
    model="latest_long",        # ✅ Untuk audio > 1 menit
    use_enhanced=True,          # ✅ Model premium, lebih akurat
    audio_channel_count=1,      # ✅ Mono audio
)
```

#### Perbandingan Model:
| Model | Use Case | Akurasi | Kecepatan |
|-------|----------|---------|-----------|
| `default` | Audio pendek (<1 min) | Medium | Fast |
| `latest_long` | Audio panjang (>1 min) | High | Medium |
| `latest_short` | Audio pendek real-time | Medium | Very Fast |

---

### 2. **Format Audio Tidak Sesuai**

#### Masalah:
- Audio format tidak didefinisikan
- Sample rate tidak match dengan file asli

#### Cek Format Audio:
```powershell
# Cek metadata audio
ffprobe audio.mp3

# Expected output:
#   Codec: mp3
#   Sample rate: 16000 Hz atau 44100 Hz
#   Channels: 1 (mono) atau 2 (stereo)
```

#### Solusi:
```python
# AUTO-DETECT (recommended untuk GCS):
config = speech.RecognitionConfig(
    encoding=speech.RecognitionConfig.AudioEncoding.MP3,
    sample_rate_hertz=None,  # Auto-detect
    ...
)

# MANUAL (jika tau pasti):
config = speech.RecognitionConfig(
    encoding=speech.RecognitionConfig.AudioEncoding.LINEAR16,
    sample_rate_hertz=16000,  # Harus exact!
    ...
)
```

---

### 3. **Kualitas Audio Buruk**

#### Tanda-tanda:
- Banyak noise/background music
- Volume terlalu kecil/besar
- Audio terdistorsi/clipping
- Echo/reverb berlebihan

#### Cek Kualitas:
```powershell
# Play audio untuk dengar sendiri
ffplay audio.mp3

# Cek level volume
ffmpeg -i audio.mp3 -af "volumedetect" -f null -
```

#### Solusi:
1. **Noise Reduction:**
   ```bash
   ffmpeg -i input.mp3 -af "highpass=f=200,lowpass=f=3000" output.mp3
   ```

2. **Normalize Volume:**
   ```bash
   ffmpeg -i input.mp3 -af "loudnorm" output.mp3
   ```

3. **Convert ke Mono 16kHz:**
   ```bash
   ffmpeg -i input.mp3 -ac 1 -ar 16000 output.wav
   ```

---

### 4. **Bahasa Audio Salah**

#### Masalah:
- Audio bukan Bahasa Indonesia
- Campur bahasa Indonesia + Inggris
- Dialek daerah yang kental

#### Solusi:
```python
# Untuk Bahasa Indonesia standar:
language_code="id-ID"

# Untuk campuran Indonesia + Inggris:
config = speech.RecognitionConfig(
    language_code="id-ID",
    alternative_language_codes=["en-US"],  # Fallback ke English
    ...
)
```

---

### 5. **Audio Terlalu Panjang**

#### Masalah:
- Audio > 480 menit (8 jam) → rejected by Google
- Memory timeout pada operation.result()

#### Solusi:
```python
# Gunakan timeout yang cukup:
operation = client.long_running_recognize(config, audio)
response = operation.result(timeout=7200)  # 2 jam

# Atau chunk audio jadi bagian kecil:
# Split audio per 10 menit, lalu gabungkan hasilnya
```

---

### 6. **File GCS Tidak Accessible**

#### Masalah:
- Service account tidak punya akses ke bucket
- File path salah
- File corrupt/tidak valid

#### Cek Akses:
```python
from google.cloud import storage

client = storage.Client()
bucket = client.bucket('ukkp-audio')
blob = bucket.blob('audio/file.mp3')

print(f"Exists: {blob.exists()}")
print(f"Size: {blob.size} bytes")
print(f"Content-Type: {blob.content_type}")
```

#### Solusi:
- Pastikan service account punya role: `Storage Object Viewer`
- Pastikan file exists di GCS: `gsutil ls gs://bucket/audio/`

---

## 🧪 Testing Workflow

### Step 1: Validasi Audio Lokal
```powershell
# Play audio
ffplay audio.mp3

# Dengar sendiri, apakah jelas?
# Apakah bahasanya Indonesia?
# Apakah ada noise/music yang mengganggu?
```

### Step 2: Test dengan Script Validation
```powershell
cd C:\Users\Cindy\ukkp\ml-ukkp
python test_stt_validation.py gs://ukkp-audio/audio/YOUR_FILE.mp3
```

Script ini akan test 3 konfigurasi berbeda dan simpan hasilnya ke file `.txt`.

### Step 3: Bandingkan Hasil
```
stt_result_config1.txt  ← latest_long + enhanced
stt_result_config2.txt  ← default + enhanced
stt_result_config3.txt  ← latest_long (no enhanced)
```

Pilih yang paling akurat!

### Step 4: Update Config di main.py
Gunakan config yang terbaik dari hasil testing.

---

## 📊 Expected vs Actual Checklist

Isi tabel ini untuk debugging:

| Item | Expected | Actual | ✅/❌ |
|------|----------|--------|------|
| Audio Format | MP3 | ? | |
| Sample Rate | 16000 Hz | ? | |
| Channels | 1 (Mono) | ? | |
| Duration | < 60 min | ? | |
| Language | id-ID | ? | |
| Model Used | latest_long | ? | |
| Enhanced | True | ? | |
| Confidence | > 80% | ? | |
| Transcript Length | > 100 chars | ? | |

---

## 🔧 Quick Fixes

### Fix 1: Update Config (RECOMMENDED)
Sudah saya update di `main.py`:
- ✅ Model: `latest_long`
- ✅ Enhanced: `True`
- ✅ Encoding: Auto-detect dari extension
- ✅ Logging: Detail confidence & preview

### Fix 2: Restart Service
```powershell
# Stop uvicorn (Ctrl+C)
# Restart:
cd C:\Users\Cindy\ukkp\ml-ukkp
uvicorn main:app --host 0.0.0.0 --port 8001 --reload
```

### Fix 3: Clear Laravel Cache
```powershell
cd C:\Users\Cindy\ukkp\backend-ukkp
php artisan optimize:clear
php artisan queue:restart
```

---

## 📞 Cara Mendapat Bantuan Lebih Lanjut

Jika masih gagal, kumpulkan info berikut:

1. **Metadata Audio:**
   ```powershell
   ffprobe -v quiet -print_format json -show_format -show_streams audio.mp3 > audio_metadata.json
   ```

2. **Log STT dari FastAPI:**
   ```
   # Lihat terminal uvicorn
   # Cari baris:
   #   STT: Config - model=...
   #   STT: Total results count: ...
   #   STT: Result #1 - Confidence: ...
   ```

3. **Sample Audio (10 detik pertama):**
   ```powershell
   ffmpeg -i full_audio.mp3 -t 10 sample_10s.mp3
   ```

4. **Expected Transcript:**
   Tulis manual apa yang seharusnya diucapkan (minimal 1 paragraf).

Share info ini untuk debugging lebih detail!

---

## ✅ Success Criteria

Hasil STT dianggap **BERHASIL** jika:

- ✅ Confidence > 70%
- ✅ Transcript length > 50% dari expected
- ✅ Kata-kata kunci muncul dengan benar
- ✅ Struktur kalimat masuk akal
- ✅ Tidak ada karakter aneh (�, ???, etc)

---

## 🎯 Next Steps

1. ✅ **Update config** (sudah done di main.py)
2. ⏳ **Restart FastAPI** → `uvicorn main:app --reload`
3. ⏳ **Test dengan 1 audio sample** → jalankan `test_stt_validation.py`
4. ⏳ **Bandingkan hasil** → lihat file `stt_result_configX.txt`
5. ⏳ **Upload lagi dari Laravel** → cek hasilnya sekarang

Good luck! 🚀
