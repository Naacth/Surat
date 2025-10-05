-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 05 Okt 2025 pada 04.27
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `test`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `entity_type` varchar(255) DEFAULT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `changes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`changes`)),
  `ip` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `changes`, `ip`, `user_agent`, `created_at`, `updated_at`) VALUES
(1, 3, 'pendaftaran.approve', 'App\\Models\\Pendaftaran', 5, '{\"kaderisasi\":\"MAPABA\",\"catatan_admin\":null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-17 07:42:58', '2025-09-17 07:42:58'),
(2, 3, 'kegiatan.delete', 'App\\Models\\Kegiatan', 3, '{\"attributes\":{\"id\":3,\"judul\":\"Bakti Sosial \\\"Peduli Lingkungan\\\"\",\"deskripsi\":\"Kegiatan bakti sosial untuk menjaga dan melestarikan lingkungan sekitar.\",\"konten\":\"Kegiatan ini bertujuan untuk meningkatkan kesadaran masyarakat tentang pentingnya menjaga lingkungan. Kami akan melakukan penanaman pohon, pembersihan sungai, dan edukasi lingkungan.\",\"gambar\":null,\"tanggal_mulai\":\"2025-10-05\",\"tanggal_selesai\":\"2025-10-05\",\"lokasi\":\"Kampung Nelayan, Tangerang\",\"status\":\"published\",\"slug\":\"bakti-sosial-peduli-lingkungan\",\"created_at\":\"2025-09-14 15:51:02\",\"updated_at\":\"2025-09-14 15:51:02\"}}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-17 07:43:42', '2025-09-17 07:43:42'),
(3, 3, 'struktur.create', 'App\\Models\\Struktur', 7, '{\"attributes\":{\"nama\":\"alfajri\",\"jabatan\":\"TIM IT\",\"bio\":\"bolee\",\"email\":\"alfajrishodiqahmadraihan@gmail.com\",\"telepon\":\"+62 21 1234 5678\",\"urutan\":\"1\",\"is_active\":false,\"updated_at\":\"2025-09-17 15:04:48\",\"created_at\":\"2025-09-17 15:04:48\",\"id\":7}}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-17 08:04:48', '2025-09-17 08:04:48'),
(4, 3, 'struktur.update', 'App\\Models\\Struktur', 7, '{\"before\":{\"id\":7,\"nama\":\"alfajri\",\"jabatan\":\"TIM IT\",\"foto\":null,\"bio\":\"bolee\",\"email\":\"alfajrishodiqahmadraihan@gmail.com\",\"telepon\":\"+62 21 1234 5678\",\"urutan\":1,\"is_active\":false,\"created_at\":\"2025-09-17T15:04:48.000000Z\",\"updated_at\":\"2025-09-17T15:04:48.000000Z\"},\"after\":{\"id\":7,\"nama\":\"alfajri\",\"jabatan\":\"TIM IT\",\"foto\":null,\"bio\":\"bolee\",\"email\":\"alfajrishodiqahmadraihan@gmail.com\",\"telepon\":\"089636054143\",\"urutan\":\"8\",\"is_active\":true,\"created_at\":\"2025-09-17 15:04:48\",\"updated_at\":\"2025-09-17 15:07:07\"}}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-17 08:07:07', '2025-09-17 08:07:07'),
(5, 3, 'struktur.update', 'App\\Models\\Struktur', 7, '{\"before\":{\"id\":7,\"nama\":\"alfajri\",\"jabatan\":\"TIM IT\",\"foto\":null,\"bio\":\"bolee\",\"email\":\"alfajrishodiqahmadraihan@gmail.com\",\"telepon\":\"089636054143\",\"urutan\":8,\"is_active\":true,\"created_at\":\"2025-09-17T15:04:48.000000Z\",\"updated_at\":\"2025-09-17T15:07:07.000000Z\"},\"after\":{\"id\":7,\"nama\":\"alfajri\",\"jabatan\":\"TIM IT\",\"foto\":null,\"bio\":\"bolee\",\"email\":\"alfajrishodiqahmadraihan@gmail.com\",\"telepon\":\"089636054143\",\"urutan\":\"6\",\"is_active\":true,\"created_at\":\"2025-09-17 15:04:48\",\"updated_at\":\"2025-09-17 15:07:27\"}}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-17 08:07:27', '2025-09-17 08:07:27'),
(6, 3, 'kegiatan.create', 'App\\Models\\Kegiatan', 4, '{\"attributes\":{\"judul\":\"SEMINAR BEBAS\",\"deskripsi\":\"hiya\",\"konten\":\"hiya\",\"tanggal_mulai\":\"2025-09-25 00:00:00\",\"tanggal_selesai\":\"2025-09-25 00:00:00\",\"lokasi\":\"PT YAkult\",\"status\":\"published\",\"slug\":\"seminar-bebas\",\"updated_at\":\"2025-09-17 15:09:47\",\"created_at\":\"2025-09-17 15:09:47\",\"id\":4}}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-17 08:09:47', '2025-09-17 08:09:47'),
(7, 3, 'kegiatan.create', 'App\\Models\\Kegiatan', 5, '{\"attributes\":{\"judul\":\"SEMINAR ALAT VITAL\",\"deskripsi\":\"JUY\",\"konten\":\"YUJ\",\"tanggal_mulai\":\"2025-09-29 00:00:00\",\"tanggal_selesai\":\"2025-09-29 00:00:00\",\"lokasi\":\"PT YAkult\",\"status\":\"published\",\"slug\":\"seminar-alat-vital\",\"updated_at\":\"2025-09-17 15:10:43\",\"created_at\":\"2025-09-17 15:10:43\",\"id\":5}}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-17 08:10:43', '2025-09-17 08:10:43'),
(8, 3, 'pendaftaran.reject', 'App\\Models\\Pendaftaran', 5, '{\"catatan_admin\":null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-17 08:11:38', '2025-09-17 08:11:38'),
(9, 3, 'pendaftaran.reject', 'App\\Models\\Pendaftaran', 5, '{\"catatan_admin\":null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-17 08:11:44', '2025-09-17 08:11:44'),
(10, 3, 'pendaftaran.approve', 'App\\Models\\Pendaftaran', 6, '{\"kaderisasi\":\"MAPABA\",\"catatan_admin\":null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 08:47:43', '2025-09-18 08:47:43'),
(11, 3, 'pendaftaran.approve', 'App\\Models\\Pendaftaran', 6, '{\"kaderisasi\":\"PKD\",\"catatan_admin\":null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 09:00:10', '2025-09-18 09:00:10'),
(12, 3, 'pendaftaran.update', 'App\\Models\\Pendaftaran', 1, '{\"before\":{\"id\":1,\"nama_lengkap\":\"mamat\",\"email\":\"mamayruyah@gmail.com\",\"telepon\":\"089766654554\",\"tempat_lahir\":\"tangerang\",\"tanggal_lahir\":\"2025-09-14T00:00:00.000000Z\",\"alamat\":\"kankankan\",\"pekerjaan\":\"maba\",\"pendidikan_terakhir\":\"SMA\\/SMK\",\"asal_universitas\":null,\"program_studi\":null,\"motivasi\":\"adalah\",\"pengalaman_organisasi\":null,\"foto\":null,\"cv\":null,\"status\":\"approved\",\"kaderisasi\":\"PKL\",\"catatan_admin\":null,\"created_at\":\"2025-09-14T15:59:54.000000Z\",\"updated_at\":\"2025-09-15T13:53:15.000000Z\"},\"after\":{\"id\":1,\"nama_lengkap\":\"mamat\",\"email\":\"mamayruyah@gmail.com\",\"telepon\":\"089766654554\",\"tempat_lahir\":\"tangerang\",\"tanggal_lahir\":\"2025-09-14 00:00:00\",\"alamat\":\"kankankan\",\"pekerjaan\":\"maba\",\"pendidikan_terakhir\":\"SMA\\/SMK\",\"asal_universitas\":null,\"program_studi\":null,\"motivasi\":\"adalah\",\"pengalaman_organisasi\":null,\"foto\":null,\"cv\":null,\"status\":\"approved\",\"kaderisasi\":\"PKL\",\"catatan_admin\":null,\"created_at\":\"2025-09-14 15:59:54\",\"updated_at\":\"2025-09-15 13:53:15\"}}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-19 10:03:28', '2025-09-19 10:03:28'),
(13, 3, 'struktur.update', 'App\\Models\\Struktur', 1, '{\"before\":{\"id\":1,\"nama\":\"Ahmad Fauzi\",\"jabatan\":\"Ketua Umum\",\"foto\":null,\"bio\":\"Mahasiswa Teknik Informatika Universitas Terbuka\",\"email\":\"ahmad@pcmii-tangerang.org\",\"telepon\":\"081234567890\",\"urutan\":1,\"is_active\":true,\"created_at\":\"2025-09-14T15:51:02.000000Z\",\"updated_at\":\"2025-09-14T15:51:02.000000Z\"},\"after\":{\"id\":1,\"nama\":\"Ahmad Fauzi\",\"jabatan\":\"Mabincab\",\"foto\":null,\"bio\":\"Mahasiswa Teknik Informatika Universitas Terbuka\",\"email\":\"ahmad@pcmii-tangerang.org\",\"telepon\":\"081234567890\",\"urutan\":\"1\",\"is_active\":true,\"created_at\":\"2025-09-14 15:51:02\",\"updated_at\":\"2025-09-25 14:11:59\"}}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-25 07:11:59', '2025-09-25 07:11:59'),
(14, 3, 'kegiatan.update', 'App\\Models\\Kegiatan', 1, '{\"before\":{\"id\":1,\"judul\":\"Seminar Nasional \\\"Peran Mahasiswa dalam Pembangunan Digital\\\"\",\"deskripsi\":\"Seminar yang membahas peran mahasiswa dalam era digital dan transformasi teknologi.\",\"konten\":\"Seminar ini akan menghadirkan pembicara-pembicara yang kompeten di bidang teknologi dan pendidikan. Acara ini bertujuan untuk meningkatkan kesadaran mahasiswa tentang pentingnya adaptasi teknologi dalam pembangunan bangsa.\",\"gambar\":null,\"tanggal_mulai\":\"2025-09-21T00:00:00.000000Z\",\"tanggal_selesai\":\"2025-09-21T00:00:00.000000Z\",\"lokasi\":\"Aula Universitas Terbuka, Tangerang\",\"status\":\"published\",\"slug\":\"seminar-nasional-peran-mahasiswa-dalam-pembangunan-digital\",\"created_at\":\"2025-09-14T15:51:02.000000Z\",\"updated_at\":\"2025-09-14T15:51:02.000000Z\"},\"after\":{\"id\":1,\"judul\":\"Seminar Nasional \\\"Peran Mahasiswa dalam Pembangunan Digital\\\"\",\"deskripsi\":\"Seminar yang membahas peran mahasiswa dalam era digital dan transformasi teknologi.\",\"konten\":\"Seminar ini akan menghadirkan pembicara-pembicara yang kompeten di bidang teknologi dan pendidikan. Acara ini bertujuan untuk meningkatkan kesadaran mahasiswa tentang pentingnya adaptasi teknologi dalam pembangunan bangsa.\",\"gambar\":\"kegiatan\\/0cT93N3yuUHVMzaUQPAT1ZKJrPpBqqJpHgGNs1rQ.jpg\",\"tanggal_mulai\":\"2025-09-21 00:00:00\",\"tanggal_selesai\":\"2025-09-21 00:00:00\",\"lokasi\":\"Aula Universitas Terbuka, Tangerang\",\"status\":\"published\",\"slug\":\"seminar-nasional-peran-mahasiswa-dalam-pembangunan-digital\",\"created_at\":\"2025-09-14 15:51:02\",\"updated_at\":\"2025-09-25 14:13:02\"}}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-25 07:13:02', '2025-09-25 07:13:02'),
(15, 3, 'kegiatan.update', 'App\\Models\\Kegiatan', 5, '{\"before\":{\"id\":5,\"judul\":\"SEMINAR ALAT VITAL\",\"deskripsi\":\"JUY\",\"konten\":\"YUJ\",\"gambar\":null,\"tanggal_mulai\":\"2025-09-29T00:00:00.000000Z\",\"tanggal_selesai\":\"2025-09-29T00:00:00.000000Z\",\"lokasi\":\"PT YAkult\",\"status\":\"published\",\"slug\":\"seminar-alat-vital\",\"created_at\":\"2025-09-17T15:10:43.000000Z\",\"updated_at\":\"2025-09-17T15:10:43.000000Z\"},\"after\":{\"id\":5,\"judul\":\"\\\"Mahasiswa Keberanian\\\"\",\"deskripsi\":\"JUY\",\"konten\":\"YUJ\",\"gambar\":\"kegiatan\\/Smptu1b7QcnpsxWz9h0z2UPvwuhW5lQrs1mZYnWm.jpg\",\"tanggal_mulai\":\"2025-09-29 00:00:00\",\"tanggal_selesai\":\"2025-09-29 00:00:00\",\"lokasi\":\"PT YAkult\",\"status\":\"published\",\"slug\":\"mahasiswa-keberanian\",\"created_at\":\"2025-09-17 15:10:43\",\"updated_at\":\"2025-09-25 14:14:37\"}}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-25 07:14:37', '2025-09-25 07:14:37'),
(16, 3, 'struktur.update', 'App\\Models\\Struktur', 1, '{\"before\":{\"id\":1,\"nama\":\"Ahmad Fauzi\",\"jabatan\":\"Mabincab\",\"foto\":null,\"bio\":\"Mahasiswa Teknik Informatika Universitas Terbuka\",\"email\":\"ahmad@pcmii-tangerang.org\",\"telepon\":\"081234567890\",\"urutan\":1,\"is_active\":true,\"created_at\":\"2025-09-14T15:51:02.000000Z\",\"updated_at\":\"2025-09-25T14:11:59.000000Z\"},\"after\":{\"id\":1,\"nama\":\"Ahmad Fauzi\",\"jabatan\":\"Mabincab\",\"foto\":\"struktur\\/rpD98lLl1wZ5ePWLYpIKieMCKDQUtkLirehNWXjn.png\",\"bio\":\"Mahasiswa Teknik Informatika Universitas Terbuka\",\"email\":\"ahmad@pcmii-tangerang.org\",\"telepon\":\"081234567890\",\"urutan\":\"1\",\"is_active\":true,\"created_at\":\"2025-09-14 15:51:02\",\"updated_at\":\"2025-09-25 14:16:34\"}}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-25 07:16:34', '2025-09-25 07:16:34'),
(17, 3, 'struktur.delete', 'App\\Models\\Struktur', 1, '{\"attributes\":{\"id\":1,\"nama\":\"Ahmad Fauzi\",\"jabatan\":\"Mabincab\",\"foto\":\"struktur\\/rpD98lLl1wZ5ePWLYpIKieMCKDQUtkLirehNWXjn.png\",\"bio\":\"Mahasiswa Teknik Informatika Universitas Terbuka\",\"email\":\"ahmad@pcmii-tangerang.org\",\"telepon\":\"081234567890\",\"urutan\":1,\"is_active\":1,\"created_at\":\"2025-09-14 15:51:02\",\"updated_at\":\"2025-09-25 14:16:34\"}}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 00:57:06', '2025-09-26 00:57:06'),
(18, 3, 'profile.update', 'App\\Models\\Profile', 1, '{\"before\":{\"id\":1,\"nama_organisasi\":\"PC PMII Kabupaten Tangerang\",\"deskripsi\":\"Membangun generasi yang berkarakter, berwawasan, dan berdaya saing untuk kemajuan bangsa Indonesia.\",\"visi\":\"Menjadi organisasi mahasiswa terdepan dalam membangun karakter bangsa yang berakhlak mulia, berwawasan luas, dan berdaya saing global.\",\"misi\":\"1. Membangun karakter mahasiswa yang berakhlak mulia dan berwawasan luas\\r\\n2. Mengembangkan potensi mahasiswa melalui berbagai program dan kegiatan\\r\\n3. Menjalin kerjasama dengan berbagai pihak untuk kemajuan organisasi\\r\\n4. Berperan aktif dalam pembangunan bangsa dan negara\\r\\n5. Menjadi wadah pengembangan diri dan kontribusi sosial\",\"sejarah\":\"PC PMII Kabupaten Tangerang didirikan pada tahun 1960 dengan semangat perjuangan untuk membangun generasi muda yang berkualitas dan berkarakter. Sejak berdiri, organisasi ini telah berperan aktif dalam berbagai kegiatan kemahasiswaan dan pengabdian masyarakat.\",\"alamat\":\"Jl. Raya Serpong No. 123, Kabupaten Tangerang, Banten 15310\",\"telepon\":\"+62 21 1234 5678\",\"email\":\"info@pcmii-tangerang.org\",\"website\":\"https:\\/\\/pcmii-tangerang.org\",\"logo\":\"profile\\/LzFYZ3pnqly126LbFOXWJqGFb0O6rBYbODMO4ukF.png\",\"hero_image\":\"profile\\/Hfzu3UNfO4DrCiY9m64AwMwWsbLPlIvmg6GSmNDY.jpg\",\"tentang_kami\":\"PC PMII Kabupaten Tangerang adalah organisasi mahasiswa yang berkomitmen untuk membangun generasi muda yang berkualitas, berkarakter, dan berdaya saing. Kami percaya bahwa mahasiswa memiliki peran penting dalam pembangunan bangsa dan negara. Melalui berbagai program dan kegiatan, kami berusaha untuk mengembangkan potensi mahasiswa dan membentuk karakter yang kuat.\",\"created_at\":\"2025-09-14T15:49:51.000000Z\",\"updated_at\":\"2025-09-15T14:55:39.000000Z\"},\"after\":{\"id\":1,\"nama_organisasi\":\"PC PMII Kabupaten Tangerang\",\"deskripsi\":\"Membangun generasi yang berkarakter, berwawasan, dan berdaya saing untuk kemajuan bangsa Indonesia.\",\"visi\":\"Menjadi organisasi mahasiswa terdepan dalam membangun karakter bangsa yang berakhlak mulia, berwawasan luas, dan berdaya saing global.\",\"misi\":\"1. Membangun karakter mahasiswa yang berakhlak mulia dan berwawasan luas\\r\\n2. Mengembangkan potensi mahasiswa melalui berbagai program dan kegiatan\\r\\n3. Menjalin kerjasama dengan berbagai pihak untuk kemajuan organisasi\\r\\n4. Berperan aktif dalam pembangunan bangsa dan negara\\r\\n5. Menjadi wadah pengembangan diri dan kontribusi sosial\",\"sejarah\":\"PC PMII Kabupaten Tangerang didirikan pada tahun 1960 dengan semangat perjuangan untuk membangun generasi muda yang berkualitas dan berkarakter. Sejak berdiri, organisasi ini telah berperan aktif dalam berbagai kegiatan kemahasiswaan dan pengabdian masyarakat.\",\"alamat\":\"Jl. Heliconia 5, Kadu Agung, Kec. Tigaraksa, Kabupaten Tangerang, 15720\",\"telepon\":\"+62 21 1234 5678\",\"email\":\"info@pcmii-tangerang.org\",\"website\":\"https:\\/\\/pcmii-tangerang.org\",\"logo\":\"profile\\/LzFYZ3pnqly126LbFOXWJqGFb0O6rBYbODMO4ukF.png\",\"hero_image\":\"profile\\/Hfzu3UNfO4DrCiY9m64AwMwWsbLPlIvmg6GSmNDY.jpg\",\"tentang_kami\":\"PC PMII Kabupaten Tangerang adalah organisasi mahasiswa yang berkomitmen untuk membangun generasi muda yang berkualitas, berkarakter, dan berdaya saing. Kami percaya bahwa mahasiswa memiliki peran penting dalam pembangunan bangsa dan negara. Melalui berbagai program dan kegiatan, kami berusaha untuk mengembangkan potensi mahasiswa dan membentuk karakter yang kuat.\",\"created_at\":\"2025-09-14 15:49:51\",\"updated_at\":\"2025-09-26 08:08:13\"}}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 01:08:13', '2025-09-26 01:08:13'),
(19, 3, 'kegiatan.delete', 'App\\Models\\Kegiatan', 5, '{\"attributes\":{\"id\":5,\"judul\":\"\\\"Mahasiswa Keberanian\\\"\",\"deskripsi\":\"JUY\",\"konten\":\"YUJ\",\"gambar\":\"kegiatan\\/Smptu1b7QcnpsxWz9h0z2UPvwuhW5lQrs1mZYnWm.jpg\",\"tanggal_mulai\":\"2025-09-29\",\"tanggal_selesai\":\"2025-09-29\",\"lokasi\":\"PT YAkult\",\"status\":\"published\",\"slug\":\"mahasiswa-keberanian\",\"created_at\":\"2025-09-17 15:10:43\",\"updated_at\":\"2025-09-25 14:14:37\"}}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 01:46:58', '2025-09-26 01:46:58'),
(20, 3, 'pendaftaran.approve', 'App\\Models\\Pendaftaran', 9, '{\"kaderisasi\":\"MAPABA\",\"catatan_admin\":null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 10:22:43', '2025-09-26 10:22:43'),
(21, 3, 'pendaftaran.approve', 'App\\Models\\Pendaftaran', 9, '{\"kaderisasi\":\"MAPABA\",\"catatan_admin\":null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 10:23:02', '2025-09-26 10:23:02'),
(22, 3, 'pendaftaran.reject', 'App\\Models\\Pendaftaran', 8, '{\"catatan_admin\":null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 10:23:13', '2025-09-26 10:23:13'),
(23, 3, 'profile.update', 'App\\Models\\Profile', 1, '{\"before\":{\"id\":1,\"nama_organisasi\":\"PC PMII Kabupaten Tangerang\",\"deskripsi\":\"Membangun generasi yang berkarakter, berwawasan, dan berdaya saing untuk kemajuan bangsa Indonesia.\",\"visi\":\"Menjadi organisasi mahasiswa terdepan dalam membangun karakter bangsa yang berakhlak mulia, berwawasan luas, dan berdaya saing global.\",\"misi\":\"1. Membangun karakter mahasiswa yang berakhlak mulia dan berwawasan luas\\r\\n2. Mengembangkan potensi mahasiswa melalui berbagai program dan kegiatan\\r\\n3. Menjalin kerjasama dengan berbagai pihak untuk kemajuan organisasi\\r\\n4. Berperan aktif dalam pembangunan bangsa dan negara\\r\\n5. Menjadi wadah pengembangan diri dan kontribusi sosial\",\"sejarah\":\"PC PMII Kabupaten Tangerang didirikan pada tahun 1960 dengan semangat perjuangan untuk membangun generasi muda yang berkualitas dan berkarakter. Sejak berdiri, organisasi ini telah berperan aktif dalam berbagai kegiatan kemahasiswaan dan pengabdian masyarakat.\",\"alamat\":\"Jl. Heliconia 5, Kadu Agung, Kec. Tigaraksa, Kabupaten Tangerang, 15720\",\"telepon\":\"+62 21 1234 5678\",\"email\":\"info@pcmii-tangerang.org\",\"website\":\"https:\\/\\/pcmii-tangerang.org\",\"logo\":\"profile\\/LzFYZ3pnqly126LbFOXWJqGFb0O6rBYbODMO4ukF.png\",\"hero_image\":\"profile\\/Hfzu3UNfO4DrCiY9m64AwMwWsbLPlIvmg6GSmNDY.jpg\",\"tentang_kami\":\"PC PMII Kabupaten Tangerang adalah organisasi mahasiswa yang berkomitmen untuk membangun generasi muda yang berkualitas, berkarakter, dan berdaya saing. Kami percaya bahwa mahasiswa memiliki peran penting dalam pembangunan bangsa dan negara. Melalui berbagai program dan kegiatan, kami berusaha untuk mengembangkan potensi mahasiswa dan membentuk karakter yang kuat.\",\"created_at\":\"2025-09-14T15:49:51.000000Z\",\"updated_at\":\"2025-09-26T08:08:13.000000Z\"},\"after\":{\"id\":1,\"nama_organisasi\":\"PC PMII Kabupaten Tangerang\",\"deskripsi\":\"Membangun generasi yang berkarakter, berwawasan, dan berdaya saing untuk kemajuan bangsa Indonesia.\",\"visi\":\"Menjadi organisasi mahasiswa terdepan dalam membangun karakter bangsa yang berakhlak mulia, berwawasan luas, dan berdaya saing global.\",\"misi\":\"1. Membangun karakter mahasiswa yang berakhlak mulia dan berwawasan luas\\r\\n2. Mengembangkan potensi mahasiswa melalui berbagai program dan kegiatan\\r\\n3. Menjalin kerjasama dengan berbagai pihak untuk kemajuan organisasi\\r\\n4. Berperan aktif dalam pembangunan bangsa dan negara\\r\\n5. Menjadi wadah pengembangan diri dan kontribusi sosial\",\"sejarah\":\"PC PMII Kabupaten Tangerang didirikan pada tahun 1960 dengan semangat perjuangan untuk membangun generasi muda yang berkualitas dan berkarakter. Sejak berdiri, organisasi ini telah berperan aktif dalam berbagai kegiatan kemahasiswaan dan pengabdian masyarakat.\",\"alamat\":\"Jl. Heliconia 5, Kadu Agung, Kec. Tigaraksa, Kabupaten Tangerang, 15720\",\"telepon\":\"+62 858-8919-6612\",\"email\":\"info@pcmii-tangerang.org\",\"website\":\"https:\\/\\/pcmii-tangerang.org\",\"logo\":\"profile\\/LzFYZ3pnqly126LbFOXWJqGFb0O6rBYbODMO4ukF.png\",\"hero_image\":\"profile\\/Hfzu3UNfO4DrCiY9m64AwMwWsbLPlIvmg6GSmNDY.jpg\",\"tentang_kami\":\"PC PMII Kabupaten Tangerang adalah organisasi mahasiswa yang berkomitmen untuk membangun generasi muda yang berkualitas, berkarakter, dan berdaya saing. Kami percaya bahwa mahasiswa memiliki peran penting dalam pembangunan bangsa dan negara. Melalui berbagai program dan kegiatan, kami berusaha untuk mengembangkan potensi mahasiswa dan membentuk karakter yang kuat.\",\"created_at\":\"2025-09-14 15:49:51\",\"updated_at\":\"2025-09-29 14:38:42\"}}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-29 07:38:42', '2025-09-29 07:38:42'),
(24, 3, 'kegiatan.create', 'App\\Models\\Kegiatan', 6, '{\"attributes\":{\"judul\":\"bebas\",\"deskripsi\":\"kkk\",\"konten\":\"nnn\",\"tanggal_mulai\":\"2025-09-29 00:00:00\",\"tanggal_selesai\":\"2025-09-29 00:00:00\",\"lokasi\":null,\"status\":\"draft\",\"slug\":\"bebas\",\"updated_at\":\"2025-09-29 14:39:42\",\"created_at\":\"2025-09-29 14:39:42\",\"id\":6}}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-29 07:39:42', '2025-09-29 07:39:42'),
(25, 3, 'kegiatan.update', 'App\\Models\\Kegiatan', 6, '{\"before\":{\"id\":6,\"judul\":\"bebas\",\"deskripsi\":\"kkk\",\"konten\":\"nnn\",\"gambar\":null,\"tanggal_mulai\":\"2025-09-29T00:00:00.000000Z\",\"tanggal_selesai\":\"2025-09-29T00:00:00.000000Z\",\"lokasi\":null,\"status\":\"draft\",\"slug\":\"bebas\",\"created_at\":\"2025-09-29T14:39:42.000000Z\",\"updated_at\":\"2025-09-29T14:39:42.000000Z\"},\"after\":{\"id\":6,\"judul\":\"bebas\",\"deskripsi\":\"kkk\",\"konten\":\"nnn\",\"gambar\":null,\"tanggal_mulai\":\"2025-09-29 00:00:00\",\"tanggal_selesai\":\"2025-09-29 00:00:00\",\"lokasi\":null,\"status\":\"published\",\"slug\":\"bebas\",\"created_at\":\"2025-09-29 14:39:42\",\"updated_at\":\"2025-09-29 14:39:57\"}}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-29 07:39:57', '2025-09-29 07:39:57'),
(26, 3, 'kegiatan.delete', 'App\\Models\\Kegiatan', 6, '{\"attributes\":{\"id\":6,\"judul\":\"bebas\",\"deskripsi\":\"kkk\",\"konten\":\"nnn\",\"gambar\":null,\"tanggal_mulai\":\"2025-09-29\",\"tanggal_selesai\":\"2025-09-29\",\"lokasi\":null,\"status\":\"published\",\"slug\":\"bebas\",\"created_at\":\"2025-09-29 14:39:42\",\"updated_at\":\"2025-09-29 14:39:57\"}}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-29 07:40:07', '2025-09-29 07:40:07'),
(27, 3, 'pendaftaran.delete', 'App\\Models\\Pendaftaran', 8, '{\"attributes\":{\"id\":8,\"nama_lengkap\":\"ahmad Raihan\",\"email\":\"admin2@yatsi.com\",\"telepon\":\"+62 21 1234 5678\",\"tempat_lahir\":\"tangerang\",\"tanggal_lahir\":\"2025-09-18\",\"alamat\":\"eee\",\"pekerjaan\":\"eee\",\"pendidikan_terakhir\":\"S1\",\"asal_universitas\":\"Universitas Pembangunan Alam\",\"program_studi\":null,\"motivasi\":\"eee\",\"pengalaman_organisasi\":\"ee\",\"foto\":\"pendaftaran\\/foto\\/S5AKMHzWAQhEZ9zf1OvBIrdpxo6wqg3ImCc2dCFV.png\",\"cv\":null,\"status\":\"rejected\",\"kaderisasi\":\"PKL\",\"catatan_admin\":null,\"created_at\":\"2025-09-18 15:51:29\",\"updated_at\":\"2025-09-26 17:23:13\"}}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-29 07:40:53', '2025-09-29 07:40:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba', 'i:1;', 1759156711),
('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba:timer', 'i:1759156711;', 1759156711),
('laravel-cache-77de68daecd823babbb58edb1c8e14d7106e83bb', 'i:1;', 1758907363),
('laravel-cache-77de68daecd823babbb58edb1c8e14d7106e83bb:timer', 'i:1758907363;', 1758907363);

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kegiatan`
--

CREATE TABLE `kegiatan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `konten` text NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `lokasi` varchar(255) DEFAULT NULL,
  `status` enum('draft','published','archived') NOT NULL DEFAULT 'draft',
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kegiatan`
--

INSERT INTO `kegiatan` (`id`, `judul`, `deskripsi`, `konten`, `gambar`, `tanggal_mulai`, `tanggal_selesai`, `lokasi`, `status`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Seminar Nasional \"Peran Mahasiswa dalam Pembangunan Digital\"', 'Seminar yang membahas peran mahasiswa dalam era digital dan transformasi teknologi.', 'Seminar ini akan menghadirkan pembicara-pembicara yang kompeten di bidang teknologi dan pendidikan. Acara ini bertujuan untuk meningkatkan kesadaran mahasiswa tentang pentingnya adaptasi teknologi dalam pembangunan bangsa.', 'kegiatan/0cT93N3yuUHVMzaUQPAT1ZKJrPpBqqJpHgGNs1rQ.jpg', '2025-09-21', '2025-09-21', 'Aula Universitas Terbuka, Tangerang', 'published', 'seminar-nasional-peran-mahasiswa-dalam-pembangunan-digital', '2025-09-14 08:51:02', '2025-09-25 07:13:02'),
(2, 'Pelatihan Kepemimpinan dan Manajemen Organisasi', 'Pelatihan untuk mengembangkan kemampuan kepemimpinan dan manajemen organisasi.', 'Pelatihan ini dirancang khusus untuk mengembangkan soft skills mahasiswa dalam hal kepemimpinan, komunikasi, dan manajemen organisasi. Peserta akan mendapatkan sertifikat setelah menyelesaikan pelatihan.', NULL, '2025-09-28', '2025-09-30', 'Gedung Serbaguna PC PMII, Tangerang', 'published', 'pelatihan-kepemimpinan-dan-manajemen-organisasi', '2025-09-14 08:51:02', '2025-09-14 08:51:02'),
(4, 'SEMINAR BEBAS', 'hiya', 'hiya', NULL, '2025-09-25', '2025-09-25', 'PT YAkult', 'published', 'seminar-bebas', '2025-09-17 08:09:47', '2025-09-17 08:09:47');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_09_14_150220_create_profiles_table', 1),
(5, '2025_09_14_150230_create_struktur_table', 1),
(6, '2025_09_14_150238_create_kegiatan_table', 1),
(7, '2025_09_14_150244_create_pendaftaran_table', 1),
(8, '2025_09_15_131831_add_kaderisasi_to_pendaftaran_table', 2),
(9, '2025_09_15_135945_add_asal_universitas_to_pendaftaran_table', 3),
(10, '2025_09_15_144454_add_hero_image_to_profiles_table', 4),
(11, '2025_09_17_000000_add_is_admin_to_users_table', 5),
(12, '2025_09_17_000100_create_audit_logs_table', 6),
(14, '2025_09_19_164054_add_program_studi_to_pendaftaran_table', 7);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pendaftaran`
--

CREATE TABLE `pendaftaran` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_lengkap` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `telepon` varchar(255) NOT NULL,
  `tempat_lahir` varchar(255) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `alamat` text NOT NULL,
  `pekerjaan` varchar(255) NOT NULL,
  `pendidikan_terakhir` varchar(255) NOT NULL,
  `asal_universitas` varchar(255) DEFAULT NULL,
  `program_studi` varchar(255) DEFAULT NULL,
  `motivasi` text NOT NULL,
  `pengalaman_organisasi` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `cv` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `kaderisasi` enum('MAPABA','PKD','PKL','PKN') NOT NULL DEFAULT 'MAPABA',
  `catatan_admin` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pendaftaran`
--

INSERT INTO `pendaftaran` (`id`, `nama_lengkap`, `email`, `telepon`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `pekerjaan`, `pendidikan_terakhir`, `asal_universitas`, `program_studi`, `motivasi`, `pengalaman_organisasi`, `foto`, `cv`, `status`, `kaderisasi`, `catatan_admin`, `created_at`, `updated_at`) VALUES
(1, 'mamat', 'mamayruyah@gmail.com', '089766654554', 'tangerang', '2025-09-14', 'kankankan', 'maba', 'SMA/SMK', NULL, NULL, 'adalah', NULL, NULL, NULL, 'approved', 'PKL', NULL, '2025-09-14 08:59:54', '2025-09-15 06:53:15'),
(2, 'mimin', 'alfajrishodiq411@gmail.com', '089589398', 'tangerang', '2025-09-15', 'jashjhajshjahsja', 'kuli', 'S1', NULL, NULL, 'snasanamns', NULL, NULL, NULL, 'approved', 'PKD', 'oke boleh', '2025-09-15 06:24:18', '2025-09-15 07:12:41'),
(3, 'muhammad ridwan', 'admin@yatsi.com', '8273739237', 'tangerang', '2025-09-04', 'bumi', 'frepot', 'D3', NULL, NULL, 'mau numpang makan', NULL, NULL, NULL, 'approved', 'PKN', NULL, '2025-09-15 06:51:15', '2025-09-15 06:52:25'),
(4, 'ahmad Raihan', 'alfajrishodiqahmadraihan@gmail.com', '8273739237', 'tangerang', '2025-09-03', 'iya', 'frepot', 'SMA/SMK', 'Universitas Pembangunan Alam', NULL, 'iyaa', NULL, NULL, NULL, 'approved', 'MAPABA', NULL, '2025-09-15 07:15:15', '2025-09-15 07:15:53'),
(5, 'mimin', 'ahmadhikamudin1@gmail.com', '8273739237', 'tangerang', '2025-09-17', 'kkkk', 'frepot', 'SMA/SMK', 'Universitas Pembangunan Alam', NULL, 'm mm m', NULL, 'pendaftaran/foto/ucxWxvb0bvkJuqXuwJh5vQNz74tinGBeuUrb9NLE.jpg', 'pendaftaran/cv/K2b8knC9JVMcGYo4bl2idJnblplpFQnArFYCzDpm.pdf', 'rejected', 'MAPABA', NULL, '2025-09-17 07:17:51', '2025-09-17 08:11:38'),
(6, 'muhammad ridwan', 'adminITpcpmiikabtar@gmail.com', '8636666666', 'tangerang', '2025-09-18', 'ssshhs', 'hhhhs', 'D3', 'Universitas Pembangunan Alam', NULL, 'gaghhssvs', 'sgss', NULL, NULL, 'approved', 'PKD', NULL, '2025-09-18 08:47:20', '2025-09-18 09:00:10'),
(7, 'ahmad Raihan', 'ahmadhikamudin5@gmail.com', '+62 21 1234 5678', 'tangerang', '2025-09-18', '3eeeeeeeeeeeeeeee', 'kuli', 'SMA/SMK', 'Universitas Pembangunan Alam', NULL, 'eeeeeeeeeeeeee', 'eeeeeeeeeeee', NULL, NULL, 'pending', 'PKN', NULL, '2025-09-18 08:50:11', '2025-09-18 08:50:11'),
(9, 'muhammad ridwan', 'admin@yatsi1.com', '8636666666', 'tangerang', '2025-09-27', 'sdds', 'hhhhs', 'SMA/SMK', 'Universitas Pembangunan Alam', 'llklk', 'lklklk', NULL, 'pendaftaran/foto/eEHHJ9IRkMvBi4gYjtEC5xIfnzj7zmXfVXzNfnM5.png', 'pendaftaran/cv/0XarMdEkuILH5PHmatFbPgCfNbYWaGK0klSOCwFr.png', 'approved', 'MAPABA', NULL, '2025-09-26 10:21:47', '2025-09-26 10:22:43');

-- --------------------------------------------------------

--
-- Struktur dari tabel `profiles`
--

CREATE TABLE `profiles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_organisasi` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `visi` text NOT NULL,
  `misi` text NOT NULL,
  `sejarah` text NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `telepon` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `website` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `hero_image` varchar(255) DEFAULT NULL,
  `tentang_kami` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `profiles`
--

INSERT INTO `profiles` (`id`, `nama_organisasi`, `deskripsi`, `visi`, `misi`, `sejarah`, `alamat`, `telepon`, `email`, `website`, `logo`, `hero_image`, `tentang_kami`, `created_at`, `updated_at`) VALUES
(1, 'PC PMII Kabupaten Tangerang', 'Membangun generasi yang berkarakter, berwawasan, dan berdaya saing untuk kemajuan bangsa Indonesia.', 'Menjadi organisasi mahasiswa terdepan dalam membangun karakter bangsa yang berakhlak mulia, berwawasan luas, dan berdaya saing global.', '1. Membangun karakter mahasiswa yang berakhlak mulia dan berwawasan luas\r\n2. Mengembangkan potensi mahasiswa melalui berbagai program dan kegiatan\r\n3. Menjalin kerjasama dengan berbagai pihak untuk kemajuan organisasi\r\n4. Berperan aktif dalam pembangunan bangsa dan negara\r\n5. Menjadi wadah pengembangan diri dan kontribusi sosial', 'PC PMII Kabupaten Tangerang didirikan pada tahun 1960 dengan semangat perjuangan untuk membangun generasi muda yang berkualitas dan berkarakter. Sejak berdiri, organisasi ini telah berperan aktif dalam berbagai kegiatan kemahasiswaan dan pengabdian masyarakat.', 'Jl. Heliconia 5, Kadu Agung, Kec. Tigaraksa, Kabupaten Tangerang, 15720', '+62 858-8919-6612', 'info@pcmii-tangerang.org', 'https://pcmii-tangerang.org', 'profile/LzFYZ3pnqly126LbFOXWJqGFb0O6rBYbODMO4ukF.png', 'profile/Hfzu3UNfO4DrCiY9m64AwMwWsbLPlIvmg6GSmNDY.jpg', 'PC PMII Kabupaten Tangerang adalah organisasi mahasiswa yang berkomitmen untuk membangun generasi muda yang berkualitas, berkarakter, dan berdaya saing. Kami percaya bahwa mahasiswa memiliki peran penting dalam pembangunan bangsa dan negara. Melalui berbagai program dan kegiatan, kami berusaha untuk mengembangkan potensi mahasiswa dan membentuk karakter yang kuat.', '2025-09-14 08:49:51', '2025-09-29 07:38:42'),
(2, 'PC PMII Kabupaten Tangerang', 'Membangun generasi yang berkarakter, berwawasan, dan berdaya saing untuk kemajuan bangsa Indonesia.', 'Menjadi organisasi mahasiswa terdepan dalam membangun karakter bangsa yang berakhlak mulia, berwawasan luas, dan berdaya saing global.', '1. Membangun karakter mahasiswa yang berakhlak mulia dan berwawasan luas\n2. Mengembangkan potensi mahasiswa melalui berbagai program dan kegiatan\n3. Menjalin kerjasama dengan berbagai pihak untuk kemajuan organisasi\n4. Berperan aktif dalam pembangunan bangsa dan negara\n5. Menjadi wadah pengembangan diri dan kontribusi sosial', 'PC PMII Kabupaten Tangerang didirikan pada tahun 1960 dengan semangat perjuangan untuk membangun generasi muda yang berkualitas dan berkarakter. Sejak berdiri, organisasi ini telah berperan aktif dalam berbagai kegiatan kemahasiswaan dan pengabdian masyarakat.', 'Jl. Raya Serpong No. 123, Kabupaten Tangerang, Banten 15310', '+62 21 1234 5678', 'info@pcmii-tangerang.org', 'https://pcmii-tangerang.org', NULL, NULL, 'PC PMII Kabupaten Tangerang adalah organisasi mahasiswa yang berkomitmen untuk membangun generasi muda yang berkualitas, berkarakter, dan berdaya saing. Kami percaya bahwa mahasiswa memiliki peran penting dalam pembangunan bangsa dan negara. Melalui berbagai program dan kegiatan, kami berusaha untuk mengembangkan potensi mahasiswa dan membentuk karakter yang kuat.', '2025-09-14 08:51:02', '2025-09-14 08:51:02');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('8VjLK0qeMqLHdEC40RYv7endjXG5S56vGJRBQEDZ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiYTNCTTNPakhsbEVHZ2NQbm1wY21kVmFZWkMwdERCcElWUGNQRHUzYyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758209153),
('Fcf8sS7XCD8VqoslW2sN7qBocifF2CwTgajLVJpx', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiNUNGNkcyc0N3QVdseTJ1dFczTEhMTXJwUTBKUVJnREx0NmlMYjFRZiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjM7fQ==', 1758208461),
('zk1mANeRM9hwhSCBVR9DwcWu4wSki6ZwfUL2uH60', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiZVVNZVp0Uk9HdnpPU2VCZDliQ3V4OXV6MXd0YTdkQlJVQnVBRHg4bCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjM7fQ==', 1758125243);

-- --------------------------------------------------------

--
-- Struktur dari tabel `struktur`
--

CREATE TABLE `struktur` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `jabatan` varchar(255) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `telepon` varchar(255) DEFAULT NULL,
  `urutan` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `struktur`
--

INSERT INTO `struktur` (`id`, `nama`, `jabatan`, `foto`, `bio`, `email`, `telepon`, `urutan`, `is_active`, `created_at`, `updated_at`) VALUES
(2, 'Siti Nurhaliza', 'Wakil Ketua Umum', NULL, 'Mahasiswa Ilmu Komunikasi Universitas Pamulang', 'siti@pcmii-tangerang.org', '081234567891', 2, 1, '2025-09-14 08:51:02', '2025-09-14 08:51:02'),
(3, 'Muhammad Rizki', 'Sekretaris Umum', NULL, 'Mahasiswa Manajemen Universitas Mercu Buana', 'rizki@pcmii-tangerang.org', '081234567892', 3, 1, '2025-09-14 08:51:02', '2025-09-14 08:51:02'),
(4, 'Dewi Sartika', 'Bendahara Umum', NULL, 'Mahasiswa Akuntansi Universitas Pelita Harapan', 'dewi@pcmii-tangerang.org', '081234567893', 4, 1, '2025-09-14 08:51:02', '2025-09-14 08:51:02'),
(5, 'Budi Santoso', 'Ketua Bidang Kaderisasi', NULL, 'Mahasiswa Pendidikan Agama Islam Universitas Islam Negeri', 'budi@pcmii-tangerang.org', '081234567894', 5, 1, '2025-09-14 08:51:02', '2025-09-14 08:51:02'),
(6, 'Rina Wulandari', 'Ketua Bidang Pengabdian Masyarakat', NULL, 'Mahasiswa Kesehatan Masyarakat Universitas Indonesia', 'rina@pcmii-tangerang.org', '081234567895', 6, 1, '2025-09-14 08:51:02', '2025-09-14 08:51:02'),
(7, 'alfajri', 'TIM IT', NULL, 'bolee', 'alfajrishodiqahmadraihan@gmail.com', '089636054143', 6, 1, '2025-09-17 08:04:48', '2025-09-17 08:07:27'),
(8, 'Ketua PC PMII', 'Ketua', NULL, 'Pemimpin tertinggi PC PMII Kabupaten Tangerang', 'ketua@pcmii-tangerang.org', '081234567890', 1, 1, '2025-09-19 09:46:30', '2025-09-19 09:46:30'),
(9, 'Wakil Ketua PC PMII', 'Wakil Ketua', NULL, 'Wakil pemimpin PC PMII Kabupaten Tangerang', 'wakil@pcmii-tangerang.org', '081234567891', 2, 1, '2025-09-19 09:46:30', '2025-09-19 09:46:30'),
(10, 'Sekretaris Umum', 'Sekretaris Umum', NULL, 'Penanggung jawab administrasi dan dokumentasi', 'sekretaris@pcmii-tangerang.org', '081234567892', 3, 1, '2025-09-19 09:46:30', '2025-09-19 09:46:30'),
(11, 'Bendahara Umum', 'Bendahara Umum', NULL, 'Penanggung jawab keuangan organisasi', 'bendahara@pcmii-tangerang.org', '081234567893', 4, 1, '2025-09-19 09:46:30', '2025-09-19 09:46:30'),
(12, 'Mabincab', 'Mabincab', NULL, 'Majelis Pembina Cabang PC PMII Kabupaten Tangerang', 'mabincab@pcmii-tangerang.org', '081234567894', 5, 1, '2025-09-19 09:46:30', '2025-09-19 09:46:30');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `is_admin`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin PC PMII', 'admin@pcmii-tangerang.org', '2025-09-14 08:49:50', '$2y$12$OGN8AdXPmLEYhULpcUKzYeHvcda6ahQZfjxcAnIYcSfnqdHpj58DK', 0, 'OcIKi2q5AJ', '2025-09-14 08:49:51', '2025-09-14 08:49:51'),
(3, 'Admin IT PC PMII Kab. Tangerang', 'adminITpcpmiikabtar@gmail.com', NULL, '$2y$12$VxX.IA2nTX0udXr1AlZlJ.lvGgPxGO8otvJWauGHs7cFCaZC0lmoe', 1, 'QJxOra8sVGsNUDJD7UjmKXSS40H2Xm0zXPT5KwyFU2Wpyr3O0kgm1AJvzaSo', '2025-09-15 05:39:26', '2025-09-27 09:43:31');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `audit_logs_user_id_foreign` (`user_id`),
  ADD KEY `audit_logs_entity_type_entity_id_index` (`entity_type`,`entity_id`),
  ADD KEY `audit_logs_action_index` (`action`);

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kegiatan`
--
ALTER TABLE `kegiatan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kegiatan_slug_unique` (`slug`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pendaftaran_kaderisasi_index` (`kaderisasi`);

--
-- Indeks untuk tabel `profiles`
--
ALTER TABLE `profiles`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `struktur`
--
ALTER TABLE `struktur`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kegiatan`
--
ALTER TABLE `kegiatan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `pendaftaran`
--
ALTER TABLE `pendaftaran`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `profiles`
--
ALTER TABLE `profiles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `struktur`
--
ALTER TABLE `struktur`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
