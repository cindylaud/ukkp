from pydub import AudioSegment
from faster_whisper import WhisperModel
import os, math, torch

def transcribe_audio_in_chunks(file_path: str, chunk_length_ms=120_000):
    """
    Memproses audio panjang menjadi potongan kecil (chunk) dengan optimasi performa.
    Mengembalikan generator (progress, text) untuk streaming ke Laravel.
    """
    audio = AudioSegment.from_file(file_path)
    total_chunks = math.ceil(len(audio) / chunk_length_ms)

    # Optimasi: Gunakan GPU jika tersedia, model "base" untuk balance kecepatan/akurasi
    device = "cuda" if torch.cuda.is_available() else "cpu"
    compute_type = "float16" if device == "cuda" else "int8"

    model = WhisperModel("base", device=device, compute_type=compute_type)
    print(f"[INFO] Total chunks: {total_chunks}, Device: {device}, Model: base")

    for i in range(total_chunks):
        start = i * chunk_length_ms
        end = min((i + 1) * chunk_length_ms, len(audio))
        chunk = audio[start:end]
        temp_file = f"temp_chunk_{i}.wav"
        chunk.export(temp_file, format="wav")

        # Optimasi: beam_size=3 untuk akurasi lebih baik, tanpa_VAD untuk kecepatan
        segments, _ = model.transcribe(temp_file, beam_size=3, language="id", without_timestamps=True)
        chunk_text = " ".join([s.text for s in segments])
        os.remove(temp_file)

        progress = int(((i + 1) / total_chunks) * 100)
        print(f"[INFO] Chunk {i+1}/{total_chunks} ({progress}%) selesai.")
        yield progress, chunk_text
