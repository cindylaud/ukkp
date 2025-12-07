"""
Summary Endpoint untuk FastAPI
Tambahkan snippet ini ke main.py
"""

# ============================================
# TAMBAHKAN KE main.py IMPORTS
# ============================================

from vertexai.generative_models import GenerativeModel

# ============================================
# TAMBAHKAN REQUEST MODEL
# ============================================

class SummarizeRequest(BaseModel):
    text: str           # Cleaned transcript to summarize
    max_length: int = 500  # Max length dalam kata (optional)


class SummarizeResponse(BaseModel):
    summary: str
    original_length: int
    summary_length: int
    reduction_percent: float


# ============================================
# TAMBAHKAN ENDPOINT
# ============================================

@app.post("/summarize", response_model=SummarizeResponse)
async def summarize(req: SummarizeRequest):
    """
    Generate ringkasan otomatis dari transkrip menggunakan Gemini.
    
    Input: Cleaned transcript
    Output: Summary dalam bentuk poin-poin utama
    """
    try:
        logger.info(f"=== NEW SUMMARIZE REQUEST ===")
        original_length = len(req.text)
        logger.info(f"Text length: {original_length} chars")
        
        if not req.text or len(req.text.strip()) < 100:
            raise Exception("Transkrip terlalu pendek untuk diringkas (minimal 100 karakter)")
        
        # Initialize Gemini
        model = GenerativeModel("gemini-1.5-flash")  # or gemini-1.5-pro for better quality
        
        # Prepare prompt untuk ringkasan
        prompt = f"""
Buatkan ringkasan poin-poin utama dari naskah khotbah berikut ini.

Ketentuan:
1. Ringkasan dalam bentuk poin-poin utama (bullet points)
2. Setiap poin maksimal 1-2 baris
3. Gunakan Bahasa Indonesia yang baik dan formal
4. Tangkap tema/pesan utama dari khotbah
5. Jangan tambahkan interpretasi atau pendapat pribadi
6. Fokus pada apa yang disampaikan oleh pengkhotbah

NASKAH KHOTBAH:
---
{req.text}
---

RINGKASAN (dalam format poin-poin):
"""
        
        logger.info("Calling Gemini API for summarization...")
        
        # Generate summary dengan timeout
        response = model.generate_content(
            prompt,
            generation_config={
                "temperature": 0.7,
                "max_output_tokens": 1000,
            }
        )
        
        summary = response.text.strip()
        summary_length = len(summary)
        
        logger.info(f"Summary generated successfully")
        logger.info(f"Summary length: {summary_length} chars")
        logger.info(f"Summary preview: {summary[:200]}...")
        
        reduction_percent = ((original_length - summary_length) / original_length * 100) if original_length > 0 else 0
        
        return {
            "summary": summary,
            "original_length": original_length,
            "summary_length": summary_length,
            "reduction_percent": round(reduction_percent, 1)
        }
        
    except Exception as e:
        logger.exception("❌ SUMMARIZE ERROR")
        raise HTTPException(status_code=500, detail=str(e))


# ============================================
# ALTERNATIVE: /summarize-chunked
# (Untuk transkrip sangat panjang)
# ============================================

@app.post("/summarize-chunked")
async def summarize_chunked(req: SummarizeRequest):
    """
    Generate ringkasan untuk transkrip panjang dengan chunking.
    
    - Split text menjadi chunks (500-1000 kata per chunk)
    - Summarize setiap chunk
    - Combine summaries
    """
    try:
        logger.info(f"=== NEW CHUNKED SUMMARIZE REQUEST ===")
        original_length = len(req.text)
        logger.info(f"Text length: {original_length} chars")
        
        # Split into chunks
        words = req.text.split()
        chunk_size = 500  # words per chunk
        chunks = []
        
        for i in range(0, len(words), chunk_size):
            chunk = ' '.join(words[i:i + chunk_size])
            chunks.append(chunk)
        
        logger.info(f"Split into {len(chunks)} chunks")
        
        # Summarize each chunk
        model = GenerativeModel("gemini-1.5-flash")
        chunk_summaries = []
        
        for i, chunk in enumerate(chunks, 1):
            logger.info(f"Processing chunk {i}/{len(chunks)}")
            
            prompt = f"""
Buatkan ringkasan singkat dari teks berikut (max 5 poin penting):

{chunk}

RINGKASAN:
"""
            
            response = model.generate_content(prompt)
            chunk_summaries.append(response.text.strip())
        
        # Combine all summaries
        combined = "\n".join(chunk_summaries)
        
        # Final summarization of combined summaries
        logger.info("Creating final summary...")
        
        final_prompt = f"""
Dari ringkasan-ringkasan berikut, buatkan satu ringkasan komprehensif dalam bentuk poin-poin utama:

{combined}

RINGKASAN AKHIR (format poin-poin):
"""
        
        response = model.generate_content(final_prompt)
        final_summary = response.text.strip()
        
        logger.info(f"Chunked summarization complete")
        
        return {
            "summary": final_summary,
            "original_length": original_length,
            "summary_length": len(final_summary),
            "chunks_processed": len(chunks),
            "reduction_percent": round(((original_length - len(final_summary)) / original_length * 100), 1)
        }
        
    except Exception as e:
        logger.exception("❌ CHUNKED SUMMARIZE ERROR")
        raise HTTPException(status_code=500, detail=str(e))
