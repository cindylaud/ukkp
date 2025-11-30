from fastapi import FastAPI, Request, Form
from pydantic import BaseModel
from google.cloud.speech_v2 import SpeechClient
from google.cloud.speech_v2.types import cloud_speech
import os
from dotenv import load_dotenv
from typing import List
import math
import re

############################################################
# TRANSCRIPT CLEANING & NORMALIZATION (Indonesian)
# Follows COPILOT INSTRUCTION — STT PROCESSING
############################################################

FILLER_WORDS = {
    "eee", "ee", "eh", "anu", "apa namanya", "gitu", "kayak", "hmm", "hmmm", "gini", "jadi gitu", "semacam", "maksudnya", "ya", "nah", "loh", "gitu loh"
}

INFORMAL_TO_FORMAL = {
    "aku": "saya",
    "gue": "saya",
    "kamu": "Anda",
    "enggak": "tidak",
    "nggak": "tidak",
    "gak": "tidak",
    "kok": "",
    "biar": "agar",
    "kayak": "seperti",
    "bakal": "akan",
    "ngeliat": "melihat",
    "liat": "lihat",
    "pengen": "ingin",
    "mau": "ingin",
    "ceritain": "ceritakan",
}

SENTENCE_END = re.compile(r"([.!?])+")

def clean_transcript(raw: str) -> str:
    """Clean and normalize Indonesian transcript.
    Steps:
      1. Lower-level normalization of whitespace
      2. Remove filler words
      3. Normalize informal words to formal equivalents
      4. Ensure proper sentence segmentation & capitalization
      5. Light punctuation fixes (add period if missing)
    Returns cleaned formal Indonesian text.
    """
    if not raw:
        return ""
    text = raw.strip()
    # Normalize multiple spaces
    text = re.sub(r"\s+", " ", text)
    # Remove filler words (whole word matches)
    def remove_fillers(t: str) -> str:
        words = t.split()
        cleaned = []
        for w in words:
            lw = w.lower().strip(",.!?;:")
            if lw in FILLER_WORDS:
                continue
            cleaned.append(w)
        return " ".join(cleaned)
    text = remove_fillers(text)
    # Replace informal forms
    def replace_informal(t: str) -> str:
        words = t.split()
        normalized = []
        for w in words:
            key = w.lower().strip(",.!?;:")
            repl = INFORMAL_TO_FORMAL.get(key)
            if repl is not None:
                # preserve trailing punctuation
                tail = ''
                if w.endswith(('.', ',', '!', '?', ';', ':')):
                    tail = w[-1]
                if repl:
                    normalized.append(repl + tail)
                else:
                    # If mapping to empty string (e.g., conversational particles) skip
                    continue
            else:
                normalized.append(w)
        return " ".join(normalized)
    text = replace_informal(text)
    # Sentence segmentation
    # First, ensure periods after long stretches without terminal punctuation
    if not text.endswith(tuple(".!?")):
        text += "."
    # Split by punctuation markers while keeping them
    segments = re.split(r"(?<=[.!?])\s+", text)
    cleaned_segments = []
    for seg in segments:
        seg = seg.strip()
        if not seg:
            continue
        # Capitalize first character
        seg = seg[0].upper() + seg[1:]
        # Basic comma spacing fix
        seg = re.sub(r"\s*,\s*", ", ", seg)
        cleaned_segments.append(seg)
    # Rejoin with double space to create paragraph-like readability for longer texts
    final = "  ".join(cleaned_segments)
    return final
try:
    from google.cloud import aiplatform
    from vertexai.generative_models import GenerativeModel
    _VERTEX_AVAILABLE = True
except Exception:
    _VERTEX_AVAILABLE = False

# Load environment variables dari .env file
load_dotenv()

app = FastAPI()

class STTRequest(BaseModel):
    gcs_path: str

@app.post("/google-stt")
async def google_stt(request: Request, gcs_path_form: str = Form(None)):
    """
    Menerima GCS path (gs://bucket/file.mp3) dan menjalankan
    Google Speech-to-Text v2 API dengan batch_recognize (chirp_3 model).
    Mendukung audio panjang dengan akurasi tinggi dan auto-decoding.
    """
    try:
        gcs_path = None
        # Coba baca JSON jika dikirim sebagai application/json
        if request.headers.get("content-type", "").startswith("application/json"):
            try:
                body = await request.json()
                gcs_path = body.get("gcs_path")
            except Exception:
                pass
        # Fallback ke form field
        if not gcs_path:
            gcs_path = gcs_path_form
        if not gcs_path:
            return {"error": "gcs_path tidak diberikan", "transcript": "", "summary": ""}
        
        print(f"[STT v2] Received gcs_path: {gcs_path}")
        
        # Pastikan path memiliki prefix gs://
        if not gcs_path.startswith('gs://'):
            gcs_path = f"gs://{gcs_path}"
        
        print(f"[STT v2] Using gcs_path: {gcs_path}")
        
        # Dapatkan PROJECT_ID dari environment variable
        project_id = os.getenv("GOOGLE_PROJECT_ID") or os.getenv("GOOGLE_CLOUD_PROJECT")
        if not project_id:
            raise ValueError("GOOGLE_PROJECT_ID atau GOOGLE_CLOUD_PROJECT harus diset di environment variable")
        
        # Instantiate v2 client
        client = SpeechClient()
        
        # Config dengan auto-decoding dan punctuation
        base_features = cloud_speech.RecognitionFeatures(
            enable_automatic_punctuation=True,
            enable_word_time_offsets=False,
            enable_spoken_punctuation=False,
            enable_spoken_emojis=False,
        )

        # Stabilize: force long model to avoid location mismatch
        config = cloud_speech.RecognitionConfig(
            auto_decoding_config=cloud_speech.AutoDetectDecodingConfig(),
            language_codes=["id-ID"],
            model="long",
            features=base_features,
        )
        
        # File metadata
        file_metadata = cloud_speech.BatchRecognizeFileMetadata(uri=gcs_path)
        
        # Force recognizer location to global to avoid mismatch errors
        location = "global"
        
        # Request batch recognize dengan inline output
        request_obj = cloud_speech.BatchRecognizeRequest(
            recognizer=f"projects/{project_id}/locations/{location}/recognizers/_",
            config=config,
            files=[file_metadata],
            recognition_output_config=cloud_speech.RecognitionOutputConfig(
                inline_response_config=cloud_speech.InlineOutputConfig(),
            ),
        )
        
        print(f"[STT v2] Recognizer: projects/{project_id}/locations/{location}/recognizers/_")
        print(f"[STT v2] Calling batch_recognize (long) at {location} for project {project_id}...")
        try:
            operation = client.batch_recognize(request=request_obj)
        except Exception as model_err:
            msg = str(model_err)
            if "location" in msg.lower():
                print(f"[STT v2 WARNING] location error: {msg}. Retrying with global recognizer.")
                location = "global"
                request_obj.recognizer = f"projects/{project_id}/locations/{location}/recognizers/_"
                operation = client.batch_recognize(request=request_obj)
            else:
                raise
        
        print(f"[STT v2] Waiting for operation to complete (timeout: 900s)...")
        response = operation.result(timeout=900)  # 15 menit timeout untuk audio panjang
        
        # Extract transcript dari response
        if gcs_path not in response.results:
            print(f"[STT v2 WARNING] No results for {gcs_path}")
            return {
                "error": f"Tidak ada hasil transkrip untuk {gcs_path}. Periksa format audio atau permissions.",
                "transcript": "",
                "summary": ""
            }
        
        transcript_result = response.results[gcs_path].transcript
        
        if not transcript_result or not transcript_result.results:
            print(f"[STT v2 WARNING] Empty transcript results")
            return {
                "error": "STT tidak menghasilkan transcript. Periksa apakah audio berisi ucapan yang jelas.",
                "transcript": "",
                "summary": ""
            }
        
        # Gabungkan semua hasil transkrip
        transcript = ""
        for i, result in enumerate(transcript_result.results):
            if result.alternatives:
                segment = result.alternatives[0].transcript
                print(f"[STT v2] Segment {i}: {segment[:100]}...")  # Print first 100 chars
                transcript += segment + " "
        
        final_transcript = transcript.strip()
        cleaned = clean_transcript(final_transcript)
        print(f"[STT v2] SUCCESS - Raw length: {len(final_transcript)} chars | Clean length: {len(cleaned)} chars")
        
        return {
            "transcript": cleaned,
            "summary": ""
        }
        
    except Exception as e:
        print(f"[STT v2 ERROR] {str(e)}")
        import traceback
        traceback.print_exc()
        return {
            "error": str(e),
            "transcript": "",
            "summary": ""
        }

def _chunk_text(text: str, max_chars: int = 6000) -> List[str]:
    if len(text) <= max_chars:
        return [text]
    chunks = []
    words = text.split()
    current = []
    current_len = 0
    for w in words:
        current.append(w)
        current_len += len(w) + 1
        if current_len >= max_chars:
            chunks.append(" ".join(current))
            current = []
            current_len = 0
    if current:
        chunks.append(" ".join(current))
    return chunks

@app.post("/summarize")
async def summarize(data: dict):
    """Summarize transcript using Vertex AI (Gemini) if available, fallback to simple heuristic."""
    transcript = data.get("text", "").strip()
    if not transcript:
        return {"summary": ""}

    project_id = os.getenv("GOOGLE_PROJECT_ID") or os.getenv("GOOGLE_CLOUD_PROJECT")
    location = os.getenv("VERTEX_LOCATION", "us-central1")
    # Use Gemini 2.0 which is more widely available
    model_name = os.getenv("VERTEX_SUMMARY_MODEL", "gemini-2.0-flash-exp")

    # Require Vertex AI; if not available, return an error to avoid copying behavior
    if not _VERTEX_AVAILABLE or not project_id:
        return {"summary": "", "warning": "Vertex AI SDK not available or PROJECT_ID missing. Please ensure google-cloud-aiplatform is installed and env vars set."}

    try:
        # Init Vertex AI
        # Initialize with Gemini 2.0
        print(f"[SUM] Init Vertex AI with project={project_id}, location={location}, model={model_name}")
        aiplatform.init(project=project_id, location=location)
        model = GenerativeModel(model_name)

        # Use cleaned transcript for summarization
        cleaned_transcript = clean_transcript(transcript)
        # Calculate dynamic target length: ~1/3 of cleaned transcript words
        total_words = len(cleaned_transcript.split())
        target_words = max(80, math.floor(total_words / 3))  # minimum 80 words
        target_words = min(target_words, 300)  # Hard cap

        chunks = _chunk_text(cleaned_transcript, max_chars=8000)
        partial_summaries = []
        for idx, chunk in enumerate(chunks):
            prompt = (
                "Tugas: Parafrase isi khotbah menjadi ringkasan singkat dan padat. JANGAN menyalin kalimat asli. Gunakan kata-kata sendiri.\n\n"
                "Struktur ringkasan:\n"
                "1. Tema Utama (1 kalimat): Apa inti pesan khotbah ini?\n"
                "2. Poin-Poin Kunci (3-5 bullet points): Gagasan utama yang disampaikan\n"
                "3. Ayat Alkitab (jika disebutkan): Referensi ayat yang dipakai\n"
                "4. Aplikasi Praktis (1-2 kalimat): Bagaimana jemaat menerapkan pesan ini?\n\n"
                f"Gunakan bahasa sendiri, BUKAN kutipan langsung. Batas maksimum {target_words} kata. Fokus pada pesan inti.\n\n"
                f"Teks dibersihkan bagian {idx+1}/{len(chunks)}:\n{chunk}"
            )
            resp = model.generate_content([prompt])
            partial = getattr(resp, 'text', '')
            partial = partial.strip() if isinstance(partial, str) else ''
            partial_summaries.append(partial)

        # Combine partial summaries if multiple chunks
        if len(partial_summaries) > 1:
            combined = '\n\n'.join(partial_summaries)
            final_prompt = (
                f"Gabungkan ringkasan berikut menjadi SATU ringkasan koheren (maksimal {target_words} kata). "
                "Hilangkan duplikasi dan kalimat yang berulang. Gunakan parafrase. Fokus pada tema utama, poin kunci, ayat, dan aplikasi praktis. "
                "JANGAN tambahkan informasi baru.\n\n" + combined
            )
            final_resp = model.generate_content([final_prompt])
            final_summary = getattr(final_resp, 'text', combined)
            final_summary = final_summary.strip() if isinstance(final_summary, str) else combined
        else:
            final_summary = partial_summaries[0]
        # Extract main message (1–2 sentences) via a second generation call
        main_prompt = (
            "Ambil inti utama khotbah ini dalam 1-2 kalimat formal Bahasa Indonesia tanpa menambah informasi baru.\n\n" + cleaned_transcript[:4000]
        )
        try:
            main_resp = model.generate_content([main_prompt])
            main_msg = getattr(main_resp, 'text', '').strip()
        except Exception:
            # Heuristic fallback: first sentence of summary
            main_msg = final_summary.split('\n')[0].strip()

        formatted = (
            "=== RINGKASAN (3x lebih singkat) ===\n" + final_summary.strip() + "\n\n=== PESAN UTAMA ===\n" + main_msg.strip()
        )
        return {"summary": formatted}
    except Exception as e:
        print(f"[SUMMARY ERROR] {e}")
        import traceback; traceback.print_exc()
        return {"summary": "", "warning": str(e)}
