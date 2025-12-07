from fastapi import FastAPI, HTTPException
from pydantic import BaseModel
from google.cloud import speech_v1p1beta1 as speech
from google.cloud import storage
import logging
import os
import tempfile
import ffmpeg
import time

from text_cleaning import clean_indonesian_text
from sermon_cleaner import clean_sermon_text
from transcript_formatter import format_transcript

logging.basicConfig(level=logging.INFO)
logger = logging.getLogger("stt-v1")

app = FastAPI(title="Google STT V1 API")

# ------------------------------
# REQUEST MODEL
# ------------------------------

class SttRequest(BaseModel):
    gcs_path: str   # contoh: gs://ukkp-audio/audio/file.m4a


class SttResponse(BaseModel):
    raw_transcript: str
    cleaned_transcript: str
    formatted_transcript: str


class FormatRequest(BaseModel):
    text: str  # ex: cleaned transcript to format


# ------------------------------
# HELPERS
# ------------------------------

def parse_gcs_uri(uri: str):
    """Parse gs://bucket/path -> return bucket, path."""
    assert uri.startswith("gs://")
    uri_no_prefix = uri.replace("gs://", "")
    bucket, path = uri_no_prefix.split("/", 1)
    return bucket, path


def convert_to_wav(local_input_path: str) -> str:
    """Convert MP3/M4A to WAV 16kHz mono, return local wav path."""
    fd, wav_path = tempfile.mkstemp(suffix=".wav")
    os.close(fd)

    logger.info(f"Converting to WAV → {wav_path}")

    (
        ffmpeg
        .input(local_input_path)
        .output(wav_path, format="wav", acodec="pcm_s16le", ac=1, ar="16000")
        .overwrite_output()
        .run(quiet=True)
    )

    wav_size = os.path.getsize(wav_path)
    logger.info(f"Conversion done. WAV size: {wav_size} bytes ({wav_size / 1024 / 1024:.2f} MB)")
    return wav_path


def upload_to_gcs(local_path: str, gcs_bucket: str, dest_path: str) -> str:
    """Upload local file to GCS → return gs:// path."""
    client = storage.Client()
    bucket = client.bucket(gcs_bucket)
    blob = bucket.blob(dest_path)

    logger.info(f"Uploading WAV to GCS: gs://{gcs_bucket}/{dest_path}")
    blob.upload_from_filename(local_path)
    
    return f"gs://{gcs_bucket}/{dest_path}"


# ------------------------------
# MAIN STT FUNCTION
# ------------------------------

def run_stt_v1(original_gcs_uri: str) -> str:
    """
    Google STT V1 dengan GCS URI approach (BENAR untuk file besar).
    
    Alur:
    1. Download file original dari GCS (m4a/mp3/mp4)
    2. Convert ke WAV (16kHz, mono, LINEAR16)
    3. Upload WAV ke GCS (folder converted/)
    4. Call Google STT menggunakan URI WAV (BUKAN bytes)
    5. Cleanup file lokal & optional cleanup WAV di GCS
    
    Kenapa pakai URI bukan bytes?
    - Google Speech-to-Text membatasi payload 10MB
    - File WAV bisa > 10MB untuk audio panjang
    - GCS URI support file unlimited size
    """
    logger.info(f"Step 1 — STT start for: {original_gcs_uri}")

    # 1. UNDUH FILE DARI GCS
    bucket_name, object_path = parse_gcs_uri(original_gcs_uri)
    storage_client = storage.Client()
    bucket = storage_client.bucket(bucket_name)
    blob = bucket.blob(object_path)

    fd, local_input = tempfile.mkstemp(suffix=os.path.splitext(object_path)[1])
    os.close(fd)

    logger.info(f"Step 2 — Downloading original audio → {local_input}")
    blob.download_to_filename(local_input)
    input_size = os.path.getsize(local_input)
    logger.info(f"Step 3 — Downloaded. Size: {input_size} bytes ({input_size / 1024 / 1024:.2f} MB)")

    # 2. KONVERSI KE WAV
    logger.info("Step 4 — Converting to WAV (16kHz, mono, LINEAR16)...")
    wav_path = convert_to_wav(local_input)

    # 3. UPLOAD WAV KE GCS (folder converted/)
    converted_name = f"audio/converted/{int(time.time())}_{os.path.basename(wav_path)}"
    gcs_wav_uri = upload_to_gcs(wav_path, bucket_name, converted_name)

    logger.info(f"Step 5 — WAV uploaded → {gcs_wav_uri}")

    # Cleanup lokal file input (sudah tidak diperlukan)
    os.remove(local_input)
    logger.info("Step 6 — Cleaned up original temp file")

    # 4. STT LONG RUNNING (MENGGUNAKAN URI WAV - BUKAN BYTES!)
    client = speech.SpeechClient()

    config = speech.RecognitionConfig(
        encoding=speech.RecognitionConfig.AudioEncoding.LINEAR16,  # WAV raw PCM
        language_code="id-ID",
        enable_automatic_punctuation=True,
        model="latest_long",
        use_enhanced=True,
        sample_rate_hertz=16000,
        audio_channel_count=1,
    )

    # CRITICAL: Pakai URI, BUKAN content=bytes
    # Ini yang fix error "Request payload size exceeds the limit: 10485760 bytes"
    audio = speech.RecognitionAudio(uri=gcs_wav_uri)

    logger.info("Step 7 — Submitting long_running_recognize...")
    operation = client.long_running_recognize(config=config, audio=audio)

    logger.info("Step 8 — Waiting for STT result (timeout: 7200s = 2 hours)...")
    response = operation.result(timeout=7200)

    # 5. Gabung semua hasil
    logger.info("Step 9 — Processing results...")
    results = []
    total_results = len(response.results)
    
    for i, r in enumerate(response.results, start=1):
        if r.alternatives:
            text = r.alternatives[0].transcript.strip()
            confidence = r.alternatives[0].confidence
            logger.info(f"Result {i}/{total_results} - Confidence: {confidence:.3f} - Length: {len(text)} - Preview: {text[:80]}")
            results.append(text)
        else:
            logger.warning(f"Result {i}/{total_results} has no alternatives - SKIPPED")

    full_text = " ".join(results).strip()
    
    logger.info(f"✅ STT COMPLETED")
    logger.info(f"✅ Total results: {len(results)}/{total_results}")
    logger.info(f"✅ Total chars: {len(full_text)}")
    logger.info(f"✅ First 300 chars: {full_text[:300]}")
    logger.info(f"✅ Last 200 chars: {full_text[-200:]}")

    # 6. Cleanup WAV di lokal
    if os.path.exists(wav_path):
        os.remove(wav_path)
        logger.info("Step 10 — Cleaned up WAV temp file")

    # Optional: hapus WAV dari GCS untuk hemat storage
    # Uncomment jika mau auto-delete setelah STT selesai
    # try:
    #     storage_client.bucket(bucket_name).blob(converted_name).delete()
    #     logger.info(f"Deleted WAV from GCS: {gcs_wav_uri}")
    # except Exception as e:
    #     logger.warning(f"Could not delete WAV from GCS: {str(e)}")

    return full_text


# ------------------------------
# FASTAPI ENDPOINT
# ------------------------------

@app.post("/transcribe", response_model=SttResponse)
async def transcribe(req: SttRequest):
    try:
        logger.info(f"=== NEW TRANSCRIBE REQUEST ===")
        logger.info(f"GCS Path: {req.gcs_path}")
        
        # Run STT
        raw = run_stt_v1(req.gcs_path)
        
        if not raw:
            raise Exception("Transkrip kosong dari Google STT")

        logger.info(f"=== STARTING TEXT CLEANING ===")
        logger.info(f"Raw transcript length: {len(raw)}")
        
        # Clean transcript dengan sermon cleaner (comprehensive)
        cleaned = clean_sermon_text(raw)
        
        logger.info(f"=== TEXT CLEANING DONE ===")
        logger.info(f"Cleaned transcript length: {len(cleaned)}")
        
        # Format transcript untuk tampilan yang rapi
        logger.info(f"=== STARTING TRANSCRIPT FORMATTING ===")
        formatted = format_transcript(cleaned)
        
        logger.info(f"=== TRANSCRIPT FORMATTING DONE ===")
        logger.info(f"Formatted transcript length: {len(formatted)}")

        return {
            "raw_transcript": raw,
            "cleaned_transcript": cleaned,
            "formatted_transcript": formatted
        }

    except Exception as e:
        logger.exception("❌ TRANSCRIBE ERROR")
        raise HTTPException(status_code=500, detail=str(e))


@app.post("/format")
async def format_text(req: FormatRequest):
    """
    Format transkrip yang sudah dibersihkan menjadi naskah yang rapi.
    
    Input: Text (usually cleaned transcript)
    Output: Formatted transcript dengan paragraf dan tanda baca otomatis
    """
    try:
        logger.info(f"=== NEW FORMAT REQUEST ===")
        logger.info(f"Input length: {len(req.text)}")
        
        formatted = format_transcript(req.text)
        
        logger.info(f"Formatted length: {len(formatted)}")
        
        return {
            "formatted_transcript": formatted
        }
        
    except Exception as e:
        logger.exception("❌ FORMAT ERROR")
        raise HTTPException(status_code=500, detail=str(e))
