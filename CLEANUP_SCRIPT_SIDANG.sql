-- ===============================================================================
-- DATABASE CLEANUP SQL SCRIPT - PRODUCTION READY
-- ===============================================================================
-- Tujuan: Hapus semua data dummy untuk persiapan SIDANG
-- Database: MySQL / MariaDB
-- Urutan: Aman berdasarkan Foreign Key Constraints
-- Struktur: TIDAK berubah, hanya data yang dihapus
-- ===============================================================================

SET FOREIGN_KEY_CHECKS=0;

-- ============================================================================
-- PHASE 1: Delete all children of KHOTBAHS (8 tabel)
-- ============================================================================
DELETE FROM ayat_referensi_khotbahs WHERE 1=1;
DELETE FROM khotbah_topiks WHERE 1=1;
DELETE FROM bagi_khotbahs WHERE 1=1;
DELETE FROM selesai_khotbahs WHERE 1=1;
DELETE FROM simpan_khotbahs WHERE 1=1;
DELETE FROM suka_khotbahs WHERE 1=1;
DELETE FROM refleksis WHERE 1=1;
DELETE FROM riwayat_validasis WHERE 1=1;

-- ============================================================================
-- PHASE 2: Delete all children of KESAKSIANS (4 tabel)
-- ============================================================================
DELETE FROM bagi_kesaksians WHERE 1=1;
DELETE FROM kesaksian_panduans WHERE 1=1;
DELETE FROM review_kesaksians WHERE 1=1;
DELETE FROM suka_kesaksians WHERE 1=1;

-- ============================================================================
-- PHASE 3: Delete PARENT tables
-- ============================================================================
DELETE FROM khotbahs WHERE 1=1;
DELETE FROM kesaksians WHERE 1=1;

-- ============================================================================
-- PHASE 4: Reset AUTO_INCREMENT ke 1
-- ============================================================================
ALTER TABLE ayat_referensi_khotbahs AUTO_INCREMENT = 1;
ALTER TABLE khotbah_topiks AUTO_INCREMENT = 1;
ALTER TABLE bagi_khotbahs AUTO_INCREMENT = 1;
ALTER TABLE selesai_khotbahs AUTO_INCREMENT = 1;
ALTER TABLE simpan_khotbahs AUTO_INCREMENT = 1;
ALTER TABLE suka_khotbahs AUTO_INCREMENT = 1;
ALTER TABLE refleksis AUTO_INCREMENT = 1;
ALTER TABLE riwayat_validasis AUTO_INCREMENT = 1;
ALTER TABLE bagi_kesaksians AUTO_INCREMENT = 1;
ALTER TABLE kesaksian_panduans AUTO_INCREMENT = 1;
ALTER TABLE review_kesaksians AUTO_INCREMENT = 1;
ALTER TABLE suka_kesaksians AUTO_INCREMENT = 1;
ALTER TABLE khotbahs AUTO_INCREMENT = 1;
ALTER TABLE kesaksians AUTO_INCREMENT = 1;

SET FOREIGN_KEY_CHECKS=1;

-- ============================================================================
-- VERIFICATION QUERIES (Run these to verify cleanup)
-- ============================================================================
-- SELECT COUNT(*) as total_rows_remaining FROM (
--   SELECT COUNT(*) FROM bagi_kesaksians
--   UNION ALL SELECT COUNT(*) FROM bagi_khotbahs
--   UNION ALL SELECT COUNT(*) FROM kesaksians
--   UNION ALL SELECT COUNT(*) FROM kesaksian_panduans
--   UNION ALL SELECT COUNT(*) FROM khotbahs
--   UNION ALL SELECT COUNT(*) FROM refleksis
--   UNION ALL SELECT COUNT(*) FROM review_kesaksians
--   UNION ALL SELECT COUNT(*) FROM riwayat_validasis
--   UNION ALL SELECT COUNT(*) FROM selesai_khotbahs
--   UNION ALL SELECT COUNT(*) FROM simpan_khotbahs
--   UNION ALL SELECT COUNT(*) FROM suka_kesaksians
--   UNION ALL SELECT COUNT(*) FROM suka_khotbahs
--   UNION ALL SELECT COUNT(*) FROM khotbah_topiks
--   UNION ALL SELECT COUNT(*) FROM ayat_referensi_khotbahs
-- ) t;
-- -- Expected result: 0

-- ============================================================================
-- REFERENCE DATA CHECK (Harus tetap ada)
-- ============================================================================
-- SELECT COUNT(*) as users_count FROM users;           -- Expected: 4
-- SELECT COUNT(*) as topik_count FROM topik_khotbahs;  -- Expected: > 0
-- SELECT COUNT(*) as status_khotbah_count FROM status_khotbahs;     -- Expected: 5
-- SELECT COUNT(*) as status_kesaksian_count FROM status_kesaksians;  -- Expected: > 0
-- SELECT COUNT(*) as ayat_count FROM ayat_referensis;  -- Expected: > 0
