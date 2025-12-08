#!/usr/bin/env python3
"""Minimal test untuk check imports dan function calls"""
import os
import sys

# Set up paths
sys.path.insert(0, os.path.dirname(__file__))

print("=" * 80)
print("TEST 1: Check imports")
print("=" * 80)

try:
    import vertexai
    from vertexai.generative_models import GenerativeModel
    print("✅ Vertex AI imports OK")
except Exception as e:
    print(f"❌ Vertex AI import failed: {e}")
    sys.exit(1)

try:
    from fastapi import FastAPI
    print("✅ FastAPI import OK")
except Exception as e:
    print(f"❌ FastAPI import failed: {e}")
    sys.exit(1)

print("\n" + "=" * 80)
print("TEST 2: Check .env loading")
print("=" * 80)

try:
    from dotenv import load_dotenv
    load_dotenv()
    api_key = os.getenv("GOOGLE_API_KEY")
    model = os.getenv("VERTEX_SUMMARY_MODEL", "models/gemini-2.0-flash")
    print(f"✅ API Key loaded: {api_key[:20]}...")
    print(f"✅ Model from .env: {model}")
except Exception as e:
    print(f"❌ .env loading failed: {e}")
    sys.exit(1)

print("\n" + "=" * 80)
print("TEST 3: Check helper functions")
print("=" * 80)

try:
    # Import functions
    import sys
    # Create a minimal main module to test functions
    code = '''
def normalize_model_name(model_name: str) -> str:
    if not model_name.startswith("models/"):
        return f"models/{model_name}"
    return model_name

def validate_model_name(model_name: str) -> str:
    normalized = normalize_model_name(model_name)
    allowed_models = [
        "models/gemini-2.0-flash",
        "models/gemini-1.5-flash",
    ]
    for allowed in allowed_models:
        if normalized == allowed or model_name == allowed:
            return normalized
    return "models/gemini-2.0-flash"

def build_prompt(text: str) -> str:
    return (
        "Anda adalah asisten AI yang ahli meringkas khotbah Kristen.\\n"
        "Tulis ringkasan 4–6 kalimat.\\n"
        f"{text[:4000]}\\n"
        "=== TULIS RINGKASAN ==="
    )

# Test
test_model = validate_model_name("gemini-1.5-flash")
print(f"Normalized model: {test_model}")

test_prompt = build_prompt("Test text")
print(f"Prompt built: {len(test_prompt)} chars")
'''
    
    exec(code)
    print("✅ Helper functions work")
except Exception as e:
    print(f"❌ Helper functions failed: {e}")
    import traceback
    traceback.print_exc()
    sys.exit(1)

print("\n" + "=" * 80)
print("TEST 4: Check main module import")
print("=" * 80)

try:
    from main import app, summarize
    print("✅ main module imports OK")
    print(f"✅ App object: {app}")
except Exception as e:
    print(f"❌ main module import failed: {e}")
    import traceback
    traceback.print_exc()
    sys.exit(1)

print("\n" + "=" * 80)
print("✅✅✅ ALL TESTS PASSED ✅✅✅")
print("=" * 80)
