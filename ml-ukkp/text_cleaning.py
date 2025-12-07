# text_cleaning.py
from pathlib import Path
import re
import os

# stopwords file path (use the STOPWORDS_ID.TXT you already have)
STOPWORDS_PATH = Path(__file__).parent / "stopwords_id.txt"

if STOPWORDS_PATH.exists():
    with open(STOPWORDS_PATH, encoding="utf-8") as f:
        STOPWORDS = {line.strip().lower() for line in f if line.strip()}
else:
    STOPWORDS = set()

def clean_indonesian_text(text: str) -> str:
    if not text:
        return ""
    # normalize whitespace
    text = re.sub(r"\s+", " ", text).strip()
    # remove filler tokens weird artifacts (common in speech-to-text)
    fillers = ['uh', 'um', 'eee', 'anu', 'tuh', 'gitu', 'lah', 'loh', 'kan']
    tokens = []
    for w in text.split():
        lw = w.lower().strip()
        if lw in fillers:
            continue
        if lw in STOPWORDS:
            continue
        tokens.append(w)
    cleaned = " ".join(tokens)
    # minimal punctuation spacing fix
    cleaned = re.sub(r"\s+([,.;:!?])", r"\1", cleaned)
    cleaned = re.sub(r"([,.;:!?])([^\s])", r"\1 \2", cleaned)
    return cleaned.strip()

# Try to restore punctuation if huggingface model installed. This is optional.
def restore_punctuation_if_available(text: str) -> str:
    try:
        from transformers import AutoTokenizer, AutoModelForSeq2SeqLM
        # load lightweight model; cache to avoid repeated load if needed
        global _punct_tokenizer, _punct_model
        if '_punct_tokenizer' not in globals():
            _punct_tokenizer = AutoTokenizer.from_pretrained("w11wo/indonesian-punctuation-restoration")
            _punct_model = AutoModelForSeq2SeqLM.from_pretrained("w11wo/indonesian-punctuation-restoration")
        inputs = _punct_tokenizer(text, return_tensors="pt", truncation=True)
        output = _punct_model.generate(**inputs, max_length=512)
        restored = _punct_tokenizer.decode(output[0], skip_special_tokens=True)
        return restored
    except Exception:
        # model not available or OOM — return original cleaned text
        return text
