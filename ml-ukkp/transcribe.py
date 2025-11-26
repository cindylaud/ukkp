import whisper
import os
import torch

def transcribe_audio(file_path: str) -> str:
    if not os.path.exists(file_path):
        raise FileNotFoundError(f"File tidak ditemukan: {file_path}")

    print("[INFO] Memuat model Whisper (base)...")
    model = whisper.load_model("base")
    device = "cuda" if torch.cuda.is_available() else "cpu"
    model.to(device)

    print(f"[INFO] Menggunakan device: {device}")
    result = model.transcribe(file_path, language="id", fp16=False)

    text = result.get("text", "").strip()
    print(f"[INFO] Transkrip selesai, panjang: {len(text)} karakter")
    return text
