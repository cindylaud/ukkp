Light of Generation merupakan aplikasi web full-stack yang dikembangkan untuk membantu UKKP UBAYA dalam mengelola dan mendistribusikan konten khotbah secara lebih efisien. Sistem ini mengintegrasikan backend berbasis Laravel dengan layanan machine learning menggunakan FastAPI, sehingga menyediakan solusi end-to-end mulai dari proses upload audio hingga pembuatan transkrip dan ringkasan secara otomatis.

## 🚨 Permasalahan
Pengelolaan konten khotbah secara manual memiliki beberapa kendala, antara lain:
- Proses transkripsi audio khotbah yang memakan waktu  
- Kesulitan dalam mendistribusikan konten kepada jemaat  
- Tidak adanya ringkasan yang ringkas untuk dokumentasi dan refleksi  

## 💡 Solusi
Platform ini hadir untuk mengatasi permasalahan tersebut dengan menyediakan:
- Transkripsi otomatis menggunakan Google Speech-to-Text  
- Pemrosesan teks berbasis NLP untuk membersihkan dan menyusun hasil transkrip  
- Ringkasan otomatis berbasis AI untuk menghasilkan inti khotbah secara singkat dan jelas  
- Sistem terpusat untuk pengelolaan dan akses konten khotbah  

## ⚙️ Fitur Utama
- Upload dan manajemen audio khotbah  
- Pembuatan transkrip secara otomatis  
- Ringkasan khotbah berbasis AI  
- Role-based access (admin, pelayan, jemaat)  
- Fitur pencarian, bookmark, dan penulisan refleksi  

## 🛠️ Teknologi yang Digunakan
- **Backend:** Laravel (PHP)  
- **Machine Learning Service:** FastAPI (Python)  
- **Database:** MySQL  
- **AI Integration:** Google Speech-to-Text, Generative AI  
- **Arsitektur:** REST API  

## 🎯 Dampak
Sistem ini membantu mengurangi pekerjaan manual dalam dokumentasi khotbah, meningkatkan aksesibilitas konten bagi jemaat, serta mendukung penyebaran informasi secara lebih efisien dan terstruktur.

## ✨ Fitur Utama
### 🎙️ Speech-to-Text
- Upload audio khotbah (MP3/M4A) langsung ke Google Cloud Storage
- Transkripsi otomatis menggunakan Google Speech-to-Text API
- Pembersihan dan formatting hasil transkrip untuk bahasa Indonesia
- Dukungan audio multi-speaker dengan punctuation otomatis

### 📝 Content Management
- Manajemen khotbah dengan sistem role-based (Admin, Gembala, Jemaat)
- Upload, edit, dan publish khotbah dengan metadata lengkap
- Manajemen kesaksian jemaat dengan sistem review dan moderasi
- Referensi ayat Alkitab terintegrasi (Kitab, Pasal, Ayat)

### 🤖 AI Summarization
- Pembuatan ringkasan otomatis menggunakan Google Gemini AI
- Multiple summarization modes (default, bullet points, outline, 3-layer)
- Real-time progress indicator untuk proses summarization
- Penyimpanan hasil ringkasan di database

### 👥 User Management
- Multi-role authentication (Admin, Gembala, Jemaat)
- Personal dashboard untuk setiap role
- Direct messaging antar pengguna
- Sistem bookmark dan riwayat baca

### 📊 Analytics & Tracking
- Statistik pembacaan khotbah per jemaat
- Tracking engagement (likes, shares, comments)
- Laporan validasi konten untuk admin
- History log untuk semua aktivitas

## 🛠️ Teknologi yang Digunakan
### Backend
- **Framework:** Laravel 12 (PHP 8.2)
- **Database:** MySQL 8.0
- **Authentication:** Laravel Sanctum
- **Frontend:** Blade Templates, Bootstrap 5, Vite
- **Storage:** Google Cloud Storage
- **Queue:** Laravel Queue (Database driver)

### Machine Learning Service
- **Framework:** FastAPI (Python 3.11+)
- **Speech-to-Text:** Google Cloud Speech-to-Text API
- **AI Model:** Google Vertex AI (Gemini Pro)
- **Text Processing:** NLTK, Custom NLP pipeline
- **Audio Processing:** FFmpeg

### Infrastructure
- **Cloud Provider:** Google Cloud Platform
- **Services:** Cloud Storage, Speech-to-Text, Vertex AI
- **Development:** Docker-ready (optional)

## 📁 Struktur Folder

```
ukkp/
├── backend-ukkp/              # Laravel Application
│   ├── app/
│   │   ├── Http/Controllers/  # RESTful API & Web Controllers
│   │   ├── Models/            # Eloquent Models (20+ entities)
│   │   ├── Services/          # Business logic layer
│   │   └── Helpers/           # Utility functions
│   ├── database/
│   │   ├── migrations/        # Database schema
│   │   └── seeders/           # Sample data seeders
│   ├── resources/
│   │   ├── views/             # Blade templates
│   │   └── js/                # Frontend JavaScript
│   ├── routes/
│   │   ├── web.php            # Web routes
│   │   ├── api.php            # RESTful API routes
│   │   └── jemaat-dashboard-routes.php
│   └── config/                # Laravel configurations
│
├── ml-ukkp/                   # FastAPI ML Service
│   ├── main.py                # FastAPI application entry
│   ├── transcribe.py          # STT processing module
│   ├── transcript_formatter.py # Text cleaning & formatting
│   ├── summarizer.py          # AI summarization module
│   ├── sermon_cleaner.py      # Sermon-specific text cleaning
│   └── requirements.txt       # Python dependencies
│
├── docs/                      # Documentation (create this)
│   ├── API.md                 # API documentation
│   ├── DEPLOYMENT.md          # Deployment guide
│   └── PROJECT_STRUCTURE.md   # Architecture details
│
├── .gitignore                 # Git ignore rules
└── README.md                  # This file
```

## 🚀 Instalasi
### Prerequisites
- PHP 8.2 atau lebih tinggi
- Composer
- Node.js 18+ dan npm
- Python 3.11+
- MySQL 8.0
- Google Cloud Platform account dengan billing enabled
- FFmpeg (untuk audio processing)

### 1. Clone Repository

```bash
git clone https://github.com/your-username/ukkp.git
cd ukkp
```

### 2. Setup Backend (Laravel)

```bash
cd backend-ukkp

# Install PHP dependencies
composer install

# Install Node dependencies
npm install

# Setup environment
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure database di .env
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=ukkp_db
# DB_USERNAME=root
# DB_PASSWORD=

# Run migrations
php artisan migrate

# Seed initial data
php artisan db:seed

# Build frontend assets
npm run build
```

### 3. Setup ML Service (FastAPI)

```bash
cd ../ml-ukkp

# Create virtual environment
python -m venv .venv

# Activate virtual environment
# Windows:
.venv\Scripts\activate
# macOS/Linux:
source .venv/bin/activate

# Install dependencies
pip install -r requirements.txt

# Setup .env untuk ML service
# Buat file .env dan tambahkan:
# GOOGLE_APPLICATION_CREDENTIALS=/path/to/credentials.json
# GCS_BUCKET_NAME=your-bucket-name
```

### 4. Setup Google Cloud Platform
1. Buat project di [Google Cloud Console](https://console.cloud.google.com)
2. Enable APIs:
   - Cloud Speech-to-Text API
   - Cloud Storage API
   - Vertex AI API
3. Buat Service Account dan download credentials JSON
4. Simpan credentials di lokasi aman (JANGAN commit ke Git)
5. Set environment variable `GOOGLE_APPLICATION_CREDENTIALS`

## 🎯 Cara Menjalankan Project
### Development Mode

**Terminal 1 - Backend Laravel:**
```bash
cd backend-ukkp
php artisan serve
# Akses: http://localhost:8000
```

**Terminal 2 - Vite Dev Server:**
```bash
cd backend-ukkp
npm run dev
```

**Terminal 3 - ML Service:**
```bash
cd ml-ukkp
uvicorn main:app --reload --host 0.0.0.0 --port 8001
# API Docs: http://localhost:8001/docs
```

**Terminal 4 - Queue Worker (optional):**
```bash
cd backend-ukkp
php artisan queue:work
```

### Production Build

```bash
# Build frontend assets
cd backend-ukkp
npm run build

# Optimize Laravel
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 📚 Contoh Penggunaan API

### Authentication

**Register:**
```bash
POST /api/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "role": "jemaat"
}
```

**Login:**
```bash
POST /api/login
{
  "email": "john@example.com",
  "password": "password123"
}

Response:
{
  "token": "1|abc123...",
  "user": { ... }
}
```

### Khotbah Endpoints

**Get All Khotbah:**
```bash
GET /api/khotbah
Authorization: Bearer {token}

Response:
{
  "data": [
    {
      "id": 1,
      "judul": "Kasih yang Sejati",
      "transkrip_awal": "...",
      "ringkasan": "...",
      "pengkhotbah": { ... }
    }
  ]
}
```

**Create Khotbah (Gembala only):**
```bash
POST /api/khotbah
Authorization: Bearer {token}
Content-Type: multipart/form-data

- judul: "Judul Khotbah"
- audio_file: <file>
- pengkhotbah_id: 1
```

## 🔄 Alur Kerja Aplikasi

```
1. [Gembala] Upload audio khotbah (MP3/M4A)
       ↓
2. [Laravel] Upload ke Google Cloud Storage
       ↓
3. [FastAPI] Proses Speech-to-Text
       ↓
4. [FastAPI] Cleaning & Formatting transkrip
       ↓
5. [Laravel] Simpan transkrip ke database
       ↓
6. [Gembala/Admin] Review & Generate Summary (optional)
       ↓
7. [FastAPI] AI Summarization dengan Gemini
       ↓
8. [Laravel] Publish khotbah ke jemaat
       ↓
9. [Jemaat] Akses, baca, dan berinteraksi dengan konten
```

## 🗺️ Rencana Pengembangan Kedepan

### Phase 1 (Current)
- ✅ Core CRUD untuk Khotbah & Kesaksian
- ✅ Speech-to-Text integration
- ✅ AI Summarization
- ✅ Multi-role authentication

### Phase 2 (Q2 2026)
- [ ] Real-time notification system (WebSocket/Pusher)
- [ ] Advanced analytics dashboard
- [ ] Mobile app (Flutter/React Native)
- [ ] Offline mode untuk audio playback

### Phase 3 (Q3 2026)
- [ ] Multi-language support (English, Mandarin)
- [ ] Video sermon support
- [ ] Live streaming integration
- [ ] Advanced search dengan AI embedding

### Phase 4 (Q4 2026)
- [ ] Multi-church/tenant support
- [ ] Prayer request management
- [ ] Event scheduling system
- [ ] Integration dengan church management systems

## 🔒 Keamanan
- Semua endpoints API dilindungi dengan Laravel Sanctum
- Role-based access control (RBAC)
- Input validation menggunakan Laravel Form Requests
- XSS protection melalui Blade escaping
- CSRF protection untuk semua form
- Environment variables untuk semua credentials
- Google Cloud IAM untuk service account permissions

## 🎓 WHAT YOU'LL LEARN

By following these guides, you'll understand:

1. **How to integrate FastAPI with Laravel**
2. **How to use Blade components for complex UI**
3. **How to call LLM APIs (Gemini) from your app**
4. **How to add real-time progress feedback**
5. **How to structure scalable Python services**

---

## 💡 TIPS

### Before Starting
1. Make sure FastAPI is configured & running
2. Check Laravel database connection
3. Verify Google Cloud credentials
4. Have a test khotbah file ready (MP3/M4A)

### While Implementing
1. Follow checklist in order (don't skip steps)
2. Save files after each phase
3. Run tests after each phase
4. Read error messages carefully

### For Debugging
1. Keep Terminal open to watch logs
2. Check browser console (F12) for JS errors
3. Check FastAPI logs for API errors
4. Use `php artisan tinker` for DB inspection

