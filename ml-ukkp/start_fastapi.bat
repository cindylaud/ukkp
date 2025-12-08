@echo off
REM FastAPI Startup Script for UKKP Summarization
REM This script sets the correct environment variables and starts FastAPI

echo ========================================
echo Starting FastAPI for UKKP
echo ========================================

REM Set Google Cloud Project ID (MUST match your service account JSON)
set GOOGLE_PROJECT_ID=peaceful-bruin-479114-h0

REM Set Vertex AI Location
set VERTEX_LOCATION=us-central1

REM Set credentials path (adjust if different)
set GOOGLE_APPLICATION_CREDENTIALS=C:/Users/Cindy/ukkp/backend-ukkp/storage/app/google/ukkp-gcs.json

echo.
echo Environment Variables:
echo - GOOGLE_PROJECT_ID: %GOOGLE_PROJECT_ID%
echo - VERTEX_LOCATION: %VERTEX_LOCATION%
echo - GOOGLE_APPLICATION_CREDENTIALS: %GOOGLE_APPLICATION_CREDENTIALS%
echo.

REM Check if credentials file exists
if not exist "%GOOGLE_APPLICATION_CREDENTIALS%" (
    echo ERROR: Credentials file not found!
    echo Please check the path: %GOOGLE_APPLICATION_CREDENTIALS%
    pause
    exit /b 1
)

echo.
echo ========================================
echo IMPORTANT: Using correct Gemini model
echo Model: models/gemini-1.5-flash-001
echo ========================================
echo.

echo Starting FastAPI server on port 8001...
echo Press Ctrl+C to stop the server
echo.

python -m uvicorn main:app --reload --port 8001 --host 0.0.0.0

pause
