-- Script untuk menghapus semua user dan surat kecuali yang ada di seeder

-- 1. Matikan foreign key checks untuk mencegah error constraint
SET FOREIGN_KEY_CHECKS = 0;

-- 2. Simpan ID user yang ada di seeder ke dalam temporary table
CREATE TEMPORARY TABLE temp_users_to_keep AS
SELECT id FROM users WHERE (
    name IN (
        'Admin 1', 'Admin 2', 'Direktur Utama', 'Komisaris Utama', 'Penanggung Jawab',
        'Staff Personalia', 'Staff Keuangan', 'Staff Perpajakan', 
        'Staff Operasional', 'Staff Pengadaan', 'Staff IT'
    ) 
    AND email IN (
        'admin@demo.com', 'admin2@demo.com', 'direktur@demo.com', 
        'komisaris@demo.com', 'pimpinan@demo.com', 'personalia@demo.com', 
        'keuangan@demo.com', 'pajak@demo.com', 'operasional@demo.com', 
        'pengadaan@demo.com', 'it@demo.com'
    )
);

-- 3. Simpan ID surat yang terkait dengan user di seeder
CREATE TEMPORARY TABLE temp_letters_to_keep AS
SELECT DISTINCT id FROM letters WHERE (
    -- Surat dari LetterSeeder
    (
        letter_number LIKE 'SM/2024/09/%' 
        OR 
        letter_number LIKE 'SK/2024/09/%'
    )
    OR
    -- Surat dari StaffLettersSeeder
    created_by IN (SELECT id FROM temp_users_to_keep)
    OR
    assigned_to IN (SELECT id FROM temp_users_to_keep)
);

-- 4. Hapus disposisi yang terkait dengan surat yang akan dihapus
DELETE FROM dispositions WHERE letter_id NOT IN (SELECT id FROM temp_letters_to_keep);

-- 5. Hapus surat-surat selain yang dari seeder
DELETE FROM letters WHERE id NOT IN (SELECT id FROM temp_letters_to_keep);

-- 6. Hapus user selain yang dari seeder
DELETE FROM users WHERE id NOT IN (SELECT id FROM temp_users_to_keep);

-- 7. Jika ada entitas lain yang terkait dengan user atau letter, hapus juga
-- Hapus cache yang mungkin terkait dengan user yang dihapus
DELETE FROM cache WHERE `key` LIKE 'laravel-cache-user%' OR `key` LIKE 'laravel-cache-dashboard%' OR `key` LIKE 'laravel-cache-recent_letters%';

-- 8. Hidupkan kembali foreign key checks
SET FOREIGN_KEY_CHECKS = 1;

-- 9. Tampilkan jumlah data yang tersisa
SELECT 
    (SELECT COUNT(*) FROM users) as total_users_remaining,
    (SELECT COUNT(*) FROM letters) as total_letters_remaining,
    (SELECT COUNT(*) FROM dispositions) as total_dispositions_remaining;