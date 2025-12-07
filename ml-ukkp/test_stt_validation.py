"""
Test script untuk validasi hasil Google Speech-to-Text

Jalankan:
    python test_stt_validation.py gs://ukkp-audio/audio/YOUR_FILE.mp3

Output:
    - Detail konfigurasi STT yang digunakan
    - Hasil transkrip lengkap
    - Statistik (panjang, jumlah kata, confidence)
"""

import sys
import os
from google.cloud import speech_v1p1beta1 as speech
import time

def validate_stt(gcs_uri: str):
    """
    Test Google STT dengan berbagai konfigurasi untuk debugging.
    """
    print(f"\n{'='*60}")
    print(f"🎤 VALIDASI GOOGLE SPEECH-TO-TEXT")
    print(f"{'='*60}")
    print(f"GCS Path: {gcs_uri}")
    print(f"{'='*60}\n")
    
    # Deteksi format
    encoding = speech.RecognitionConfig.AudioEncoding.ENCODING_UNSPECIFIED
    if gcs_uri.lower().endswith('.mp3'):
        encoding = speech.RecognitionConfig.AudioEncoding.MP3
        print(f"✅ Format: MP3")
    elif gcs_uri.lower().endswith('.wav'):
        encoding = speech.RecognitionConfig.AudioEncoding.LINEAR16
        print(f"✅ Format: WAV")
    elif gcs_uri.lower().endswith('.flac'):
        encoding = speech.RecognitionConfig.AudioEncoding.FLAC
        print(f"✅ Format: FLAC")
    else:
        print(f"⚠️  Format: Unknown (akan auto-detect)")
    
    # Create client
    print(f"\n📡 Membuat Speech Client...")
    client = speech.SpeechClient()
    
    # Setup audio
    audio = speech.RecognitionAudio(uri=gcs_uri)
    
    # Test dengan 3 konfigurasi berbeda
    configs = [
        {
            "name": "Config 1: latest_long + enhanced",
            "config": speech.RecognitionConfig(
                encoding=encoding,
                language_code="id-ID",
                enable_automatic_punctuation=True,
                model="latest_long",
                use_enhanced=True,
                audio_channel_count=1,
            )
        },
        {
            "name": "Config 2: default + enhanced",
            "config": speech.RecognitionConfig(
                encoding=encoding,
                language_code="id-ID",
                enable_automatic_punctuation=True,
                model="default",
                use_enhanced=True,
                audio_channel_count=1,
            )
        },
        {
            "name": "Config 3: latest_long (no enhanced)",
            "config": speech.RecognitionConfig(
                encoding=encoding,
                language_code="id-ID",
                enable_automatic_punctuation=True,
                model="latest_long",
                use_enhanced=False,
                audio_channel_count=1,
            )
        }
    ]
    
    for idx, cfg in enumerate(configs, 1):
        print(f"\n{'='*60}")
        print(f"📝 Testing: {cfg['name']}")
        print(f"{'='*60}")
        
        try:
            print(f"⏳ Mengirim request ke Google STT...")
            operation = client.long_running_recognize(
                config=cfg['config'],
                audio=audio
            )
            
            print(f"⏳ Menunggu hasil (polling setiap 3 detik)...")
            elapsed = 0
            while not operation.done():
                print(f"   ⏱️  {elapsed}s...", end='\r')
                time.sleep(3)
                elapsed += 3
            
            print(f"\n✅ Selesai dalam {elapsed} detik!")
            
            response = operation.result()
            
            # Gabungkan hasil
            transcript_parts = []
            total_confidence = 0
            confidence_count = 0
            
            for result in response.results:
                if result.alternatives:
                    alt = result.alternatives[0]
                    transcript_parts.append(alt.transcript)
                    if hasattr(alt, 'confidence') and alt.confidence > 0:
                        total_confidence += alt.confidence
                        confidence_count += 1
            
            full_transcript = " ".join(transcript_parts).strip()
            avg_confidence = total_confidence / confidence_count if confidence_count > 0 else 0
            
            # Tampilkan hasil
            print(f"\n📊 HASIL:")
            print(f"   • Panjang: {len(full_transcript)} karakter")
            print(f"   • Jumlah kata: {len(full_transcript.split())} kata")
            print(f"   • Avg Confidence: {avg_confidence:.2%}")
            print(f"\n📝 Preview (200 char pertama):")
            print(f"   {full_transcript[:200]}...")
            
            # Simpan ke file
            filename = f"stt_result_config{idx}.txt"
            with open(filename, 'w', encoding='utf-8') as f:
                f.write(f"Config: {cfg['name']}\n")
                f.write(f"GCS: {gcs_uri}\n")
                f.write(f"Confidence: {avg_confidence:.2%}\n")
                f.write(f"{'='*60}\n\n")
                f.write(full_transcript)
            
            print(f"💾 Hasil lengkap disimpan ke: {filename}")
            
        except Exception as e:
            print(f"❌ ERROR: {str(e)}")
            import traceback
            traceback.print_exc()
    
    print(f"\n{'='*60}")
    print(f"✅ VALIDASI SELESAI!")
    print(f"{'='*60}\n")
    print(f"📌 Tips:")
    print(f"   1. Bandingkan ketiga hasil di file .txt")
    print(f"   2. Pilih config dengan confidence tertinggi")
    print(f"   3. Pastikan audio berkualitas baik (bukan noise/music)")
    print(f"   4. Cek apakah bahasanya benar-benar Bahasa Indonesia")
    print(f"\n")


if __name__ == "__main__":
    if len(sys.argv) < 2:
        print("Usage: python test_stt_validation.py gs://bucket/audio.mp3")
        sys.exit(1)
    
    gcs_uri = sys.argv[1]
    validate_stt(gcs_uri)
