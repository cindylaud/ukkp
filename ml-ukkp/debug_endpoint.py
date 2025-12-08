#!/usr/bin/env python3
"""Debug script - call /summarize directly"""
import os
import sys
from dotenv import load_dotenv

load_dotenv()

print("=" * 80)
print("DEBUG: Testing /summarize endpoint directly")
print("=" * 80)

# Simulate request
from main import summarize, SummarizeRequest

payload = SummarizeRequest(
    text="Siapa yang kita andalkan dalam hidup ini. Allah adalah sumber keselamatan kita. Kita harus mempercayai Tuhan dalam segala hal.",
    max_length=500
)

print(f"\nPayload: {payload.text[:100]}...")

try:
    import asyncio
    result = asyncio.run(summarize(payload))
    print(f"\n✅ Response received:")
    import json
    print(json.dumps(result.dict(), indent=2, ensure_ascii=False))
except Exception as e:
    print(f"\n❌ Error: {e}")
    import traceback
    traceback.print_exc()
