-- Perubahan struktur database untuk sistem surat masuk/keluar baru

-- 1. Kita perlu memastikan bahwa tabel letters memiliki struktur yang benar
-- Struktur saat ini sudah cukup lengkap, namun kita perlu menyesuaikan cara penggunaannya

-- 2. Mungkin kita perlu membuat view baru atau menyesuaikan logika akses
-- Tidak perlu mengubah struktur tabel, karena sistem saat ini sudah mendukung
-- format yang kita butuhkan.

-- Hanya perlu memastikan bahwa pengaturan akses dan tampilan disesuaikan.
-- Kita bisa menambahkan index baru untuk performa:
CREATE INDEX IF NOT EXISTS idx_letters_created_assigned_type_division ON letters (created_by, assigned_to, letter_type, division);
CREATE INDEX IF NOT EXISTS idx_letters_recipient_division ON letters (recipient, division);

-- Jika kita ingin memastikan bahwa surat masuk tidak bisa dibuat manual,
-- kita bisa tambahkan trigger (opsional), tapi sebaiknya logika ini
-- ditangani di level aplikasi.

-- Membuat prosedur untuk menghasilkan nomor surat otomatis
DELIMITER //

CREATE PROCEDURE GenerateLetterNumber(
    IN letter_type_input VARCHAR(10),
    IN user_division VARCHAR(255),
    OUT letter_number_output VARCHAR(255)
)
BEGIN
    DECLARE letter_prefix VARCHAR(10);
    DECLARE current_year VARCHAR(4);
    DECLARE current_month VARCHAR(2);
    DECLARE letter_count INT;
    
    SET current_year = YEAR(CURDATE());
    SET current_month = LPAD(MONTH(CURDATE()), 2, '0');
    
    -- Set prefix based on letter type
    IF letter_type_input = 'outgoing' THEN
        SET letter_prefix = 'SK';
    ELSE
        SET letter_prefix = 'SM';
    END IF;
    
    -- Count letters for this division, type, year and month
    SELECT COUNT(*) + 1 INTO letter_count
    FROM letters
    WHERE letter_type = letter_type_input
      AND division = user_division
      AND YEAR(created_at) = current_year
      AND MONTH(created_at) = current_month;
      
    -- Generate the letter number
    SET letter_number_output = CONCAT(UPPER(user_division), '/', letter_prefix, '/', current_year, '/', current_month, '/', LPAD(letter_count, 4, '0'));
END //

DELIMITER ;

-- Contoh penggunaan:
-- CALL GenerateLetterNumber('outgoing', 'IT', @letter_number);
-- SELECT @letter_number as generated_number;