from fastapi import FastAPI, HTTPException
from pydantic import BaseModel
from google.cloud import speech_v1p1beta1 as speech
from google.cloud import storage

import vertexai
from vertexai.generative_models import GenerativeModel

from dotenv import load_dotenv
load_dotenv()

import logging
import os
import tempfile
import ffmpeg
import time

from sermon_cleaner import clean_sermon_text
from transcript_formatter import format_transcript


logging.basicConfig(level=logging.INFO)
logger = logging.getLogger("stt-v1")

app = FastAPI(title="Google STT + Gemini Summarizer API")


# -------------------------------------------------
# MODELS
# -------------------------------------------------
class SttRequest(BaseModel):
    gcs_path: str


class SttResponse(BaseModel):
    raw_transcript: str
    cleaned_transcript: str
    formatted_transcript: str


class SummarizeRequest(BaseModel):
    text: str
    max_length: int = 500


class SummarizeResponse(BaseModel):
    summary: str
    original_length: int
    summary_length: int
    reduction_percent: float


# -------------------------------------------------
# HELPERS
# -------------------------------------------------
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


# -------------------------------------------------
# SPEECH TO TEXT
# -------------------------------------------------
def run_stt_v1(gcs_uri: str) -> str:
    logger.info(f"🎤 STT START for: {gcs_uri}")

    bucket_name, object_path = parse_gcs_uri(gcs_uri)
    storage_client = storage.Client()
    blob = storage_client.bucket(bucket_name).blob(object_path)

    fd, local_input = tempfile.mkstemp(suffix=".tmp")
    os.close(fd)
    blob.download_to_filename(local_input)

    wav_path = convert_to_wav(local_input)

    uploaded_name = f"audio/converted/{int(time.time())}.wav"
    new_gcs_uri = upload_to_gcs(wav_path, bucket_name, uploaded_name)

    os.remove(local_input)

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


# -------------------------------------------------
# TRANSCRIBE ENDPOINT
# -------------------------------------------------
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


# -------------------------------------------------
# SUMMARIZE ENDPOINT — VERTEX AI IMPLEMENTATION
# -------------------------------------------------
def init_vertex_ai():
    """Initialize Vertex AI dengan credentials dari .env"""
    project_id = os.getenv("VERTEX_PROJECT_ID")
    location = os.getenv("VERTEX_LOCATION", "us-central1")
    
    if not project_id:
        logger.error("VERTEX_PROJECT_ID missing in .env")
        raise ValueError("VERTEX_PROJECT_ID missing in .env")
    
    vertexai.init(project=project_id, location=location)
    logger.info(f"✅ Vertex AI initialized: project={project_id}, location={location}")

def get_model():
    """Get Vertex AI model instance"""
    model_id = os.getenv("VERTEX_SUMMARY_MODEL", "gemini-1.5-flash-001")
    logger.info(f"Loading model: {model_id}")
    return GenerativeModel(model_id)

def build_prompt(text: str) -> str:
    """Build summarization prompt"""
    return (
        "Anda adalah asisten AI yang ahli meringkas khotbah Kristen.\n"
        "Tulis ringkasan 4–6 kalimat, bahasa Indonesia formal gerejawi.\n"
        "JANGAN pernah menyalin frasa dari input.\n"
        "Selalu gunakan kalimat baru, kosakata berbeda, dan gaya penulisan yang koheren.\n"
        "Fokus pada pesan inti, alur besar, dan aplikasi praktis.\n"
        "=== TEKS KHOTBAH ===\n"
        f"{text[:4000]}\n"
        "=== TULIS RINGKASAN ==="
    )

def sanitize_text(text: str) -> str:
    """Sanitize input text"""
    return text[:4000]

@app.post("/summarize", response_model=SummarizeResponse)
async def summarize(req: SummarizeRequest):
    text = req.text.strip()
    original_length = len(text)

    if original_length < 100:
        return {
            "summary": "Teks terlalu pendek untuk diringkas.",
            "original_length": original_length,
            "summary_length": 27,
            "reduction_percent": 0.0
        }

    prompt = build_prompt(sanitize_text(text))

    try:
        # Initialize Vertex AI
        init_vertex_ai()
        
        # Get model
        model = get_model()
        
        # Generate content using Vertex AI
        response = model.generate_content(
            prompt,
            generation_config={
                "temperature": 0.2,
                "max_output_tokens": req.max_length,
            }
        )
        
        summary = response.text.strip()
        
        # Validasi output
        if not summary:
            logger.warning("Vertex AI returned empty summary.")
            raise ValueError("Vertex AI mengembalikan summary kosong.")
        
        # Check jika Vertex AI copas (basic check)
        if summary.lower() in text.lower() or text.lower() in summary.lower():
            logger.warning("Summary terlalu mirip dengan input, kemungkinan copas.")
            raise ValueError("Vertex AI mungkin copas dari input.")

        logger.info(f"✅ Summary generated successfully: {len(summary)} chars")
        return {
            "summary": summary,
            "original_length": original_length,
            "summary_length": len(summary),
            "reduction_percent": round(
                (original_length - len(summary)) / original_length * 100, 1
            )
        }

    except Exception as e:
        logger.error(f"❌ Vertex AI Error: {str(e)[:200]}", exc_info=True)
        # Fallback: extract 3 kalimat pertama
        sentences = text.split(". ")
        short = ". ".join(sentences[:3]) + "." if sentences else text[:200]
        return {
            "summary": "[Fallback] " + short,
            "original_length": original_length,
            "summary_length": len(short),
            "reduction_percent": 0.0
        }