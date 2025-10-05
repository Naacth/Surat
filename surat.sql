-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 05 Okt 2025 pada 16.37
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
-- Database: `surat`
--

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
('laravel-cache-dashboard_stats_user_1', 'a:4:{s:13:\"total_letters\";i:3;s:16:\"incoming_letters\";s:1:\"1\";s:16:\"outgoing_letters\";s:1:\"2\";s:20:\"pending_dispositions\";i:0;}', 1759585223),
('laravel-cache-dashboard_stats_user_6', 'a:4:{s:13:\"total_letters\";i:3;s:16:\"incoming_letters\";s:1:\"1\";s:16:\"outgoing_letters\";s:1:\"2\";s:20:\"pending_dispositions\";i:0;}', 1759585279),
('laravel-cache-recent_letters_user_1', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:3:{i:0;O:17:\"App\\Models\\Letter\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"letters\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:19:{s:2:\"id\";i:27;s:10:\"company_id\";N;s:13:\"letter_number\";s:18:\"IT/SK/2025/10/0001\";s:11:\"letter_type\";s:8:\"outgoing\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:16:\"nnnnnnnnnnnnnnnn\";s:6:\"sender\";N;s:9:\"recipient\";s:9:\"hhhhhhhhh\";s:13:\"date_received\";N;s:9:\"date_sent\";s:10:\"2025-10-02\";s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:6:\"medium\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-10-02 04:18:11\";s:10:\"updated_at\";s:19:\"2025-10-02 04:18:11\";}s:11:\"\0*\0original\";a:19:{s:2:\"id\";i:27;s:10:\"company_id\";N;s:13:\"letter_number\";s:18:\"IT/SK/2025/10/0001\";s:11:\"letter_type\";s:8:\"outgoing\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:16:\"nnnnnnnnnnnnnnnn\";s:6:\"sender\";N;s:9:\"recipient\";s:9:\"hhhhhhhhh\";s:13:\"date_received\";N;s:9:\"date_sent\";s:10:\"2025-10-02\";s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:6:\"medium\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-10-02 04:18:11\";s:10:\"updated_at\";s:19:\"2025-10-02 04:18:11\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:13:\"date_received\";s:8:\"datetime\";s:9:\"date_sent\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:2:{s:7:\"creator\";O:15:\"App\\Models\\User\":36:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"users\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:2:{s:2:\"id\";i:1;s:4:\"name\";s:5:\"fariz\";}s:11:\"\0*\0original\";a:2:{s:2:\"id\";i:1;s:4:\"name\";s:5:\"fariz\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:4:{s:17:\"email_verified_at\";s:8:\"datetime\";s:8:\"password\";s:6:\"hashed\";s:19:\"email_notifications\";s:7:\"boolean\";s:9:\"is_active\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:2:{i:0;s:8:\"password\";i:1;s:14:\"remember_token\";}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:10:{i:0;s:4:\"name\";i:1;s:5:\"email\";i:2;s:8:\"password\";i:3;s:4:\"role\";i:4;s:8:\"division\";i:5;s:8:\"position\";i:6;s:5:\"phone\";i:7;s:19:\"email_notifications\";i:8;s:11:\"avatar_path\";i:9;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:19:\"\0*\0authPasswordName\";s:8:\"password\";s:20:\"\0*\0rememberTokenName\";s:14:\"remember_token\";s:14:\"\0*\0accessToken\";N;}s:8:\"assignee\";O:15:\"App\\Models\\User\":36:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"users\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:2:{s:2:\"id\";i:6;s:4:\"name\";s:16:\"Staff Personalia\";}s:11:\"\0*\0original\";a:2:{s:2:\"id\";i:6;s:4:\"name\";s:16:\"Staff Personalia\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:4:{s:17:\"email_verified_at\";s:8:\"datetime\";s:8:\"password\";s:6:\"hashed\";s:19:\"email_notifications\";s:7:\"boolean\";s:9:\"is_active\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:2:{i:0;s:8:\"password\";i:1;s:14:\"remember_token\";}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:10:{i:0;s:4:\"name\";i:1;s:5:\"email\";i:2;s:8:\"password\";i:3;s:4:\"role\";i:4;s:8:\"division\";i:5;s:8:\"position\";i:6;s:5:\"phone\";i:7;s:19:\"email_notifications\";i:8;s:11:\"avatar_path\";i:9;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:19:\"\0*\0authPasswordName\";s:8:\"password\";s:20:\"\0*\0rememberTokenName\";s:14:\"remember_token\";s:14:\"\0*\0accessToken\";N;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:15:{i:0;s:13:\"letter_number\";i:1;s:11:\"letter_type\";i:2;s:7:\"subject\";i:3;s:7:\"content\";i:4;s:6:\"sender\";i:5;s:9:\"recipient\";i:6;s:13:\"date_received\";i:7;s:9:\"date_sent\";i:8;s:6:\"status\";i:9;s:8:\"priority\";i:10;s:9:\"file_path\";i:11;s:15:\"attachment_link\";i:12;s:10:\"created_by\";i:13;s:11:\"assigned_to\";i:14;s:8:\"division\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:17:\"App\\Models\\Letter\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"letters\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:19:{s:2:\"id\";i:26;s:10:\"company_id\";N;s:13:\"letter_number\";s:18:\"IT/SK/2025/09/0001\";s:11:\"letter_type\";s:8:\"outgoing\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:17:\"jjjjjjjjjjjjjjjjj\";s:6:\"sender\";N;s:9:\"recipient\";s:9:\"hhhhhhhhh\";s:13:\"date_received\";N;s:9:\"date_sent\";s:10:\"2025-09-28\";s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:4:\"high\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-09-30 02:01:23\";s:10:\"updated_at\";s:19:\"2025-09-30 02:01:23\";}s:11:\"\0*\0original\";a:19:{s:2:\"id\";i:26;s:10:\"company_id\";N;s:13:\"letter_number\";s:18:\"IT/SK/2025/09/0001\";s:11:\"letter_type\";s:8:\"outgoing\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:17:\"jjjjjjjjjjjjjjjjj\";s:6:\"sender\";N;s:9:\"recipient\";s:9:\"hhhhhhhhh\";s:13:\"date_received\";N;s:9:\"date_sent\";s:10:\"2025-09-28\";s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:4:\"high\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-09-30 02:01:23\";s:10:\"updated_at\";s:19:\"2025-09-30 02:01:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:13:\"date_received\";s:8:\"datetime\";s:9:\"date_sent\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:2:{s:7:\"creator\";r:68;s:8:\"assignee\";r:126;}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:15:{i:0;s:13:\"letter_number\";i:1;s:11:\"letter_type\";i:2;s:7:\"subject\";i:3;s:7:\"content\";i:4;s:6:\"sender\";i:5;s:9:\"recipient\";i:6;s:13:\"date_received\";i:7;s:9:\"date_sent\";i:8;s:6:\"status\";i:9;s:8:\"priority\";i:10;s:9:\"file_path\";i:11;s:15:\"attachment_link\";i:12;s:10:\"created_by\";i:13;s:11:\"assigned_to\";i:14;s:8:\"division\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:2;O:17:\"App\\Models\\Letter\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"letters\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:19:{s:2:\"id\";i:25;s:10:\"company_id\";N;s:13:\"letter_number\";s:9:\"989786876\";s:11:\"letter_type\";s:8:\"incoming\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:13:\"kkkkkkkkkkkkk\";s:6:\"sender\";s:3:\"ada\";s:9:\"recipient\";N;s:13:\"date_received\";s:10:\"2025-10-01\";s:9:\"date_sent\";N;s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:3:\"low\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-09-30 01:45:31\";s:10:\"updated_at\";s:19:\"2025-09-30 01:45:31\";}s:11:\"\0*\0original\";a:19:{s:2:\"id\";i:25;s:10:\"company_id\";N;s:13:\"letter_number\";s:9:\"989786876\";s:11:\"letter_type\";s:8:\"incoming\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:13:\"kkkkkkkkkkkkk\";s:6:\"sender\";s:3:\"ada\";s:9:\"recipient\";N;s:13:\"date_received\";s:10:\"2025-10-01\";s:9:\"date_sent\";N;s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:3:\"low\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-09-30 01:45:31\";s:10:\"updated_at\";s:19:\"2025-09-30 01:45:31\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:13:\"date_received\";s:8:\"datetime\";s:9:\"date_sent\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:2:{s:7:\"creator\";r:68;s:8:\"assignee\";r:126;}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:15:{i:0;s:13:\"letter_number\";i:1;s:11:\"letter_type\";i:2;s:7:\"subject\";i:3;s:7:\"content\";i:4;s:6:\"sender\";i:5;s:9:\"recipient\";i:6;s:13:\"date_received\";i:7;s:9:\"date_sent\";i:8;s:6:\"status\";i:9;s:8:\"priority\";i:10;s:9:\"file_path\";i:11;s:15:\"attachment_link\";i:12;s:10:\"created_by\";i:13;s:11:\"assigned_to\";i:14;s:8:\"division\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1759585043),
('laravel-cache-recent_letters_user_6', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:3:{i:0;O:17:\"App\\Models\\Letter\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"letters\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:19:{s:2:\"id\";i:27;s:10:\"company_id\";N;s:13:\"letter_number\";s:18:\"IT/SK/2025/10/0001\";s:11:\"letter_type\";s:8:\"outgoing\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:16:\"nnnnnnnnnnnnnnnn\";s:6:\"sender\";N;s:9:\"recipient\";s:9:\"hhhhhhhhh\";s:13:\"date_received\";N;s:9:\"date_sent\";s:10:\"2025-10-02\";s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:6:\"medium\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-10-02 04:18:11\";s:10:\"updated_at\";s:19:\"2025-10-02 04:18:11\";}s:11:\"\0*\0original\";a:19:{s:2:\"id\";i:27;s:10:\"company_id\";N;s:13:\"letter_number\";s:18:\"IT/SK/2025/10/0001\";s:11:\"letter_type\";s:8:\"outgoing\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:16:\"nnnnnnnnnnnnnnnn\";s:6:\"sender\";N;s:9:\"recipient\";s:9:\"hhhhhhhhh\";s:13:\"date_received\";N;s:9:\"date_sent\";s:10:\"2025-10-02\";s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:6:\"medium\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-10-02 04:18:11\";s:10:\"updated_at\";s:19:\"2025-10-02 04:18:11\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:13:\"date_received\";s:8:\"datetime\";s:9:\"date_sent\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:2:{s:7:\"creator\";O:15:\"App\\Models\\User\":36:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"users\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:2:{s:2:\"id\";i:1;s:4:\"name\";s:5:\"fariz\";}s:11:\"\0*\0original\";a:2:{s:2:\"id\";i:1;s:4:\"name\";s:5:\"fariz\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:4:{s:17:\"email_verified_at\";s:8:\"datetime\";s:8:\"password\";s:6:\"hashed\";s:19:\"email_notifications\";s:7:\"boolean\";s:9:\"is_active\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:2:{i:0;s:8:\"password\";i:1;s:14:\"remember_token\";}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:10:{i:0;s:4:\"name\";i:1;s:5:\"email\";i:2;s:8:\"password\";i:3;s:4:\"role\";i:4;s:8:\"division\";i:5;s:8:\"position\";i:6;s:5:\"phone\";i:7;s:19:\"email_notifications\";i:8;s:11:\"avatar_path\";i:9;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:19:\"\0*\0authPasswordName\";s:8:\"password\";s:20:\"\0*\0rememberTokenName\";s:14:\"remember_token\";s:14:\"\0*\0accessToken\";N;}s:8:\"assignee\";O:15:\"App\\Models\\User\":36:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"users\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:2:{s:2:\"id\";i:6;s:4:\"name\";s:16:\"Staff Personalia\";}s:11:\"\0*\0original\";a:2:{s:2:\"id\";i:6;s:4:\"name\";s:16:\"Staff Personalia\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:4:{s:17:\"email_verified_at\";s:8:\"datetime\";s:8:\"password\";s:6:\"hashed\";s:19:\"email_notifications\";s:7:\"boolean\";s:9:\"is_active\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:2:{i:0;s:8:\"password\";i:1;s:14:\"remember_token\";}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:10:{i:0;s:4:\"name\";i:1;s:5:\"email\";i:2;s:8:\"password\";i:3;s:4:\"role\";i:4;s:8:\"division\";i:5;s:8:\"position\";i:6;s:5:\"phone\";i:7;s:19:\"email_notifications\";i:8;s:11:\"avatar_path\";i:9;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:19:\"\0*\0authPasswordName\";s:8:\"password\";s:20:\"\0*\0rememberTokenName\";s:14:\"remember_token\";s:14:\"\0*\0accessToken\";N;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:15:{i:0;s:13:\"letter_number\";i:1;s:11:\"letter_type\";i:2;s:7:\"subject\";i:3;s:7:\"content\";i:4;s:6:\"sender\";i:5;s:9:\"recipient\";i:6;s:13:\"date_received\";i:7;s:9:\"date_sent\";i:8;s:6:\"status\";i:9;s:8:\"priority\";i:10;s:9:\"file_path\";i:11;s:15:\"attachment_link\";i:12;s:10:\"created_by\";i:13;s:11:\"assigned_to\";i:14;s:8:\"division\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:17:\"App\\Models\\Letter\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"letters\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:19:{s:2:\"id\";i:26;s:10:\"company_id\";N;s:13:\"letter_number\";s:18:\"IT/SK/2025/09/0001\";s:11:\"letter_type\";s:8:\"outgoing\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:17:\"jjjjjjjjjjjjjjjjj\";s:6:\"sender\";N;s:9:\"recipient\";s:9:\"hhhhhhhhh\";s:13:\"date_received\";N;s:9:\"date_sent\";s:10:\"2025-09-28\";s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:4:\"high\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-09-30 02:01:23\";s:10:\"updated_at\";s:19:\"2025-09-30 02:01:23\";}s:11:\"\0*\0original\";a:19:{s:2:\"id\";i:26;s:10:\"company_id\";N;s:13:\"letter_number\";s:18:\"IT/SK/2025/09/0001\";s:11:\"letter_type\";s:8:\"outgoing\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:17:\"jjjjjjjjjjjjjjjjj\";s:6:\"sender\";N;s:9:\"recipient\";s:9:\"hhhhhhhhh\";s:13:\"date_received\";N;s:9:\"date_sent\";s:10:\"2025-09-28\";s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:4:\"high\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-09-30 02:01:23\";s:10:\"updated_at\";s:19:\"2025-09-30 02:01:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:13:\"date_received\";s:8:\"datetime\";s:9:\"date_sent\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:2:{s:7:\"creator\";r:68;s:8:\"assignee\";r:126;}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:15:{i:0;s:13:\"letter_number\";i:1;s:11:\"letter_type\";i:2;s:7:\"subject\";i:3;s:7:\"content\";i:4;s:6:\"sender\";i:5;s:9:\"recipient\";i:6;s:13:\"date_received\";i:7;s:9:\"date_sent\";i:8;s:6:\"status\";i:9;s:8:\"priority\";i:10;s:9:\"file_path\";i:11;s:15:\"attachment_link\";i:12;s:10:\"created_by\";i:13;s:11:\"assigned_to\";i:14;s:8:\"division\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:2;O:17:\"App\\Models\\Letter\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"letters\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:19:{s:2:\"id\";i:25;s:10:\"company_id\";N;s:13:\"letter_number\";s:9:\"989786876\";s:11:\"letter_type\";s:8:\"incoming\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:13:\"kkkkkkkkkkkkk\";s:6:\"sender\";s:3:\"ada\";s:9:\"recipient\";N;s:13:\"date_received\";s:10:\"2025-10-01\";s:9:\"date_sent\";N;s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:3:\"low\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-09-30 01:45:31\";s:10:\"updated_at\";s:19:\"2025-09-30 01:45:31\";}s:11:\"\0*\0original\";a:19:{s:2:\"id\";i:25;s:10:\"company_id\";N;s:13:\"letter_number\";s:9:\"989786876\";s:11:\"letter_type\";s:8:\"incoming\";s:7:\"subject\";s:4:\"kkkk\";s:7:\"content\";s:13:\"kkkkkkkkkkkkk\";s:6:\"sender\";s:3:\"ada\";s:9:\"recipient\";N;s:13:\"date_received\";s:10:\"2025-10-01\";s:9:\"date_sent\";N;s:6:\"status\";s:5:\"draft\";s:8:\"priority\";s:3:\"low\";s:9:\"file_path\";N;s:15:\"attachment_link\";s:134:\"https://docs.google.com/document/d/1MHJN5reJ1ckNJ7NUt0NnE-kDuyYxh-hi/edit?usp=drive_link&ouid=113737434819270425073&rtpof=true&sd=true\";s:10:\"created_by\";i:1;s:11:\"assigned_to\";i:6;s:8:\"division\";s:2:\"IT\";s:10:\"created_at\";s:19:\"2025-09-30 01:45:31\";s:10:\"updated_at\";s:19:\"2025-09-30 01:45:31\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:13:\"date_received\";s:8:\"datetime\";s:9:\"date_sent\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:2:{s:7:\"creator\";r:68;s:8:\"assignee\";r:126;}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:15:{i:0;s:13:\"letter_number\";i:1;s:11:\"letter_type\";i:2;s:7:\"subject\";i:3;s:7:\"content\";i:4;s:6:\"sender\";i:5;s:9:\"recipient\";i:6;s:13:\"date_received\";i:7;s:9:\"date_sent\";i:8;s:6:\"status\";i:9;s:8:\"priority\";i:10;s:9:\"file_path\";i:11;s:15:\"attachment_link\";i:12;s:10:\"created_by\";i:13;s:11:\"assigned_to\";i:14;s:8:\"division\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1759585099),
('laravel-cache-superadmin_stats', 'a:5:{s:11:\"total_users\";i:12;s:15:\"total_companies\";i:1;s:9:\"site_name\";s:22:\"Sistem Manajemen Surat\";s:27:\"email_notifications_enabled\";b:1;s:18:\"mail_config_status\";a:7:{s:6:\"driver\";s:3:\"log\";s:4:\"host\";s:9:\"127.0.0.1\";s:4:\"port\";s:4:\"2525\";s:8:\"username\";N;s:12:\"from_address\";s:17:\"hello@example.com\";s:9:\"from_name\";s:7:\"Laravel\";s:6:\"status\";s:14:\"not_configured\";}}', 1759585228);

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
-- Struktur dari tabel `companies`
--

CREATE TABLE `companies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `logo_path` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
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
-- Struktur dari tabel `dispositions`
--

CREATE TABLE `dispositions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `letter_id` bigint(20) UNSIGNED NOT NULL,
  `from_user_id` bigint(20) UNSIGNED NOT NULL,
  `to_user_id` bigint(20) UNSIGNED NOT NULL,
  `note` text NOT NULL,
  `status` enum('pending','in_progress','completed','rejected') NOT NULL DEFAULT 'pending',
  `priority` enum('low','medium','high','urgent') NOT NULL DEFAULT 'medium',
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
-- Struktur dari tabel `letters`
--

CREATE TABLE `letters` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED DEFAULT NULL,
  `letter_number` varchar(255) NOT NULL,
  `letter_type` enum('incoming','outgoing') NOT NULL,
  `subject` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `sender` varchar(255) DEFAULT NULL,
  `recipient` varchar(255) DEFAULT NULL,
  `date_received` date DEFAULT NULL,
  `date_sent` date DEFAULT NULL,
  `status` enum('draft','pending','approved','rejected','completed') NOT NULL DEFAULT 'draft',
  `priority` enum('low','medium','high','urgent') NOT NULL DEFAULT 'medium',
  `file_path` varchar(255) DEFAULT NULL,
  `attachment_link` varchar(255) DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `assigned_to` bigint(20) UNSIGNED DEFAULT NULL,
  `division` varchar(255) DEFAULT NULL,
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
(19, '2025_10_04_005549_add_whatsapp_fields_to_users_table', 7);

-- --------------------------------------------------------

--
-- Struktur dari tabel `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`data`)),
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
('1wfH3fGBdixaH4pUHEPhyYJNlXH5wC7wVXdRGcIJ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.6584', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiZ1dtbjBWN0dBZ2FOa1V3bmZUTFhXVHZ6OTFZMUJVajFnQzNSdEI5NSI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo0ODoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL3N1cGVyYWRtaW4vd2hhdHNhcHAvc3RhdHVzIjt9czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1759539629),
('dvbyLWb9MFRCLupecwKpZaxJ2zWD6egC3QiqLrii', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiUVpMcHhuSm9hcjBIOTFzUzRjbWhsZzJ2bHFzMG1PMUFDSzJyeVlwRCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NTU6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zdXBlcmFkbWluL3doYXRzYXBwL25vdGlmaWNhdGlvbnMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1759567681),
('RfGODoYltO1mVyB8Po3ZtvfHIbPYwch7o7B9H2h1', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiYkpSNFF5Q2YxUmVkM2ZLbE5MVzE5U3BtU2h1elBuMUZpT2pFYUVjVCI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozMToiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2Rhc2hib2FyZCI7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjQxOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvc3VwZXJhZG1pbi93aGF0c2FwcCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1759541087),
('xHv9ixh5mcTar7mMl8X5fKArXBgvklVkeQjlvpOW', 6, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiamZMV1BuWmNaSjNPbUoySlJzT1lZTjJONnRqcDB4dnRGWkthOU9VUCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hcGkvbm90aWZpY2F0aW9ucyI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjY7fQ==', 1759586285),
('zdkgHRB19jhbkEwbvYsZ7ZPp1Me8uZfdkbG6T4af', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiRHowQVNUclpBcVpHdGhEMWVBVEpJSENGTE5CNk1iNGNPdEozQlp0eiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hcGkvbm90aWZpY2F0aW9ucyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1759541890),
('zQGV9niDgQd7ydg6plah4qsVTmJLTdRer3KNyOh6', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiRjR1Tk15UFlSbWlQUHRMdHVza1hEM2NKdTVxZWc5aFhhQnRPYTZvUiI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozOToiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2FwaS9ub3RpZmljYXRpb25zIjt9czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1759594611);

-- --------------------------------------------------------

--
-- Struktur dari tabel `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'text',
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
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` enum('admin','pimpinan','staff') NOT NULL DEFAULT 'staff',
  `division` varchar(255) DEFAULT NULL,
  `position` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `whatsapp_number` varchar(255) DEFAULT NULL,
  `whatsapp_notifications` tinyint(1) NOT NULL DEFAULT 0,
  `email_notifications` tinyint(1) NOT NULL DEFAULT 1,
  `avatar_path` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `company_id`, `name`, `email`, `role`, `division`, `position`, `phone`, `whatsapp_number`, `whatsapp_notifications`, `email_notifications`, `avatar_path`, `is_active`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, NULL, 'fariz', 'admin@demo.com', 'admin', 'IT', 'System Administrator', '+6281234567890', NULL, 0, 1, 'avatars/1759169733_IMG-20250929-WA0008.jpg', 1, NULL, '$2y$12$UjSicgq6vqePK9p.yVWS9eM/U/8rkTUJ1mEyGiRz8erGJTg0ju7gK', NULL, '2025-09-28 21:03:29', '2025-09-29 16:10:51'),
(2, NULL, 'Admin 2', 'admin2@demo.com', 'admin', 'IT', 'System Administrator', '+6281234567891', NULL, 0, 1, NULL, 1, NULL, '$2y$12$PViOAaIUf3N.jOxuypAO7elBU36XAMGRlm76xVrKuN2OYOgyUPTKO', NULL, '2025-09-28 21:03:29', '2025-09-28 21:03:29'),
(3, NULL, 'Direktur Utama', 'direktur@demo.com', 'pimpinan', 'Direksi', 'Direktur', '+6281234567892', NULL, 0, 1, NULL, 1, NULL, '$2y$12$SXJgr7AoigMTINNEwFVzD.GMJd1iwqOO6hqVOXTPmJcEKebWOg6gC', NULL, '2025-09-28 21:03:30', '2025-09-28 21:03:30'),
(4, NULL, 'Komisaris Utama', 'komisaris@demo.com', 'pimpinan', 'Komisaris', 'Komisaris', '+6281234567893', NULL, 0, 1, NULL, 1, NULL, '$2y$12$G4Gcvns0xpgugAqFPALMt.nPxlogYv4MVZ.mgngnA76kzCAHNGvYu', NULL, '2025-09-28 21:03:30', '2025-09-28 21:03:30'),
(5, NULL, 'Penanggung Jawab', 'pimpinan@demo.com', 'pimpinan', 'Operasional', 'Penanggung Jawab', '+6281234567894', NULL, 0, 1, NULL, 1, NULL, '$2y$12$uyqEp0myrUJDi1m.9xYVzOIbAxlj0hTdqWFsAhm6ALO3nNMvq2djC', NULL, '2025-09-28 21:03:30', '2025-09-28 21:03:30'),
(6, NULL, 'Staff Personalia', 'staff@demo.com', 'staff', 'Personalia/HR', 'Staff HR', '6283863378507', NULL, 0, 1, NULL, 1, NULL, '$2y$12$3g3lA2dA9t/oL9TJZpQawO87Zp4T5ooAOd4XDSTOHBCXUMJsCeZFq', NULL, '2025-09-28 21:03:30', '2025-09-29 18:46:56'),
(7, NULL, 'Staff Keuangan', 'keuangan@demo.com', 'staff', 'Keuangan/Akuntansi', 'Staff Keuangan', '+6281234567896', NULL, 0, 1, NULL, 1, NULL, '$2y$12$OoUFXledVNKCSl1SNIxLnOjcYiyszWr/3I.Vjq10l9h3JpTZoFYi6', NULL, '2025-09-28 21:03:30', '2025-09-28 21:03:30'),
(8, NULL, 'Staff Perpajakan', 'pajak@demo.com', 'staff', 'Perpajakan', 'Staff Pajak', '+6281234567897', NULL, 0, 1, NULL, 1, NULL, '$2y$12$C.XQrXorgJy87gVnSss4DenVyx3G25e6iZckifk.xOLI7IbO.Nidi', NULL, '2025-09-28 21:03:31', '2025-09-28 21:03:31'),
(9, NULL, 'Staff Operasional', 'operasional@demo.com', 'staff', 'Operasional', 'Staff Operasional', '+6281234567898', NULL, 0, 1, NULL, 1, NULL, '$2y$12$9mse6JjdyI8pSK9eHNJHkOVzrAhTVGR36asDYP3yzLb54FX7gDxGu', NULL, '2025-09-28 21:03:31', '2025-09-28 21:03:31'),
(10, NULL, 'Staff Pengadaan', 'pengadaan@demo.com', 'staff', 'Pengadaan', 'Staff Pengadaan', '+6281234567899', NULL, 0, 1, NULL, 1, NULL, '$2y$12$Q6CDm2l8PQEV0wPIHBn0TOQtCexRddSu8PDj/ZDZL0rzd3oj.xzCu', NULL, '2025-09-28 21:03:31', '2025-09-28 21:03:31'),
(11, NULL, 'Staff IT', 'it@demo.com', 'staff', 'IT/Media Kreatif', 'Staff IT', '+6281234567800', NULL, 0, 1, NULL, 1, NULL, '$2y$12$DNHkgI2YheZISewqyqUV8e88ZbFZpESiO7jPKd5efqqSLY408QP6.', NULL, '2025-09-28 21:03:31', '2025-09-28 21:03:31'),
(13, NULL, 'Super Admin', 'superadmin@example.com', 'admin', 'IT', 'Super Administrator', '+6281234567890', NULL, 0, 1, NULL, 1, NULL, '$2y$12$WXeSl4lt6AlbrvE3X8EoY.YM2ewqwDtEGu8Y7I0vP8EWvsxDp/U/2', NULL, '2025-10-02 02:20:56', '2025-10-02 02:20:56');

--
-- Indexes for dumped tables
--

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
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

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
-- AUTO_INCREMENT untuk tabel `companies`
--
ALTER TABLE `companies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `dispositions`
--
ALTER TABLE `dispositions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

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
-- AUTO_INCREMENT untuk tabel `letters`
--
ALTER TABLE `letters`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT untuk tabel `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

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
-- Ketidakleluasaan untuk tabel `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
