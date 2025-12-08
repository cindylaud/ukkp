#!/usr/bin/env python3
"""Test endpoint dengan TestClient dari FastAPI"""
from fastapi.testclient import TestClient
from main import app

def test_summarize_endpoint():
    """Test /summarize endpoint langsung"""
    client = TestClient(app)
    
    payload = {
        "text": "Siapa yang kita andalkan dalam hidup ini. Allah adalah sumber keselamatan kita. Kita harus mempercayai Tuhan.",
        "max_length": 500
    }
    
    print("=" * 80)
    print("Testing /summarize endpoint dengan TestClient")
    print("=" * 80)
    print(f"\nPayload: {payload}")
    print("\n" + "-" * 80)
    
    try:
        response = client.post("/summarize", json=payload)
        print(f"Status Code: {response.status_code}")
        print(f"\nResponse:")
        import json
        print(json.dumps(response.json(), indent=2, ensure_ascii=False))
        
        if response.status_code == 200:
            print("\n✅ SUCCESS")
        else:
            print("\n❌ FAILED")
    except Exception as e:
        print(f"❌ Error: {e}")
        import traceback
        traceback.print_exc()

if __name__ == "__main__":
    test_summarize_endpoint()
