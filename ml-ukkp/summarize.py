import re
import numpy as np
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.metrics.pairwise import cosine_similarity

def summarize_text(text: str, top_n: int = 5) -> str:
    sentences = re.split(r'(?<=[.!?]) +', text.strip())
    if len(sentences) <= top_n:
        return text

    vectorizer = TfidfVectorizer(stop_words='indonesian')
    tfidf = vectorizer.fit_transform(sentences)
    sim = cosine_similarity(tfidf)

    scores = np.ones(len(sentences))
    for _ in range(10):
        scores = (1 - 0.85) + 0.85 * sim.dot(scores) / np.sum(sim, axis=1)

    ranked = [sentences[i] for i in np.argsort(scores)[::-1][:top_n]]
    ranked.sort(key=lambda s: sentences.index(s))
    return " ".join(ranked)
