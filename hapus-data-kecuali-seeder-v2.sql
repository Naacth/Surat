-- Script untuk menghapus semua user dan surat kecuali yang ada di seeder
-- Versi yang lebih akurat

-- 1. Matikan foreign key checks untuk mencegah error constraint
SET FOREIGN_KEY_CHECKS = 0;

-- 2. Buat temporary table untuk menyimpan ID user yang harus dipertahankan
DROP TEMPORARY TABLE IF EXISTS temp_users_to_keep;
CREATE TEMPORARY TABLE temp_users_to_keep (
    id INT PRIMARY KEY
);

-- Masukkan user yang harus dipertahankan (berdasarkan data dari UserSeeder)
INSERT INTO temp_users_to_keep (id) 
SELECT id FROM users WHERE 
    (name = 'Admin 1' AND email = 'admin@demo.com') OR
    (name = 'Admin 2' AND email = 'admin2@demo.com') OR
    (name = 'Direktur Utama' AND email = 'direktur@demo.com') OR
    (name = 'Komisaris Utama' AND email = 'komisaris@demo.com') OR
    (name = 'Penanggung Jawab' AND email = 'pimpinan@demo.com') OR
    (name = 'Staff Personalia' AND email = 'personalia@demo.com') OR
    (name = 'Staff Keuangan' AND email = 'keuangan@demo.com') OR
    (name = 'Staff Perpajakan' AND email = 'pajak@demo.com') OR
    (name = 'Staff Operasional' AND email = 'operasional@demo.com') OR
    (name = 'Staff Pengadaan' AND email = 'pengadaan@demo.com') OR
    (name = 'Staff IT' AND email = 'it@demo.com');

-- 3. Buat temporary table untuk menyimpan ID surat yang harus dipertahankan
DROP TEMPORARY TABLE IF EXISTS temp_letters_to_keep;
CREATE TEMPORARY TABLE temp_letters_to_keep (
    id INT PRIMARY KEY
);

-- Masukkan surat-surat yang harus dipertahankan
-- Ini mencakup surat dari LetterSeeder (dengan nomor surat spesifik) dan dari StaffLettersSeeder (dibuat/terkait dengan user seeder)
INSERT INTO temp_letters_to_keep (id)
SELECT id FROM letters WHERE 
    -- Surat dari LetterSeeder (nomor surat dengan format spesifik)
    letter_number LIKE 'SM/2024/09/%' OR
    letter_number LIKE 'SK/2024/09/%' OR
    -- Surat dari StaffLettersSeeder (terkait dengan user dari seeder)
    created_by IN (SELECT id FROM temp_users_to_keep) OR
    assigned_to IN (SELECT id FROM temp_users_to_keep);

-- 4. Buat temporary table untuk menyimpan ID disposisi yang harus dipertahankan
DROP TEMPORARY TABLE IF EXISTS temp_dispositions_to_keep;
CREATE TEMPORARY TABLE temp_dispositions_to_keep (
    id INT PRIMARY KEY
);

-- Masukkan disposisi yang terkait dengan surat yang akan dipertahankan
INSERT INTO temp_dispositions_to_keep (id)
SELECT id FROM dispositions WHERE letter_id IN (SELECT id FROM temp_letters_to_keep);

-- 5. Hapus disposisi selain yang terkait dengan surat dari seeder
DELETE FROM dispositions WHERE id NOT IN (SELECT id FROM temp_dispositions_to_keep);

-- 6. Hapus surat selain yang dari seeder
DELETE FROM letters WHERE id NOT IN (SELECT id FROM temp_letters_to_keep);

-- 7. Hapus user selain yang dari seeder
DELETE FROM users WHERE id NOT IN (SELECT id FROM temp_users_to_keep);

-- 8. Hapus entitas lain yang mungkin terkait dengan user/surat yang dihapus
-- Sesuaikan dengan tabel-tabel yang ada di database Anda

-- 9. Hidupkan kembali foreign key checks
SET FOREIGN_KEY_CHECKS = 1;

-- 10. Tampilkan jumlah data yang tersisa
SELECT 
    (SELECT COUNT(*) FROM users) as total_users_remaining,
    (SELECT COUNT(*) FROM letters) as total_letters_remaining,
    (SELECT COUNT(*) FROM dispositions) as total_dispositions_remaining;

-- 11. Tampilkan user yang dipertahankan
SELECT id, name, email, role, division FROM users;

-- 12. Tampilkan surat yang dipertahankan
SELECT id, letter_number, letter_type, subject, created_by, assigned_to FROM letters LIMIT 20;