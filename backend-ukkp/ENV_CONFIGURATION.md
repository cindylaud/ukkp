# 🔐 ENVIRONMENT VARIABLES CONFIGURATION

## Broadcasting & Real-time Setup

### Development (Dengan Log Broadcasting)
```env
BROADCAST_DRIVER=log
BROADCAST_CONNECTION=log
```

### Production (Dengan Pusher)
```env
BROADCAST_DRIVER=pusher
BROADCAST_CONNECTION=pusher

PUSHER_APP_ID=your_app_id
PUSHER_APP_KEY=your_app_key
PUSHER_APP_SECRET=your_app_secret
PUSHER_APP_CLUSTER=mt1

VITE_PUSHER_APP_KEY=your_app_key
VITE_PUSHER_APP_CLUSTER=mt1
```

### Production (Dengan Ably)
```env
BROADCAST_DRIVER=ably

ABLY_KEY=your_ably_key
VITE_ABLY_KEY=your_ably_key
```

---

## FastAPI Configuration

```env
# FastAPI Service URLs
FASTAPI_STT_URL=http://127.0.0.1:8001/transcribe
FASTAPI_SUMMARIZE_URL=http://127.0.0.1:8001/summarize
ML_API_URL=http://127.0.0.1:8001/transcribe

# Vertex AI Configuration
GOOGLE_PROJECT_ID=peaceful-bruin-479114-h0
VERTEX_LOCATION=us-central1
VERTEX_API_HOST=aiplatform.googleapis.com

# Models
VERTEX_SUMMARY_MODEL=gemini-1.5-flash-001
VERTEX_CLEANING_MODEL=gemini-1.5-flash-001
VERTEX_COMBINED_MODEL=gemini-1.5-flash-001

# Google Cloud Credentials
GOOGLE_APPLICATION_CREDENTIALS=C:/Users/Cindy/ukkp/backend-ukkp/storage/app/google/ukkp-gcs.json
GOOGLE_BUCKET=ukkp-audio
```

---

## Queue Configuration

```env
# Queue Driver (Important for job processing)
QUEUE_CONNECTION=database

# For async jobs, use:
# QUEUE_CONNECTION=redis
# Or keep database for simple setup
```

---

## Cache & Session

```env
CACHE_STORE=database
SESSION_DRIVER=database
```

---

## Complete .env Template

```env
APP_NAME=UKKP
APP_ENV=local
APP_KEY=base64:your_key_here
APP_DEBUG=true
APP_URL=http://localhost

LOG_CHANNEL=stack
LOG_STACK=single
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dbukkp
DB_USERNAME=root
DB_PASSWORD=

BROADCAST_DRIVER=log
BROADCAST_CONNECTION=log

CACHE_STORE=database
QUEUE_CONNECTION=database

SESSION_DRIVER=database
SESSION_LIFETIME=120

MAIL_MAILER=log

# Google Cloud
GOOGLE_PROJECT_ID=peaceful-bruin-479114-h0
VERTEX_LOCATION=us-central1
GOOGLE_APPLICATION_CREDENTIALS=C:/Users/Cindy/ukkp/backend-ukkp/storage/app/google/ukkp-gcs.json
GOOGLE_BUCKET=ukkp-audio

# FastAPI Endpoints
FASTAPI_STT_URL=http://127.0.0.1:8001/transcribe
FASTAPI_SUMMARIZE_URL=http://127.0.0.1:8001/summarize
ML_API_URL=http://127.0.0.1:8001/transcribe

# Vertex AI Models
VERTEX_SUMMARY_MODEL=gemini-1.5-flash-001
VERTEX_CLEANING_MODEL=gemini-1.5-flash-001
VERTEX_COMBINED_MODEL=gemini-1.5-flash-001
VERTEX_API_HOST=aiplatform.googleapis.com
VERTEX_FALLBACK_MODE=false
```

---

## Testing .env Variables

Verify configuration dengan artisan:
```bash
php artisan tinker

# Check broadcast driver
echo(env('BROADCAST_DRIVER'));

# Check FastAPI URL
echo(env('FASTAPI_SUMMARIZE_URL'));

# Check project ID
echo(env('GOOGLE_PROJECT_ID'));

# Exit
exit
```
