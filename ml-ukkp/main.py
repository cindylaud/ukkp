from fastapi import FastAPI, Form
from google.cloud import speech
import os

app = FastAPI()

@app.post("/google-stt")
async def google_stt(gcs_path: str = Form(...)):
    """
    Menerima GCS path (contoh: ukkp-audio/audio/file.mp3)
    dan menjalankan Google Speech-to-Text.
    """
    try:
        client = speech.SpeechClient()

        # Pastikan path memiliki prefix gs://
        if not gcs_path.startswith('gs://'):
            gcs_path = f"gs://{gcs_path}"

        audio = speech.RecognitionAudio(uri=gcs_path)

        config = speech.RecognitionConfig(
            language_code="id-ID",
            enable_automatic_punctuation=True,
            model="latest_long",
            audio_channel_count=2,
        )

        response = client.recognize(config=config, audio=audio)

        transcript = ""
        for result in response.results:
            transcript += result.alternatives[0].transcript + " "

        return {
            "transcript": transcript.strip(),
            "summary": ""  # Summarizer bisa kamu tambahkan belakangan
        }
    except Exception as e:
        return {
            "error": str(e),
            "transcript": "",
            "summary": ""
        }

@app.post("/summarize")
async def summarize(text: str = Form(...)):
    """
    Placeholder untuk summarization.
    Implementasikan dengan model NLP jika diperlukan.
    """
    # TODO: integrate TextRank atau model summarization lain
    return {
        "summary": text[:200] + "..." if len(text) > 200 else text
    }
