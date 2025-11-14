-- SQL Schema untuk tabel companies dengan perubahan terbaru

-- Menambahkan kolom-kolom yang diperlukan untuk fitur dokumen dan media perusahaan
ALTER TABLE `companies` 
ADD COLUMN `header_image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
ADD COLUMN `letterhead_layout` text COLLATE utf8mb4_unicode_ci,
ADD COLUMN `formal_letter_layout` text COLLATE utf8mb4_unicode_ci,
ADD COLUMN `footer_info` text COLLATE utf8mb4_unicode_ci;

-- Pastikan juga bahwa kolom-kolom berikut sudah ada di tabel companies
-- Kolom yang seharusnya sudah ada dari migrasi sebelumnya:
-- `id`, `name`, `email`, `phone`, `address`, `logo_path`, `signature_path`, `stamp_path`, `is_active`, `created_at`, `updated_at`

-- Contoh struktur lengkap tabel companies (jika tabel dibuat dari awal):
/*
CREATE TABLE `companies` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `logo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `signature_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stamp_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `header_image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `letterhead_layout` text COLLATE utf8mb4_unicode_ci,
  `formal_letter_layout` text COLLATE utf8mb4_unicode_ci,
  `footer_info` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
*/

-- Menambahkan atau memperbarui indeks jika diperlukan
-- ALTER TABLE `companies` ADD INDEX `idx_companies_active` (`is_active`);

-- Pastikan AUTO_INCREMENT diatur dengan benar jika tabel sudah memiliki data
ALTER TABLE `companies` MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;