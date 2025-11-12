-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Waktu pembuatan: 12 Nov 2025 pada 04.09
-- Versi server: 9.5.0
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `surat`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `asal_tujuan_surat`
--

CREATE TABLE `asal_tujuan_surat` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telepon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tipe` enum('asal','tujuan','keduanya') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'keduanya',
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-admin_dashboard_stats', 'a:12:{s:13:\"total_letters\";i:3;s:16:\"incoming_letters\";s:1:\"1\";s:16:\"outgoing_letters\";s:1:\"2\";s:15:\"pending_letters\";s:1:\"0\";s:17:\"completed_letters\";s:1:\"0\";s:18:\"total_dispositions\";i:0;s:20:\"pending_dispositions\";i:0;s:22:\"completed_dispositions\";i:0;s:11:\"total_users\";i:118;s:11:\"staff_count\";s:3:\"112\";s:14:\"pimpinan_count\";s:1:\"3\";s:12:\"active_users\";s:3:\"118\";}', 1762916651),
('laravel-cache-dashboard_stats_user_1', 'a:4:{s:13:\"total_letters\";i:3;s:16:\"incoming_letters\";s:1:\"1\";s:16:\"outgoing_letters\";s:1:\"2\";s:20:\"pending_dispositions\";i:0;}', 1762275806),
('laravel-cache-dashboard_stats_user_2', 'a:4:{s:13:\"total_letters\";i:3;s:16:\"incoming_letters\";s:1:\"1\";s:16:\"outgoing_letters\";s:1:\"2\";s:20:\"pending_dispositions\";i:0;}', 1762915458),
('laravel-cache-dashboard_stats_user_6', 'a:4:{s:13:\"total_letters\";i:3;s:16:\"incoming_letters\";s:1:\"1\";s:16:\"outgoing_letters\";s:1:\"2\";s:20:\"pending_dispositions\";i:0;}', 1759585279),
('laravel-cache-leader_dashboard_stats', 'a:8:{s:13:\"total_letters\";i:3;s:16:\"incoming_letters\";s:1:\"1\";s:16:\"outgoing_letters\";s:1:\"2\";s:15:\"pending_letters\";s:1:\"0\";s:17:\"completed_letters\";s:1:\"0\";s:18:\"total_dispositions\";i:0;s:20:\"pending_dispositions\";i:0;s:22:\"completed_dispositions\";i:0;}', 1762916685),
('laravel-cache-leader_recent_letters', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:3:{i:0;O:17:\"App\\Models\\Letter\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"letters\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:19:{s:2:\"id\";i:27;s:10:\"company_id\";N;s:13:\"letter_number\";s:18:\"IT/SK/2025/10/0001\";s:11:\"letter_type\";s:8:\"outgoing\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:16:\"nnnnnnnnnnnnnnnn\";s:6:\"sender\";N;s:9:\"recipient\";s:9:\"hhhhhhhhh\";s:13:\"date_received\";N;s:9:\"date_sent\";s:10:\"2025-10-02\";s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:6:\"medium\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-10-02 04:18:11\";s:10:\"updated_at\";s:19:\"2025-10-02 04:18:11\";}s:11:\"\0*\0original\";a:19:{s:2:\"id\";i:27;s:10:\"company_id\";N;s:13:\"letter_number\";s:18:\"IT/SK/2025/10/0001\";s:11:\"letter_type\";s:8:\"outgoing\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:16:\"nnnnnnnnnnnnnnnn\";s:6:\"sender\";N;s:9:\"recipient\";s:9:\"hhhhhhhhh\";s:13:\"date_received\";N;s:9:\"date_sent\";s:10:\"2025-10-02\";s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:6:\"medium\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-10-02 04:18:11\";s:10:\"updated_at\";s:19:\"2025-10-02 04:18:11\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:13:\"date_received\";s:8:\"datetime\";s:9:\"date_sent\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:2:{s:7:\"creator\";O:15:\"App\\Models\\User\":36:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"users\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:3:{s:2:\"id\";i:1;s:4:\"name\";s:5:\"fariz\";s:8:\"division\";s:2:\"IT\";}s:11:\"\0*\0original\";a:3:{s:2:\"id\";i:1;s:4:\"name\";s:5:\"fariz\";s:8:\"division\";s:2:\"IT\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:5:{s:17:\"email_verified_at\";s:8:\"datetime\";s:8:\"password\";s:6:\"hashed\";s:19:\"email_notifications\";s:7:\"boolean\";s:9:\"is_active\";s:7:\"boolean\";s:13:\"is_superadmin\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:2:{i:0;s:8:\"password\";i:1;s:14:\"remember_token\";}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:11:{i:0;s:4:\"name\";i:1;s:5:\"email\";i:2;s:8:\"password\";i:3;s:4:\"role\";i:4;s:13:\"is_superadmin\";i:5;s:8:\"division\";i:6;s:8:\"position\";i:7;s:5:\"phone\";i:8;s:19:\"email_notifications\";i:9;s:11:\"avatar_path\";i:10;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:19:\"\0*\0authPasswordName\";s:8:\"password\";s:20:\"\0*\0rememberTokenName\";s:14:\"remember_token\";s:14:\"\0*\0accessToken\";N;}s:8:\"assignee\";O:15:\"App\\Models\\User\":36:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"users\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:3:{s:2:\"id\";i:6;s:4:\"name\";s:16:\"Staff Personalia\";s:8:\"division\";s:13:\"Personalia/HR\";}s:11:\"\0*\0original\";a:3:{s:2:\"id\";i:6;s:4:\"name\";s:16:\"Staff Personalia\";s:8:\"division\";s:13:\"Personalia/HR\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:5:{s:17:\"email_verified_at\";s:8:\"datetime\";s:8:\"password\";s:6:\"hashed\";s:19:\"email_notifications\";s:7:\"boolean\";s:9:\"is_active\";s:7:\"boolean\";s:13:\"is_superadmin\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:2:{i:0;s:8:\"password\";i:1;s:14:\"remember_token\";}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:11:{i:0;s:4:\"name\";i:1;s:5:\"email\";i:2;s:8:\"password\";i:3;s:4:\"role\";i:4;s:13:\"is_superadmin\";i:5;s:8:\"division\";i:6;s:8:\"position\";i:7;s:5:\"phone\";i:8;s:19:\"email_notifications\";i:9;s:11:\"avatar_path\";i:10;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:19:\"\0*\0authPasswordName\";s:8:\"password\";s:20:\"\0*\0rememberTokenName\";s:14:\"remember_token\";s:14:\"\0*\0accessToken\";N;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:15:{i:0;s:13:\"letter_number\";i:1;s:11:\"letter_type\";i:2;s:7:\"subject\";i:3;s:7:\"content\";i:4;s:6:\"sender\";i:5;s:9:\"recipient\";i:6;s:13:\"date_received\";i:7;s:9:\"date_sent\";i:8;s:6:\"status\";i:9;s:8:\"priority\";i:10;s:9:\"file_path\";i:11;s:15:\"attachment_link\";i:12;s:10:\"created_by\";i:13;s:11:\"assigned_to\";i:14;s:8:\"division\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:17:\"App\\Models\\Letter\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"letters\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:19:{s:2:\"id\";i:26;s:10:\"company_id\";N;s:13:\"letter_number\";s:18:\"IT/SK/2025/09/0001\";s:11:\"letter_type\";s:8:\"outgoing\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:17:\"jjjjjjjjjjjjjjjjj\";s:6:\"sender\";N;s:9:\"recipient\";s:9:\"hhhhhhhhh\";s:13:\"date_received\";N;s:9:\"date_sent\";s:10:\"2025-09-28\";s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:4:\"high\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-09-30 02:01:23\";s:10:\"updated_at\";s:19:\"2025-09-30 02:01:23\";}s:11:\"\0*\0original\";a:19:{s:2:\"id\";i:26;s:10:\"company_id\";N;s:13:\"letter_number\";s:18:\"IT/SK/2025/09/0001\";s:11:\"letter_type\";s:8:\"outgoing\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:17:\"jjjjjjjjjjjjjjjjj\";s:6:\"sender\";N;s:9:\"recipient\";s:9:\"hhhhhhhhh\";s:13:\"date_received\";N;s:9:\"date_sent\";s:10:\"2025-09-28\";s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:4:\"high\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-09-30 02:01:23\";s:10:\"updated_at\";s:19:\"2025-09-30 02:01:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:13:\"date_received\";s:8:\"datetime\";s:9:\"date_sent\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:2:{s:7:\"creator\";r:68;s:8:\"assignee\";r:130;}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:15:{i:0;s:13:\"letter_number\";i:1;s:11:\"letter_type\";i:2;s:7:\"subject\";i:3;s:7:\"content\";i:4;s:6:\"sender\";i:5;s:9:\"recipient\";i:6;s:13:\"date_received\";i:7;s:9:\"date_sent\";i:8;s:6:\"status\";i:9;s:8:\"priority\";i:10;s:9:\"file_path\";i:11;s:15:\"attachment_link\";i:12;s:10:\"created_by\";i:13;s:11:\"assigned_to\";i:14;s:8:\"division\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:2;O:17:\"App\\Models\\Letter\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"letters\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:19:{s:2:\"id\";i:25;s:10:\"company_id\";N;s:13:\"letter_number\";s:9:\"989786876\";s:11:\"letter_type\";s:8:\"incoming\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:13:\"kkkkkkkkkkkkk\";s:6:\"sender\";s:3:\"ada\";s:9:\"recipient\";N;s:13:\"date_received\";s:10:\"2025-10-01\";s:9:\"date_sent\";N;s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:3:\"low\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-09-30 01:45:31\";s:10:\"updated_at\";s:19:\"2025-09-30 01:45:31\";}s:11:\"\0*\0original\";a:19:{s:2:\"id\";i:25;s:10:\"company_id\";N;s:13:\"letter_number\";s:9:\"989786876\";s:11:\"letter_type\";s:8:\"incoming\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:13:\"kkkkkkkkkkkkk\";s:6:\"sender\";s:3:\"ada\";s:9:\"recipient\";N;s:13:\"date_received\";s:10:\"2025-10-01\";s:9:\"date_sent\";N;s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:3:\"low\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-09-30 01:45:31\";s:10:\"updated_at\";s:19:\"2025-09-30 01:45:31\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:13:\"date_received\";s:8:\"datetime\";s:9:\"date_sent\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:2:{s:7:\"creator\";r:68;s:8:\"assignee\";r:130;}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:15:{i:0;s:13:\"letter_number\";i:1;s:11:\"letter_type\";i:2;s:7:\"subject\";i:3;s:7:\"content\";i:4;s:6:\"sender\";i:5;s:9:\"recipient\";i:6;s:13:\"date_received\";i:7;s:9:\"date_sent\";i:8;s:6:\"status\";i:9;s:8:\"priority\";i:10;s:9:\"file_path\";i:11;s:15:\"attachment_link\";i:12;s:10:\"created_by\";i:13;s:11:\"assigned_to\";i:14;s:8:\"division\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1762916505),
('laravel-cache-leader_staff_stats', 'a:1:{s:13:\"division_list\";a:8:{i:0;a:7:{s:8:\"division\";s:16:\"IT/Media Kreatif\";s:11:\"staff_count\";i:17;s:13:\"total_letters\";i:0;s:16:\"incoming_letters\";i:0;s:16:\"outgoing_letters\";i:0;s:18:\"total_dispositions\";i:0;s:20:\"pending_dispositions\";i:0;}i:1;a:7:{s:8:\"division\";s:18:\"Keuangan/Akuntansi\";s:11:\"staff_count\";i:17;s:13:\"total_letters\";i:0;s:16:\"incoming_letters\";i:0;s:16:\"outgoing_letters\";i:0;s:18:\"total_dispositions\";i:0;s:20:\"pending_dispositions\";i:0;}i:2;a:7:{s:8:\"division\";s:9:\"Marketing\";s:11:\"staff_count\";i:5;s:13:\"total_letters\";i:0;s:16:\"incoming_letters\";i:0;s:16:\"outgoing_letters\";i:0;s:18:\"total_dispositions\";i:0;s:20:\"pending_dispositions\";i:0;}i:3;a:7:{s:8:\"division\";s:11:\"Operasional\";s:11:\"staff_count\";i:17;s:13:\"total_letters\";i:0;s:16:\"incoming_letters\";i:0;s:16:\"outgoing_letters\";i:0;s:18:\"total_dispositions\";i:0;s:20:\"pending_dispositions\";i:0;}i:4;a:7:{s:8:\"division\";s:9:\"Pengadaan\";s:11:\"staff_count\";i:17;s:13:\"total_letters\";i:0;s:16:\"incoming_letters\";i:0;s:16:\"outgoing_letters\";i:0;s:18:\"total_dispositions\";i:0;s:20:\"pending_dispositions\";i:0;}i:5;a:7:{s:8:\"division\";s:10:\"Perpajakan\";s:11:\"staff_count\";i:17;s:13:\"total_letters\";i:0;s:16:\"incoming_letters\";i:0;s:16:\"outgoing_letters\";i:0;s:18:\"total_dispositions\";i:0;s:20:\"pending_dispositions\";i:0;}i:6;a:7:{s:8:\"division\";s:13:\"Personalia/HR\";s:11:\"staff_count\";i:17;s:13:\"total_letters\";i:0;s:16:\"incoming_letters\";i:0;s:16:\"outgoing_letters\";i:0;s:18:\"total_dispositions\";i:0;s:20:\"pending_dispositions\";i:0;}i:7;a:7:{s:8:\"division\";s:8:\"Produksi\";s:11:\"staff_count\";i:5;s:13:\"total_letters\";i:0;s:16:\"incoming_letters\";i:0;s:16:\"outgoing_letters\";i:0;s:18:\"total_dispositions\";i:0;s:20:\"pending_dispositions\";i:0;}}}', 1762916685),
('laravel-cache-recent_letters_user_1', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:3:{i:0;O:17:\"App\\Models\\Letter\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"letters\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:19:{s:2:\"id\";i:27;s:10:\"company_id\";N;s:13:\"letter_number\";s:18:\"IT/SK/2025/10/0001\";s:11:\"letter_type\";s:8:\"outgoing\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:16:\"nnnnnnnnnnnnnnnn\";s:6:\"sender\";N;s:9:\"recipient\";s:9:\"hhhhhhhhh\";s:13:\"date_received\";N;s:9:\"date_sent\";s:10:\"2025-10-02\";s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:6:\"medium\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-10-02 04:18:11\";s:10:\"updated_at\";s:19:\"2025-10-02 04:18:11\";}s:11:\"\0*\0original\";a:19:{s:2:\"id\";i:27;s:10:\"company_id\";N;s:13:\"letter_number\";s:18:\"IT/SK/2025/10/0001\";s:11:\"letter_type\";s:8:\"outgoing\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:16:\"nnnnnnnnnnnnnnnn\";s:6:\"sender\";N;s:9:\"recipient\";s:9:\"hhhhhhhhh\";s:13:\"date_received\";N;s:9:\"date_sent\";s:10:\"2025-10-02\";s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:6:\"medium\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-10-02 04:18:11\";s:10:\"updated_at\";s:19:\"2025-10-02 04:18:11\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:13:\"date_received\";s:8:\"datetime\";s:9:\"date_sent\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:2:{s:7:\"creator\";O:15:\"App\\Models\\User\":36:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"users\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:2:{s:2:\"id\";i:1;s:4:\"name\";s:5:\"fariz\";}s:11:\"\0*\0original\";a:2:{s:2:\"id\";i:1;s:4:\"name\";s:5:\"fariz\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:4:{s:17:\"email_verified_at\";s:8:\"datetime\";s:8:\"password\";s:6:\"hashed\";s:19:\"email_notifications\";s:7:\"boolean\";s:9:\"is_active\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:2:{i:0;s:8:\"password\";i:1;s:14:\"remember_token\";}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:10:{i:0;s:4:\"name\";i:1;s:5:\"email\";i:2;s:8:\"password\";i:3;s:4:\"role\";i:4;s:8:\"division\";i:5;s:8:\"position\";i:6;s:5:\"phone\";i:7;s:19:\"email_notifications\";i:8;s:11:\"avatar_path\";i:9;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:19:\"\0*\0authPasswordName\";s:8:\"password\";s:20:\"\0*\0rememberTokenName\";s:14:\"remember_token\";s:14:\"\0*\0accessToken\";N;}s:8:\"assignee\";O:15:\"App\\Models\\User\":36:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"users\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:2:{s:2:\"id\";i:6;s:4:\"name\";s:16:\"Staff Personalia\";}s:11:\"\0*\0original\";a:2:{s:2:\"id\";i:6;s:4:\"name\";s:16:\"Staff Personalia\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:4:{s:17:\"email_verified_at\";s:8:\"datetime\";s:8:\"password\";s:6:\"hashed\";s:19:\"email_notifications\";s:7:\"boolean\";s:9:\"is_active\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:2:{i:0;s:8:\"password\";i:1;s:14:\"remember_token\";}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:10:{i:0;s:4:\"name\";i:1;s:5:\"email\";i:2;s:8:\"password\";i:3;s:4:\"role\";i:4;s:8:\"division\";i:5;s:8:\"position\";i:6;s:5:\"phone\";i:7;s:19:\"email_notifications\";i:8;s:11:\"avatar_path\";i:9;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:19:\"\0*\0authPasswordName\";s:8:\"password\";s:20:\"\0*\0rememberTokenName\";s:14:\"remember_token\";s:14:\"\0*\0accessToken\";N;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:15:{i:0;s:13:\"letter_number\";i:1;s:11:\"letter_type\";i:2;s:7:\"subject\";i:3;s:7:\"content\";i:4;s:6:\"sender\";i:5;s:9:\"recipient\";i:6;s:13:\"date_received\";i:7;s:9:\"date_sent\";i:8;s:6:\"status\";i:9;s:8:\"priority\";i:10;s:9:\"file_path\";i:11;s:15:\"attachment_link\";i:12;s:10:\"created_by\";i:13;s:11:\"assigned_to\";i:14;s:8:\"division\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:17:\"App\\Models\\Letter\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"letters\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:19:{s:2:\"id\";i:26;s:10:\"company_id\";N;s:13:\"letter_number\";s:18:\"IT/SK/2025/09/0001\";s:11:\"letter_type\";s:8:\"outgoing\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:17:\"jjjjjjjjjjjjjjjjj\";s:6:\"sender\";N;s:9:\"recipient\";s:9:\"hhhhhhhhh\";s:13:\"date_received\";N;s:9:\"date_sent\";s:10:\"2025-09-28\";s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:4:\"high\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-09-30 02:01:23\";s:10:\"updated_at\";s:19:\"2025-09-30 02:01:23\";}s:11:\"\0*\0original\";a:19:{s:2:\"id\";i:26;s:10:\"company_id\";N;s:13:\"letter_number\";s:18:\"IT/SK/2025/09/0001\";s:11:\"letter_type\";s:8:\"outgoing\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:17:\"jjjjjjjjjjjjjjjjj\";s:6:\"sender\";N;s:9:\"recipient\";s:9:\"hhhhhhhhh\";s:13:\"date_received\";N;s:9:\"date_sent\";s:10:\"2025-09-28\";s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:4:\"high\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-09-30 02:01:23\";s:10:\"updated_at\";s:19:\"2025-09-30 02:01:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:13:\"date_received\";s:8:\"datetime\";s:9:\"date_sent\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:2:{s:7:\"creator\";r:68;s:8:\"assignee\";r:126;}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:15:{i:0;s:13:\"letter_number\";i:1;s:11:\"letter_type\";i:2;s:7:\"subject\";i:3;s:7:\"content\";i:4;s:6:\"sender\";i:5;s:9:\"recipient\";i:6;s:13:\"date_received\";i:7;s:9:\"date_sent\";i:8;s:6:\"status\";i:9;s:8:\"priority\";i:10;s:9:\"file_path\";i:11;s:15:\"attachment_link\";i:12;s:10:\"created_by\";i:13;s:11:\"assigned_to\";i:14;s:8:\"division\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:2;O:17:\"App\\Models\\Letter\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"letters\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:19:{s:2:\"id\";i:25;s:10:\"company_id\";N;s:13:\"letter_number\";s:9:\"989786876\";s:11:\"letter_type\";s:8:\"incoming\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:13:\"kkkkkkkkkkkkk\";s:6:\"sender\";s:3:\"ada\";s:9:\"recipient\";N;s:13:\"date_received\";s:10:\"2025-10-01\";s:9:\"date_sent\";N;s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:3:\"low\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-09-30 01:45:31\";s:10:\"updated_at\";s:19:\"2025-09-30 01:45:31\";}s:11:\"\0*\0original\";a:19:{s:2:\"id\";i:25;s:10:\"company_id\";N;s:13:\"letter_number\";s:9:\"989786876\";s:11:\"letter_type\";s:8:\"incoming\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:13:\"kkkkkkkkkkkkk\";s:6:\"sender\";s:3:\"ada\";s:9:\"recipient\";N;s:13:\"date_received\";s:10:\"2025-10-01\";s:9:\"date_sent\";N;s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:3:\"low\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-09-30 01:45:31\";s:10:\"updated_at\";s:19:\"2025-09-30 01:45:31\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:13:\"date_received\";s:8:\"datetime\";s:9:\"date_sent\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:2:{s:7:\"creator\";r:68;s:8:\"assignee\";r:126;}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:15:{i:0;s:13:\"letter_number\";i:1;s:11:\"letter_type\";i:2;s:7:\"subject\";i:3;s:7:\"content\";i:4;s:6:\"sender\";i:5;s:9:\"recipient\";i:6;s:13:\"date_received\";i:7;s:9:\"date_sent\";i:8;s:6:\"status\";i:9;s:8:\"priority\";i:10;s:9:\"file_path\";i:11;s:15:\"attachment_link\";i:12;s:10:\"created_by\";i:13;s:11:\"assigned_to\";i:14;s:8:\"division\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1762275626),
('laravel-cache-recent_letters_user_2', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:3:{i:0;O:17:\"App\\Models\\Letter\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"letters\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:19:{s:2:\"id\";i:27;s:10:\"company_id\";N;s:13:\"letter_number\";s:18:\"IT/SK/2025/10/0001\";s:11:\"letter_type\";s:8:\"outgoing\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:16:\"nnnnnnnnnnnnnnnn\";s:6:\"sender\";N;s:9:\"recipient\";s:9:\"hhhhhhhhh\";s:13:\"date_received\";N;s:9:\"date_sent\";s:10:\"2025-10-02\";s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:6:\"medium\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-10-02 04:18:11\";s:10:\"updated_at\";s:19:\"2025-10-02 04:18:11\";}s:11:\"\0*\0original\";a:19:{s:2:\"id\";i:27;s:10:\"company_id\";N;s:13:\"letter_number\";s:18:\"IT/SK/2025/10/0001\";s:11:\"letter_type\";s:8:\"outgoing\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:16:\"nnnnnnnnnnnnnnnn\";s:6:\"sender\";N;s:9:\"recipient\";s:9:\"hhhhhhhhh\";s:13:\"date_received\";N;s:9:\"date_sent\";s:10:\"2025-10-02\";s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:6:\"medium\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-10-02 04:18:11\";s:10:\"updated_at\";s:19:\"2025-10-02 04:18:11\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:13:\"date_received\";s:8:\"datetime\";s:9:\"date_sent\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:2:{s:7:\"creator\";O:15:\"App\\Models\\User\":36:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"users\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:2:{s:2:\"id\";i:1;s:4:\"name\";s:5:\"fariz\";}s:11:\"\0*\0original\";a:2:{s:2:\"id\";i:1;s:4:\"name\";s:5:\"fariz\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:4:{s:17:\"email_verified_at\";s:8:\"datetime\";s:8:\"password\";s:6:\"hashed\";s:19:\"email_notifications\";s:7:\"boolean\";s:9:\"is_active\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:2:{i:0;s:8:\"password\";i:1;s:14:\"remember_token\";}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:10:{i:0;s:4:\"name\";i:1;s:5:\"email\";i:2;s:8:\"password\";i:3;s:4:\"role\";i:4;s:8:\"division\";i:5;s:8:\"position\";i:6;s:5:\"phone\";i:7;s:19:\"email_notifications\";i:8;s:11:\"avatar_path\";i:9;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:19:\"\0*\0authPasswordName\";s:8:\"password\";s:20:\"\0*\0rememberTokenName\";s:14:\"remember_token\";s:14:\"\0*\0accessToken\";N;}s:8:\"assignee\";O:15:\"App\\Models\\User\":36:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"users\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:2:{s:2:\"id\";i:6;s:4:\"name\";s:16:\"Staff Personalia\";}s:11:\"\0*\0original\";a:2:{s:2:\"id\";i:6;s:4:\"name\";s:16:\"Staff Personalia\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:4:{s:17:\"email_verified_at\";s:8:\"datetime\";s:8:\"password\";s:6:\"hashed\";s:19:\"email_notifications\";s:7:\"boolean\";s:9:\"is_active\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:2:{i:0;s:8:\"password\";i:1;s:14:\"remember_token\";}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:10:{i:0;s:4:\"name\";i:1;s:5:\"email\";i:2;s:8:\"password\";i:3;s:4:\"role\";i:4;s:8:\"division\";i:5;s:8:\"position\";i:6;s:5:\"phone\";i:7;s:19:\"email_notifications\";i:8;s:11:\"avatar_path\";i:9;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:19:\"\0*\0authPasswordName\";s:8:\"password\";s:20:\"\0*\0rememberTokenName\";s:14:\"remember_token\";s:14:\"\0*\0accessToken\";N;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:15:{i:0;s:13:\"letter_number\";i:1;s:11:\"letter_type\";i:2;s:7:\"subject\";i:3;s:7:\"content\";i:4;s:6:\"sender\";i:5;s:9:\"recipient\";i:6;s:13:\"date_received\";i:7;s:9:\"date_sent\";i:8;s:6:\"status\";i:9;s:8:\"priority\";i:10;s:9:\"file_path\";i:11;s:15:\"attachment_link\";i:12;s:10:\"created_by\";i:13;s:11:\"assigned_to\";i:14;s:8:\"division\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:17:\"App\\Models\\Letter\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"letters\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:19:{s:2:\"id\";i:26;s:10:\"company_id\";N;s:13:\"letter_number\";s:18:\"IT/SK/2025/09/0001\";s:11:\"letter_type\";s:8:\"outgoing\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:17:\"jjjjjjjjjjjjjjjjj\";s:6:\"sender\";N;s:9:\"recipient\";s:9:\"hhhhhhhhh\";s:13:\"date_received\";N;s:9:\"date_sent\";s:10:\"2025-09-28\";s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:4:\"high\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-09-30 02:01:23\";s:10:\"updated_at\";s:19:\"2025-09-30 02:01:23\";}s:11:\"\0*\0original\";a:19:{s:2:\"id\";i:26;s:10:\"company_id\";N;s:13:\"letter_number\";s:18:\"IT/SK/2025/09/0001\";s:11:\"letter_type\";s:8:\"outgoing\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:17:\"jjjjjjjjjjjjjjjjj\";s:6:\"sender\";N;s:9:\"recipient\";s:9:\"hhhhhhhhh\";s:13:\"date_received\";N;s:9:\"date_sent\";s:10:\"2025-09-28\";s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:4:\"high\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-09-30 02:01:23\";s:10:\"updated_at\";s:19:\"2025-09-30 02:01:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:13:\"date_received\";s:8:\"datetime\";s:9:\"date_sent\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:2:{s:7:\"creator\";r:68;s:8:\"assignee\";r:126;}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:15:{i:0;s:13:\"letter_number\";i:1;s:11:\"letter_type\";i:2;s:7:\"subject\";i:3;s:7:\"content\";i:4;s:6:\"sender\";i:5;s:9:\"recipient\";i:6;s:13:\"date_received\";i:7;s:9:\"date_sent\";i:8;s:6:\"status\";i:9;s:8:\"priority\";i:10;s:9:\"file_path\";i:11;s:15:\"attachment_link\";i:12;s:10:\"created_by\";i:13;s:11:\"assigned_to\";i:14;s:8:\"division\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:2;O:17:\"App\\Models\\Letter\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"letters\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:19:{s:2:\"id\";i:25;s:10:\"company_id\";N;s:13:\"letter_number\";s:9:\"989786876\";s:11:\"letter_type\";s:8:\"incoming\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:13:\"kkkkkkkkkkkkk\";s:6:\"sender\";s:3:\"ada\";s:9:\"recipient\";N;s:13:\"date_received\";s:10:\"2025-10-01\";s:9:\"date_sent\";N;s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:3:\"low\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-09-30 01:45:31\";s:10:\"updated_at\";s:19:\"2025-09-30 01:45:31\";}s:11:\"\0*\0original\";a:19:{s:2:\"id\";i:25;s:10:\"company_id\";N;s:13:\"letter_number\";s:9:\"989786876\";s:11:\"letter_type\";s:8:\"incoming\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:13:\"kkkkkkkkkkkkk\";s:6:\"sender\";s:3:\"ada\";s:9:\"recipient\";N;s:13:\"date_received\";s:10:\"2025-10-01\";s:9:\"date_sent\";N;s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:3:\"low\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-09-30 01:45:31\";s:10:\"updated_at\";s:19:\"2025-09-30 01:45:31\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:13:\"date_received\";s:8:\"datetime\";s:9:\"date_sent\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:2:{s:7:\"creator\";r:68;s:8:\"assignee\";r:126;}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:15:{i:0;s:13:\"letter_number\";i:1;s:11:\"letter_type\";i:2;s:7:\"subject\";i:3;s:7:\"content\";i:4;s:6:\"sender\";i:5;s:9:\"recipient\";i:6;s:13:\"date_received\";i:7;s:9:\"date_sent\";i:8;s:6:\"status\";i:9;s:8:\"priority\";i:10;s:9:\"file_path\";i:11;s:15:\"attachment_link\";i:12;s:10:\"created_by\";i:13;s:11:\"assigned_to\";i:14;s:8:\"division\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1762915279);
INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-recent_letters_user_6', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:3:{i:0;O:17:\"App\\Models\\Letter\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"letters\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:19:{s:2:\"id\";i:27;s:10:\"company_id\";N;s:13:\"letter_number\";s:18:\"IT/SK/2025/10/0001\";s:11:\"letter_type\";s:8:\"outgoing\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:16:\"nnnnnnnnnnnnnnnn\";s:6:\"sender\";N;s:9:\"recipient\";s:9:\"hhhhhhhhh\";s:13:\"date_received\";N;s:9:\"date_sent\";s:10:\"2025-10-02\";s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:6:\"medium\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-10-02 04:18:11\";s:10:\"updated_at\";s:19:\"2025-10-02 04:18:11\";}s:11:\"\0*\0original\";a:19:{s:2:\"id\";i:27;s:10:\"company_id\";N;s:13:\"letter_number\";s:18:\"IT/SK/2025/10/0001\";s:11:\"letter_type\";s:8:\"outgoing\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:16:\"nnnnnnnnnnnnnnnn\";s:6:\"sender\";N;s:9:\"recipient\";s:9:\"hhhhhhhhh\";s:13:\"date_received\";N;s:9:\"date_sent\";s:10:\"2025-10-02\";s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:6:\"medium\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-10-02 04:18:11\";s:10:\"updated_at\";s:19:\"2025-10-02 04:18:11\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:13:\"date_received\";s:8:\"datetime\";s:9:\"date_sent\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:2:{s:7:\"creator\";O:15:\"App\\Models\\User\":36:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"users\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:2:{s:2:\"id\";i:1;s:4:\"name\";s:5:\"fariz\";}s:11:\"\0*\0original\";a:2:{s:2:\"id\";i:1;s:4:\"name\";s:5:\"fariz\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:4:{s:17:\"email_verified_at\";s:8:\"datetime\";s:8:\"password\";s:6:\"hashed\";s:19:\"email_notifications\";s:7:\"boolean\";s:9:\"is_active\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:2:{i:0;s:8:\"password\";i:1;s:14:\"remember_token\";}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:10:{i:0;s:4:\"name\";i:1;s:5:\"email\";i:2;s:8:\"password\";i:3;s:4:\"role\";i:4;s:8:\"division\";i:5;s:8:\"position\";i:6;s:5:\"phone\";i:7;s:19:\"email_notifications\";i:8;s:11:\"avatar_path\";i:9;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:19:\"\0*\0authPasswordName\";s:8:\"password\";s:20:\"\0*\0rememberTokenName\";s:14:\"remember_token\";s:14:\"\0*\0accessToken\";N;}s:8:\"assignee\";O:15:\"App\\Models\\User\":36:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"users\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:2:{s:2:\"id\";i:6;s:4:\"name\";s:16:\"Staff Personalia\";}s:11:\"\0*\0original\";a:2:{s:2:\"id\";i:6;s:4:\"name\";s:16:\"Staff Personalia\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:4:{s:17:\"email_verified_at\";s:8:\"datetime\";s:8:\"password\";s:6:\"hashed\";s:19:\"email_notifications\";s:7:\"boolean\";s:9:\"is_active\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:2:{i:0;s:8:\"password\";i:1;s:14:\"remember_token\";}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:10:{i:0;s:4:\"name\";i:1;s:5:\"email\";i:2;s:8:\"password\";i:3;s:4:\"role\";i:4;s:8:\"division\";i:5;s:8:\"position\";i:6;s:5:\"phone\";i:7;s:19:\"email_notifications\";i:8;s:11:\"avatar_path\";i:9;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:19:\"\0*\0authPasswordName\";s:8:\"password\";s:20:\"\0*\0rememberTokenName\";s:14:\"remember_token\";s:14:\"\0*\0accessToken\";N;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:15:{i:0;s:13:\"letter_number\";i:1;s:11:\"letter_type\";i:2;s:7:\"subject\";i:3;s:7:\"content\";i:4;s:6:\"sender\";i:5;s:9:\"recipient\";i:6;s:13:\"date_received\";i:7;s:9:\"date_sent\";i:8;s:6:\"status\";i:9;s:8:\"priority\";i:10;s:9:\"file_path\";i:11;s:15:\"attachment_link\";i:12;s:10:\"created_by\";i:13;s:11:\"assigned_to\";i:14;s:8:\"division\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:17:\"App\\Models\\Letter\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"letters\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:19:{s:2:\"id\";i:26;s:10:\"company_id\";N;s:13:\"letter_number\";s:18:\"IT/SK/2025/09/0001\";s:11:\"letter_type\";s:8:\"outgoing\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:17:\"jjjjjjjjjjjjjjjjj\";s:6:\"sender\";N;s:9:\"recipient\";s:9:\"hhhhhhhhh\";s:13:\"date_received\";N;s:9:\"date_sent\";s:10:\"2025-09-28\";s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:4:\"high\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-09-30 02:01:23\";s:10:\"updated_at\";s:19:\"2025-09-30 02:01:23\";}s:11:\"\0*\0original\";a:19:{s:2:\"id\";i:26;s:10:\"company_id\";N;s:13:\"letter_number\";s:18:\"IT/SK/2025/09/0001\";s:11:\"letter_type\";s:8:\"outgoing\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:17:\"jjjjjjjjjjjjjjjjj\";s:6:\"sender\";N;s:9:\"recipient\";s:9:\"hhhhhhhhh\";s:13:\"date_received\";N;s:9:\"date_sent\";s:10:\"2025-09-28\";s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:4:\"high\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-09-30 02:01:23\";s:10:\"updated_at\";s:19:\"2025-09-30 02:01:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:13:\"date_received\";s:8:\"datetime\";s:9:\"date_sent\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:2:{s:7:\"creator\";r:68;s:8:\"assignee\";r:126;}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:15:{i:0;s:13:\"letter_number\";i:1;s:11:\"letter_type\";i:2;s:7:\"subject\";i:3;s:7:\"content\";i:4;s:6:\"sender\";i:5;s:9:\"recipient\";i:6;s:13:\"date_received\";i:7;s:9:\"date_sent\";i:8;s:6:\"status\";i:9;s:8:\"priority\";i:10;s:9:\"file_path\";i:11;s:15:\"attachment_link\";i:12;s:10:\"created_by\";i:13;s:11:\"assigned_to\";i:14;s:8:\"division\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:2;O:17:\"App\\Models\\Letter\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"letters\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:19:{s:2:\"id\";i:25;s:10:\"company_id\";N;s:13:\"letter_number\";s:9:\"989786876\";s:11:\"letter_type\";s:8:\"incoming\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:13:\"kkkkkkkkkkkkk\";s:6:\"sender\";s:3:\"ada\";s:9:\"recipient\";N;s:13:\"date_received\";s:10:\"2025-10-01\";s:9:\"date_sent\";N;s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:3:\"low\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-09-30 01:45:31\";s:10:\"updated_at\";s:19:\"2025-09-30 01:45:31\";}s:11:\"\0*\0original\";a:19:{s:2:\"id\";i:25;s:10:\"company_id\";N;s:13:\"letter_number\";s:9:\"989786876\";s:11:\"letter_type\";s:8:\"incoming\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:13:\"kkkkkkkkkkkkk\";s:6:\"sender\";s:3:\"ada\";s:9:\"recipient\";N;s:13:\"date_received\";s:10:\"2025-10-01\";s:9:\"date_sent\";N;s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:3:\"low\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-09-30 01:45:31\";s:10:\"updated_at\";s:19:\"2025-09-30 01:45:31\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:13:\"date_received\";s:8:\"datetime\";s:9:\"date_sent\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:2:{s:7:\"creator\";r:68;s:8:\"assignee\";r:126;}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:15:{i:0;s:13:\"letter_number\";i:1;s:11:\"letter_type\";i:2;s:7:\"subject\";i:3;s:7:\"content\";i:4;s:6:\"sender\";i:5;s:9:\"recipient\";i:6;s:13:\"date_received\";i:7;s:9:\"date_sent\";i:8;s:6:\"status\";i:9;s:8:\"priority\";i:10;s:9:\"file_path\";i:11;s:15:\"attachment_link\";i:12;s:10:\"created_by\";i:13;s:11:\"assigned_to\";i:14;s:8:\"division\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1759585099),
('laravel-cache-superadmin_stats', 'a:5:{s:11:\"total_users\";i:118;s:15:\"total_companies\";i:1;s:9:\"site_name\";s:22:\"Sistem Manajemen Surat\";s:27:\"email_notifications_enabled\";b:1;s:18:\"mail_config_status\";a:7:{s:6:\"driver\";s:3:\"log\";s:4:\"host\";s:9:\"127.0.0.1\";s:4:\"port\";s:4:\"2525\";s:8:\"username\";N;s:12:\"from_address\";s:17:\"hello@example.com\";s:9:\"from_name\";s:7:\"Laravel\";s:6:\"status\";s:14:\"not_configured\";}}', 1762916196);

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `companies`
--

CREATE TABLE `companies` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `companies`
--

INSERT INTO `companies` (`id`, `name`, `logo_path`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'ddddddddddddddd', 'company_logos/1759170413_IMG-20250929-WA0011.jpg', 1, '2025-09-29 11:26:53', '2025-09-29 11:26:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_pesanan`
--

CREATE TABLE `detail_pesanan` (
  `id_detail` int NOT NULL,
  `id_pesanan` int DEFAULT NULL,
  `id_produk` int DEFAULT NULL,
  `jumlah` int DEFAULT NULL,
  `subtotal` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `dispositions`
--

CREATE TABLE `dispositions` (
  `id` bigint UNSIGNED NOT NULL,
  `letter_id` bigint UNSIGNED NOT NULL,
  `from_user_id` bigint UNSIGNED NOT NULL,
  `to_user_id` bigint UNSIGNED NOT NULL,
  `note` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','in_progress','completed','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `priority` enum('low','medium','high','urgent') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'medium',
  `due_date` datetime NOT NULL,
  `completed_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jenis_surat`
--

CREATE TABLE `jenis_surat` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `klasifikasi_surat`
--

CREATE TABLE `klasifikasi_surat` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `letters`
--

CREATE TABLE `letters` (
  `id` bigint UNSIGNED NOT NULL,
  `company_id` bigint UNSIGNED DEFAULT NULL,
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
  `attachment_link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint UNSIGNED NOT NULL,
  `assigned_to` bigint UNSIGNED DEFAULT NULL,
  `division` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `letters`
--

INSERT INTO `letters` (`id`, `company_id`, `letter_number`, `letter_type`, `subject`, `content`, `sender`, `recipient`, `date_received`, `date_sent`, `status`, `priority`, `file_path`, `attachment_link`, `created_by`, `assigned_to`, `division`, `created_at`, `updated_at`) VALUES
(25, NULL, '989786876', 'incoming', 'kkkk', 'kkkkkkkkkkkkk', 'ada', NULL, '2025-10-01', NULL, 'draft', 'low', NULL, 'https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true', 1, 6, 'IT', '2025-09-29 18:45:31', '2025-09-29 18:45:31'),
(26, NULL, 'IT/SK/2025/09/0001', 'outgoing', 'kkkk', 'jjjjjjjjjjjjjjjjj', NULL, 'hhhhhhhhh', NULL, '2025-09-28', 'draft', 'high', NULL, 'https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true', 1, 6, 'IT', '2025-09-29 19:01:23', '2025-09-29 19:01:23'),
(27, NULL, 'IT/SK/2025/10/0001', 'outgoing', 'kkkk', 'nnnnnnnnnnnnnnnn', NULL, 'hhhhhhhhh', NULL, '2025-10-02', 'draft', 'medium', NULL, 'https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true', 1, 6, 'IT', '2025-10-01 21:18:11', '2025-10-01 21:18:11');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2024_01_01_000001_update_users_table', 1),
(5, '2024_01_01_000002_create_letters_table', 1),
(6, '2024_01_01_000003_create_dispositions_table', 1),
(7, '2024_01_01_000004_create_personal_access_tokens_table', 1),
(8, '2024_01_01_000005_create_notifications_table', 1),
(9, '2025_09_29_000006_add_attachment_link_to_letters', 2),
(10, '2025_09_29_000007_add_avatar_path_to_users', 2),
(11, '2025_09_29_000008_create_companies_table', 3),
(12, '2025_09_29_000009_add_company_id_to_users_and_letters', 3),
(13, '2025_09_30_011823_add_whatsapp_number_to_users_table', 4),
(14, '2025_09_30_022023_add_whatsapp_fields_to_users_table', 5),
(15, '2025_10_02_092421_create_settings_table', 5),
(16, '2025_10_03_093816_add_email_notifications_to_users_table', 6),
(17, '2025_10_04_003045_add_database_indexes_for_optimization', 7),
(18, '2025_10_04_003228_remove_whatsapp_fields_from_users_table', 7),
(19, '2025_10_04_005549_add_whatsapp_fields_to_users_table', 7),
(20, '2025_10_25_051155_add_division_to_users_table', 8),
(21, '2025_11_05_012124_add_is_superadmin_to_users_table', 8),
(22, '2025_11_05_020106_create_jenis_surat_table', 9),
(23, '2025_11_05_020112_create_klasifikasi_surat_table', 9),
(24, '2025_11_05_020116_create_sifat_surat_table', 9),
(25, '2025_11_05_020119_create_unit_kerja_table', 9),
(26, '2025_11_05_020122_create_asal_tujuan_surat_table', 9);

-- --------------------------------------------------------

--
-- Struktur dari tabel `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ;

--
-- Dumping data untuk tabel `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `type`, `title`, `message`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
(55, 6, 'letter', 'Surat Dibuat', 'Surat \'kkkk\' telah dibuat', '{\"letter_id\":25,\"action\":\"dibuat\"}', '2025-10-03 02:49:50', '2025-09-29 18:45:31', '2025-10-03 02:49:50'),
(56, 6, 'letter', 'Surat Dibuat', 'Surat \'kkkk\' telah dibuat', '{\"letter_id\":26,\"action\":\"dibuat\"}', '2025-10-03 02:49:50', '2025-09-29 19:01:23', '2025-10-03 02:49:50'),
(57, 6, 'letter', 'Surat Dibuat', 'Surat \'kkkk\' telah dibuat', '{\"whatsapp_sent\":true}', '2025-10-03 02:49:50', '2025-09-29 19:01:23', '2025-10-03 02:49:50'),
(58, 6, 'letter', 'Surat Dibuat', 'Surat \'kkkk\' telah dibuat', '{\"letter_id\":27,\"action\":\"dibuat\"}', '2025-10-03 02:49:50', '2025-10-01 21:18:11', '2025-10-03 02:49:50'),
(59, 6, 'letter', 'Surat Dibuat', 'Surat \'kkkk\' telah dibuat', '{\"whatsapp_sent\":true}', '2025-10-04 06:36:35', '2025-10-01 21:18:12', '2025-10-04 06:36:35');

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int NOT NULL,
  `nama_pelanggan` varchar(100) DEFAULT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `alamat` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesanan`
--

CREATE TABLE `pesanan` (
  `id_pesanan` int NOT NULL,
  `id_pelanggan` int DEFAULT NULL,
  `tanggal_pesan` date DEFAULT NULL,
  `total_harga` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id_produk` int NOT NULL,
  `nama_produk` varchar(100) DEFAULT NULL,
  `harga` decimal(10,2) DEFAULT NULL,
  `stok` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('fcgAvlnpifD8ViMpem3H7Q9czOJnTqa6TaR9m5gt', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieXJLcVZrYUdPcnV3UVM0eElXZkZCZWd4eFFRMDgzSGk1UjhZN0hKaiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1762915894),
('tV3Vnc1t9ktQ83SLFNHuXKEMjBArYTkfcVmkP7Ik', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiUGNyNmZ4Z2QwQkRhV2R0Wk91dFUzNFBZbVZnOGFldEh6UHNHRWVSRyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zdXBlcmFkbWluL2VtYWlsL3N0YXRzIjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1762313109),
('U5aaKpwU9MWfSvo9GOPr805CZaxzBiPt4RNSUbi6', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiaXozV1NaalZTQUg3eHlDeGJiNHF3ZUxwMkVMbVQ1TzhsS2VRN1lMWCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hcGkvbm90aWZpY2F0aW9ucyI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjM7fQ==', 1762916916);

-- --------------------------------------------------------

--
-- Struktur dari tabel `settings`
--

CREATE TABLE `settings` (
  `id` bigint UNSIGNED NOT NULL,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'text',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES
(1, 'site_name', 'Sistem Manajemen Surat', 'text', '2025-10-02 02:24:58', '2025-10-02 02:24:58'),
(2, 'whatsapp_enabled', 'true', 'boolean', '2025-10-02 02:24:58', '2025-10-02 03:24:28'),
(3, 'whatsapp_qr_code', NULL, 'text', '2025-10-02 02:24:58', '2025-10-02 02:24:58'),
(4, 'whatsapp_status', 'pending', 'text', '2025-10-02 02:24:58', '2025-10-02 19:42:36');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sifat_surat`
--

CREATE TABLE `sifat_surat` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `unit_kerja`
--

CREATE TABLE `unit_kerja` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `company_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','pimpinan','staff') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'staff',
  `is_superadmin` tinyint(1) NOT NULL DEFAULT '0',
  `division` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `position` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp_notifications` tinyint(1) NOT NULL DEFAULT '0',
  `email_notifications` tinyint(1) NOT NULL DEFAULT '1',
  `avatar_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `company_id`, `name`, `email`, `role`, `is_superadmin`, `division`, `position`, `phone`, `whatsapp_number`, `whatsapp_notifications`, `email_notifications`, `avatar_path`, `is_active`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, NULL, 'fariz', 'admin@demo.com', 'admin', 1, 'IT', 'System Administrator', '+6281234567890', NULL, 0, 1, 'avatars/1759169733_IMG-20250929-WA0008.jpg', 1, NULL, '$2y$12$UjSicgq6vqePK9p.yVWS9eM/U/8rkTUJ1mEyGiRz8erGJTg0ju7gK', NULL, '2025-09-28 21:03:29', '2025-09-29 16:10:51'),
(2, NULL, 'Admin 2', 'admin2@demo.com', 'admin', 0, 'IT', 'System Administrator', '+6281234567891', NULL, 0, 1, NULL, 1, NULL, '$2y$12$PViOAaIUf3N.jOxuypAO7elBU36XAMGRlm76xVrKuN2OYOgyUPTKO', NULL, '2025-09-28 21:03:29', '2025-09-28 21:03:29'),
(3, NULL, 'Direktur Utama', 'direktur@demo.com', 'pimpinan', 0, 'Direksi', 'Direktur', '+6281234567892', NULL, 0, 1, NULL, 1, NULL, '$2y$12$SXJgr7AoigMTINNEwFVzD.GMJd1iwqOO6hqVOXTPmJcEKebWOg6gC', NULL, '2025-09-28 21:03:30', '2025-09-28 21:03:30'),
(4, NULL, 'Komisaris Utama', 'komisaris@demo.com', 'pimpinan', 0, 'Komisaris', 'Komisaris', '+6281234567893', NULL, 0, 1, NULL, 1, NULL, '$2y$12$G4Gcvns0xpgugAqFPALMt.nPxlogYv4MVZ.mgngnA76kzCAHNGvYu', NULL, '2025-09-28 21:03:30', '2025-09-28 21:03:30'),
(5, NULL, 'Penanggung Jawab', 'pimpinan@demo.com', 'pimpinan', 0, 'Operasional', 'Penanggung Jawab', '+6281234567894', NULL, 0, 1, NULL, 1, NULL, '$2y$12$uyqEp0myrUJDi1m.9xYVzOIbAxlj0hTdqWFsAhm6ALO3nNMvq2djC', NULL, '2025-09-28 21:03:30', '2025-09-28 21:03:30'),
(6, NULL, 'Staff Personalia', 'staff@demo.com', 'staff', 0, 'Personalia/HR', 'Staff HR', '6283863378507', NULL, 0, 1, NULL, 1, NULL, '$2y$12$3g3lA2dA9t/oL9TJZpQawO87Zp4T5ooAOd4XDSTOHBCXUMJsCeZFq', NULL, '2025-09-28 21:03:30', '2025-09-29 18:46:56'),
(7, NULL, 'Staff Keuangan', 'keuangan@demo.com', 'staff', 0, 'Keuangan/Akuntansi', 'Staff Keuangan', '+6281234567896', NULL, 0, 1, NULL, 1, NULL, '$2y$12$OoUFXledVNKCSl1SNIxLnOjcYiyszWr/3I.Vjq10l9h3JpTZoFYi6', NULL, '2025-09-28 21:03:30', '2025-09-28 21:03:30'),
(8, NULL, 'Staff Perpajakan', 'pajak@demo.com', 'staff', 0, 'Perpajakan', 'Staff Pajak', '+6281234567897', NULL, 0, 1, NULL, 1, NULL, '$2y$12$C.XQrXorgJy87gVnSss4DenVyx3G25e6iZckifk.xOLI7IbO.Nidi', NULL, '2025-09-28 21:03:31', '2025-09-28 21:03:31'),
(9, NULL, 'Staff Operasional', 'operasional@demo.com', 'staff', 0, 'Operasional', 'Staff Operasional', '+6281234567898', NULL, 0, 1, NULL, 1, NULL, '$2y$12$9mse6JjdyI8pSK9eHNJHkOVzrAhTVGR36asDYP3yzLb54FX7gDxGu', NULL, '2025-09-28 21:03:31', '2025-09-28 21:03:31'),
(10, NULL, 'Staff Pengadaan', 'pengadaan@demo.com', 'staff', 0, 'Pengadaan', 'Staff Pengadaan', '+6281234567899', NULL, 0, 1, NULL, 1, NULL, '$2y$12$Q6CDm2l8PQEV0wPIHBn0TOQtCexRddSu8PDj/ZDZL0rzd3oj.xzCu', NULL, '2025-09-28 21:03:31', '2025-09-28 21:03:31'),
(11, NULL, 'Staff IT', 'it@demo.com', 'staff', 0, 'IT/Media Kreatif', 'Staff IT', '+6281234567800', NULL, 0, 1, NULL, 1, NULL, '$2y$12$DNHkgI2YheZISewqyqUV8e88ZbFZpESiO7jPKd5efqqSLY408QP6.', NULL, '2025-09-28 21:03:31', '2025-09-28 21:03:31'),
(13, NULL, 'Super Admin', 'superadmin@example.com', 'admin', 0, 'IT', 'Super Administrator', '+6281234567890', NULL, 0, 1, NULL, 1, NULL, '$2y$12$WXeSl4lt6AlbrvE3X8EoY.YM2ewqwDtEGu8Y7I0vP8EWvsxDp/U/2', NULL, '2025-10-02 02:20:56', '2025-10-02 02:20:56'),
(14, NULL, 'Ahmad Rizki', 'ahmad.rizki@demo.com', 'staff', 0, 'IT/Media Kreatif', 'Web Developer', '+881234567900', NULL, 0, 1, NULL, 1, NULL, '$2y$12$EBQoaDZyA50HKWPvdSL37ONzmuo/na4xO5ZGr.Hc3MowQ/YEBbL0u', NULL, '2025-11-04 18:05:56', '2025-11-04 18:05:56'),
(15, NULL, 'Budi Santoso', 'budi.santoso@demo.com', 'staff', 0, 'IT/Media Kreatif', 'Graphic Designer', '+881234567901', NULL, 0, 1, NULL, 1, NULL, '$2y$12$s8JbAdsm.fk7BkSZXulhQes8eYv2WX3JmZDqCvFaAiZ7Id4f/c3I2', NULL, '2025-11-04 18:05:56', '2025-11-04 18:05:56'),
(16, NULL, 'Citra Dewi', 'citra.dewi@demo.com', 'staff', 0, 'IT/Media Kreatif', 'UI/UX Designer', '+881234567902', NULL, 0, 1, NULL, 1, NULL, '$2y$12$TFMdv1J6M6JJhTqFStKmyupMoheRbvryT4k98eH5nRx5C9ywbsBLq', NULL, '2025-11-04 18:05:57', '2025-11-04 18:05:57'),
(17, NULL, 'Dedi Kurniawan', 'dedi.kurniawan@demo.com', 'staff', 0, 'IT/Media Kreatif', 'System Analyst', '+881234567903', NULL, 0, 1, NULL, 1, NULL, '$2y$12$dJ6ITi1tHxjDUQVdP1RIR.cTdm.Me2MuD9pxBzSZKMfsz7dtVMCdK', NULL, '2025-11-04 18:05:57', '2025-11-04 18:05:57'),
(18, NULL, 'Eka Putri', 'eka.putri@demo.com', 'staff', 0, 'IT/Media Kreatif', 'Content Creator', '+881234567904', NULL, 0, 1, NULL, 1, NULL, '$2y$12$RT5H0TorhbeS21D2S2VkRegDDz25ll.BWa.L82enem2bQyG9oEEta', NULL, '2025-11-04 18:05:57', '2025-11-04 18:05:57'),
(19, NULL, 'Faisal Rahman', 'faisal.rahman@demo.com', 'staff', 0, 'Keuangan/Akuntansi', 'Accountant', '+881234567905', NULL, 0, 1, NULL, 1, NULL, '$2y$12$qhpBTIGDPuZW44EbaLVFL.0Gc4mKuB2twMWhgvT0.x0g0fY.s7aw2', NULL, '2025-11-04 18:05:58', '2025-11-04 18:05:58'),
(20, NULL, 'Gita Sari', 'gita.sari@demo.com', 'staff', 0, 'Keuangan/Akuntansi', 'Finance Staff', '+881234567906', NULL, 0, 1, NULL, 1, NULL, '$2y$12$sDK0AkXPrepNJp5qOhGOkuBawZN5xSUSatwyLe.lXSW8dAkWb6PTO', NULL, '2025-11-04 18:05:58', '2025-11-04 18:05:58'),
(21, NULL, 'Hadi Wijaya', 'hadi.wijaya@demo.com', 'staff', 0, 'Keuangan/Akuntansi', 'Accounting Officer', '+881234567907', NULL, 0, 1, NULL, 1, NULL, '$2y$12$MuelnDXDFtwhri5/rTOa0.d6AlXeQi.aCnZfp.LvU7SzMkDmAK.5K', NULL, '2025-11-04 18:05:59', '2025-11-04 18:05:59'),
(22, NULL, 'Indah Permata', 'indah.permata@demo.com', 'staff', 0, 'Keuangan/Akuntansi', 'Bookkeeper', '+881234567908', NULL, 0, 1, NULL, 1, NULL, '$2y$12$oF2vClo1OB2g6HKKqKjdBu8LixV0r7n9ZNtfhnCMibJZ8diAM1xEe', NULL, '2025-11-04 18:05:59', '2025-11-04 18:05:59'),
(23, NULL, 'Joko Prasetyo', 'joko.prasetyo@demo.com', 'staff', 0, 'Keuangan/Akuntansi', 'Financial Analyst', '+881234567909', NULL, 0, 1, NULL, 1, NULL, '$2y$12$n1Hew1/JG7cnJfyAmT/wCufBdFfNZnKpPgubJ1v6G/k1x3.8kHM1K', NULL, '2025-11-04 18:06:00', '2025-11-04 18:06:00'),
(24, NULL, 'Kartika Sari', 'kartika.sari@demo.com', 'staff', 0, 'Operasional', 'Operations Staff', '+881234567910', NULL, 0, 1, NULL, 1, NULL, '$2y$12$NKd8awxWQ1ZiSQVyEeVWkOq4cNNQ2XzMhUCHhxC5VOvEvo2p5rwMO', NULL, '2025-11-04 18:06:00', '2025-11-04 18:06:00'),
(25, NULL, 'Lukman Hakim', 'lukman.hakim@demo.com', 'staff', 0, 'Operasional', 'Operations Officer', '+881234567911', NULL, 0, 1, NULL, 1, NULL, '$2y$12$nW.iKDB5U3W.NKzzlM04z.E6qX4YtrIuYDj.Re6KQRm1Drhrzatf2', NULL, '2025-11-04 18:06:00', '2025-11-04 18:06:00'),
(26, NULL, 'Maya Indira', 'maya.indira@demo.com', 'staff', 0, 'Operasional', 'Operations Coordinator', '+881234567912', NULL, 0, 1, NULL, 1, NULL, '$2y$12$/UQMQfFiQVE5.terxh/tZugzufyuEM4HDOSFEEAlCh50FgV5lGNjG', NULL, '2025-11-04 18:06:01', '2025-11-04 18:06:01'),
(27, NULL, 'Nugroho Adi', 'nugroho.adi@demo.com', 'staff', 0, 'Operasional', 'Logistics Staff', '+881234567913', NULL, 0, 1, NULL, 1, NULL, '$2y$12$..hP8pqjR7H/y9TKOys/XeTTsGxTKk/VPne9j20ntxUGq.zPx8jYe', NULL, '2025-11-04 18:06:01', '2025-11-04 18:06:01'),
(28, NULL, 'Oktavia Putri', 'oktavia.putri@demo.com', 'staff', 0, 'Operasional', 'Field Officer', '+881234567914', NULL, 0, 1, NULL, 1, NULL, '$2y$12$8BAITdjXehmOfe2cxErX8upSTRkcm.fhRpfnRROu3U0x3JHfT0pTm', NULL, '2025-11-04 18:06:01', '2025-11-04 18:06:01'),
(29, NULL, 'Pandu Wibowo', 'pandu.wibowo@demo.com', 'staff', 0, 'Pengadaan', 'Procurement Officer', '+881234567915', NULL, 0, 1, NULL, 1, NULL, '$2y$12$yFMgWwmyg2TQ57Gg84yeeOjifsOtkzcDHPmjxHlg.sBQCSi.7G9hq', NULL, '2025-11-04 18:06:01', '2025-11-04 18:06:01'),
(30, NULL, 'Qori Sandria', 'qori.sandria@demo.com', 'staff', 0, 'Pengadaan', 'Purchasing Staff', '+881234567916', NULL, 0, 1, NULL, 1, NULL, '$2y$12$h41Os3Fts4vIIESDwE7.vese9AbEhUhjmpt.xIOBelpC50UIxxYu6', NULL, '2025-11-04 18:06:02', '2025-11-04 18:06:02'),
(31, NULL, 'Rizki Pratama', 'rizki.pratama@demo.com', 'staff', 0, 'Pengadaan', 'Procurement Analyst', '+881234567917', NULL, 0, 1, NULL, 1, NULL, '$2y$12$yyN8cE9f7/abGuJ49MbOJ.vRIe0lAytoVz.O4fQhsim.bsJMa05sK', NULL, '2025-11-04 18:06:02', '2025-11-04 18:06:02'),
(32, NULL, 'Sari Dewanti', 'sari.dewanti@demo.com', 'staff', 0, 'Pengadaan', 'Vendor Relations', '+881234567918', NULL, 0, 1, NULL, 1, NULL, '$2y$12$kN.YdC1lrm7lT13kRfUAoObf0nlkUhg2VB/QlZhF788laSejirRUu', NULL, '2025-11-04 18:06:02', '2025-11-04 18:06:02'),
(33, NULL, 'Taufik Hidayat', 'taufik.hidayat@demo.com', 'staff', 0, 'Pengadaan', 'Supply Chain Staff', '+881234567919', NULL, 0, 1, NULL, 1, NULL, '$2y$12$FLTm1sWdEf2d6huenYAzFefLdwQspOAD4VCzV8UlMv9VIPRceDS7C', NULL, '2025-11-04 18:06:02', '2025-11-04 18:06:02'),
(34, NULL, 'Umi Kalsum', 'umi.kalsum@demo.com', 'staff', 0, 'Perpajakan', 'Tax Officer', '+881234567920', NULL, 0, 1, NULL, 1, NULL, '$2y$12$IbgIRaxeaBsVZh8n.CuJkOx.G1X3IclcCs08tYVczaD1XTuC11L4.', NULL, '2025-11-04 18:06:03', '2025-11-04 18:06:03'),
(35, NULL, 'Vino Mahendra', 'vino.mahendra@demo.com', 'staff', 0, 'Perpajakan', 'Tax Consultant', '+881234567921', NULL, 0, 1, NULL, 1, NULL, '$2y$12$hj2JIboJlW1DvFcOu9smiuULYium4qTZie7j30R5Bj/WIUmO.C4hS', NULL, '2025-11-04 18:06:03', '2025-11-04 18:06:03'),
(36, NULL, 'Winda Sari', 'winda.sari@demo.com', 'staff', 0, 'Perpajakan', 'Tax Staff', '+881234567922', NULL, 0, 1, NULL, 1, NULL, '$2y$12$yXmBX0QrSvnd0lWigzoQNeh0ywaDw0X530Ygy2XsmqxtFbgEhheq.', NULL, '2025-11-04 18:06:03', '2025-11-04 18:06:03'),
(37, NULL, 'Yoga Pratama', 'yoga.pratama@demo.com', 'staff', 0, 'Perpajakan', 'Tax Analyst', '+881234567923', NULL, 0, 1, NULL, 1, NULL, '$2y$12$XXPboKEgnjmkCpuxdSOrYujf81dj4/l5DPjMtww11VQu2pscfIZ4q', NULL, '2025-11-04 18:06:04', '2025-11-04 18:06:04'),
(38, NULL, 'Zahra Fitri', 'zahra.fitri@demo.com', 'staff', 0, 'Perpajakan', 'Tax Compliance', '+881234567924', NULL, 0, 1, NULL, 1, NULL, '$2y$12$emZrUePq3M5mnzpKV/Q6SOEhDwi4a.Y9/vtUakNMLeQ.0nV/sQbp2', NULL, '2025-11-04 18:06:04', '2025-11-04 18:06:04'),
(39, NULL, 'Ade Kurniawan', 'ade.kurniawan@demo.com', 'staff', 0, 'Personalia/HR', 'HR Officer', '+881234567925', NULL, 0, 1, NULL, 1, NULL, '$2y$12$kQ07VrW0tl.wgZojaS4ZaOeG2XEaZH7VrY0cuIpza0bhTn/a.SbUW', NULL, '2025-11-04 18:06:04', '2025-11-04 18:06:04'),
(40, NULL, 'Bayu Anggara', 'bayu.anggara@demo.com', 'staff', 0, 'Personalia/HR', 'Recruitment Staff', '+881234567926', NULL, 0, 1, NULL, 1, NULL, '$2y$12$0g/RgckBcf5ad8AZjGMrqOGsrBnCWn1hgtPfMHEtX3fq9g6DcCJgi', NULL, '2025-11-04 18:06:04', '2025-11-04 18:06:04'),
(41, NULL, 'Cinta Kasih', 'cinta.kasih@demo.com', 'staff', 0, 'Personalia/HR', 'HR Development', '+881234567927', NULL, 0, 1, NULL, 1, NULL, '$2y$12$GXApymK8vQlMGzDGwOwVW.jQgwYYPwcnFDgKstTesQHZY.rnKWcCa', NULL, '2025-11-04 18:06:05', '2025-11-04 18:06:05'),
(42, NULL, 'Dani Ramadhan', 'dani.ramadhan@demo.com', 'staff', 0, 'Personalia/HR', 'Payroll Officer', '+881234567928', NULL, 0, 1, NULL, 1, NULL, '$2y$12$JNkIUPP2GukppNDPGMrYR.tx4HkVIGuQRo8wD1OyeZMFoiL2as0n6', NULL, '2025-11-04 18:06:05', '2025-11-04 18:06:05'),
(43, NULL, 'Erlina Sari', 'erlina.sari@demo.com', 'staff', 0, 'Personalia/HR', 'Training Coordinator', '+881234567929', NULL, 0, 1, NULL, 1, NULL, '$2y$12$Ijoz85BmjaGnwXdPnkb7SOBgVTLBC4imCdbuvVH.pkpVWxt2FvhSW', NULL, '2025-11-04 18:06:05', '2025-11-04 18:06:05'),
(44, NULL, 'Andi Wijaya', 'personaliahr0@demo.com', 'staff', 0, 'Personalia/HR', 'Staff HR', '+628121894046', NULL, 0, 1, NULL, 1, NULL, '$2y$12$KF/GZeY6rzBZV0AnAQDlt./RtYsfqidwjn.7AaBEtf8J4c8Wh.pvq', NULL, '2025-11-04 18:10:56', '2025-11-04 18:10:56'),
(45, NULL, 'Siti Nurhaliza', 'personaliahr1@demo.com', 'staff', 0, 'Personalia/HR', 'Staff Personalia', '+628712636825', NULL, 0, 1, NULL, 1, NULL, '$2y$12$xByy1SCOI0aB6KEt/rqh0.SKmx0ymvIVfopumfVxms/NolqkBjmhe', NULL, '2025-11-04 18:10:56', '2025-11-04 18:10:56'),
(46, NULL, 'Budi Santoso', 'personaliahr2@demo.com', 'staff', 0, 'Personalia/HR', 'Staff Rekrutmen', '+628464971345', NULL, 0, 1, NULL, 1, NULL, '$2y$12$2SUiISPu5XA89lolKw7uy.tOblnkvXyrXbiaRuSkVpJhWvNCRXKJa', NULL, '2025-11-04 18:10:56', '2025-11-04 18:10:56'),
(47, NULL, 'Dewi Lestari', 'personaliahr3@demo.com', 'staff', 0, 'Personalia/HR', 'Staff Training', '+628444921249', NULL, 0, 1, NULL, 1, NULL, '$2y$12$BEcaJcGSRGrsxwYaOLic1ewk3olTNOFGnY3sianjSgh1XHkqasr2.', NULL, '2025-11-04 18:10:57', '2025-11-04 18:10:57'),
(48, NULL, 'Eko Prasetyo', 'personaliahr4@demo.com', 'staff', 0, 'Personalia/HR', 'Staff Payroll', '+628950435432', NULL, 0, 1, NULL, 1, NULL, '$2y$12$lbFZLyVE3OBA3T5K60WlhelJXaz/AweZjZgcOyh8riYcCZg/OeZ42', NULL, '2025-11-04 18:10:57', '2025-11-04 18:10:57'),
(49, NULL, 'Rina Kartika', 'keuanganakuntansi0@demo.com', 'staff', 0, 'Keuangan/Akuntansi', 'Staff Akuntansi', '+628982719978', NULL, 0, 1, NULL, 1, NULL, '$2y$12$N.1NZzbw4gZwwLMXCISf4unMquvMPeevHvNZikLN6FnF9eTM4K/la', NULL, '2025-11-04 18:10:57', '2025-11-04 18:10:57'),
(50, NULL, 'Fajar Nugroho', 'keuanganakuntansi1@demo.com', 'staff', 0, 'Keuangan/Akuntansi', 'Staff Keuangan', '+628664446642', NULL, 0, 1, NULL, 1, NULL, '$2y$12$vcg5OmxT2kj9JQJiB9b4U.O5Wc95iGvMoZGZMLte70Bd3DkaYw8zW', NULL, '2025-11-04 18:10:57', '2025-11-04 18:10:57'),
(51, NULL, 'Maya Sari', 'keuanganakuntansi2@demo.com', 'staff', 0, 'Keuangan/Akuntansi', 'Staff Accounting', '+628641377211', NULL, 0, 1, NULL, 1, NULL, '$2y$12$DU/6nv22xOQ.1DFJVDH/YeDpgjbp/XqE1RwSxQ4x79Wpa3Z6XxC2q', NULL, '2025-11-04 18:10:58', '2025-11-04 18:10:58'),
(52, NULL, 'Ahmad Fauzi', 'keuanganakuntansi3@demo.com', 'staff', 0, 'Keuangan/Akuntansi', 'Staff Buku Besar', '+628750507679', NULL, 0, 1, NULL, 1, NULL, '$2y$12$kSuCrHcsnUQDCmov7ddaZOvYoehqwAr7ZHTbA/20ClKi12KzD5.Z6', NULL, '2025-11-04 18:10:58', '2025-11-04 18:10:58'),
(53, NULL, 'Lina Mariani', 'keuanganakuntansi4@demo.com', 'staff', 0, 'Keuangan/Akuntansi', 'Staff Kas', '+628742306955', NULL, 0, 1, NULL, 1, NULL, '$2y$12$.tHk1Yba4d9h3BpTf/d.5OsulXg.UK9HqTMUSYgQJHVC64KBv3VWC', NULL, '2025-11-04 18:10:58', '2025-11-04 18:10:58'),
(54, NULL, 'Rizki Pratama', 'perpajakan0@demo.com', 'staff', 0, 'Perpajakan', 'Staff Pajak', '+628900741607', NULL, 0, 1, NULL, 1, NULL, '$2y$12$bwjX/497gSbP3dz7MJmB6OoqbpSlLX53BabVAOZ5Z8i4ulORC4F6.', NULL, '2025-11-04 18:10:58', '2025-11-04 18:10:58'),
(55, NULL, 'Dian Permata', 'perpajakan1@demo.com', 'staff', 0, 'Perpajakan', 'Staff Tax Compliance', '+628673272375', NULL, 0, 1, NULL, 1, NULL, '$2y$12$uZq1UX9kBdJZSyKvkuokYuErNzWmdmTdEqSUmHZ4zwhhTaTywWSC2', NULL, '2025-11-04 18:10:59', '2025-11-04 18:10:59'),
(56, NULL, 'Hendra Gunawan', 'perpajakan2@demo.com', 'staff', 0, 'Perpajakan', 'Staff Tax Planning', '+628376081638', NULL, 0, 1, NULL, 1, NULL, '$2y$12$be1wKi0M4RFbpvrEOFuUSuolcZyfMRZSDaFPObD8bvmkhN83PXZki', NULL, '2025-11-04 18:10:59', '2025-11-04 18:10:59'),
(57, NULL, 'Indah Sari', 'perpajakan3@demo.com', 'staff', 0, 'Perpajakan', 'Staff Tax Reporting', '+628338062455', NULL, 0, 1, NULL, 1, NULL, '$2y$12$RcGnxGiReqxS0LNIW/wUOOPM7WKuDnlaZdu3i8f.BTB33zFxqpRV.', NULL, '2025-11-04 18:10:59', '2025-11-04 18:10:59'),
(58, NULL, 'Joko Widodo', 'perpajakan4@demo.com', 'staff', 0, 'Perpajakan', 'Staff Tax Audit', '+628778284337', NULL, 0, 1, NULL, 1, NULL, '$2y$12$.i62ZDL8eZVg3qICM1NIM.LZGeTej6UxDO99sEAw9iJc.0RLKiHxy', NULL, '2025-11-04 18:10:59', '2025-11-04 18:10:59'),
(59, NULL, 'Kartika Dewi', 'operasional0@demo.com', 'staff', 0, 'Operasional', 'Staff Operasional', '+628711302599', NULL, 0, 1, NULL, 1, NULL, '$2y$12$DosLhDZBhSpu0a9vaZyXaO1Xlr1No.y6XaWVJXIBaFk3iTuq3MnRK', NULL, '2025-11-04 18:11:00', '2025-11-04 18:11:00'),
(60, NULL, 'Lukman Hakim', 'operasional1@demo.com', 'staff', 0, 'Operasional', 'Staff Operations', '+628301701869', NULL, 0, 1, NULL, 1, NULL, '$2y$12$wP/rkVK8ogbouu.WBeZBNeQIU.xorN98b.fhCdy3FIVLQP0gnwNoG', NULL, '2025-11-04 18:11:00', '2025-11-04 18:11:00'),
(61, NULL, 'Nina Sari', 'operasional2@demo.com', 'staff', 0, 'Operasional', 'Staff Logistik', '+628563428501', NULL, 0, 1, NULL, 1, NULL, '$2y$12$EcflkOe9gwrZ0B.thO8I2eHI9yzDUK178XD3KyDpjcZflxDPVeHsy', NULL, '2025-11-04 18:11:00', '2025-11-04 18:11:00'),
(62, NULL, 'Omar Syahputra', 'operasional3@demo.com', 'staff', 0, 'Operasional', 'Staff Production', '+628148732800', NULL, 0, 1, NULL, 1, NULL, '$2y$12$ft0bgs7/iFmi/huX413MiO3wizazor27tSqZ7rGS1StQOzTFfdGAK', NULL, '2025-11-04 18:11:00', '2025-11-04 18:11:00'),
(63, NULL, 'Putri Anggraini', 'operasional4@demo.com', 'staff', 0, 'Operasional', 'Staff Warehouse', '+628376937735', NULL, 0, 1, NULL, 1, NULL, '$2y$12$ipBuNUyHaJTUWwpDDXQCX.SEI1OYN97BvH4XrxvJKbV8YShpevrx.', NULL, '2025-11-04 18:11:01', '2025-11-04 18:11:01'),
(64, NULL, 'Qori Sandria', 'pengadaan0@demo.com', 'staff', 0, 'Pengadaan', 'Staff Procurement', '+628821967746', NULL, 0, 1, NULL, 1, NULL, '$2y$12$llHdWciEXRpJdw6jNg/clu0Lt1bP32mgb9l3TTkr.babWFZPOC1m.', NULL, '2025-11-04 18:11:01', '2025-11-04 18:11:01'),
(65, NULL, 'Rizki Ramadhan', 'pengadaan1@demo.com', 'staff', 0, 'Pengadaan', 'Staff Purchasing', '+628160509722', NULL, 0, 1, NULL, 1, NULL, '$2y$12$zSJi7JkBBUpn2UpfbAdSp.seJdf5/3w6kt38OTxL8qRVISuOdFyfO', NULL, '2025-11-04 18:11:01', '2025-11-04 18:11:01'),
(66, NULL, 'Sari Indah', 'pengadaan2@demo.com', 'staff', 0, 'Pengadaan', 'Staff Vendor', '+628195411941', NULL, 0, 1, NULL, 1, NULL, '$2y$12$UOqUz8VLxijHgqoL2DKniODqQVIjYZvCYsOvdJuz/6K9puWRktaNi', NULL, '2025-11-04 18:11:01', '2025-11-04 18:11:01'),
(67, NULL, 'Taufik Hidayat', 'pengadaan3@demo.com', 'staff', 0, 'Pengadaan', 'Staff Supply Chain', '+628836557487', NULL, 0, 1, NULL, 1, NULL, '$2y$12$MeIJnuhRyiXH9WEG0ib0AOUSjOqGxHqtXlPiGM0frdMLP8hBZq1Fm', NULL, '2025-11-04 18:11:02', '2025-11-04 18:11:02'),
(68, NULL, 'Umi Kalsum', 'pengadaan4@demo.com', 'staff', 0, 'Pengadaan', 'Staff Inventory', '+628835982019', NULL, 0, 1, NULL, 1, NULL, '$2y$12$Wn4h1FNs/Xsr30CfBTtNH.OP6iLm8fmS4xNO0uvjrp2N2cakIj3Gi', NULL, '2025-11-04 18:11:02', '2025-11-04 18:11:02'),
(69, NULL, 'Vina Panduwinata', 'itmediakreatif0@demo.com', 'staff', 0, 'IT/Media Kreatif', 'Staff IT', '+628446902124', NULL, 0, 1, NULL, 1, NULL, '$2y$12$7sI4CGkYsK05FZ9u/l1afu/fqlzk.75BaTxOvOEWhdC0rRj/qDSTe', NULL, '2025-11-04 18:11:02', '2025-11-04 18:11:02'),
(70, NULL, 'Wahyu Pratama', 'itmediakreatif1@demo.com', 'staff', 0, 'IT/Media Kreatif', 'Staff Developer', '+628331577999', NULL, 0, 1, NULL, 1, NULL, '$2y$12$jPLFaovPvYOTarnwsHU52e2xoifS7tZ4wgOENsnwrh2UH3GH74HZG', NULL, '2025-11-04 18:11:02', '2025-11-04 18:11:02'),
(71, NULL, 'Xavier Tan', 'itmediakreatif2@demo.com', 'staff', 0, 'IT/Media Kreatif', 'Staff Designer', '+628657107447', NULL, 0, 1, NULL, 1, NULL, '$2y$12$fI/7n6aKv.zftYMC4s8WYuMK1/Ab2/RkC85cTn9kXrB.PuOKOSd..', NULL, '2025-11-04 18:11:03', '2025-11-04 18:11:03'),
(72, NULL, 'Yulia Sari', 'itmediakreatif3@demo.com', 'staff', 0, 'IT/Media Kreatif', 'Staff Media', '+628664909341', NULL, 0, 1, NULL, 1, NULL, '$2y$12$0i8iSeaI7u/.ruKHx4CoTu0GxFgc8ORwBPu342AJeKp59VTmjYVja', NULL, '2025-11-04 18:11:03', '2025-11-04 18:11:03'),
(73, NULL, 'Zainal Abidin', 'itmediakreatif4@demo.com', 'staff', 0, 'IT/Media Kreatif', 'Staff Creative', '+628143607844', NULL, 0, 1, NULL, 1, NULL, '$2y$12$2KxaXQvsFUDFfBhKGtPgLOoAeM9tF3e9YBmJF5PGvz5PTL979e2za', NULL, '2025-11-04 18:11:03', '2025-11-04 18:11:03'),
(74, NULL, 'Ade Rai', 'marketing0@demo.com', 'staff', 0, 'Marketing', 'Staff Marketing', '+628569335334', NULL, 0, 1, NULL, 1, NULL, '$2y$12$9hGltfSxO.AikWTsAuxVGuKF.Paaz.lvYTT7nVzOGcBt6SgsKH4Wq', NULL, '2025-11-04 18:11:03', '2025-11-04 18:11:03'),
(75, NULL, 'Bella Shofie', 'marketing1@demo.com', 'staff', 0, 'Marketing', 'Staff Digital Marketing', '+628538121065', NULL, 0, 1, NULL, 1, NULL, '$2y$12$ieviNzhIDvRL4GX6it8HO.hzXywBn2zXFxBAEsh2Dqndc4UqRcx6W', NULL, '2025-11-04 18:11:04', '2025-11-04 18:11:04'),
(76, NULL, 'Cahya Kartika', 'marketing2@demo.com', 'staff', 0, 'Marketing', 'Staff Branding', '+628713374567', NULL, 0, 1, NULL, 1, NULL, '$2y$12$utJkCsrqzGjDinMQK7MfN.7JuzNY7tQSgQPY5RfHMIS.IOqndKXpS', NULL, '2025-11-04 18:11:04', '2025-11-04 18:11:04'),
(77, NULL, 'Dika Wardhana', 'marketing3@demo.com', 'staff', 0, 'Marketing', 'Staff Social Media', '+628426421489', NULL, 0, 1, NULL, 1, NULL, '$2y$12$/jTizPGKDDkE0X1r.GgkDuLcUG8mQohy9lBAVuud6lzrpbLRZ2BlG', NULL, '2025-11-04 18:11:04', '2025-11-04 18:11:04'),
(78, NULL, 'Eka Putri', 'marketing4@demo.com', 'staff', 0, 'Marketing', 'Staff Content', '+628950405140', NULL, 0, 1, NULL, 1, NULL, '$2y$12$xFR7p7A9EKZHyjQ.aDIf1OvDIHDwPcrwAy9hsQEOB1QvPXKETzuwq', NULL, '2025-11-04 18:11:04', '2025-11-04 18:11:04'),
(79, NULL, 'Faisal Ahmad', 'produksi0@demo.com', 'staff', 0, 'Produksi', 'Staff Produksi', '+628544812685', NULL, 0, 1, NULL, 1, NULL, '$2y$12$JccI7eDDEcVpuC0JweyMGOUo5uqRerEykowib1DyF9l7cFkq1awQS', NULL, '2025-11-04 18:11:05', '2025-11-04 18:11:05'),
(80, NULL, 'Gita Gutawa', 'produksi1@demo.com', 'staff', 0, 'Produksi', 'Staff Quality Control', '+628813729426', NULL, 0, 1, NULL, 1, NULL, '$2y$12$QfIPpPcHteGfp5lQjyeNz./fFw.G56loWWWUppu/WBWaG9msqySU.', NULL, '2025-11-04 18:11:05', '2025-11-04 18:11:05'),
(81, NULL, 'Hadi Pranoto', 'produksi2@demo.com', 'staff', 0, 'Produksi', 'Staff Production', '+628614722969', NULL, 0, 1, NULL, 1, NULL, '$2y$12$ve20f7FBaQICsKTan4KCxe7tP/2fGsa7Fqm0CBgES26S/ANr9qdfi', NULL, '2025-11-04 18:11:05', '2025-11-04 18:11:05'),
(82, NULL, 'Ika Sari', 'produksi3@demo.com', 'staff', 0, 'Produksi', 'Staff Manufacturing', '+628608762870', NULL, 0, 1, NULL, 1, NULL, '$2y$12$bMVActZr/Bc2k91eVpPnC.z5NvPdVN7hct1iS2r/hvfsRXwWlM3N2', NULL, '2025-11-04 18:11:06', '2025-11-04 18:11:06'),
(83, NULL, 'Jaya Kusuma', 'produksi4@demo.com', 'staff', 0, 'Produksi', 'Staff Assembly', '+628599468231', NULL, 0, 1, NULL, 1, NULL, '$2y$12$YCkE7N2Fyb3PLiYyUcjmBuqHbg81BVxvXerITKiFVZYyd3iNUVu7K', NULL, '2025-11-04 18:11:06', '2025-11-04 18:11:06'),
(84, NULL, 'Staff Payroll 5', 'personaliahr5@demo.com', 'staff', 0, 'Personalia/HR', 'Staff Payroll', '+6281234567001', NULL, 0, 1, NULL, 1, NULL, '$2y$12$EmK89hHAU5vEpypoECqwPeex6DeYTbyo6a/mVOR40UiP7ymJHpMQW', NULL, '2025-11-04 18:17:20', '2025-11-04 18:17:20'),
(85, NULL, 'Staff Budget 5', 'keuanganakuntansi5@demo.com', 'staff', 0, 'Keuangan/Akuntansi', 'Staff Budget', '+6281234567002', NULL, 0, 1, NULL, 1, NULL, '$2y$12$p7erpa6lW6sVXNqEq.xUy.o9BXiEgXVPXkItXHPzBf/k6MhGWfL7a', NULL, '2025-11-04 18:17:20', '2025-11-04 18:17:20'),
(86, NULL, 'Staff Reporting 5', 'perpajakan5@demo.com', 'staff', 0, 'Perpajakan', 'Staff Tax Reporting', '+6281234567003', NULL, 0, 1, NULL, 1, NULL, '$2y$12$9rhsxPHKJqCep9hOUCImVu8FtSWNoxm2UQwO1W.d2InNEGvgd1xwG', NULL, '2025-11-04 18:17:20', '2025-11-04 18:17:20'),
(87, NULL, 'Staff Warehouse 5', 'operasional5@demo.com', 'staff', 0, 'Operasional', 'Staff Warehouse', '+6281234567004', NULL, 0, 1, NULL, 1, NULL, '$2y$12$HKMfWgDLWo3PGEMpO7LAGOaCx7wErUkTiyqdSpsl8MXPHloBwhSti', NULL, '2025-11-04 18:17:20', '2025-11-04 18:17:20'),
(88, NULL, 'Staff Inventory 5', 'pengadaan5@demo.com', 'staff', 0, 'Pengadaan', 'Staff Inventory', '+6281234567005', NULL, 0, 1, NULL, 1, NULL, '$2y$12$pWze5p1mLy1tPRUViykvfOyM67nIR9rIoBxWgyA646H.ZLD85U4PO', NULL, '2025-11-04 18:17:21', '2025-11-04 18:17:21'),
(89, NULL, 'Staff Digital 5', 'itmediakreatif5@demo.com', 'staff', 0, 'IT/Media Kreatif', 'Staff Digital', '+6281234567006', NULL, 0, 1, NULL, 1, NULL, '$2y$12$2v6gBa8dZRTIPjnNPr2m6.FlIw4D.RiKryi5XzPPfBIhzzavRunpq', NULL, '2025-11-04 18:17:21', '2025-11-04 18:17:21'),
(90, NULL, 'Ahmad Rizki', 'personaliahrstaff1@demo.com', 'staff', 0, 'Personalia/HR', 'Staff HR', '+6281234567001', NULL, 0, 1, NULL, 1, NULL, '$2y$12$z9PhktQBDLOWi34NjUcENeGtAaYwfFIJRpsVcEA933QUrEUFZLWIK', NULL, '2025-11-11 19:49:12', '2025-11-11 19:49:12'),
(91, NULL, 'Siti Nurhaliza', 'personaliahrstaff2@demo.com', 'staff', 0, 'Personalia/HR', 'Staff Personalia', '+6281234567002', NULL, 0, 1, NULL, 1, NULL, '$2y$12$k58ylkMYZ06FsBh19ED76OWwZds.sYWEUITgsFMY2IeqFClzjIGWS', NULL, '2025-11-11 19:49:13', '2025-11-11 19:49:13'),
(92, NULL, 'Budi Santoso', 'personaliahrstaff3@demo.com', 'staff', 0, 'Personalia/HR', 'Staff Rekrutmen', '+6281234567003', NULL, 0, 1, NULL, 1, NULL, '$2y$12$iZkSVXx6HVNO3hETYIp8nOXpQvgK/XpbrN7bgJN9Oj3hIexvvXyQC', NULL, '2025-11-11 19:49:13', '2025-11-11 19:49:13'),
(93, NULL, 'Dewi Lestari', 'personaliahrstaff4@demo.com', 'staff', 0, 'Personalia/HR', 'Staff Training', '+6281234567004', NULL, 0, 1, NULL, 1, NULL, '$2y$12$jhkmmK8BrUVHW4R3CHwLquA6h6sH2Jv8ScYmFvDMcT1XX6uFGNRzq', NULL, '2025-11-11 19:49:13', '2025-11-11 19:49:13'),
(94, NULL, 'Eko Prasetyo', 'personaliahrstaff5@demo.com', 'staff', 0, 'Personalia/HR', 'Staff Payroll', '+6281234567005', NULL, 0, 1, NULL, 1, NULL, '$2y$12$JsXULVRuxkR8vKdMx3VF9./Y1DYPRiKG/HLbzkye4MET3qZ6NHKMW', NULL, '2025-11-11 19:49:14', '2025-11-11 19:49:14'),
(95, NULL, 'Fajar Wijaya', 'keuanganakuntansistaff1@demo.com', 'staff', 0, 'Keuangan/Akuntansi', 'Staff Keuangan', '+6281234567006', NULL, 0, 1, NULL, 1, NULL, '$2y$12$Yitufe4zdLtqaGN.uG8J1eFRpxcYNiCJ9U4p2UeCdDzN33UGqMQei', NULL, '2025-11-11 19:49:14', '2025-11-11 19:49:14'),
(96, NULL, 'Gita Permata', 'keuanganakuntansistaff2@demo.com', 'staff', 0, 'Keuangan/Akuntansi', 'Staff Akuntansi', '+6281234567007', NULL, 0, 1, NULL, 1, NULL, '$2y$12$7fIzu296o69PXrruOktv3up97x7Ll8QrpJ0gtsRf650JYhtZap2Bq', NULL, '2025-11-11 19:49:14', '2025-11-11 19:49:14'),
(97, NULL, 'Hadi Kurniawan', 'keuanganakuntansistaff3@demo.com', 'staff', 0, 'Keuangan/Akuntansi', 'Staff Billing', '+6281234567008', NULL, 0, 1, NULL, 1, NULL, '$2y$12$lSMYJvWVI6M32Gx7r8F7/etxERS0ao.D2Wy3z3Lw66yQwKghEXFKK', NULL, '2025-11-11 19:49:15', '2025-11-11 19:49:15'),
(98, NULL, 'Indah Sari', 'keuanganakuntansistaff4@demo.com', 'staff', 0, 'Keuangan/Akuntansi', 'Staff Treasury', '+6281234567009', NULL, 0, 1, NULL, 1, NULL, '$2y$12$QqkeFzNp5qeCeb1tt18louploEX9ThNd9G/qIsNv9GgSCxNqoXGhu', NULL, '2025-11-11 19:49:15', '2025-11-11 19:49:15'),
(99, NULL, 'Joko Widodo', 'keuanganakuntansistaff5@demo.com', 'staff', 0, 'Keuangan/Akuntansi', 'Staff Budget', '+6281234567010', NULL, 0, 1, NULL, 1, NULL, '$2y$12$ndzF1XQoTBoh4qsDru421OhNekEGLZ/RNE0rRALwSw.sIv/o/dZoO', NULL, '2025-11-11 19:49:15', '2025-11-11 19:49:15'),
(100, NULL, 'Kartika Dewi', 'perpajakanstaff1@demo.com', 'staff', 0, 'Perpajakan', 'Staff Pajak', '+6281234567011', NULL, 0, 1, NULL, 1, NULL, '$2y$12$tsVjxHlbGcQGsVb9PjlG3.y5ifAR8B6gP3s6L5dXzZRoNJTUtL.Y2', NULL, '2025-11-11 19:49:16', '2025-11-11 19:49:16'),
(101, NULL, 'Lukman Hakim', 'perpajakanstaff2@demo.com', 'staff', 0, 'Perpajakan', 'Staff Perpajakan', '+6281234567012', NULL, 0, 1, NULL, 1, NULL, '$2y$12$O5MdvQrMX49Mbdk6O6PJKuSnbPUEPuDIG6U0kyvCECU2t6lJRbaGe', NULL, '2025-11-11 19:49:16', '2025-11-11 19:49:16'),
(102, NULL, 'Maya Sari', 'perpajakanstaff3@demo.com', 'staff', 0, 'Perpajakan', 'Staff Tax Compliance', '+6281234567013', NULL, 0, 1, NULL, 1, NULL, '$2y$12$55rGTuPYWBuGd49SxC993eSZ/2eO39NfuzjJSqq6t2M00Psecc1Xm', NULL, '2025-11-11 19:49:17', '2025-11-11 19:49:17'),
(103, NULL, 'Nur Hidayat', 'perpajakanstaff4@demo.com', 'staff', 0, 'Perpajakan', 'Staff Tax Planning', '+6281234567014', NULL, 0, 1, NULL, 1, NULL, '$2y$12$oj6RVunpoclGIwB6VvZ3gemsgwqGXQZyccoZvjCLKJQ4W6uc35XSC', NULL, '2025-11-11 19:49:17', '2025-11-11 19:49:17'),
(104, NULL, 'Oktavia Putri', 'perpajakanstaff5@demo.com', 'staff', 0, 'Perpajakan', 'Staff Tax Reporting', '+6281234567015', NULL, 0, 1, NULL, 1, NULL, '$2y$12$C6ah4IDa0hRl9OWkQMS.HOqXjXdr54rbcPOG478rsydtJyC0sfKiK', NULL, '2025-11-11 19:49:17', '2025-11-11 19:49:17'),
(105, NULL, 'Pandu Wijaya', 'operasionalstaff1@demo.com', 'staff', 0, 'Operasional', 'Staff Operasional', '+6281234567016', NULL, 0, 1, NULL, 1, NULL, '$2y$12$pjjbsJZijFDZT6gj120G4OSfEpUI3rdbu.Q7Dlnd7KMPQQdKDUU/2', NULL, '2025-11-11 19:49:18', '2025-11-11 19:49:18'),
(106, NULL, 'Qori Sandria', 'operasionalstaff2@demo.com', 'staff', 0, 'Operasional', 'Staff Produksi', '+6281234567017', NULL, 0, 1, NULL, 1, NULL, '$2y$12$mPxc/9eSFclcqWyjF610Ye9dmLjOLHj8wzXSnzyIV6HDbODqaG48.', NULL, '2025-11-11 19:49:18', '2025-11-11 19:49:18'),
(107, NULL, 'Rizki Pratama', 'operasionalstaff3@demo.com', 'staff', 0, 'Operasional', 'Staff Quality Control', '+6281234567018', NULL, 0, 1, NULL, 1, NULL, '$2y$12$.pyd4XOlgbrD90OUQ6J.uOOTvPETA.vPRPIBSviQuzOkSGxnovBd2', NULL, '2025-11-11 19:49:18', '2025-11-11 19:49:18'),
(108, NULL, 'Sari Indah', 'operasionalstaff4@demo.com', 'staff', 0, 'Operasional', 'Staff Maintenance', '+6281234567019', NULL, 0, 1, NULL, 1, NULL, '$2y$12$j4bt2.DlrxYuROGVd5A57.8hP.t9ldMzl7ON734DPGXG5qBzDrkja', NULL, '2025-11-11 19:49:19', '2025-11-11 19:49:19'),
(109, NULL, 'Teguh Santoso', 'operasionalstaff5@demo.com', 'staff', 0, 'Operasional', 'Staff Warehouse', '+6281234567020', NULL, 0, 1, NULL, 1, NULL, '$2y$12$POA7O2HOYEwBeQCaY.zDoO2dAJad7IwV.I5Fab3Zp/EByG/xZDY5u', NULL, '2025-11-11 19:49:19', '2025-11-11 19:49:19'),
(110, NULL, 'Udin Sedunia', 'pengadaanstaff1@demo.com', 'staff', 0, 'Pengadaan', 'Staff Pengadaan', '+6281234567021', NULL, 0, 1, NULL, 1, NULL, '$2y$12$xfGxzCXGGZ0Ci5Ki1.ZRKuht8/KiM3/iB9p/df5Dfp3u12HTVOVL2', NULL, '2025-11-11 19:49:19', '2025-11-11 19:49:19'),
(111, NULL, 'Vina Panduwinata', 'pengadaanstaff2@demo.com', 'staff', 0, 'Pengadaan', 'Staff Procurement', '+6281234567022', NULL, 0, 1, NULL, 1, NULL, '$2y$12$r422dQxmutjxhRMvOmBTQegigy2kJ3y1v4LxPWzGeHE.vwQdwKnde', NULL, '2025-11-11 19:49:20', '2025-11-11 19:49:20'),
(112, NULL, 'Wahyu Kurniawan', 'pengadaanstaff3@demo.com', 'staff', 0, 'Pengadaan', 'Staff Purchasing', '+6281234567023', NULL, 0, 1, NULL, 1, NULL, '$2y$12$QW701xlkMnzr5.51qGuyfuzIqlHcYgNFKIYFxly7ZdJZLf9BIyrvO', NULL, '2025-11-11 19:49:20', '2025-11-11 19:49:20'),
(113, NULL, 'Xena Putri', 'pengadaanstaff4@demo.com', 'staff', 0, 'Pengadaan', 'Staff Vendor', '+6281234567024', NULL, 0, 1, NULL, 1, NULL, '$2y$12$CkBqCgTxggXBL1RHB.dDueOrw84TG.KCmYenR45FKY1dtaYi6kVgi', NULL, '2025-11-11 19:49:20', '2025-11-11 19:49:20'),
(114, NULL, 'Yoga Pratama', 'pengadaanstaff5@demo.com', 'staff', 0, 'Pengadaan', 'Staff Inventory', '+6281234567025', NULL, 0, 1, NULL, 1, NULL, '$2y$12$iQwJDiITBrrlek04SgVuzOcsn7Dac8KSx/Pu4Sn.jr6hNpvzcJ3Mq', NULL, '2025-11-11 19:49:21', '2025-11-11 19:49:21'),
(115, NULL, 'Zaki Kurniawan', 'itmediakreatifstaff1@demo.com', 'staff', 0, 'IT/Media Kreatif', 'Staff IT', '+6281234567026', NULL, 0, 1, NULL, 1, NULL, '$2y$12$rbH/d73ndlrJbihrJ3g7W.q5JgdLljghwqa0Wm5Gs28qas8omTQta', NULL, '2025-11-11 19:49:21', '2025-11-11 19:49:21'),
(116, NULL, 'Ade Irma', 'itmediakreatifstaff2@demo.com', 'staff', 0, 'IT/Media Kreatif', 'Staff Developer', '+6281234567027', NULL, 0, 1, NULL, 1, NULL, '$2y$12$Zu8HxbLIexFCE.Es7IMMtuW1S5GAnFn4kMBATLkIyufiBnoMpulea', NULL, '2025-11-11 19:49:21', '2025-11-11 19:49:21'),
(117, NULL, 'Bayu Anggara', 'itmediakreatifstaff3@demo.com', 'staff', 0, 'IT/Media Kreatif', 'Staff Designer', '+6281234567028', NULL, 0, 1, NULL, 1, NULL, '$2y$12$U6jnpVyBBSqIeKrzAYD34uBfXUqTcuj75pIEkA6d7ih9jfrD.T2Ee', NULL, '2025-11-11 19:49:22', '2025-11-11 19:49:22'),
(118, NULL, 'Citra Dewi', 'itmediakreatifstaff4@demo.com', 'staff', 0, 'IT/Media Kreatif', 'Staff Media', '+6281234567029', NULL, 0, 1, NULL, 1, NULL, '$2y$12$NR5fAVm7/7/a30mT3waru.CWAnd8jUcJaTpjFe504G5J1NglE8ueO', NULL, '2025-11-11 19:49:22', '2025-11-11 19:49:22'),
(119, NULL, 'Dedi Kurnia', 'itmediakreatifstaff5@demo.com', 'staff', 0, 'IT/Media Kreatif', 'Staff Digital', '+6281234567030', NULL, 0, 1, NULL, 1, NULL, '$2y$12$bjA1SmaH/pUu1hQ938SQFOcLdDhwJYsnQM0CZ4YRHE/V7iTsuRo4q', NULL, '2025-11-11 19:49:22', '2025-11-11 19:49:22');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `asal_tujuan_surat`
--
ALTER TABLE `asal_tujuan_surat`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `asal_tujuan_surat_nama_unique` (`nama`);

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
-- Indeks untuk tabel `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_pesanan` (`id_pesanan`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indeks untuk tabel `dispositions`
--
ALTER TABLE `dispositions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dispositions_letter_id_foreign` (`letter_id`),
  ADD KEY `idx_dispositions_to_user_status` (`to_user_id`,`status`),
  ADD KEY `idx_dispositions_from_user_status` (`from_user_id`,`status`),
  ADD KEY `idx_dispositions_status` (`status`),
  ADD KEY `idx_dispositions_priority` (`priority`),
  ADD KEY `idx_dispositions_due_date` (`due_date`),
  ADD KEY `idx_dispositions_created_at` (`created_at`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `jenis_surat`
--
ALTER TABLE `jenis_surat`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `jenis_surat_nama_unique` (`nama`);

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
-- Indeks untuk tabel `klasifikasi_surat`
--
ALTER TABLE `klasifikasi_surat`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `klasifikasi_surat_nama_unique` (`nama`);

--
-- Indeks untuk tabel `letters`
--
ALTER TABLE `letters`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `letters_letter_number_unique` (`letter_number`),
  ADD KEY `letters_created_by_foreign` (`created_by`),
  ADD KEY `letters_assigned_to_foreign` (`assigned_to`),
  ADD KEY `idx_letters_type_created` (`letter_type`,`created_by`),
  ADD KEY `idx_letters_type_assigned` (`letter_type`,`assigned_to`),
  ADD KEY `idx_letters_type_division` (`letter_type`,`division`),
  ADD KEY `idx_letters_company_type` (`company_id`,`letter_type`),
  ADD KEY `idx_letters_subject` (`subject`),
  ADD KEY `idx_letters_number` (`letter_number`),
  ADD KEY `idx_letters_status` (`status`),
  ADD KEY `idx_letters_priority` (`priority`),
  ADD KEY `idx_letters_date_received` (`date_received`),
  ADD KEY `idx_letters_date_sent` (`date_sent`),
  ADD KEY `idx_letters_created_at` (`created_at`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_user_id_read_at_index` (`user_id`,`read_at`),
  ADD KEY `notifications_type_created_at_index` (`type`,`created_at`),
  ADD KEY `idx_notifications_user_read` (`user_id`,`read_at`),
  ADD KEY `idx_notifications_type` (`type`),
  ADD KEY `idx_notifications_created_at` (`created_at`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`);

--
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indeks untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id_pesanan`),
  ADD KEY `id_pelanggan` (`id_pelanggan`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_key_unique` (`key`);

--
-- Indeks untuk tabel `sifat_surat`
--
ALTER TABLE `sifat_surat`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sifat_surat_nama_unique` (`nama`);

--
-- Indeks untuk tabel `unit_kerja`
--
ALTER TABLE `unit_kerja`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unit_kerja_nama_unique` (`nama`),
  ADD UNIQUE KEY `unit_kerja_kode_unique` (`kode`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `idx_users_active` (`is_active`),
  ADD KEY `idx_users_company` (`company_id`),
  ADD KEY `idx_users_role` (`role`),
  ADD KEY `idx_users_division` (`division`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `asal_tujuan_surat`
--
ALTER TABLE `asal_tujuan_surat`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `companies`
--
ALTER TABLE `companies`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  MODIFY `id_detail` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `dispositions`
--
ALTER TABLE `dispositions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jenis_surat`
--
ALTER TABLE `jenis_surat`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `klasifikasi_surat`
--
ALTER TABLE `klasifikasi_surat`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `letters`
--
ALTER TABLE `letters`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT untuk tabel `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id_pesanan` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `sifat_surat`
--
ALTER TABLE `sifat_surat`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `unit_kerja`
--
ALTER TABLE `unit_kerja`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=120;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD CONSTRAINT `detail_pesanan_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`),
  ADD CONSTRAINT `detail_pesanan_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`);

--
-- Ketidakleluasaan untuk tabel `dispositions`
--
ALTER TABLE `dispositions`
  ADD CONSTRAINT `dispositions_from_user_id_foreign` FOREIGN KEY (`from_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `dispositions_letter_id_foreign` FOREIGN KEY (`letter_id`) REFERENCES `letters` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `dispositions_to_user_id_foreign` FOREIGN KEY (`to_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `letters`
--
ALTER TABLE `letters`
  ADD CONSTRAINT `letters_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `letters_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `letters_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `pesanan_ibfk_1` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`);

--
-- Ketidakleluasaan untuk tabel `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
