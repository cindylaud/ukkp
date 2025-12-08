#!/usr/bin/env python3
"""Test script untuk /summarize endpoint dengan Vertex AI"""
from fastapi.testclient import TestClient
from main import app

def test_summarize_endpoint():
    """Test /summarize endpoint dengan Vertex AI"""
    client = TestClient(app)
    
    payload = {
        "text": "Siapa yang kita andalkan dalam hidup ini. Allah adalah sumber keselamatan kita. Kita harus mempercayai Tuhan dalam segala hal. Ketika kita lemah, Tuhan menjadi kekuatan kita. Kita perlu memiliki keyakinan penuh kepada Tuhan. Inilah harapan kita sebagai orang-orang percaya dalam Kristus.",
        "max_length": 500
    }
    
    print("=" * 80)
    print("Testing /summarize endpoint dengan Vertex AI")
    print("=" * 80)
    print(f"\nPayload (first 100 chars): {payload['text'][:100]}...")
    print("\n" + "-" * 80)
    
    try:
        response = client.post("/summarize", json=payload)
        print(f"Status Code: {response.status_code}")
        print(f"\nResponse:")
        import json
        resp_json = response.json()
        print(json.dumps(resp_json, indent=2, ensure_ascii=False))
        
        if response.status_code == 200:
            print("\n" + "=" * 80)
            if resp_json['summary'].startswith('[Fallback]'):
                print("⚠️  FALLBACK MODE (Vertex AI error)")
            else:
                print("✅ SUCCESS - Real Vertex AI Summary")
            print("=" * 80)
            print(f"Summary: {resp_json['summary'][:150]}...")
            print(f"Original Length: {resp_json['original_length']}")
            print(f"Summary Length: {resp_json['summary_length']}")
            print(f"Reduction: {resp_json['reduction_percent']}%")
        else:
            print("\n❌ FAILED")
    except Exception as e:
        print(f"❌ Error: {e}")
        import traceback
        traceback.print_exc()

if __name__ == "__main__":
    test_summarize_endpoint()
