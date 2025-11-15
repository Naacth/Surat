-- Perbaikan path gambar di tabel companies (jika ada path yang salah format)
-- Misalnya jika sebelumnya path disimpan dengan format yang berbeda

-- 1. Lihat data perusahaan saat ini
SELECT id, name, logo_path, signature_path, stamp_path, header_image_path FROM companies;

-- 2. Perbaiki path jika mengandung path yang tidak seharusnya
-- Contoh: jika path disimpan dengan awalan yang tidak seharusnya
UPDATE companies 
SET 
    logo_path = TRIM(LEADING 'public/' FROM logo_path),
    signature_path = TRIM(LEADING 'public/' FROM signature_path),
    stamp_path = TRIM(LEADING 'public/' FROM stamp_path),
    header_image_path = TRIM(LEADING 'public/' FROM header_image_path)
WHERE 
    logo_path LIKE 'public/%' 
    OR signature_path LIKE 'public/%' 
    OR stamp_path LIKE 'public/%'
    OR header_image_path LIKE 'public/%';

-- 3. Atau jika path disimpan dengan awalan storage/app/public/
UPDATE companies 
SET 
    logo_path = TRIM(LEADING 'storage/app/public/' FROM logo_path),
    signature_path = TRIM(LEADING 'storage/app/public/' FROM signature_path),
    stamp_path = TRIM(LEADING 'storage/app/public/' FROM stamp_path),
    header_image_path = TRIM(LEADING 'storage/app/public/' FROM header_image_path)
WHERE 
    logo_path LIKE 'storage/app/public/%' 
    OR signature_path LIKE 'storage/app/public/%' 
    OR stamp_path LIKE 'storage/app/public/%'
    OR header_image_path LIKE 'storage/app/public/%';

-- Untuk tabel users (jika ada avatar_path)
UPDATE users 
SET avatar_path = TRIM(LEADING 'public/' FROM avatar_path)
WHERE avatar_path LIKE 'public/%';

UPDATE users 
SET avatar_path = TRIM(LEADING 'storage/app/public/' FROM avatar_path)
WHERE avatar_path LIKE 'storage/app/public/%';

-- Untuk tabel letters (file_path)
UPDATE letters 
SET file_path = TRIM(LEADING 'public/' FROM file_path)
WHERE file_path LIKE 'public/%';

UPDATE letters 
SET file_path = TRIM(LEADING 'storage/app/public/' FROM file_path)
WHERE file_path LIKE 'storage/app/public/%';