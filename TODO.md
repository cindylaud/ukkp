# Optimasi Pemrosesan Audio Khotbah

## Masalah Saat Ini
- Pemrosesan audio khotbah lambat karena menggunakan model Whisper "tiny" di CPU
- Chunking 60 detik per potongan, tidak paralel
- Summarization menggunakan sklearn TextRank yang lambat untuk teks panjang
- Timeout Laravel 10-20 menit, menunjukkan proses memang berat

## Rencana Optimasi

### 1. Upgrade Model STT
- [ ] Ganti dari openai-whisper ke faster-whisper (sudah ada di kode tapi belum di requirements)
- [ ] Upgrade model dari "tiny" ke "base" atau "small" untuk akurasi vs kecepatan
- [ ] Aktifkan GPU jika tersedia (torch.cuda.is_available())

### 2. Optimasi Chunking & Paralel Processing
- [ ] Tingkatkan ukuran chunk dari 60s ke 120s atau 180s
- [ ] Implementasi paralel processing untuk chunk menggunakan multiprocessing
- [ ] Optimasi beam_size dan parameter transcribe

### 3. Optimasi Summarization
- [ ] Ganti sklearn TextRank dengan implementasi yang lebih cepat
- [ ] Kurangi iterasi TextRank dari 20 ke 10
- [ ] Preprocessing teks untuk menghilangkan noise

### 4. Infrastruktur & Timeout
- [ ] Update requirements.txt dengan faster-whisper dan dependensi GPU
- [ ] Kurangi timeout Laravel dari 600s ke 300s setelah optimasi
- [ ] Tambahkan logging performa untuk monitoring

### 5. Testing & Benchmarking
- [ ] Test performa sebelum dan sesudah optimasi
- [ ] Benchmark dengan audio sample 30min, 1jam
- [ ] Validasi akurasi transkrip tidak turun drastis

## File yang Akan Dimodifikasi
- ml-ukkp/requirements.txt
- ml-ukkp/transcribe_chunk.py
- ml-ukkp/main.py
- ml-ukkp/summarize.py
- backend-ukkp/app/Http/Controllers/Admin/AdminKhotbahController.php
- backend-ukkp/app/Jobs/ProcessKhotbahJob.php

## Estimasi Waktu
- Implementasi: 2-3 hari
- Testing: 1 hari
- Deploy & Monitor: 1 hari
