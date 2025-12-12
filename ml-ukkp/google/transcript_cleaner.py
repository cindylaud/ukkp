"""
Transcript cleaner for sermon transcripts to produce neutral, informative text
from a reader's perspective. Preserves doctrinal content, removes first-person
speaker phrases, and rewrites common openings to objective narration.
"""
import re
from typing import List


def neutralize(raw: str) -> str:
    """
    Clean transcript text:
    - Remove Indonesian first-person pronouns (saya, aku, gue)
    - Rewrite speaker-to-audience phrases to objective narration
    - Keep sentence flow natural while avoiding "saya berkata"-style constructs

    Args:
        raw: original transcript

    Returns:
        cleaned text suitable for storage as transkrip_awal
    """
    text = raw or ""

    # Normalize whitespace
    text = re.sub(r"\r\n|\r|\n", "\n", text)
    text = re.sub(r"\t+", " ", text)
    text = re.sub(r"[ ]{2,}", " ", text)

    # 1) Remove first-person pronouns (word-boundaries, case-insensitive)
    pronouns = r"\b(?:saya|aku|gue)\b"
    text = re.sub(pronouns, "", text, flags=re.IGNORECASE | re.UNICODE)

    # 2) Rewrite common speaker openings to objective narration
    patterns = [
        (r"\b(saya|aku|gue) (berkata|percaya|ingin membagikan|akan menyampaikan|mau menyampaikan|hendak menyampaikan)\b", "penyampaian ini menekankan"),
        (r"\bhari ini (saya|aku|gue) (akan|ingin|mau) (menyampaikan|membagikan)\b", "penyampaian firman Tuhan kali ini menekankan"),
        (r"\bdalam khotbah ini (saya|aku|gue) (ingin|akan)\b", "dalam khotbah ini ditekankan"),
        (r"\bmenurut (saya|aku|gue)\b", "ditekankan bahwa"),
        (r"\baku percaya\b", "ditekankan bahwa"),
        (r"\bsaya percaya\b", "ditekankan bahwa"),
        (r"\bsaya ingin\b", "disampaikan bahwa"),
    ]
    for regex, repl in patterns:
        text = re.sub(regex, repl, text, flags=re.IGNORECASE | re.UNICODE)

    # 3) Speaker→audience to informative
    mappings = [
        (r"\bmarilah (kita|saudara\-saudari|jemaat)\b", "dianjurkan untuk"),
        (r"\bsaudara\-saudari\b", "jemaat"),
        (r"\bjemaat sekalian\b", "jemaat"),
        (r"\bperhatikanlah\b", "perlu diperhatikan bahwa"),
        (r"\bperkenankan (saya|aku)\b", "disampaikan bahwa"),
    ]
    for regex, repl in mappings:
        text = re.sub(regex, repl, text, flags=re.IGNORECASE | re.UNICODE)

    # Clean extra spaces
    text = re.sub(r"[ ]{2,}", " ", text)
    text = re.sub(r"(^\s+|\s+$)", "", text, flags=re.MULTILINE)

    # 5) Smooth sentences starting with conjunctions
    sentences: List[str] = re.split(r"(?<=[\.\!\?])\s+", text)
    def smooth(s: str) -> str:
        s = s.strip()
        if not s:
            return ""
        if re.match(r"^(dan|lalu|kemudian)\b", s, flags=re.IGNORECASE | re.UNICODE):
            s = re.sub(r"^(dan|lalu|kemudian)\b", "selanjutnya", s, count=1, flags=re.IGNORECASE | re.UNICODE)
        return s

    sentences = [smooth(s) for s in sentences]
    text = " ".join([s for s in sentences if s])
    return text


if __name__ == "__main__":
    example = (
        "Hari ini saya akan menyampaikan Firman Tuhan tentang iman. "
        "Menurut saya, jemaat sekalian perlu memperhatikan bahwa..."
    )
    print(neutralize(example))
