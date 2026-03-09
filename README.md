# UKKP Sermon Processing Platform

Platform full-stack untuk mengolah audio khotbah menjadi transkrip rapi dan ringkasan otomatis.

## Tujuan Penggunaan

Aplikasi ini dibuat untuk membantu tim pelayanan/konten dalam:
- mengubah audio khotbah menjadi teks lebih cepat,
- merapikan hasil transkrip agar siap dibaca,
- membuat ringkasan isi khotbah untuk dokumentasi atau publikasi,
- menyatukan alur kerja backend dan layanan machine learning dalam satu sistem.

## Fitur Utama

- Upload dan pengelolaan data audio dari sisi backend.
- Speech-to-text menggunakan Google Speech-to-Text.
- Pembersihan dan formatting transkrip bahasa Indonesia.
- Pembuatan ringkasan otomatis melalui endpoint ML.
- Integrasi backend Laravel dan service FastAPI.

## Teknologi

- Backend: Laravel 12, PHP 8.2, MySQL, Vite.
- ML Service: FastAPI, Python 3.11+, Google Cloud SDK.
- Integrasi cloud: Google Cloud Storage dan Vertex AI/Gemini.

## Struktur Folder

```text
.
├── backend-ukkp/   # Aplikasi Laravel (API, views, database)
├── ml-ukkp/        # Service FastAPI (transkripsi, cleaning, summarization)
└── README.md
```

## Instalasi

### 1. Clone repository

```bash
git clone <url-repository>
cd ukkp
```

### 2. Setup backend (Laravel)

```bash
cd backend-ukkp
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
npm install
```

Catatan:
- Isi konfigurasi database di file `.env` backend.
- Pastikan kredensial Google Cloud tidak disimpan di repository publik.

### 3. Setup ML service (FastAPI)

```bash
cd ../ml-ukkp
python -m venv .venv
.venv\Scripts\activate
pip install -r requirements.txt
```

Catatan:
- Buat file `.env` lokal untuk konfigurasi service ML.
- Sesuaikan path kredensial Google Cloud lewat environment variable.

## Menjalankan Aplikasi

### Jalankan backend

```bash
cd backend-ukkp
php artisan serve
npm run dev
```

### Jalankan ML service

```bash
cd ml-ukkp
uvicorn main:app --reload --host 0.0.0.0 --port 8001
```

## Alur Singkat Penggunaan

1. Upload atau pilih data audio dari backend.
2. Backend memanggil service ML untuk proses transkripsi.
3. Hasil transkrip dibersihkan dan diformat.
4. Ringkasan dihasilkan dan disimpan/ditampilkan di aplikasi.

## Catatan Keamanan

- Jangan commit file `.env`, log, dan file kredensial.
- Simpan semua secret dalam environment variable.
