-- Skema Database untuk Sistem Surat Masuk/Keluar Baru

-- Tabel letters tetap seperti sebelumnya, karena struktur sudah sesuai
-- Hanya logika akses dan nomor surat yang diubah
/*
CREATE TABLE `letters` (
  `id` bigint UNSIGNED NOT NULL,
  `letter_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `letter_type` enum('incoming','outgoing') COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sender` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `recipient` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_received` date DEFAULT NULL,
  `date_sent` date DEFAULT NULL,
  `status` enum('draft','pending','approved','rejected','completed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `priority` enum('low','medium','high','urgent') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'medium',
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint UNSIGNED NOT NULL,
  `assigned_to` bigint UNSIGNED DEFAULT NULL,
  `division` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `attachment_link` text COLLATE utf8mb4_unicode_ci,
  `formal_letter_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `formal_letter_date` date DEFAULT NULL,
  `formal_letter_subject` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `formal_letter_content` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
*/

-- Tambahkan atau perbarui indeks untuk performa berdasarkan sistem baru
-- Indeks untuk mengakses surat masuk (berdasarkan assigned_to)
CREATE INDEX IF NOT EXISTS idx_letters_assigned_to_type ON letters (assigned_to, letter_type);

-- Indeks untuk mengakses surat keluar (berdasarkan created_by)
CREATE INDEX IF NOT EXISTS idx_letters_created_by_type ON letters (created_by, letter_type);

-- Indeks komposit untuk efisiensi pencarian dan filter
CREATE INDEX IF NOT EXISTS idx_letters_type_status_priority ON letters (letter_type, status, priority);

-- Indeks untuk tanggal surat
CREATE INDEX IF NOT EXISTS idx_letters_dates ON letters (date_received, date_sent);

-- Tambahkan indeks untuk kolom pencarian umum
CREATE INDEX IF NOT EXISTS idx_letters_search ON letters (subject, letter_number, sender, recipient);

-- Proses untuk menghasilkan nomor surat otomatis dengan format {DIVISI}/{SK/SM}/{TAHUN}/{BULAN}/{NOMOR}
-- Contoh: IT/SK/2025/11/0001

-- Tabel letters akan menggunakan trigger untuk menghasilkan nomor surat secara otomatis saat surat keluar dibuat
DELIMITER //

-- Trigger untuk menghasilkan nomor surat otomatis sebelum INSERT untuk surat keluar
CREATE TRIGGER generate_outgoing_letter_number
BEFORE INSERT ON letters
FOR EACH ROW
BEGIN
  IF NEW.letter_type = 'outgoing' AND (NEW.letter_number IS NULL OR NEW.letter_number = '') THEN
    -- Generate nomor surat otomatis
    SET @prefix = 'SK';
    SET @year = YEAR(NEW.created_at);
    IF @year IS NULL THEN
      SET @year = YEAR(NOW());
    END IF;
    
    SET @month = LPAD(MONTH(NEW.created_at), 2, '0');
    IF @month IS NULL THEN
      SET @month = LPAD(MONTH(NOW()), 2, '0');
    END IF;
    
    -- Hitung jumlah surat keluar dari divisi ini dalam bulan dan tahun tersebut
    SELECT COUNT(*) + 1 INTO @counter
    FROM letters
    WHERE letter_type = 'outgoing'
      AND division = NEW.division
      AND YEAR(created_at) = @year
      AND MONTH(created_at) = @month;
      
    -- Generate nomor surat
    SET NEW.letter_number = CONCAT(
      UPPER(NEW.division), '/', 
      @prefix, '/', 
      @year, '/', 
      @month, '/', 
      LPAD(@counter, 4, '0')
    );
  END IF;
END //

DELIMITER ;

-- Deskripsi sistem baru:
-- 1. Surat Keluar = surat yang dibuat oleh user, dengan nomor otomatis
-- 2. Surat Masuk = surat yang ditugaskan ke user (assigned_to), bukan untuk membuat baru
-- 3. Akses:
--    - Surat Masuk: user hanya bisa melihat surat yang ditugaskan ke mereka (assigned_to)
--    - Surat Keluar: user hanya bisa melihat surat yang mereka buat (created_by)
-- 4. Nomor surat otomatis untuk surat keluar dengan format: DIVISI/SK/TAHUN/BULAN/NOMOR
-- 5. Surat masuk tetap bisa memiliki nomor surat yang diberikan secara manual atau dari sistem asal