-- ========================================
-- RESET DATABASE UNTUK FINALISASI SISTEM
-- Hapus semua dummy data & reset AUTO_INCREMENT
-- ========================================

SET FOREIGN_KEY_CHECKS = 0;

-- 1. HAPUS DATA dari tabel-tabel yang ditentukan
DELETE FROM bagi_kesaksians;
DELETE FROM bagi_khotbahs;
DELETE FROM kesaksian_panduans;
DELETE FROM kesaksians;
DELETE FROM refleksis;
DELETE FROM review_kesaksians;
DELETE FROM riwayat_validasis;
DELETE FROM selesai_khotbahs;
DELETE FROM simpan_khotbahs;
DELETE FROM suka_kesaksians;
DELETE FROM suka_khotbahs;
DELETE FROM ayat_referensi_khotbahs;
DELETE FROM khotbah_topiks;
DELETE FROM khotbahs;
DELETE FROM users;

-- 2. RESET AUTO_INCREMENT ke 1
ALTER TABLE bagi_kesaksians AUTO_INCREMENT = 1;
ALTER TABLE bagi_khotbahs AUTO_INCREMENT = 1;
ALTER TABLE kesaksian_panduans AUTO_INCREMENT = 1;
ALTER TABLE kesaksians AUTO_INCREMENT = 1;
ALTER TABLE refleksis AUTO_INCREMENT = 1;
ALTER TABLE review_kesaksians AUTO_INCREMENT = 1;
ALTER TABLE riwayat_validasis AUTO_INCREMENT = 1;
ALTER TABLE selesai_khotbahs AUTO_INCREMENT = 1;
ALTER TABLE simpan_khotbahs AUTO_INCREMENT = 1;
ALTER TABLE suka_kesaksians AUTO_INCREMENT = 1;
ALTER TABLE suka_khotbahs AUTO_INCREMENT = 1;
ALTER TABLE ayat_referensi_khotbahs AUTO_INCREMENT = 1;
ALTER TABLE khotbah_topiks AUTO_INCREMENT = 1;
ALTER TABLE khotbahs AUTO_INCREMENT = 1;
ALTER TABLE users AUTO_INCREMENT = 1;

-- 3. INSERT USERS BARU (4 users: 2 admin, 2 gembala)
INSERT INTO users 
    (id_user, nama, email, no_telp, username, password, role, is_verified, verified_at, tanggal_join, created_at, updated_at)
VALUES
    (
        1,
        'Marshinta',
        'marshinta@mail.com',
        '081123456789',
        'marshinta',
        '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- password: admin
        'admin',
        1,
        NOW(),
        NOW(),
        NOW(),
        NOW()
    ),
    (
        2,
        'Lady Gracia',
        'lady.gracia@mail.com',
        '081234567890',
        'ladygracia',
        '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- password: admin
        'admin',
        1,
        NOW(),
        NOW(),
        NOW(),
        NOW()
    ),
    (
        3,
        'Rony Yosefh',
        'rony.yosefh@mail.com',
        '081345678901',
        'rony',
        '$2y$12$sLxfN8RqXFdXkONcKxBiYOxmkU9p.bMCFk1PgzPvCFBWLhThCxqTy', -- password: gembala
        'gembala',
        1,
        NOW(),
        NOW(),
        NOW(),
        NOW()
    ),
    (
        4,
        'Widianata Ng',
        'widianata@mail.com',
        '081456789123',
        'widianata',
        '$2y$12$sLxfN8RqXFdXkONcKxBiYOxmkU9p.bMCFk1PgzPvCFBWLhThCxqTy', -- password: gembala
        'gembala',
        1,
        NOW(),
        NOW(),
        NOW(),
        NOW()
    );

SET FOREIGN_KEY_CHECKS = 1;

-- ========================================
-- SELESAI! Database sudah bersih dan siap
-- ========================================
