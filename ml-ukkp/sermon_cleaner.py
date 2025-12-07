"""
Sermon Text Cleaner
Membersihkan dan memperbaiki transkrip khotbah hasil Speech-to-Text
menjadi naskah tertulis yang rapi dan mudah dibaca.
"""

import re
import logging

logger = logging.getLogger(__name__)


def clean_sermon_text(text: str) -> str:
    """
    Membersihkan transkrip khotbah hasil STT menjadi naskah tertulis yang rapi.
    
    Proses:
    1. Normalisasi whitespace
    2. Hapus filler words bahasa lisan
    3. Hapus jeda verbal (ya, kan, lah, kok, sih, deh)
    4. Perbaiki kata tidak baku → baku
    5. Hapus pengulangan kata berlebihan
    6. Normalisasi tanda baca
    7. Perbaiki struktur kalimat
    8. Format paragraf
    9. Kapitalisasi proper
    
    Args:
        text: Raw transcript dari Speech-to-Text
        
    Returns:
        Cleaned sermon text dengan paragraf rapi
    """
    
    if not text or not text.strip():
        logger.warning("Empty text received for cleaning")
        return ""
    
    original_length = len(text)
    logger.info(f"Starting sermon cleaning - Original length: {original_length}")
    
    # Step 1: Normalisasi basic
    text = _normalize_whitespace(text)
    
    # Step 2: Hapus filler words & jeda verbal
    text = _remove_filler_words(text)
    
    # Step 3: Perbaiki kata tidak baku
    text = _fix_informal_words(text)
    
    # Step 4: Hapus pengulangan kata
    text = _remove_word_repetitions(text)
    
    # Step 5: Normalisasi tanda baca
    text = _normalize_punctuation(text)
    
    # Step 6: Perbaiki struktur kalimat
    text = _fix_sentence_structure(text)
    
    # Step 7: Format paragraf
    text = _format_paragraphs(text)
    
    # Step 8: Kapitalisasi proper
    text = _fix_capitalization(text)
    
    # Step 9: Final cleanup
    text = _final_cleanup(text)
    
    cleaned_length = len(text)
    reduction = ((original_length - cleaned_length) / original_length * 100) if original_length > 0 else 0
    
    logger.info(f"Sermon cleaning complete - Cleaned length: {cleaned_length} ({reduction:.1f}% reduction)")
    logger.info(f"Preview: {text[:200]}...")
    
    return text


def _normalize_whitespace(text: str) -> str:
    """Normalisasi spasi, newline, dan tab."""
    # Hapus multiple spaces
    text = re.sub(r'\s+', ' ', text)
    # Trim
    text = text.strip()
    return text


def _remove_filler_words(text: str) -> str:
    """
    Hapus filler words bahasa lisan.
    
    Filler words: gitu, gitu ya, gitu loh, nah, kayak, yaa, anu, 
                  eee, eh, emm, maksudnya, jadi ya, loh, tuh, sih
    """
    
    filler_patterns = [
        # Filler words kompleks (harus di-match duluan sebelum yang single)
        r'\bgitu\s+ya\b',
        r'\bgitu\s+loh\b',
        r'\bgitu\s+deh\b',
        r'\bjadi\s+ya\b',
        r'\bjadi\s+gitu\b',
        r'\bkayak\s+gini\b',
        r'\bkayak\s+gitu\b',
        
        # Filler words single
        r'\bgitu\b',
        r'\bnah\b',
        r'\bkayak\b',
        r'\byaa+\b',  # yaa, yaaa, yaaaa
        r'\banu\b',
        r'\be+h\b',   # eh, eeh, eeeh
        r'\be+m+\b',  # em, emm, emmm
        r'\bmaksudnya\b',
        r'\bloh\b',
        r'\btuh\b',
        r'\bsih\b',
        r'\bdeh\b',
        r'\bkok\b',
        r'\bkan\b',
        r'\blah\b',
        r'\bpun\b',  # di akhir kata bisa dihapus jika standalone
        
        # Verbal hesitations
        r'\baa+h\b',  # aah, aaah
        r'\boo+h\b',  # ooh, oooh
        r'\bu+m+\b',  # um, umm, ummm
    ]
    
    for pattern in filler_patterns:
        text = re.sub(pattern, '', text, flags=re.IGNORECASE)
    
    # Cleanup extra spaces setelah hapus filler
    text = re.sub(r'\s+', ' ', text)
    
    return text


def _fix_informal_words(text: str) -> str:
    """
    Ubah kata tidak baku → baku.
    
    Contoh: nggak → tidak, gak → tidak, ngga → tidak
    """
    
    replacements = {
        # Negasi
        r'\bnggak\b': 'tidak',
        r'\bngga\b': 'tidak',
        r'\bgak\b': 'tidak',
        r'\benggak\b': 'tidak',
        r'\bgimana\b': 'bagaimana',
        r'\bkenapa\b': 'mengapa',
        
        # Kata ganti
        r'\baku\b': 'saya',
        r'\bgue\b': 'saya',
        r'\blu\b': 'kamu',
        r'\blo\b': 'kamu',
        
        # Kata kerja informal
        r'\bngomong\b': 'berbicara',
        r'\bngomongin\b': 'membicarakan',
        r'\bliat\b': 'lihat',
        r'\bngeliat\b': 'melihat',
        r'\bngelihat\b': 'melihat',
        r'\budah\b': 'sudah',
        r'\budeh\b': 'sudah',
        
        # Kata sifat informal
        r'\bbanget\b': 'sekali',
        r'\bbgt\b': 'sekali',
        
        # Konjungsi informal
        r'\bsoalnya\b': 'karena',
        r'\bmakanya\b': 'oleh karena itu',
        
        # Kata depan informal
        r'\bke\s+mana\b': 'kemana',
        r'\bdari\s+mana\b': 'darimana',
    }
    
    for pattern, replacement in replacements.items():
        text = re.sub(pattern, replacement, text, flags=re.IGNORECASE)
    
    return text


def _remove_word_repetitions(text: str) -> str:
    """
    Hapus pengulangan kata yang tidak perlu.
    
    Contoh: "kita kita kita harus" → "kita harus"
            "sangat sangat penting" → "sangat penting"
    """
    
    # Hapus pengulangan kata 3x atau lebih
    text = re.sub(r'\b(\w+)(?:\s+\1){2,}\b', r'\1', text, flags=re.IGNORECASE)
    
    # Hapus pengulangan kata 2x (kecuali yang memang sengaja diulang untuk penekanan)
    # Hanya hapus jika kata pendek (< 5 huruf) yang biasanya tidak sengaja
    text = re.sub(r'\b(\w{1,4})(?:\s+\1){1}\b', r'\1', text, flags=re.IGNORECASE)
    
    return text


def _normalize_punctuation(text: str) -> str:
    """
    Normalisasi tanda baca:
    - Hapus tanda baca berlebihan
    - Tambahkan spasi setelah tanda baca
    - Perbaiki penggunaan titik, koma, titik koma
    """
    
    # Hapus multiple punctuation (e.g., "......" → ".")
    text = re.sub(r'\.{2,}', '.', text)
    text = re.sub(r',{2,}', ',', text)
    text = re.sub(r'\?{2,}', '?', text)
    text = re.sub(r'!{2,}', '!', text)
    
    # Hapus spasi sebelum tanda baca
    text = re.sub(r'\s+([.,;:!?])', r'\1', text)
    
    # Tambahkan spasi setelah tanda baca (jika belum ada)
    text = re.sub(r'([.,;:!?])([^\s\d])', r'\1 \2', text)
    
    # Hapus tanda baca di awal kalimat
    text = re.sub(r'^\s*[.,;:]+\s*', '', text)
    
    return text


def _fix_sentence_structure(text: str) -> str:
    """
    Perbaiki struktur kalimat:
    - Pecah kalimat panjang (> 200 char) jadi lebih pendek
    - Gabungkan kalimat pendek yang satu konteks
    - Tambahkan tanda baca yang hilang
    """
    
    # Split menjadi kalimat berdasarkan tanda baca existing
    sentences = re.split(r'([.!?])\s+', text)
    
    # Reconstruct dengan punctuation
    reconstructed = []
    for i in range(0, len(sentences), 2):
        sentence = sentences[i].strip()
        punctuation = sentences[i + 1] if i + 1 < len(sentences) else ''
        
        if sentence:
            # Jika kalimat terlalu panjang (> 200 char), coba pecah
            if len(sentence) > 200:
                # Cari konjungsi untuk memecah
                split_points = [' dan ', ' tetapi ', ' namun ', ' sehingga ', ' karena ']
                for split_word in split_points:
                    if split_word in sentence.lower():
                        parts = sentence.split(split_word, 1)
                        if len(parts) == 2 and len(parts[0]) > 50:
                            reconstructed.append(parts[0].strip() + '.')
                            reconstructed.append(parts[1].strip() + punctuation)
                            break
                else:
                    # Jika tidak ada split point, tetap gunakan kalimat asli
                    reconstructed.append(sentence + punctuation)
            else:
                reconstructed.append(sentence + punctuation)
    
    text = ' '.join(reconstructed)
    
    # Tambahkan titik di akhir jika belum ada tanda baca
    if text and not re.search(r'[.!?]$', text):
        text += '.'
    
    return text


def _format_paragraphs(text: str) -> str:
    """
    Format menjadi paragraf yang rapi.
    
    Strategi:
    - Setiap 3-5 kalimat jadi 1 paragraf
    - Atau jika ada perubahan topik (deteksi kata kunci)
    """
    
    # Split berdasarkan kalimat
    sentences = re.split(r'([.!?])\s+', text)
    
    # Reconstruct dengan paragraph breaks
    paragraphs = []
    current_paragraph = []
    sentence_count = 0
    
    for i in range(0, len(sentences), 2):
        sentence = sentences[i].strip()
        punctuation = sentences[i + 1] if i + 1 < len(sentences) else ''
        
        if sentence:
            current_paragraph.append(sentence + punctuation)
            sentence_count += 1
            
            # Buat paragraph baru setiap 4 kalimat
            # Atau jika ada kata penanda topik baru
            topic_markers = [
                r'\b(pertama|kedua|ketiga|terakhir|selanjutnya|kemudian|sekarang|nah)\b',
                r'\b(jadi|maka|oleh karena itu)\b',
            ]
            
            is_topic_change = any(re.search(pattern, sentence, re.IGNORECASE) for pattern in topic_markers)
            
            if sentence_count >= 4 or is_topic_change:
                paragraphs.append(' '.join(current_paragraph))
                current_paragraph = []
                sentence_count = 0
    
    # Tambahkan sisa kalimat
    if current_paragraph:
        paragraphs.append(' '.join(current_paragraph))
    
    # Join paragraf dengan double newline
    return '\n\n'.join(paragraphs)


def _fix_capitalization(text: str) -> str:
    """
    Perbaiki kapitalisasi:
    - Huruf besar di awal kalimat
    - Huruf besar untuk nama proper (Tuhan, Yesus, Alkitab, dll)
    - Huruf besar untuk nama kitab Alkitab
    """
    
    # Capitalize setelah titik, tanda tanya, tanda seru, atau awal teks
    def capitalize_sentence(match):
        return match.group(1) + match.group(2).upper() + match.group(3)
    
    text = re.sub(r'(^|[.!?]\s+)(\w)(\w*)', capitalize_sentence, text)
    
    # Capitalize nama Tuhan, Yesus, Kristus, dll (case-insensitive replace)
    holy_names = [
        'tuhan', 'allah', 'yesus', 'kristus', 'roh kudus', 'roh allah',
        'bapa', 'anak allah', 'tuhan yesus', 'yesus kristus',
        'alkitab', 'firman tuhan', 'firman allah', 'injil',
        'perjanjian lama', 'perjanjian baru',
    ]
    
    for name in holy_names:
        # Capitalize each word
        capitalized = ' '.join(word.capitalize() for word in name.split())
        text = re.sub(r'\b' + name + r'\b', capitalized, text, flags=re.IGNORECASE)
    
    # Capitalize nama kitab Alkitab (common ones)
    bible_books = [
        'kejadian', 'keluaran', 'imamat', 'bilangan', 'ulangan',
        'yosua', 'hakim-hakim', 'rut', 'samuel', 'raja-raja',
        'tawarikh', 'ezra', 'nehemia', 'ester', 'ayub',
        'mazmur', 'amsal', 'pengkhotbah', 'kidung agung',
        'yesaya', 'yeremia', 'ratapan', 'yehezkiel', 'daniel',
        'hosea', 'yoel', 'amos', 'obaja', 'yunus', 'mikha',
        'nahum', 'habakuk', 'zefanya', 'hagai', 'zakharia', 'maleaki',
        'matius', 'markus', 'lukas', 'yohanes',
        'kisah para rasul', 'roma', 'korintus', 'galatia',
        'efesus', 'filipi', 'kolose', 'tesalonika',
        'timotius', 'titus', 'filemon', 'ibrani',
        'yakobus', 'petrus', 'yudas', 'wahyu',
    ]
    
    for book in bible_books:
        capitalized = ' '.join(word.capitalize() for word in book.split())
        text = re.sub(r'\b' + book + r'\b', capitalized, text, flags=re.IGNORECASE)
    
    return text


def _final_cleanup(text: str) -> str:
    """Final cleanup untuk memastikan teks rapi."""
    
    # Hapus multiple spaces
    text = re.sub(r' +', ' ', text)
    
    # Hapus spasi di awal/akhir setiap baris
    lines = [line.strip() for line in text.split('\n')]
    text = '\n'.join(lines)
    
    # Hapus multiple newlines (max 2 newlines = 1 paragraph break)
    text = re.sub(r'\n{3,}', '\n\n', text)
    
    # Trim final
    text = text.strip()
    
    return text


# ============================================
# TESTING FUNCTION (untuk development)
# ============================================

def test_clean_sermon_text():
    """Test function dengan contoh transkrip khotbah."""
    
    sample_text = """
    jadi gitu ya teman-teman kita itu kalau lihat Tuhan tuh baik banget gitu ya 
    dan kita kalau jujur tuh Tuhan selalu tuntun kita nah kayak di kejadian pasal satu 
    gitu ya Allah itu menciptakan langit dan bumi gitu loh dan semuanya itu baik 
    banget gitu ya jadi kita harus bersyukur ya kan soalnya Tuhan itu ngasih semua 
    yang terbaik buat kita tuh anu maksudnya kita harus percaya gitu sama Tuhan 
    nggak boleh ragu gitu ya karena karena Dia itu setia banget sama kita kita kita
    """
    
    print("=== ORIGINAL TEXT ===")
    print(sample_text)
    print(f"\nLength: {len(sample_text)}")
    
    print("\n=== CLEANED TEXT ===")
    cleaned = clean_sermon_text(sample_text)
    print(cleaned)
    print(f"\nLength: {len(cleaned)}")
    
    print("\n=== COMPARISON ===")
    print(f"Original: {len(sample_text)} chars")
    print(f"Cleaned: {len(cleaned)} chars")
    print(f"Reduction: {(len(sample_text) - len(cleaned)) / len(sample_text) * 100:.1f}%")


if __name__ == "__main__":
    # Setup logging
    logging.basicConfig(
        level=logging.INFO,
        format='%(asctime)s - %(name)s - %(levelname)s - %(message)s'
    )
    
    # Run test
    test_clean_sermon_text()
