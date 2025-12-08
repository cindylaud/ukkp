#!/usr/bin/env python3
"""Test script untuk /summarize endpoint"""
import requests
import json
import time

def test_summarize():
    """Test summarize endpoint dengan sample data."""
    
    url = "http://127.0.0.1:8001/summarize"
    
    payload = {
        "text": "Siapa yang kita andalkan dalam hidup ini siapa yang kita cari saat kita terjepit waktu kita punya kebutuhan waktu kita tertekan waktu kita tidak tahu harus kemana kita harus berbuat apa. Allah adalah sumber keselamatan kita. Kita harus mempercayai Tuhan dalam segala hal. Ketika kita lemah, Tuhan menjadi kekuatan kita. Kita perlu memiliki keyakinan penuh kepada Tuhan. Inilah harapan kita sebagai orang-orang percaya dalam Kristus.",
        "max_length": 500
    }
    
    headers = {
        "Content-Type": "application/json"
    }
    
    print("=" * 80)
    print("Testing /summarize endpoint")
    print("=" * 80)
    print(f"\nURL: {url}")
    print(f"\nPayload:")
    print(json.dumps(payload, indent=2))
    print("\n" + "-" * 80)
    
    try:
        response = requests.post(url, json=payload, headers=headers, timeout=30)
        print(f"Status Code: {response.status_code}")
        print(f"\nResponse:")
        print(json.dumps(response.json(), indent=2, ensure_ascii=False))
        
        if response.status_code == 200:
            data = response.json()
            print("\n" + "=" * 80)
            print("✅ SUCCESS")
            print("=" * 80)
            print(f"Summary: {data['summary'][:100]}...")
            print(f"Original Length: {data['original_length']}")
            print(f"Summary Length: {data['summary_length']}")
            print(f"Reduction: {data['reduction_percent']}%")
        else:
            print("\n❌ FAILED")
            
    except Exception as e:
        print(f"❌ Error: {e}")
        import traceback
        traceback.print_exc()

if __name__ == "__main__":
    test_summarize()
