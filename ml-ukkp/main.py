from fastapi import FastAPI, Form
from google.cloud import speech
import os

app = FastAPI()

@app.post("/google-stt")
async def google_stt(gcs_path: str = Form(...)):
    """
    Menerima GCS path (contoh: ukkp-audio/audio/file.mp3)
    dan menjalankan Google Speech-to-Text dengan Long Running Recognize.
    """
    try:
        print(f"[STT] Received gcs_path: {gcs_path}")
        client = speech.SpeechClient()

        # Pastikan path memiliki prefix gs://
        if not gcs_path.startswith('gs://'):
            gcs_path = f"gs://{gcs_path}"
        
        print(f"[STT] Using gcs_path: {gcs_path}")

        audio = speech.RecognitionAudio(uri=gcs_path)

        config = speech.RecognitionConfig(
            language_code="id-ID",
            enable_automatic_punctuation=True,
            model="latest_long",
        )

        print(f"[STT] Calling Google Speech-to-Text API (Long Running)...")
        operation = client.long_running_recognize(config=config, audio=audio)
        
        print(f"[STT] Waiting for operation to complete...")
        response = operation.result(timeout=600)  # 10 menit timeout
        print(f"[STT] Response received, results count: {len(response.results)}")

        transcript = ""
        for i, result in enumerate(response.results):
            print(f"[STT] Result {i}: {result.alternatives[0].transcript}")
            transcript += result.alternatives[0].transcript + " "

        final_transcript = transcript.strip()
        print(f"[STT] Final transcript length: {len(final_transcript)}")
        
        return {
            "transcript": final_transcript,
            "summary": ""
        }
    except Exception as e:
        print(f"[STT ERROR] {str(e)}")
        import traceback
        traceback.print_exc()
        return {
            "error": str(e),
            "transcript": "",
            "summary": ""
        }

@app.post("/summarize")
async def summarize(data: dict):
    """
    Placeholder untuk summarization.
    Implementasikan dengan model NLP jika diperlukan.
    """
    text = data.get("text", "")
    # TODO: integrate TextRank atau model summarization lain
    return {
        "summary": text[:200] + "..." if len(text) > 200 else text
    }
