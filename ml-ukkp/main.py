from fastapi import FastAPI, HTTPException
from pydantic import BaseModel
from google.cloud import speech_v1p1beta1 as speech
from google.cloud import storage
from dotenv import load_dotenv

import logging
import os
import tempfile
import ffmpeg
import time
import requests
import json

from sermon_cleaner import clean_sermon_text
from transcript_formatter import format_transcript


# =========================================
# INITIAL SETUP
# =========================================
# Load .env from backend-ukkp folder
import sys
backend_path = r'c:\Users\Cindy\ukkp\backend-ukkp'
if backend_path not in sys.path:
    sys.path.insert(0, backend_path)

load_dotenv(dotenv_path=f'{backend_path}/.env')

logging.basicConfig(level=logging.INFO)
logger = logging.getLogger("stt-v1")

app = FastAPI(title="Google STT + Gemini Summarizer API")


# =========================================
# MODELS
# =========================================
class SttRequest(BaseModel):
    gcs_path: str

class SttResponse(BaseModel):
    raw_transcript: str
    cleaned_transcript: str
    formatted_transcript: str

class SummarizeRequest(BaseModel):
    text: str
    mode: str = "default"   # default | bullet | outline | 3-layer
    max_output_tokens: int = 1024

class SummarizeResponse(BaseModel):
    summary: str
    original_length: int
    summary_length: int
    reduction_percent: float


# =========================================
# HELPERS
# =========================================
def parse_gcs_uri(uri: str):
    assert uri.startswith("gs://")
    bucket, path = uri[5:].split("/", 1)
    return bucket, path


def convert_to_wav(local_path: str) -> str:
    fd, wav_path = tempfile.mkstemp(suffix=".wav")
    os.close(fd)

    (
        ffmpeg
        .input(local_path)
        .output(wav_path, format="wav", acodec="pcm_s16le", ac=1, ar="16000")
        .overwrite_output()
        .run(quiet=True)
    )
    return wav_path


def upload_to_gcs(local_path: str, bucket_name: str, dest: str) -> str:
    client = storage.Client()
    bucket = client.bucket(bucket_name)
    blob = bucket.blob(dest)
    blob.upload_from_filename(local_path)
    return f"gs://{bucket_name}/{dest}"


# =========================================
# SPEECH TO TEXT
# =========================================
def run_stt_v1(gcs_uri: str) -> str:
    logger.info(f"🎤 STT START for: {gcs_uri}")

    bucket_name, object_path = parse_gcs_uri(gcs_uri)
    storage_client = storage.Client()
    blob = storage_client.bucket(bucket_name).blob(object_path)

    fd, local_input = tempfile.mkstemp(suffix=".tmp")
    os.close(fd)
    blob.download_to_filename(local_input)

    # Convert ke WAV
    wav_path = convert_to_wav(local_input)

    # Upload ulang ke GCS
    uploaded_name = f"audio/converted/{int(time.time())}.wav"
    new_gcs_uri = upload_to_gcs(wav_path, bucket_name, uploaded_name)

    os.remove(local_input)

    # STT config
    speech_client = speech.SpeechClient()
    config = speech.RecognitionConfig(
        encoding=speech.RecognitionConfig.AudioEncoding.LINEAR16,
        language_code="id-ID",
        enable_automatic_punctuation=True,
        model="latest_long",
        use_enhanced=True,
        sample_rate_hertz=16000,
    )
    audio = speech.RecognitionAudio(uri=new_gcs_uri)

    logger.info("Submitting long_running_recognize...")
    operation = speech_client.long_running_recognize(config=config, audio=audio)
    response = operation.result(timeout=7200)

    results = [
        r.alternatives[0].transcript.strip()
        for r in response.results if r.alternatives
    ]

    os.remove(wav_path)
    return " ".join(results).strip()


# =========================================
# TRANSCRIBE ENDPOINT
# =========================================
@app.post("/transcribe", response_model=SttResponse)
async def transcribe(req: SttRequest):
    try:
        raw = run_stt_v1(req.gcs_path)
        cleaned = clean_sermon_text(raw)
        formatted = format_transcript(cleaned)

        return {
            "raw_transcript": raw,
            "cleaned_transcript": cleaned,
            "formatted_transcript": formatted,
        }

    except Exception as e:
        logger.exception("❌ TRANSCRIBE ERROR")
        raise HTTPException(status_code=500, detail=str(e))


# =========================================
# GEMINI SUMMARIZER (AI STUDIO REST API)
# =========================================

def build_prompt(mode: str, text: str) -> str:
    if mode == "bullet":
        return (
            "Buat ringkasan dalam bentuk bullet points (•). "
            "Gunakan bahasa Indonesia yang jelas, singkat, dan rapi.\n\n"
            f"Teks:\n{text}"
        )

    elif mode == "outline":
        return (
            "Buat ringkasan dalam format OUTLINE terstruktur dengan heading seperti: "
            "I. …\nII. …\nIII. …\nGunakan bahasa Indonesia.\n\n"
            f"Teks:\n{text}"
        )

    elif mode == "3-layer":
        return (
            "Buat ringkasan 3 lapis:\n"
            "1. Ultra Ringkas (1–2 kalimat)\n"
            "2. Ringkas Sedang (5–7 poin)\n"
            "3. Ringkasan Detail (paragraf panjang)\n"
            "Gunakan bahasa Indonesia.\n\n"
            f"Teks:\n{text}"
        )

    return (
        "Ringkas teks berikut dalam bentuk paragraf yang jelas, padat, dan mudah dipahami.\n\n"
        f"Teks:\n{text}"
    )


async def summarize_text(text: str, mode: str, max_output_tokens: int = 1024):
    """Generate summary using Gemini AI Studio API"""
    api_key = os.getenv("GEMINI_API_KEY")
    model = os.getenv("GEMINI_MODEL", "gemini-2.0-flash")

    if not api_key:
        logger.error("❌ GEMINI_API_KEY not found in environment")
        raise HTTPException(status_code=500, detail="API key GEMINI_API_KEY tidak ditemukan.")

    # Endpoint AI Studio (official Gemini API)
    url = f"https://generativelanguage.googleapis.com/v1beta/models/{model}:generateContent?key={api_key}"

    payload = {
        "contents": [
            {
                "role": "user",
                "parts": [
                    {"text": build_prompt(mode, text)}
                ],
            }
        ],
        "generationConfig": {
            "maxOutputTokens": max_output_tokens,
            "temperature": 0.3,
        }
    }

    try:
        logger.info(f"🔄 Calling Gemini AI Studio (model={model}, mode={mode})")
        response = requests.post(url, json=payload, timeout=60)

        if response.status_code != 200:
            logger.error(f"❌ API Error {response.status_code}: {response.text[:500]}")
            raise HTTPException(
                status_code=500,
                detail=f"Gemini API error: {response.status_code}"
            )

        data = response.json()

        # Extract summary from AI Studio response
        try:
            summary = (
                data.get("candidates", [{}])[0]
                    .get("content", {})
                    .get("parts", [{}])[0]
                    .get("text", "")
            )
        except (IndexError, KeyError):
            logger.error(f"❌ Unexpected API response format: {data}")
            raise ValueError("Respons API tidak sesuai format")

        if not summary:
            logger.warning("⚠️ AI Studio returned empty summary, using fallback")
            sentences = text.split(". ")
            summary = ". ".join(sentences[:3]) + "."

        logger.info(f"✅ Summary generated: {len(summary)} chars")
        return summary.strip()

    except requests.exceptions.RequestException as e:
        logger.error(f"❌ Request Error: {str(e)}")
        raise HTTPException(status_code=500, detail="Kesalahan koneksi ke API Gemini")
    except Exception as e:
        logger.error(f"❌ Summarize Error: {str(e)}")
        raise HTTPException(status_code=500, detail="Kesalahan saat membuat ringkasan")


# =========================================
# SUMMARIZE ENDPOINT
# =========================================
@app.post("/summarize", response_model=SummarizeResponse)
async def summarize_endpoint(req: SummarizeRequest):
    result = await summarize_text(req.text, req.mode, req.max_output_tokens)

    return {
        "summary": result,
        "original_length": len(req.text),
        "summary_length": len(result),
        "reduction_percent": round(
            100 - ((len(result) / len(req.text)) * 100), 2
        ),
    }


# =========================================
# RUN SERVER (for direct execution)
# =========================================
if __name__ == "__main__":
    import uvicorn
    uvicorn.run(app, host="0.0.0.0", port=8001)
