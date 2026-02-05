-- ============================================================================
-- SCRIPT SQL MANUAL: Menambahkan Foreign Key Constraint ke Tabel Kesaksians
-- ============================================================================
-- Catatan: Script ini sebagai alternatif jika tidak menggunakan Laravel Migration
-- Gunakan dengan hati-hati pada database production
-- ============================================================================

-- Step 1: Pastikan engine tabel InnoDB
ALTER TABLE kesaksians ENGINE = InnoDB;
ALTER TABLE status_kesaksians ENGINE = InnoDB;

-- Step 2: Cek data orphan (untuk informasi)
SELECT 
    k.id_kesaksian, 
    k.id_status_kesaksian,
    k.judul_kesaksian
FROM kesaksians k
LEFT JOIN status_kesaksians s ON k.id_status_kesaksian = s.id_status_kesaksian
WHERE k.id_status_kesaksian IS NOT NULL 
  AND s.id_status_kesaksian IS NULL;

-- Step 3: Set NULL untuk data orphan (AMAN - tidak menghapus record)
UPDATE kesaksians 
SET id_status_kesaksian = NULL 
WHERE id_status_kesaksian IS NOT NULL 
  AND id_status_kesaksian NOT IN (
    SELECT id_status_kesaksian FROM status_kesaksians
  );

-- Step 4: Tambahkan foreign key constraint
ALTER TABLE kesaksians
ADD CONSTRAINT fk_kesaksians_status
FOREIGN KEY (id_status_kesaksian) 
REFERENCES status_kesaksians(id_status_kesaksian)
ON UPDATE CASCADE
ON DELETE SET NULL;

-- Step 5: Verifikasi foreign key berhasil ditambahkan
SHOW CREATE TABLE kesaksians;

-- Step 6: Test query relasi
SELECT 
    k.id_kesaksian,
    k.judul_kesaksian,
    s.nama_status
FROM kesaksians k
LEFT JOIN status_kesaksians s ON k.id_status_kesaksian = s.id_status_kesaksian
LIMIT 10;

-- ============================================================================
-- ROLLBACK (Jika diperlukan - hanya hapus FK, tidak hapus data)
-- ============================================================================
-- ALTER TABLE kesaksians DROP FOREIGN KEY fk_kesaksians_status;
