#!/usr/bin/env python3
"""Test Vertex AI configuration"""
import os
import sys
from dotenv import load_dotenv

load_dotenv()

print("=" * 80)
print("Testing Vertex AI Configuration")
print("=" * 80)

print("\n1. Checking environment variables:")
project_id = os.getenv("VERTEX_PROJECT_ID")
location = os.getenv("VERTEX_LOCATION", "us-central1")
model_id = os.getenv("VERTEX_SUMMARY_MODEL", "gemini-1.5-flash-001")
creds = os.getenv("GOOGLE_APPLICATION_CREDENTIALS")

print(f"   VERTEX_PROJECT_ID: {project_id}")
print(f"   VERTEX_LOCATION: {location}")
print(f"   VERTEX_SUMMARY_MODEL: {model_id}")
print(f"   GOOGLE_APPLICATION_CREDENTIALS: {creds}")

if not project_id:
    print("\n❌ VERTEX_PROJECT_ID not set in .env")
    sys.exit(1)

print("\n2. Importing Vertex AI libraries...")
try:
    import vertexai
    from vertexai.generative_models import GenerativeModel
    print("   ✅ Imports successful")
except Exception as e:
    print(f"   ❌ Import failed: {e}")
    sys.exit(1)

print("\n3. Initializing Vertex AI...")
try:
    vertexai.init(project=project_id, location=location)
    print(f"   ✅ Vertex AI initialized: project={project_id}, location={location}")
except Exception as e:
    print(f"   ❌ Initialization failed: {e}")
    import traceback
    traceback.print_exc()
    sys.exit(1)

print(f"\n4. Loading model: {model_id}...")
try:
    model = GenerativeModel(model_id)
    print(f"   ✅ Model loaded successfully")
except Exception as e:
    print(f"   ❌ Model loading failed: {e}")
    import traceback
    traceback.print_exc()
    sys.exit(1)

print("\n5. Testing model.generate_content()...")
try:
    response = model.generate_content("Siapa Anda? Jawab singkat dalam satu kalimat.")
    summary = response.text.strip()
    print(f"   ✅ Response received:")
    print(f"      {summary[:100]}...")
except Exception as e:
    print(f"   ❌ Generation failed: {e}")
    import traceback
    traceback.print_exc()
    sys.exit(1)

print("\n" + "=" * 80)
print("✅ ALL TESTS PASSED - Vertex AI is working!")
print("=" * 80)
