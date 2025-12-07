"""
Example: Testing Sermon Cleaner with Real-World Samples
"""

from sermon_cleaner import clean_sermon_text

# ============================================
# SAMPLE 1: Basic Sermon Opening
# ============================================

sample1 = """
selamat pagi teman-teman gitu ya hari ini kita akan membahas tentang kasih Allah 
gitu loh nah di Yohanes pasal 3 ayat 16 gitu ya disitu tertulis bahwa Allah itu 
begitu besar mengasihi dunia ini gitu sampai sampai Dia memberikan Anak-Nya yang 
tunggal gitu ya jadi maksudnya tuh kita harus bersyukur banget gitu karena kasih 
Allah itu nggak terbatas gitu ya
"""

print("=" * 80)
print("SAMPLE 1: Basic Sermon Opening")
print("=" * 80)
print("\nORIGINAL:")
print(sample1)
print("\nCLEANED:")
print(clean_sermon_text(sample1))

# ============================================
# SAMPLE 2: Sermon with Multiple Points
# ============================================

sample2 = """
jadi gitu ya ada tiga hal yang mau saya sampaikan hari ini nah yang pertama gitu 
kita harus percaya sama Tuhan gitu ya nggak boleh ragu gitu loh kedua gitu ya 
kita harus berdoa terus menerus gitu maksudnya komunikasi sama Tuhan itu penting 
banget gitu ya ketiga gitu kita harus melayani sesama kita gitu ya soalnya Yesus 
itu bilang kasihilah sesamamu seperti dirimu sendiri gitu kan
"""

print("\n\n" + "=" * 80)
print("SAMPLE 2: Sermon with Multiple Points")
print("=" * 80)
print("\nORIGINAL:")
print(sample2)
print("\nCLEANED:")
print(clean_sermon_text(sample2))

# ============================================
# SAMPLE 3: Sermon with Bible References
# ============================================

sample3 = """
nah sekarang kita lihat di kejadian pasal 1 gitu ya disitu Allah menciptakan 
langit dan bumi gitu loh dan di matius pasal 6 gitu Yesus mengajarkan tentang 
doa bapa kami gitu ya jadi maksudnya tuh kita harus belajar dari firman Tuhan 
gitu kayak di amsal pasal 3 ayat 5 sampai 6 gitu ya percayalah kepada tuhan 
dengan segenap hatimu gitu
"""

print("\n\n" + "=" * 80)
print("SAMPLE 3: Sermon with Bible References")
print("=" * 80)
print("\nORIGINAL:")
print(sample3)
print("\nCLEANED:")
print(clean_sermon_text(sample3))

# ============================================
# SAMPLE 4: Long Sermon Paragraph
# ============================================

sample4 = """
jadi gitu ya teman-teman ketika kita membicarakan tentang iman gitu ya kita harus 
mengerti bahwa iman itu bukan cuma percaya di pikiran aja gitu loh tapi juga harus 
diwujudkan dalam perbuatan kita sehari-hari gitu ya nah kayak yang ditulis di yakobus 
pasal 2 gitu ya iman tanpa perbuatan itu mati gitu loh jadi maksudnya tuh kita nggak 
bisa cuma bilang kita percaya sama Tuhan gitu tapi hidupnya nggak mencerminkan iman 
itu gitu ya kita harus konsisten gitu antara apa yang kita percaya dengan apa yang 
kita lakukan setiap hari gitu loh soalnya dunia ini melihat kita sebagai saksi Kristus 
gitu ya dan kalau hidup kita nggak sesuai sama apa yang kita katakan gitu maka orang 
lain juga akan meragukan iman kita gitu kan
"""

print("\n\n" + "=" * 80)
print("SAMPLE 4: Long Sermon Paragraph")
print("=" * 80)
print("\nORIGINAL:")
print(sample4)
print("\nCLEANED:")
print(clean_sermon_text(sample4))

# ============================================
# SAMPLE 5: Sermon with Repetitions
# ============================================

sample5 = """
jadi jadi jadi teman-teman kita kita kita harus ingat gitu ya bahwa Tuhan itu setia 
setia setia kepada kita gitu loh Dia nggak nggak nggak akan meninggalkan kita gitu 
ya nah kayak kayak kayak di ulangan pasal 31 gitu Tuhan berjanji untuk selalu 
menyertai kita gitu ya jadi kita kita kita tidak perlu takut gitu loh
"""

print("\n\n" + "=" * 80)
print("SAMPLE 5: Sermon with Repetitions")
print("=" * 80)
print("\nORIGINAL:")
print(sample5)
print("\nCLEANED:")
print(clean_sermon_text(sample5))

# ============================================
# SAMPLE 6: Sermon Closing
# ============================================

sample6 = """
nah jadi gitu ya teman-teman sebagai penutup gitu saya mau mengajak kita semua 
untuk kembali merenungkan kasih Allah yang begitu besar kepada kita gitu ya mari 
kita hidup dalam kasih itu gitu loh dan membagikan kasih itu kepada orang-orang 
di sekitar kita gitu ya Tuhan memberkati teman-teman semua gitu amin
"""

print("\n\n" + "=" * 80)
print("SAMPLE 6: Sermon Closing")
print("=" * 80)
print("\nORIGINAL:")
print(sample6)
print("\nCLEANED:")
print(clean_sermon_text(sample6))

# ============================================
# STATISTICS SUMMARY
# ============================================

samples = [sample1, sample2, sample3, sample4, sample5, sample6]
total_original = sum(len(s) for s in samples)
total_cleaned = sum(len(clean_sermon_text(s)) for s in samples)

print("\n\n" + "=" * 80)
print("STATISTICS SUMMARY")
print("=" * 80)
print(f"Total Original Length: {total_original} characters")
print(f"Total Cleaned Length: {total_cleaned} characters")
print(f"Total Reduction: {(total_original - total_cleaned) / total_original * 100:.1f}%")
print(f"Average Reduction per Sample: {((total_original - total_cleaned) / len(samples)):.0f} characters")
