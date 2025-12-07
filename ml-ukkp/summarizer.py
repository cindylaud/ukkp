# summarizer.py
from summa.summarizer import summarize

def textrank_summary(text: str, ratio: float = 0.2) -> str:
    if not text:
        return ""
    try:
        result = summarize(text, ratio=ratio, language="indonesian")
        return result.strip() or text
    except Exception:
        # fallback return original
        return text
