"""
Transcript Formatter
Mengubah transkrip khotbah mentah menjadi naskah tertulis yang rapi dengan:
- Paragraf otomatis berdasarkan ide utama
- Tanda baca sesuai Google STT auto-punctuation
- Bahasa tulisan (tetap natural seperti khotbah)
- Jeda alami antar paragraf
"""

import re
import logging

logger = logging.getLogger(__name__)


def format_transcript(text: str) -> str:
    """
    Format transkrip khotbah menjadi naskah tertulis yang rapi.
    
    Pipeline:
    1. Normalize whitespace
    2. Detect topic transitions & create paragraphs
    3. Add auto-punctuation (Google STT style)
    4. Fix sentence structure
    5. Naturalize language
    6. Final formatting
    
    Args:
        text: Raw or cleaned sermon transcript
        
    Returns:
        Formatted transcript with proper paragraphs and punctuation
    """
    
    if not text or not text.strip():
        logger.warning("Empty text received for formatting")
        return ""
    
    original_length = len(text)
    logger.info(f"Starting transcript formatting - Original length: {original_length}")
    
    # Step 1: Normalize whitespace
    text = _normalize_whitespace(text)
    
    # Step 2: Split into logical units (sentences/clauses)
    units = _split_into_units(text)
    
    # Step 3: Group units into paragraphs
    paragraphs = _group_into_paragraphs(units)
    
    # Step 4: Add punctuation & fix sentences
    formatted_paragraphs = []
    for para in paragraphs:
        formatted_para = _format_paragraph(para)
        if formatted_para.strip():
            formatted_paragraphs.append(formatted_para)
    
    # Step 5: Naturalize language (remove remaining fillers, adjust tone)
    formatted_paragraphs = [_naturalize_language(p) for p in formatted_paragraphs]
    
    # Step 6: Join paragraphs
    result = '\n\n'.join(formatted_paragraphs)
    
    # Step 7: Final cleanup
    result = _final_formatting(result)
    
    final_length = len(result)
    logger.info(f"Formatting complete - Final length: {final_length}")
    logger.info(f"Preview: {result[:200]}...")
    
    return result


def _normalize_whitespace(text: str) -> str:
    """Normalize all whitespace variations."""
    # Replace multiple spaces/newlines with single space
    text = re.sub(r'\s+', ' ', text)
    return text.strip()


def _split_into_units(text: str) -> list:
    """
    Split text into logical units (sentences/phrases).
    
    Units are separated by:
    - Sentence endings (., !, ?)
    - Strong clause breaks (comma followed by major connectors)
    - Natural pauses
    """
    
    # First, detect and mark existing punctuation
    # Then split on sentence boundaries
    
    # Pattern: sentence ending OR major connector
    units = []
    
    # Split on sentence-like boundaries
    # Look for: word + (period|exclamation|question) + space + capital
    # Or: word + comma + "dan/tetapi/jadi/nah/dll"
    
    pattern = r'(?<=[.!?])\s+(?=[A-Z])|(?<=[,])\s+(?=(?:dan|tetapi|namun|jadi|nah|karena|sehingga|oleh karena|jika|ketika|meskipun|walau))\s+'
    
    # Split but keep the connectors
    parts = re.split(pattern, text, flags=re.IGNORECASE)
    
    # If no splits, treat whole text as one unit
    if len(parts) == 1:
        # Further split on natural pauses (multiple spaces or implicit clause breaks)
        parts = re.split(r'(?<=[a-z])\s{2,}(?=[A-Z])|(?<=[a-z])\s+dan\s+(?=[A-Z])', text)
    
    # Clean and filter empty units
    units = [p.strip() for p in parts if p.strip()]
    
    return units if units else [text.strip()]


def _group_into_paragraphs(units: list) -> list:
    """
    Group units into paragraphs based on topic transitions and content.
    
    Paragraph breaks on:
    - Topic transition (detected by markers)
    - Bible verse reference
    - Example/story ending
    - Significant semantic shift
    - Every 3-4 units (fallback)
    """
    
    if not units:
        return []
    
    paragraphs = []
    current_para = []
    unit_count = 0
    
    topic_markers = [
        r'\b(pertama|kedua|ketiga|keempat|kelima|terakhir|kesimpulan)\b',
        r'\b(nah|jadi|karena itu|oleh karena itu|sekarang|kemudian|selanjutnya|berikutnya)\b',
        r'\b(ayat|pasal|firman|kejadian|matius|markus|lukas|yohanes|roma|korintus)\s+\d',
        r'\b(menurut|berdasarkan|seperti|contohnya|misalnya)\b',
    ]
    
    quote_markers = [
        r'["""].*?["""]',  # Quoted text
        r"['''].*?[''']",  # Single quotes
    ]
    
    for i, unit in enumerate(units):
        current_para.append(unit)
        unit_count += 1
        
        # Check if this unit should end the paragraph
        should_break = False
        
        # Break on topic markers
        if any(re.search(pattern, unit, re.IGNORECASE) for pattern in topic_markers):
            should_break = True
        
        # Break on Bible verses (place verse in separate paragraph)
        if re.search(r'\b(kejadian|keluaran|imamat|bilangan|ulangan|yosua|hakim|rut|samuel|raja|tawarikh|ezra|nehemia|ester|ayub|mazmur|amsal|pengkhotbah|kidung|yesaya|yeremia|ratapan|yehezkiel|daniel|hosea|yoel|amos|obaja|yunus|mikha|nahum|habakuk|zefanya|hagai|zakharia|maleaki|matius|markus|lukas|yohanes|kisah|roma|korintus|galatia|efesus|filipi|kolose|tesalonika|timotius|titus|filemon|ibrani|yakobus|petrus|yudas|wahyu)\s+\d', unit, re.IGNORECASE):
            should_break = True
        
        # Break on long units (might contain multiple topics)
        if len(unit) > 300:
            should_break = True
        
        # Break after 4-5 units (natural paragraph length)
        if unit_count >= 4 and (i == len(units) - 1 or 
                                any(re.search(pattern, units[i+1], re.IGNORECASE) 
                                    for pattern in topic_markers)):
            should_break = True
        
        # Force break after certain unit count
        if unit_count >= 5:
            should_break = True
        
        if should_break and current_para:
            para_text = ' '.join(current_para)
            if para_text.strip():
                paragraphs.append(para_text)
            current_para = []
            unit_count = 0
    
    # Add remaining units
    if current_para:
        para_text = ' '.join(current_para)
        if para_text.strip():
            paragraphs.append(para_text)
    
    return paragraphs


def _format_paragraph(para_text: str) -> str:
    """
    Format single paragraph:
    - Add proper punctuation (Google STT style)
    - Fix sentence structure
    - Capitalize properly
    """
    
    if not para_text.strip():
        return ""
    
    # Step 1: Detect if paragraph needs punctuation
    has_ending = para_text.rstrip().endswith(('.', '!', '?', ':', ';'))
    
    # Step 2: Split into sentences if needed
    # Look for natural sentence breaks (major connectors + subject)
    sentences = _extract_sentences(para_text)
    
    # Step 3: Add punctuation to each sentence
    formatted_sentences = []
    for i, sent in enumerate(sentences):
        sent = sent.strip()
        if not sent:
            continue
        
        # Capitalize first letter
        sent = sent[0].upper() + sent[1:] if len(sent) > 1 else sent.upper()
        
        # Determine sentence ending
        if sent.endswith(('?', '!', '.', ':', ';')):
            # Already has punctuation
            formatted_sentences.append(sent)
        else:
            # Add period (default) unless it's a question or exclamation
            if re.search(r'(apa|berapa|bagaimana|siapa|kapan|di mana|mengapa)\s+', sent, re.IGNORECASE):
                sent = sent + '?'
            elif re.search(r'(sungguh|alangkah|astaga|mengagumkan|luar biasa|hebat)', sent, re.IGNORECASE):
                sent = sent + '!'
            else:
                sent = sent + '.'
            formatted_sentences.append(sent)
    
    # Step 4: Join sentences with proper spacing
    formatted_para = ' '.join(formatted_sentences)
    
    return formatted_para


def _extract_sentences(text: str) -> list:
    """
    Extract individual sentences from paragraph text.
    
    Sentence boundaries:
    - Existing punctuation (., !, ?)
    - Major connectors (dan, tetapi, karena, jadi, dll)
    - Subject-predicate boundaries
    """
    
    # If text already has punctuation, split on it
    if re.search(r'[.!?]', text):
        # Split on punctuation, keeping the punctuation
        sentences = re.split(r'(?<=[.!?])\s+', text)
        return [s for s in sentences if s.strip()]
    
    # Otherwise, split on major connectors
    connectors = [
        r'\s+dan\s+',
        r'\s+tetapi\s+',
        r'\s+namun\s+',
        r'\s+jadi\s+',
        r'\s+karena\s+',
        r'\s+sehingga\s+',
        r'\s+oleh karena itu\s+',
        r'\s+kemudian\s+',
        r'\s+selanjutnya\s+',
    ]
    
    # Try splitting on connectors
    for connector in connectors:
        if re.search(connector, text, re.IGNORECASE):
            sentences = re.split(connector, text, flags=re.IGNORECASE)
            if len(sentences) > 1:
                # Reconstruct with connector as part of next sentence
                result = []
                for i, s in enumerate(sentences):
                    if i == 0:
                        result.append(s)
                    else:
                        # Get connector name
                        conn_match = re.search(connector, text, re.IGNORECASE)
                        if conn_match:
                            connector_word = conn_match.group().strip().lower()
                            result.append(connector_word + ' ' + s)
                return result
    
    # If no connectors found, treat whole text as one sentence
    return [text.strip()]


def _naturalize_language(text: str) -> str:
    """
    Naturalize remaining language artifacts.
    
    - Remove verbose fillers that slipped through
    - Adjust tone to be more natural but formal
    - Fix awkward constructions
    """
    
    # Remove remaining strong fillers
    replacements = [
        (r'\b(gitu\s+ya|gitu\s+loh|ya\s+kan|kan\s+ya)\b', ''),
        (r'\s+(ya|kan|lah|kok|sih|deh)(?=\s+\w|\.|,|$)', ''),  # Trailing particles
        (r'(\s+)(dan\s+)?ya\s+(dan\s+)?', r'\1'),  # "ya" alone
    ]
    
    for pattern, replacement in replacements:
        text = re.sub(pattern, replacement, text, flags=re.IGNORECASE)
    
    # Fix multiple spaces
    text = re.sub(r'\s+', ' ', text)
    
    return text.strip()


def _final_formatting(text: str) -> str:
    """
    Final pass: ensure proper formatting throughout.
    """
    
    # Ensure paragraphs are separated by exactly 2 newlines
    text = re.sub(r'\n{3,}', '\n\n', text)
    
    # Fix spacing around punctuation
    text = re.sub(r'\s+([.,;:!?])', r'\1', text)
    text = re.sub(r'([.,;:!?])([A-Z])', r'\1 \2', text)
    
    # Capitalize start of paragraphs
    lines = text.split('\n\n')
    capitalized_lines = []
    for line in lines:
        if line.strip():
            line = line[0].upper() + line[1:] if len(line) > 1 else line.upper()
            capitalized_lines.append(line)
    
    text = '\n\n'.join(capitalized_lines)
    
    # Final trim
    text = text.strip()
    
    return text


def integrate_formatting_with_cleaning(raw_text: str) -> str:
    """
    Full pipeline: clean + format in one go.
    
    This is what gets called from main.py
    """
    from sermon_cleaner import clean_sermon_text
    
    logger.info("Starting full pipeline: clean → format")
    
    # Step 1: Clean
    cleaned = clean_sermon_text(raw_text)
    logger.info(f"Cleaned: {len(cleaned)} chars")
    
    # Step 2: Format
    formatted = format_transcript(cleaned)
    logger.info(f"Formatted: {len(formatted)} chars")
    
    return formatted


# ============================================
# TESTING FUNCTION
# ============================================

def test_format_transcript():
    """Test the formatting function with various inputs."""
    
    # Test 1: Basic formatting
    sample1 = """
    selamat pagi semua jadi hari ini kita akan membahas tentang kasih Allah 
    di Yohanes 3:16 disitu tertulis bahwa Allah begitu besar mengasihi dunia 
    ini sampai Dia memberikan Anak-Nya yang tunggal jadi pertanyaannya adalah 
    apakah kita benar-benar mengerti kasih yang sebesar itu apa artinya kasih 
    Allah bagi hidup kita setiap hari
    """
    
    print("=" * 80)
    print("TEST 1: Basic Formatting")
    print("=" * 80)
    print("\nINPUT:")
    print(sample1)
    print("\nOUTPUT:")
    print(format_transcript(sample1))
    
    # Test 2: Multiple topics
    sample2 = """
    jadi ada tiga hal yang mau saya sampaikan hari ini yang pertama adalah 
    tentang iman kita harus percaya sama Tuhan dengan segenap hati kedua adalah 
    tentang harapan ketika kita menghadapi masalah kita harus tetap berharap 
    kepada Tuhan ketiga adalah tentang kasih kita harus mengasihi sesama seperti 
    diri sendiri inilah ketiga pilar kehidupan Kristen yang harus kita jagung
    """
    
    print("\n" + "=" * 80)
    print("TEST 2: Multiple Topics")
    print("=" * 80)
    print("\nINPUT:")
    print(sample2)
    print("\nOUTPUT:")
    print(format_transcript(sample2))
    
    # Test 3: With Bible references
    sample3 = """
    kita lihat di Matius 5:7 berbahagialah orang-orang yang belas kasihan 
    karena mereka akan beroleh belas kasihan jadi orang-orang Kristen harus 
    menunjukkan belas kasihan dalam kehidupan sehari-hari tidak hanya dalam 
    gereja tetapi juga di rumah di kantor di sekolah dan di tempat manapun 
    mereka berada belas kasihan adalah manifestasi dari kasih Kristus yang 
    harus memancar dari hati kita
    """
    
    print("\n" + "=" * 80)
    print("TEST 3: With Bible References")
    print("=" * 80)
    print("\nINPUT:")
    print(sample3)
    print("\nOUTPUT:")
    print(format_transcript(sample3))


if __name__ == "__main__":
    # Setup logging
    logging.basicConfig(
        level=logging.INFO,
        format='%(asctime)s - %(name)s - %(levelname)s - %(message)s'
    )
    
    # Run tests
    test_format_transcript()
