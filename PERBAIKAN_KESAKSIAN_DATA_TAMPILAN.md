# Instruksi Perbaikan Data & Tampilan Kesaksian

## ✅ Perubahan yang Sudah Dilakukan

### A. MODEL KESAKSIAN
**File**: `app/Models/Kesaksian.php`

✓ **Timestamps diaktifkan**
```php
public $timestamps = true;  // sebelumnya: false
```

✓ **DateTime casting ditambahkan**
```php
protected $casts = [
    'created_at' => 'datetime',
    'updated_at' => 'datetime',
];
```

✓ **Relasi kategori diperbaiki**
```php
// Foreign key yang benar: id_kategori_kesaksian
public function kategoriKesaksian(): BelongsTo
{
    return $this->belongsTo(KategoriKesaksian::class, 'id_kategori_kesaksian', 'id_kategori_kesaksian');
}
```

---

### B. VIEW ADMIN KESAKSIAN
**File**: `resources/views/admin/kesaksian/show.blade.php`

✓ **Tanggal kesaksian** dengan fallback:
```blade
{{ $kesaksian->created_at?->translatedFormat('d M Y') ?? '-' }}
```

✓ **Kategori kesaksian** dengan optional:
```blade
{{ optional($kesaksian->kategoriKesaksian)->nama_kategori ?? '-' }}
```

---

### C. VIEW JEMAAT KESAKSIAN
**File**: `resources/views/jemaat/kesaksian/show.blade.php`

✓ **Kategori dengan fallback**:
```blade
{{ optional($kesaksian->kategoriKesaksian)->nama_kategori ?? '-' }}
```

✓ **Tanggal dengan fallback**:
```blade
{{ $kesaksian->created_at?->format('d M Y') ?? '-' }}
```

---

### D. MIGRATION DATA LAMA
**File**: `database/migrations/2026_01_01_000001_fix_kesaksian_timestamps.php`

✓ Migration untuk mengisi `created_at` yang NULL pada data lama

---

## 🚀 Cara Menjalankan Perbaikan

### 1. Jalankan Migration
```bash
cd backend-ukkp
php artisan migrate
```

Migration akan otomatis:
- Mengisi `created_at` yang NULL dengan waktu saat ini
- Mengisi `updated_at` yang NULL dengan waktu saat ini

### 2. Clear Cache (Opsional tapi Recommended)
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

### 3. Verifikasi Database
```sql
-- Cek kesaksian tanpa created_at
SELECT id_kesaksian, judul, created_at 
FROM kesaksians 
WHERE created_at IS NULL;

-- Cek kesaksian tanpa kategori
SELECT k.id_kesaksian, k.judul, k.id_kategori_kesaksian, kk.nama_kategori
FROM kesaksians k
LEFT JOIN kategori_kesaksians kk ON k.id_kategori_kesaksian = kk.id_kategori_kesaksian
WHERE k.id_kategori_kesaksian IS NULL OR kk.id_kategori_kesaksian IS NULL;
```

---

## 📋 Hasil Yang Diharapkan

### ✅ Tanggal Kesaksian
- Semua kesaksian menampilkan tanggal dengan format: `d M Y` (contoh: 1 Jan 2026)
- Jika data lama tidak punya `created_at`, akan diisi dengan waktu migration dijalankan
- Jika masih NULL (edge case), tampil `-`

### ✅ Kategori Kesaksian
- Admin dan Jemaat melihat **nama kategori**, bukan ID
- Tampil melalui relasi: `$kesaksian->kategoriKesaksian->nama_kategori`
- Jika tidak ada kategori, tampil `-`

### ✅ Konsistensi Data
- Admin dan Jemaat melihat data yang sama
- Format tanggal konsisten di semua halaman
- Kategori tampil dengan benar

---

## 🔍 Testing Checklist

- [ ] Buka Admin > Kesaksian > Lihat Detail → Tanggal muncul
- [ ] Buka Admin > Kesaksian > Lihat Detail → Kategori muncul
- [ ] Buka Jemaat > Kesaksian → Tanggal muncul di badge
- [ ] Buka Jemaat > Kesaksian → Kategori muncul di badge
- [ ] Data lama (created_at NULL sebelumnya) sekarang punya tanggal
- [ ] Tidak ada error 500 di halaman kesaksian

---

## ⚠️ Catatan Penting

1. **Timestamps Sekarang Aktif**
   - Setiap create/update kesaksian akan otomatis mengisi `created_at` dan `updated_at`
   
2. **Relasi Kategori**
   - Menggunakan foreign key: `id_kategori_kesaksian`
   - Jika kesaksian tidak punya kategori, tampil `-` bukan error
   
3. **Data Lama**
   - Migration akan mengisi `created_at` untuk data lama dengan NOW()
   - Ini berarti tanggal akan sama dengan saat migration dijalankan, bukan tanggal asli kesaksian dibuat
   - Jika ingin tanggal lebih akurat untuk data lama, perlu adjust manual di database

---

## 🛠️ Troubleshooting

### Masalah: Tanggal masih NULL setelah migration
**Solusi**:
```sql
UPDATE kesaksians 
SET created_at = NOW(), updated_at = NOW() 
WHERE created_at IS NULL;
```

### Masalah: Kategori tidak muncul
**Solusi**:
1. Cek foreign key di database:
   ```sql
   SELECT id_kesaksian, judul, id_kategori_kesaksian FROM kesaksians;
   ```
2. Pastikan `id_kategori_kesaksian` ada dan valid
3. Cek tabel `kategori_kesaksians` punya data

### Masalah: Error "Unknown column 'created_at'"
**Solusi**:
Pastikan tabel `kesaksians` punya kolom `created_at` dan `updated_at`:
```sql
ALTER TABLE kesaksians 
ADD COLUMN created_at TIMESTAMP NULL,
ADD COLUMN updated_at TIMESTAMP NULL;
```

---

**Status**: ✅ Siap untuk deployment
**Last Updated**: 2026-01-01
