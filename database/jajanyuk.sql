-- JajanYuk: ekspor data awal 27 Desember 2026 (16 tempat, 494 menu)
-- Sama dengan hasil `php artisan migrate --seed` di database kosong.
-- Semua akun contoh memakai kata sandi: password
-- PERINGATAN: tabel dengan nama yang sama di database tujuan akan DIHAPUS lalu dibuat ulang.
-- Berkas foto tidak ikut di sini. Salin database/seeders/foto/*.jpg ke storage/app/public/foto-tempat.


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `foto_tempat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `foto_tempat` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tempat_makan_id` bigint(20) unsigned NOT NULL,
  `path` varchar(255) NOT NULL,
  `jenis` enum('tempat','makanan') NOT NULL DEFAULT 'tempat',
  `kredit` varchar(150) DEFAULT NULL,
  `urutan` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `foto_tempat_tempat_makan_id_foreign` (`tempat_makan_id`),
  CONSTRAINT `foto_tempat_tempat_makan_id_foreign` FOREIGN KEY (`tempat_makan_id`) REFERENCES `tempat_makan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `foto_tempat` WRITE;
/*!40000 ALTER TABLE `foto_tempat` DISABLE KEYS */;
INSERT INTO `foto_tempat` VALUES
(1,1,'foto-tempat/ssb-hj-hesti.jpg','tempat',NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(2,2,'foto-tempat/mas-itong.jpg','tempat',NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(3,4,'foto-tempat/lightspace.jpg','tempat',NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(4,5,'foto-tempat/abb-1-garuda-mas.jpg','tempat',NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(5,6,'foto-tempat/mie-ayam-roman.jpg','tempat',NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(6,7,'foto-tempat/warung-jepun.jpg','tempat',NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(7,8,'foto-tempat/preksu.jpg','tempat',NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(8,9,'foto-tempat/wm-pak-ndut-kare.jpg','tempat','zezrav di Google Maps',1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(9,10,'foto-tempat/namdwa-headquarters.jpg','tempat',NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(10,11,'foto-tempat/mie-oilin.jpg','tempat',NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(11,12,'foto-tempat/captain-chicken.jpg','tempat','@cobacobiyuk di TikTok',1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(12,13,'foto-tempat/umayumcha.jpg','tempat',NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(13,14,'foto-tempat/we-cook-noodle.jpg','tempat',NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(14,15,'foto-tempat/mie-kalia-ums.jpg','tempat',NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(15,16,'foto-tempat/abb-2-rajawali.jpg','tempat',NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46');
/*!40000 ALTER TABLE `foto_tempat` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `jam_buka`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jam_buka` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tempat_makan_id` bigint(20) unsigned NOT NULL,
  `hari` tinyint(3) unsigned NOT NULL,
  `jam_buka` time DEFAULT NULL,
  `jam_tutup` time DEFAULT NULL,
  `tutup_seharian` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `jam_buka_tempat_makan_id_hari_unique` (`tempat_makan_id`,`hari`),
  CONSTRAINT `jam_buka_tempat_makan_id_foreign` FOREIGN KEY (`tempat_makan_id`) REFERENCES `tempat_makan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=113 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `jam_buka` WRITE;
/*!40000 ALTER TABLE `jam_buka` DISABLE KEYS */;
INSERT INTO `jam_buka` VALUES
(1,1,0,'06:00:00','21:00:00',0,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(2,1,1,'06:00:00','21:00:00',0,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(3,1,2,'06:00:00','21:00:00',0,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(4,1,3,'06:00:00','21:00:00',0,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(5,1,4,'06:00:00','21:00:00',0,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(6,1,5,'06:00:00','21:00:00',0,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(7,1,6,'06:00:00','21:00:00',0,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(8,2,0,'00:00:00','00:00:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(9,2,1,'00:00:00','00:00:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(10,2,2,'00:00:00','00:00:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(11,2,3,'00:00:00','00:00:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(12,2,4,'00:00:00','00:00:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(13,2,5,'00:00:00','00:00:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(14,2,6,'00:00:00','00:00:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(15,3,0,'09:00:00','21:00:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(16,3,1,'09:00:00','21:00:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(17,3,2,'09:00:00','21:00:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(18,3,3,'09:00:00','21:00:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(19,3,4,'09:00:00','21:00:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(20,3,5,'09:00:00','21:00:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(21,3,6,'09:00:00','21:00:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(22,4,0,'09:00:00','23:30:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(23,4,1,'09:00:00','23:30:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(24,4,2,'09:00:00','23:30:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(25,4,3,'09:00:00','23:30:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(26,4,4,'09:00:00','23:30:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(27,4,5,'09:00:00','23:30:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(28,4,6,'09:00:00','23:30:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(29,5,0,'11:15:00','21:15:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(30,5,1,'11:15:00','21:15:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(31,5,2,'11:30:00','21:15:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(32,5,3,'11:15:00','21:15:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(33,5,4,'12:30:00','21:15:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(34,5,5,'12:00:00','21:15:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(35,5,6,'11:15:00','21:15:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(36,6,0,'10:00:00','20:00:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(37,6,1,'10:00:00','20:00:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(38,6,2,'10:00:00','20:00:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(39,6,3,'10:00:00','20:00:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(40,6,4,'10:00:00','20:00:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(41,6,5,'10:00:00','20:00:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(42,6,6,'10:00:00','20:00:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(43,7,0,'08:00:00','21:00:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(44,7,1,'08:00:00','21:00:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(45,7,2,'08:00:00','21:00:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(46,7,3,'08:00:00','21:00:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(47,7,4,'08:00:00','21:00:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(48,7,5,'08:00:00','21:00:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(49,7,6,'08:00:00','21:00:00',0,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(50,8,0,'09:00:00','21:00:00',0,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(51,8,1,'09:00:00','21:00:00',0,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(52,8,2,'09:00:00','21:00:00',0,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(53,8,3,'09:00:00','21:00:00',0,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(54,8,4,'09:00:00','21:00:00',0,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(55,8,5,'09:00:00','21:00:00',0,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(56,8,6,'09:00:00','21:00:00',0,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(57,9,0,'05:30:00',NULL,0,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(58,9,1,'05:30:00',NULL,0,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(59,9,2,'05:30:00',NULL,0,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(60,9,3,'05:30:00',NULL,0,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(61,9,4,'05:30:00',NULL,0,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(62,9,5,'05:30:00',NULL,0,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(63,9,6,'05:30:00',NULL,0,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(64,10,0,'10:00:00','23:00:00',0,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(65,10,1,'10:00:00','23:00:00',0,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(66,10,2,'10:00:00','23:00:00',0,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(67,10,3,'10:00:00','23:00:00',0,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(68,10,4,'10:00:00','23:00:00',0,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(69,10,5,'10:00:00','23:00:00',0,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(70,10,6,'10:00:00','23:00:00',0,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(71,11,0,'11:00:00','20:00:00',0,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(72,11,1,'11:00:00','20:00:00',0,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(73,11,2,'11:00:00','20:00:00',0,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(74,11,3,'11:00:00','20:00:00',0,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(75,11,4,'11:00:00','20:00:00',0,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(76,11,5,'11:00:00','20:00:00',0,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(77,11,6,'11:00:00','20:00:00',0,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(78,12,0,'10:00:00','21:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(79,12,1,'10:00:00','21:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(80,12,2,'10:00:00','21:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(81,12,3,'10:00:00','21:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(82,12,4,'10:00:00','21:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(83,12,5,'10:00:00','21:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(84,12,6,'10:00:00','21:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(85,13,0,'08:00:00','22:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(86,13,1,'08:00:00','22:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(87,13,2,'08:00:00','22:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(88,13,3,'08:00:00','22:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(89,13,4,'08:00:00','22:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(90,13,5,'08:00:00','22:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(91,13,6,'08:00:00','22:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(92,14,0,'10:00:00','22:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(93,14,1,'10:00:00','22:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(94,14,2,'10:00:00','22:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(95,14,3,'10:00:00','22:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(96,14,4,'10:00:00','22:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(97,14,5,'10:00:00','22:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(98,14,6,'10:00:00','22:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(99,15,0,'11:00:00','20:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(100,15,1,'11:00:00','20:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(101,15,2,'11:00:00','20:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(102,15,3,'11:00:00','20:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(103,15,4,'11:00:00','20:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(104,15,5,'11:00:00','20:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(105,15,6,'11:00:00','20:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(106,16,0,'11:00:00','22:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(107,16,1,'11:00:00','22:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(108,16,2,'11:00:00','22:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(109,16,3,'11:00:00','22:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(110,16,4,'12:30:00','22:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(111,16,5,'11:00:00','22:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(112,16,6,'11:00:00','22:00:00',0,'2026-12-27 17:29:46','2026-12-27 17:29:46');
/*!40000 ALTER TABLE `jam_buka` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `kategori`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `kategori` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kategori_nama_unique` (`nama`),
  UNIQUE KEY `kategori_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `kategori` WRITE;
/*!40000 ALTER TABLE `kategori` DISABLE KEYS */;
INSERT INTO `kategori` VALUES
(1,'Nasi','nasi',NULL,'nasi','2026-12-27 17:29:43','2026-12-27 17:29:43'),
(2,'Mie','mie',NULL,'mie','2026-12-27 17:29:43','2026-12-27 17:29:43'),
(3,'Ayam','ayam',NULL,'ayam','2026-12-27 17:29:43','2026-12-27 17:29:43'),
(4,'Soto dan Bakso','soto-dan-bakso',NULL,'soto','2026-12-27 17:29:43','2026-12-27 17:29:43'),
(5,'Sate','sate',NULL,'sate','2026-12-27 17:29:43','2026-12-27 17:29:43'),
(6,'Seafood','seafood',NULL,'seafood','2026-12-27 17:29:43','2026-12-27 17:29:43'),
(7,'Camilan','camilan',NULL,'camilan','2026-12-27 17:29:43','2026-12-27 17:29:43'),
(8,'Minuman','minuman',NULL,'minuman','2026-12-27 17:29:43','2026-12-27 17:29:43');
/*!40000 ALTER TABLE `kategori` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `menu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `menu` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tempat_makan_id` bigint(20) unsigned NOT NULL,
  `kategori_id` bigint(20) unsigned NOT NULL,
  `nama_menu` varchar(150) NOT NULL,
  `harga` int(10) unsigned NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `is_tersedia` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `menu_kategori_id_foreign` (`kategori_id`),
  KEY `menu_tempat_makan_id_harga_index` (`tempat_makan_id`,`harga`),
  CONSTRAINT `menu_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`),
  CONSTRAINT `menu_tempat_makan_id_foreign` FOREIGN KEY (`tempat_makan_id`) REFERENCES `tempat_makan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=495 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `menu` WRITE;
/*!40000 ALTER TABLE `menu` DISABLE KEYS */;
INSERT INTO `menu` VALUES
(1,1,4,'Soto Ayam Kampung Besar',10000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(2,1,4,'Soto Ayam Kampung Kecil',9000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(3,1,4,'Soto Ayam Kampung Pisah',12500,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(4,1,4,'Soto Ayam Kampung Bungkus',12000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(5,1,4,'Soto Ayam Kampung Besar Kosongan',9000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(6,1,4,'Soto Ayam Kampung Kecil Kosongan',7000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(7,1,4,'Soto Sapi Besar',10000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(8,1,4,'Soto Sapi Kecil',9000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(9,1,4,'Soto Sapi Pisah',12500,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(10,1,4,'Soto Sapi Bungkus',12000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(11,1,4,'Soto Sapi Besar Kosongan',9000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(12,1,4,'Soto Sapi Kecil Kosongan',7000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(13,1,4,'Tengkleng',45000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(14,1,1,'Nasi Putih',4000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(15,1,7,'Tempe Mendoan',2000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(16,1,7,'Tempe Kering',1500,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(17,1,7,'Tempe Segitiga',1500,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(18,1,7,'Tahu Goreng',1500,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(19,1,7,'Tahu Isi',2000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(20,1,7,'Tahu Lapis',4000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(21,1,7,'Tahu Bakso',4000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(22,1,7,'Bakwan',2000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(23,1,7,'Perkedel',2500,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(24,1,7,'Sosis Solo',4000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(25,1,7,'Sosis Basah',4000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(26,1,7,'Sosis Solo Frozen',40000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(27,1,7,'Kerupuk Kaleng',1000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(28,1,7,'Karak Plastik',2000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(29,1,5,'Sate Ayam',7000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(30,1,5,'Sate Ati Ampela',6000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(31,1,5,'Sate Brutu',7000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(32,1,5,'Sate Usus',7000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(33,1,5,'Sate Kulit Ayam',6000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(34,1,5,'Sate Cingur',8000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(35,1,5,'Sate Otak',8000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(36,1,5,'Sate Paru',8000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(37,1,5,'Sate Telur Puyuh',5000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(38,1,8,'Teh Manis Panas',3500,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(39,1,8,'Teh Tawar Panas',2000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(40,1,8,'Teh Panas Gula Batu',5500,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(41,1,8,'Es Teh Manis',4500,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(42,1,8,'Es Teh Tawar',2500,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(43,1,8,'Es Teh Gula Batu',6000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(44,1,8,'Lemon Tea Panas',4000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(45,1,8,'Es Lemon Tea',5500,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(46,1,8,'Jeruk Panas',5000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(47,1,8,'Jeruk Gula Batu Panas',5000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(48,1,8,'Es Jeruk',6000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(49,1,8,'Es Jeruk Gula Batu',6000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(50,1,8,'Jahe Merah Panas',5500,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(51,1,8,'Kopi HNI Panas',5500,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(52,1,8,'Es Kopi HNI',7500,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(53,1,8,'Iced Green Apple Tea',8000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(54,1,8,'Air Es',2000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(55,1,8,'Es Batu',1500,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(56,1,8,'Air Mineral',4000,NULL,NULL,1,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(57,2,1,'Nasi Sayur',7000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(58,2,1,'Nasi Sayur Plus',8000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(59,2,1,'Nasi Sayur Spesial',9000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(60,2,1,'Nasi Sayur Jumbo',10000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(61,2,1,'Nasi Putih',4000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(62,2,1,'Nasi Sayur Bungkus (mulai)',8000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(63,2,3,'Ayam Goreng',7000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(64,2,3,'Ayam Balado atau Bakar',8000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(65,2,6,'Lele Goreng',7000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(66,2,6,'Patin Goreng',8000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(67,2,6,'Bandeng',7000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(68,2,6,'Pindang',5000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(69,2,6,'Pindang Asam Manis',6000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(70,2,7,'Tempe atau Tahu Goreng',1000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(71,2,7,'Mendoan atau Bakwan',1000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(72,2,7,'Tahu Isi Sayur atau Krispi',1500,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(73,2,7,'Tahu atau Tempe Bacem',2000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(74,2,7,'Perkedel',2000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(75,2,7,'Tahu Bakso',3000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(76,2,7,'Aneka Tusukan',3000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(77,2,7,'Risol atau Risol Mayo',3000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(78,2,7,'Telur Ceplok, Dadar, atau Balado',5000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(79,2,7,'Telur Crispy',6000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(80,2,7,'Sate Ati',5000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(81,2,7,'Rambak',500,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(82,2,7,'Kerupuk',1000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(83,2,8,'Air Es atau Es Batu',2000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(84,2,8,'Jeruk Panas atau Es',4000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(85,2,8,'Kampul Panas atau Es',4000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(86,2,8,'Minuman Sachet',5000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(87,2,8,'Dancow',6000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(88,2,8,'Air Mineral 600 ml',4000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(89,3,3,'Paket Spicy A (Sayap)',11000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(90,3,3,'Paket Spicy B (Paha Bawah)',13000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(91,3,3,'Paket Spicy C (Paha Atas)',17000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(92,3,3,'Paket Spicy D (Dada)',17000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(93,3,3,'Paket Spicy E (Boneless)',18000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(94,3,3,'Paket Nayaken A (Sayap)',17000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(95,3,3,'Paket Nayaken B (Paha Bawah)',19000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(96,3,3,'Paket Nayaken C (Paha Atas)',22000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(97,3,3,'Paket Nayaken D (Dada)',22000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(98,3,3,'Paket Nayaken E (Boneless)',23000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(99,3,3,'Ayam Sayap',9500,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(100,3,3,'Ayam Paha Bawah',10500,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(101,3,3,'Ayam Paha Atas',12500,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(102,3,3,'Ayam Dada',12500,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(103,3,3,'Ayam Boneless',16000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(104,3,1,'Nasi',3000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(105,3,7,'Kentang',10000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(106,3,7,'Saus',2000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(107,3,8,'Teh (Es atau Hangat)',3000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(108,3,8,'Air Es',2000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(109,3,8,'Pink Lava',8000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(110,3,8,'Lychee Tea',8000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(111,3,8,'Strawberry Milkshake',8000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(112,3,8,'Strawberry Cheese Milkshake',8000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(113,4,1,'Chicken Fried Rice',31000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(114,4,1,'Egg Rice Bowl dan Ice Tea',32000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(115,4,3,'Chicken Rice Bowl BBQ',28000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(116,4,3,'Chicken Chili Padi',33000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(117,4,3,'Chicken Buttermilk',33000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(118,4,3,'Chicken Kaitoyaki',27000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(119,4,3,'Chicken Katsu dan Ice Tea',35000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(120,4,7,'Mendoan',15000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(121,4,7,'Dim Sum',15000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(122,4,7,'French Fries',15000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(123,4,7,'Onion Ring',15000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(124,4,7,'Light Palm Coffee dan French Fries',30000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(125,4,7,'Beef Burger dan Caramel Latte',45000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(126,4,8,'Lychee Tea Large',17000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(127,4,8,'Lemon Tea Large',17000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(128,4,8,'Taro Small',20000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(129,4,8,'Taro Large',22000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(130,5,1,'Nasi Ayam Bumbu Bebek',10000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(131,5,1,'Nasi Ayam Bumbu Rendang',10000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(132,5,1,'Nasi Ayam Kremes',11000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(133,5,1,'Nasi Ayam Kremes Bumbu',12000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(134,5,1,'Nasi Ayam Kremes Rendang',12000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(135,5,1,'Nasi Ayam Goreng',10000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(136,5,1,'Nasi Ayam Penyet',10000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(137,5,1,'Nasi Ayam Bawang',11000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(138,5,1,'Nasi Ayam Bawang Bumbu',12000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(139,5,1,'Nasi Ayam Bawang Rendang',12000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(140,5,1,'Nasi Ayam Sereh',11000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(141,5,1,'Nasi Ayam Sereh Bumbu',12000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(142,5,1,'Nasi Ayam Sereh Rendang',12000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(143,5,1,'Nasi Ayam Crispy',10000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(144,5,1,'Nasi Ayam Geprek',10000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(145,5,1,'Nasi Ayam Crispy Bumbu',12000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(146,5,1,'Nasi Ayam Crispy Rendang',12000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(147,5,1,'Nasi Bebek Kremes',25000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(148,5,1,'Nasi Bebek Bumbu',25000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(149,5,1,'Nasi Bebek Rendang',25000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(150,5,1,'Nasi Kulit Goreng',12000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(151,5,1,'Nasi Kulit Bumbu',12000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(152,5,1,'Nasi Kulit Rendang',12000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(153,5,1,'Nasi Kulit Kremes',10000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(154,5,1,'Nasi Lele Crispy',10000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(155,5,1,'Nasi Lele Crispy Bumbu',10000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(156,5,1,'Nasi Lele Crispy Rendang',10000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(157,5,1,'Paket Jos Jis Ayam Goreng atau Penyet',18000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(158,5,1,'Paket Jos Jis Ayam Bumbu Bebek',18000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(159,5,1,'Paket Jos Jis Ayam Bumbu Rendang',18000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(160,5,1,'Paket Jos Jis Ayam Kremes',18000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(161,5,1,'Paket Jos Jis Ayam Kremes Bumbu',19000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(162,5,1,'Paket Jos Jis Ayam Kremes Rendang',19000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(163,5,1,'Paket Komplit Nasi Telur Bumbu dan Es Teh',12000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(164,5,1,'Paket Komplit Nasi Lele Terbang Bumbu dan Es Teh',12000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(165,6,2,'Mie Ayam Biasa',8000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(166,6,2,'Mie Ayam Jumbo',11000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(167,6,4,'Bakso Biasa',8000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(168,6,4,'Bakso Beranak',11000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(169,6,4,'Miso Biasa',11000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(170,6,4,'Miso Jumbo',13000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(171,6,4,'Miso Beranak',16000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(172,6,7,'Kepala',4000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(173,6,7,'Ceker',1500,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(174,6,8,'Teh Panas atau Es',3000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(175,6,8,'Teh Kampul Panas atau Es',4000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(176,6,8,'Jeruk Panas atau Es',4000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(177,6,8,'Coffeemix Panas atau Es',4000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(178,6,8,'Susu Panas atau Es',4000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(179,7,3,'Paket Ayam Goreng',19000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(180,7,3,'Paket Ayam Bakar',22000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(181,7,3,'Ayam Goreng Dada atau Sayap',11000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(182,7,3,'Ayam Goreng Paha Atas atau Paha Ceker',12000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(183,7,3,'Ayam Bakar Dada atau Sayap',13000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(184,7,3,'Ayam Bakar Paha Atas atau Paha Ceker',14500,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(185,7,3,'Kepala Goreng',7000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(186,7,3,'Kepala Bakar',8500,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(187,7,3,'Ati Goreng',7000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(188,7,3,'Ati Bakar',8500,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(189,7,6,'Paket Lele Goreng',17500,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(190,7,6,'Paket Lele Bakar',20000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(191,7,6,'Paket Nila Goreng',24000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(192,7,6,'Paket Nila Bakar',26500,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(193,7,6,'Lele Goreng',9500,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(194,7,6,'Lele Bakar',11000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(195,7,6,'Nila Goreng',16000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(196,7,6,'Nila Bakar',17500,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(197,7,1,'Paket Kepala Goreng',15000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(198,7,1,'Paket Kepala Bakar',17500,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(199,7,1,'Paket Ati Goreng',15000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(200,7,1,'Paket Ati Bakar',17500,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(201,7,1,'Paket Telur Goreng',13000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(202,7,1,'Paket Telur Bakar',15000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(203,7,1,'Nasi Putih',3000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(204,7,1,'Nasi Uduk',5000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(205,7,1,'Nasi Teri Daun Jeruk',6000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(206,7,8,'Teh Tawar',2000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(207,7,8,'Teh Manis',3000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(208,7,8,'Jeruk',4000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(209,7,8,'Teh Kampul',4000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(210,7,8,'Es Kuwud',5000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(211,7,8,'Air Putih',2000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(212,7,8,'Lemon Tea',4000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(213,7,8,'Es Nata De Coco',5000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(214,7,8,'Es Batu',2000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(215,7,8,'Nutrisari',4000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(216,7,8,'Lemon Tea Max Tea',5000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(217,7,8,'Kapal Api',4000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(218,7,8,'Nescafe',4000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(219,7,8,'Coffeemix',4000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(220,7,8,'Cappuccino Indocafe',5000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(221,7,8,'Good Day',4000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(222,7,8,'Good Day Cappuccino',5000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(223,7,8,'Good Day Freeze',5000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(224,7,8,'Good Day Duet',5000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(225,7,8,'Good Day Latte',5000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(226,7,8,'Caffino',4000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(227,7,8,'Caffino Bold',5000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(228,7,8,'Caffino Barista',5000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(229,7,8,'Caffino Ice',5000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(230,7,8,'White Koffie',4000,NULL,NULL,1,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(231,7,8,'White Koffie Tarik Malaka',5000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(232,7,8,'ABC Kopi Klepon',5000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(233,7,8,'Bendera Kental Manis',4000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(234,7,8,'Milo',4000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(235,7,8,'Hilo',4000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(236,7,8,'Ovaltine',4000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(237,7,8,'Dancow',7500,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(238,7,8,'Tarikk',5000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(239,7,8,'Chocolatos Drink',5000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(240,7,8,'Drink Beng-Beng',5000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(241,7,7,'Telur Goreng',5000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(242,7,7,'Telur Bakar',6000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(243,7,7,'Tahu Goreng',1500,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(244,7,7,'Tahu Bakar',2000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(245,7,7,'Tempe Goreng',1500,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(246,7,7,'Tempe Bakar',2000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(247,7,7,'Terong Panjang',2000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(248,7,7,'Perkedel',2500,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(249,7,7,'Kerupuk',1000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(250,7,7,'Cah Kangkung',5000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(251,7,7,'Gudangan',5000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(252,7,7,'Trancam',5000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(253,7,7,'Terong Premium',2500,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(254,7,7,'Kol Goreng',2500,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(255,7,7,'Mix Kol dan Terong',3500,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(256,7,7,'Extra Sambal',3000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(257,7,7,'Extra Kremes',3000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(258,7,7,'Extra Lalapan',2000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(259,8,3,'Paket Hemat Dada atau Paha Bawah Crispy (ayam dan nasi)',10000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(260,8,3,'Paket Hemat Dada atau Paha Bawah Crispy dan Es Teh',14000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(261,8,3,'Paket Hemat Dada atau Paha Bawah Geprek (ayam dan nasi)',11000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(262,8,3,'Paket Hemat Dada atau Paha Bawah Geprek dan Es Teh',15000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(263,8,3,'Paket Hemat Dada atau Paha Bawah Hot Spicy (ayam dan nasi)',13000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(264,8,3,'Paket Hemat Dada atau Paha Bawah Hot Spicy dan Es Teh',17000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(265,8,3,'Paket Premium Dada atau Paha Atas Crispy (ayam dan nasi)',12000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(266,8,3,'Paket Premium Dada atau Paha Atas Crispy dan Es Teh',16000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(267,8,3,'Paket Premium Dada atau Paha Atas Geprek (ayam dan nasi)',13000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(268,8,3,'Paket Premium Dada atau Paha Atas Geprek dan Es Teh',17000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(269,8,3,'Paket Premium Dada atau Paha Atas Hot Spicy (ayam dan nasi)',16000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(270,8,3,'Paket Premium Dada atau Paha Atas Hot Spicy dan Es Teh',20000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(271,8,3,'Dada atau Paha Bawah Hemat',8000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(272,8,3,'Dada atau Paha Atas Premium',10000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(273,8,3,'Ayam Goreng',11000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(274,8,3,'Kulit Crispy',8000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(275,8,1,'Nasi Putih',4000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(276,8,1,'Nasi Uduk',4000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(277,8,7,'Jamur Crispy',6000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(278,8,7,'Tahu Crispy',2000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(279,8,7,'Mendoan',2000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(280,8,7,'Nugget',2000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(281,8,8,'Es Teh (isi ulang gratis)',4000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(282,8,8,'Es Susu Segar',10000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(283,9,1,'Nasi Kare Biasa',7000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(284,9,1,'Nasi Kare Jumbo',10000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(285,9,1,'Nasi Pecel Biasa',8000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(286,9,1,'Nasi Pecel Jumbo',11000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(287,9,4,'Soto Ayam Biasa',7000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(288,9,4,'Soto Ayam Jumbo',10000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(289,10,8,'Red Velvet',23000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(290,10,8,'Matcha',23000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(291,10,8,'Chocolate',23000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(292,10,8,'Taro',23000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(293,10,8,'Caramel Cookie',23000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(294,10,8,'Strawberry Matcha',23000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(295,10,8,'Gummy Pop',23000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(296,10,8,'Creamy Biscoff',25000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(297,10,8,'Lychee Tea',23000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(298,10,8,'Strawberry Tea',23000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(299,10,8,'Lemon Tea',23000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(300,10,8,'Lemon Squash',23000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(301,10,8,'Lychee Fizz',23000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(302,10,8,'Strawberry Lemonade',23000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(303,10,8,'Blueberry Splash',23000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(304,10,8,'Mineral Water',5000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(305,10,8,'Extra Shot',8000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(306,10,8,'Oat Milk',8000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(307,10,3,'BBQ Chicken Katsu',20000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(308,10,3,'BBQ Chicken Popcorn',20000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(309,10,3,'Blackpepper Chicken Katsu',20000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(310,10,3,'Blackpepper Chicken Popcorn',20000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(311,10,3,'Sambal Matah Chicken Katsu',22000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(312,10,3,'Sambal Matah Chicken Popcorn',22000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(313,10,3,'Salted Egg Chicken Popcorn',24000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(314,10,3,'Indomie Chicken Katsu',20000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(315,10,3,'Indomie Chicken Popcorn',20000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(316,10,7,'French Fries',16000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(317,10,7,'BBQ Crispy Tofu',16000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(318,10,7,'Potato Chip',18000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(319,10,7,'Chicken Strip',20000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(320,10,7,'62 Platter',22000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(321,10,7,'Crispy Wonton',18000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(322,10,7,'Fried Gyoza',18000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(323,10,7,'Crab Dumpling',18000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(324,11,2,'Mie Keriting Polos (porsi standar)',13000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(325,11,2,'Mie Keriting Ayam (porsi standar)',18000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(326,11,2,'Mie Keriting Pangsit (porsi standar)',23000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(327,11,2,'Mie Keriting Bakso (porsi standar)',23000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(328,11,2,'Mie Keriting Komplit (porsi standar)',23000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(329,11,2,'Mie Keriting Polos (porsi besar)',17000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(330,11,2,'Mie Keriting Ayam (porsi besar)',22000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(331,11,2,'Mie Keriting Pangsit (porsi besar)',27000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(332,11,2,'Mie Keriting Bakso (porsi besar)',27000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(333,11,2,'Mie Keriting Komplit (porsi besar)',27000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(334,11,7,'Ekstra Sawi',2000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(335,11,7,'Ekstra Bawang',2000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(336,11,7,'Ekstra Ayam',9000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(337,11,7,'Ekstra Pangsit',5000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(338,11,7,'Ekstra Bakso',5000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(339,11,7,'Ekstra Komplit',5000,NULL,NULL,1,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(340,12,3,'Comeback Chicken Original',15000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(341,12,3,'Comeback Chicken Spicy',18000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(342,12,3,'Comeback Chicken Nashville',20000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(343,12,3,'Comeback Chicken Small Original',10000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(344,12,3,'Comeback Chicken Small Spicy',14000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(345,12,3,'Comeback Chicken Small Nashville',17000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(346,12,3,'Ala Carte Original Chicken',17000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(347,12,3,'Ala Carte Spicy Chicken',19000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(348,12,3,'Ala Carte Nashville Chicken',20000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(349,12,3,'Ala Carte Korean Chicken',22000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(350,12,3,'Ala Carte Mental Chicken',20000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(351,12,3,'Nashville Chicken Rice',25000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(352,12,3,'Korean Chicken Rice',27000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(353,12,3,'Mental Chicken Rice',25000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(354,12,3,'Spicy Chicken Rice',24000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(355,12,3,'Original Chicken Rice',22000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(356,12,3,'Great Burger',16000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(357,12,3,'Spicy Burger',18000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(358,12,1,'Nasi',3000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(359,12,1,'Kailan',3000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(360,12,1,'Telur',4000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(361,12,8,'Pink Lava',10000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(362,12,8,'Chocolate',10000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(363,12,8,'Air Mineral',4000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(364,12,8,'Es Teh',3000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(365,13,7,'Dimsum 1 Biji (wortel, jamur, kepiting, lobster, udang, daging asap)',4000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(366,13,7,'Dimsum 5 Biji',20000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(367,13,7,'Bapao',4000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(368,13,3,'Ceker Kaki Naga',13000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(369,14,2,'ChunMie Basic (mie bulat)',11000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(370,14,2,'ChunMie Ayam',15000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(371,14,2,'ChunMie Sapi 25 gr',20000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(372,14,2,'ChunMie Sapi 50 gr',28000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(373,14,2,'ChunMie Toping Komplit',39000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(374,14,2,'ChunMie Special Basic (mie lebar)',14000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(375,14,2,'ChunMie Special Ayam',18000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(376,14,2,'ChunMie Special Sapi 25 gr',25000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(377,14,2,'ChunMie Special Sapi 50 gr',31000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(378,14,2,'ChunMie Special Toping Komplit',42000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(379,14,2,'TastyMie Basic (mie bulat)',11000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(380,14,2,'TastyMie Ayam',15000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(381,14,2,'TastyMie Sapi 25 gr',20000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(382,14,2,'TastyMie Sapi 50 gr',28000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(383,14,2,'TastyMie Toping Komplit',39000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(384,14,2,'TastyMie Special Basic (mie lebar)',14000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(385,14,2,'TastyMie Special Ayam',18000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(386,14,2,'TastyMie Special Sapi 25 gr',25000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(387,14,2,'TastyMie Special Sapi 50 gr',31000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(388,14,2,'TastyMie Special Toping Komplit',42000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(389,14,2,'Laksa Oriental (creamy)',26000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(390,14,7,'Dumpling (2 pcs)',7000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(391,14,7,'Wonton (2 pcs)',8000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(392,14,7,'Baso Jamur (2 pcs)',9000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(393,14,7,'Daging Sapi 50 gr',11000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(394,14,7,'Chili Oil',3000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(395,14,7,'Pangsit Crispy',3000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(396,14,7,'Jamur',6000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(397,14,7,'Scramble Egg',7000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(398,14,7,'Upsize Mie',3000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(399,14,7,'Upgrade Mie Special',3000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(400,14,7,'Pokcoy',2000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(401,14,7,'Kuah Laksa',10000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(402,15,2,'Mie Ayam',13000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(403,15,2,'Mie Bakso',18000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(404,15,2,'Mie Pangsit',18000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(405,15,2,'Mie Siomay',18000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(406,15,2,'Mie Cakar',18000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(407,15,2,'Mie Bakso Pangsit',23000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(408,15,2,'Mie Bakso Siomay',23000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(409,15,2,'Mie Bakso Cakar',23000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(410,15,2,'Mie Pangsit Siomay',23000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(411,15,2,'Mie Pangsit Cakar',23000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(412,15,2,'Mie Siomay Cakar',23000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(413,15,2,'Mie Bakso Cakar Pangsit',28000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(414,15,2,'Mie Bakso Pangsit Siomay',28000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(415,15,2,'Mie Pangsit Cakar Siomay',28000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(416,15,2,'Mie Siomay Bakso Cakar',28000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(417,15,2,'Mie Komplit',33000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(418,15,2,'Yamin Ayam',14000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(419,15,2,'Yamin Bakso',19000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(420,15,2,'Yamin Pangsit',19000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(421,15,2,'Yamin Siomay',19000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(422,15,2,'Yamin Cakar',19000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(423,15,2,'Yamin Bakso Pangsit',24000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(424,15,2,'Yamin Bakso Siomay',24000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(425,15,2,'Yamin Bakso Cakar',24000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(426,15,2,'Yamin Pangsit Siomay',24000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(427,15,2,'Yamin Pangsit Cakar',24000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(428,15,2,'Yamin Siomay Cakar',24000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(429,15,2,'Yamin Bakso Cakar Pangsit',29000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(430,15,2,'Yamin Bakso Pangsit Siomay',29000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(431,15,2,'Yamin Pangsit Cakar Siomay',29000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(432,15,2,'Yamin Siomay Bakso Cakar',29000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(433,15,2,'Yamin Komplit',34000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(434,15,2,'Mie Ayam Kampung',16000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(435,15,2,'Mie Pedas Singapore',20000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(436,15,4,'Pangsit Kuah',13000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(437,15,4,'Siomay Kuah',13000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(438,15,4,'Bakso Kuah',13000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(439,15,4,'Bakso Ikan Kuah',13000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(440,15,4,'Sup Cakar Kalia',13000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(441,15,4,'Pangsit Kuah Pedas',17000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(442,15,7,'Bakso Goreng',3000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(443,15,7,'Pangsit Goreng',3000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(444,15,7,'Martabak',3000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(445,15,7,'Siomay Goreng',3000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(446,15,7,'Pangsit Pedas',17000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(447,15,7,'Cakar Pedas',17000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(448,15,7,'Siomay Pedas',17000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(449,15,7,'Jangek Siram Chili Oil Reguler',10000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(450,15,7,'Jangek Siram Chili Oil Jumbo',15000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(451,15,8,'Teh Panas',3000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(452,15,8,'Es Teh',4000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(453,15,8,'Teh Kampul Panas',4000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(454,15,8,'Es Teh Kampul',5000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(455,15,8,'Jeruk Panas',4000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(456,15,8,'Es Jeruk',5000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(457,15,8,'Air Mineral',4000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(458,15,8,'Es Teler Klasik',15000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(459,15,8,'Es Teler Coklat',15000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(460,16,1,'Nasi Ayam Bumbu Bebek',10000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(461,16,1,'Nasi Ayam Bumbu Rendang',10000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(462,16,1,'Nasi Ayam Kremes',11000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(463,16,1,'Nasi Ayam Kremes Bumbu',12000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(464,16,1,'Nasi Ayam Kremes Rendang',12000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(465,16,1,'Nasi Ayam Goreng',10000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(466,16,1,'Nasi Ayam Penyet',10000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(467,16,1,'Nasi Ayam Bawang',11000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(468,16,1,'Nasi Ayam Bawang Bumbu',12000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(469,16,1,'Nasi Ayam Bawang Rendang',12000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(470,16,1,'Nasi Ayam Sereh',11000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(471,16,1,'Nasi Ayam Sereh Bumbu',12000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(472,16,1,'Nasi Ayam Sereh Rendang',12000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(473,16,1,'Nasi Ayam Crispy',10000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(474,16,1,'Nasi Ayam Geprek',10000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(475,16,1,'Nasi Ayam Crispy Bumbu',12000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(476,16,1,'Nasi Ayam Crispy Rendang',12000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(477,16,1,'Nasi Bebek Kremes',25000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(478,16,1,'Nasi Bebek Bumbu',25000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(479,16,1,'Nasi Bebek Rendang',25000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(480,16,1,'Nasi Kulit Goreng',12000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(481,16,1,'Nasi Kulit Bumbu',12000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(482,16,1,'Nasi Kulit Rendang',12000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(483,16,1,'Nasi Kulit Kremes',10000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(484,16,1,'Nasi Lele Crispy',10000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(485,16,1,'Nasi Lele Crispy Bumbu',10000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(486,16,1,'Nasi Lele Crispy Rendang',10000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(487,16,1,'Paket Jos Jis Ayam Goreng atau Penyet',18000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(488,16,1,'Paket Jos Jis Ayam Bumbu Bebek',18000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(489,16,1,'Paket Jos Jis Ayam Bumbu Rendang',18000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(490,16,1,'Paket Jos Jis Ayam Kremes',18000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(491,16,1,'Paket Jos Jis Ayam Kremes Bumbu',19000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(492,16,1,'Paket Jos Jis Ayam Kremes Rendang',19000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(493,16,1,'Paket Komplit Nasi Telur Bumbu dan Es Teh',12000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(494,16,1,'Paket Komplit Nasi Lele Terbang Bumbu dan Es Teh',12000,NULL,NULL,1,'2026-12-27 17:29:46','2026-12-27 17:29:46');
/*!40000 ALTER TABLE `menu` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2026_11_28_000001_create_kategori_table',1),
(5,'2026_11_28_000002_create_tempat_makan_table',1),
(6,'2026_11_28_000003_create_jam_buka_table',1),
(7,'2026_11_28_000004_create_foto_tempat_table',1),
(8,'2026_11_28_000005_create_menu_table',1),
(9,'2026_11_28_000006_create_pengajuan_table',1),
(10,'2026_11_28_000007_create_ratings_table',1),
(11,'2026_11_29_000008_add_koordinat_to_tempat_makan_table',1),
(12,'2026_12_27_000009_add_kredit_to_foto_tempat_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `pengajuan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengajuan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tempat_makan_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `status` enum('menunggu','disetujui','ditolak','ditarik') NOT NULL DEFAULT 'menunggu',
  `alasan_penolakan` text DEFAULT NULL,
  `diperiksa_oleh` bigint(20) unsigned DEFAULT NULL,
  `diperiksa_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pengajuan_tempat_makan_id_foreign` (`tempat_makan_id`),
  KEY `pengajuan_user_id_foreign` (`user_id`),
  KEY `pengajuan_diperiksa_oleh_foreign` (`diperiksa_oleh`),
  KEY `pengajuan_status_index` (`status`),
  CONSTRAINT `pengajuan_diperiksa_oleh_foreign` FOREIGN KEY (`diperiksa_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `pengajuan_tempat_makan_id_foreign` FOREIGN KEY (`tempat_makan_id`) REFERENCES `tempat_makan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pengajuan_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `pengajuan` WRITE;
/*!40000 ALTER TABLE `pengajuan` DISABLE KEYS */;
/*!40000 ALTER TABLE `pengajuan` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `ratings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `ratings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `menu_id` bigint(20) unsigned NOT NULL,
  `rating` tinyint(3) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ratings_user_id_menu_id_unique` (`user_id`,`menu_id`),
  KEY `ratings_menu_id_foreign` (`menu_id`),
  CONSTRAINT `ratings_menu_id_foreign` FOREIGN KEY (`menu_id`) REFERENCES `menu` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ratings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `ratings` WRITE;
/*!40000 ALTER TABLE `ratings` DISABLE KEYS */;
/*!40000 ALTER TABLE `ratings` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `tempat_makan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `tempat_makan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `nama` varchar(150) NOT NULL,
  `slug` varchar(180) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `google_maps_url` text DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `no_telp` varchar(20) DEFAULT NULL,
  `status` enum('draft','menunggu','terbit','ditolak','disembunyikan') NOT NULL DEFAULT 'draft',
  `menu_diperbarui_pada` timestamp NULL DEFAULT NULL,
  `diterbitkan_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tempat_makan_slug_unique` (`slug`),
  KEY `tempat_makan_user_id_foreign` (`user_id`),
  KEY `tempat_makan_status_index` (`status`),
  CONSTRAINT `tempat_makan_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `tempat_makan` WRITE;
/*!40000 ALTER TABLE `tempat_makan` DISABLE KEYS */;
INSERT INTO `tempat_makan` VALUES
(1,3,'Spesial Soto Boyolali (SSB) Hj. Hesti','spesial-soto-boyolali-ssb-hj-hesti','Harga belum termasuk pajak.','Jl. Adi Sucipto No.48, Blulukan, Colomadu, Karanganyar 57174','https://maps.app.goo.gl/PRYdrJTFVxbrEhU78?g_st=aw',-7.5400830,110.7633890,NULL,'terbit','2026-12-27 17:29:43','2026-12-27 17:29:43','2026-12-27 17:29:43','2026-12-27 17:29:43'),
(2,4,'Mas Itong','mas-itong',NULL,'Jl. Menco Raya No.23B, Nilagraha, Gonilan, Kartasura, Sukoharjo 57169','https://maps.app.goo.gl/wf7Dn4nCNM2diur77?g_st=aw',-7.5540656,110.7677416,NULL,'terbit','2026-12-27 17:29:44','2026-12-27 17:29:44','2026-12-27 17:29:44','2026-12-27 17:29:44'),
(3,4,'Flavfour','flavfour',NULL,'Jl. Al Kautsar No.72E, Mendungan, Pabelan, Kartasura, Sukoharjo 57169','https://maps.app.goo.gl/t47j8AEpBxRw8PEB9?g_st=aw',NULL,NULL,NULL,'terbit','2026-12-27 17:29:44','2026-12-27 17:29:44','2026-12-27 17:29:44','2026-12-27 17:29:44'),
(4,5,'Lightspace Coffee & Eatery','lightspace-coffee-eatery','Harga dari aplikasi pesan antar, di tempat bisa berbeda.','Jl. Al Ikhlas, Mendungan, Pabelan, Kartasura, Sukoharjo 57145','https://maps.app.goo.gl/1raFnPyAi2LbuuoQ7?g_st=aw',-7.5551450,110.7770650,NULL,'terbit','2026-12-27 17:29:44','2026-12-27 17:29:44','2026-12-27 17:29:44','2026-12-27 17:29:44'),
(5,6,'ABB 1 Garuda Mas','abb-1-garuda-mas',NULL,'Jl. Garuda Mas No.14, Nilasari, Gonilan, Kartasura, Sukoharjo 57169','https://maps.app.goo.gl/6UXUnuA4z5ufNjkV7?g_st=aw',-7.5553407,110.7696534,NULL,'terbit','2026-12-27 17:29:44','2026-12-27 17:29:44','2026-12-27 17:29:44','2026-12-27 17:29:44'),
(6,7,'Mie Ayam Roman','mie-ayam-roman',NULL,'Lemusir, Pabelan, Kartasura, Sukoharjo 57169','https://maps.app.goo.gl/Cza3oQRL6xeoJYo59?g_st=aw',-7.5562875,110.7612344,NULL,'terbit','2026-12-27 17:29:44','2026-12-27 17:29:44','2026-12-27 17:29:44','2026-12-27 17:29:44'),
(7,8,'Warung Jepun','warung-jepun','Harga minuman untuk ukuran kecil, tersedia juga ukuran jumbo.','Jl. Blewah Raya I, Karangasem, Laweyan, Surakarta 57145','https://maps.app.goo.gl/uvHN1N5Vq1DHeWgS7',-7.5491875,110.7719375,NULL,'terbit','2026-12-27 17:29:45','2026-12-27 17:29:45','2026-12-27 17:29:44','2026-12-27 17:29:45'),
(8,9,'Preksu Ayam Geprek dan Susu UMS','preksu-ayam-geprek-dan-susu-ums',NULL,'Jl. Menco Raya, Nilasari, Gonilan, Kartasura, Sukoharjo 57169','https://maps.app.goo.gl/sGonxGVh8ZpjjQ9S9',-7.5511323,110.7671157,NULL,'terbit','2026-12-27 17:29:45','2026-12-27 17:29:45','2026-12-27 17:29:45','2026-12-27 17:29:45'),
(9,10,'WM Pak Ndut Kare','wm-pak-ndut-kare',NULL,'Geduren, Gonilan, Kartasura, Sukoharjo','https://maps.app.goo.gl/Yq2sPzgGGHGbj5HG6',NULL,NULL,NULL,'terbit','2026-12-27 17:29:45','2026-12-27 17:29:45','2026-12-27 17:29:45','2026-12-27 17:29:45'),
(10,11,'Namdwa Headquarters','namdwa-headquarters',NULL,'Jl. Duwet Raya, Mendungan, Pabelan, Kartasura, Sukoharjo 57169','https://maps.app.goo.gl/SbGoFLXmQektDmTv7',-7.5539277,110.7770515,NULL,'terbit','2026-12-27 17:29:45','2026-12-27 17:29:45','2026-12-27 17:29:45','2026-12-27 17:29:48'),
(11,12,'Mie Oilin','mie-oilin',NULL,'Jl. Duwet 14 No.30, Karangasem, Laweyan, Surakarta 57145','https://maps.app.goo.gl/1t8qmBkYArEjQU2a6',-7.5502969,110.7701194,NULL,'terbit','2026-12-27 17:29:45','2026-12-27 17:29:45','2026-12-27 17:29:45','2026-12-27 17:29:48'),
(12,13,'Captain Chicken','captain-chicken',NULL,'Jl. Matoa Raya I, Pabelan, Kartasura, Sukoharjo','https://maps.app.goo.gl/zcJqwyCXjJVm21ZV6',-7.5502000,110.7703000,NULL,'terbit','2026-12-27 17:29:46','2026-12-27 17:29:46','2026-12-27 17:29:46','2026-12-27 17:29:48'),
(13,14,'Umayumcha UMS','umayumcha-ums','Harga dari aplikasi pesan antar, di tempat bisa berbeda.','Jl. Duwet I, Karangasem, Laweyan, Surakarta 57145','https://maps.app.goo.gl/DJLbnc7nbyLeoy1Q6',-7.5523397,110.7741822,NULL,'terbit','2026-12-27 17:29:46','2026-12-27 17:29:46','2026-12-27 17:29:46','2026-12-27 17:29:48'),
(14,15,'We Cook Noodle UMS','we-cook-noodle-ums',NULL,'Jl. Garuda Mas, Geduren, Gonilan, Kartasura, Sukoharjo 57169','https://maps.app.goo.gl/7oz8vhzJssNLsSoG6',-7.5455600,110.7707400,NULL,'terbit','2026-12-27 17:29:46','2026-12-27 17:29:46','2026-12-27 17:29:46','2026-12-27 17:29:48'),
(15,16,'Mie Kalia UMS','mie-kalia-ums',NULL,'Jl. Al Kautsar RT 02 RW 03, Mendungan, Pabelan, Kartasura, Sukoharjo 57145','https://maps.app.goo.gl/e6g3LoDoBSYuq6or8',-7.5554064,110.7757733,NULL,'terbit','2026-12-27 17:29:46','2026-12-27 17:29:46','2026-12-27 17:29:46','2026-12-27 17:29:46'),
(16,6,'ABB 2 Rajawali','abb-2-rajawali',NULL,'Jl. Rajawali Raya, Geduren, Gonilan, Kartasura, Sukoharjo 57169','https://www.google.com/maps?cid=11842338242856817311',-7.5499840,110.7630940,NULL,'terbit','2026-12-27 17:29:46','2026-12-27 17:29:46','2026-12-27 17:29:46','2026-12-27 17:29:46');
/*!40000 ALTER TABLE `tempat_makan` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','pemilik_toko','admin') NOT NULL DEFAULT 'customer',
  `no_telp` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Admin JajanYuk','admin@jajanyuk.test',NULL,'$2y$12$3M5.5tLyd1Hrd2mDfKm9reWjrbQV9VGFeuJMriEAtVgAFQFplR.Mi','admin',NULL,NULL,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(2,'Mahasiswa Contoh','mahasiswa@jajanyuk.test',NULL,'$2y$12$6ZxtpSLRfUFlT1cbzhfUpejP1iHm1d5OG1FI4UqxITgvDun5mtFJK','customer',NULL,NULL,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(3,'Pemilik Spesial Soto Boyolali (SSB) Hj. Hesti','pemilik1@jajanyuk.test',NULL,'$2y$12$TZ5Zfg/64ir6Rxt1SF4TI.gY63sHHWtivxPwP/w/sWBccWgKZ8onq','pemilik_toko',NULL,NULL,'2026-12-27 17:29:43','2026-12-27 17:29:43'),
(4,'Pemilik Contoh','pemilik@jajanyuk.test',NULL,'$2y$12$oTMPkCZWGIGaiWSUHAKzFuT1.u/6MZzBadLx80eR7m/DBjdfiSM7.','pemilik_toko',NULL,NULL,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(5,'Pemilik Lightspace Coffee & Eatery','pemilik2@jajanyuk.test',NULL,'$2y$12$.I4FKalsgwWJUJQwItH2euf7mC39DxhZa8MyiYXL3L6ONcfIrXlwy','pemilik_toko',NULL,NULL,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(6,'Pemilik ABB 1 Garuda Mas','pemilik3@jajanyuk.test',NULL,'$2y$12$RGvegDfLq9cE8MZz8RvbbOqPG7iMurhQDt7FBhYctQr00MSgAJBR.','pemilik_toko',NULL,NULL,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(7,'Pemilik Mie Ayam Roman','pemilik4@jajanyuk.test',NULL,'$2y$12$HDPDWeKzzRacHqHEvNHnQu/MUcNSg858kAQ8JgYfD9OLP6junE0wK','pemilik_toko',NULL,NULL,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(8,'Pemilik Warung Jepun','pemilik5@jajanyuk.test',NULL,'$2y$12$hGSLor3O7pJt/pIQfY12QeFLEHz07f0fo859dQUJfXEppv95FYvR6','pemilik_toko',NULL,NULL,'2026-12-27 17:29:44','2026-12-27 17:29:44'),
(9,'Pemilik Preksu Ayam Geprek dan Susu UMS','pemilik6@jajanyuk.test',NULL,'$2y$12$BB/Ztn/Izjp3bSgpit4KkO5TdyaLnR8FmDLsrDbWFL2J69.3uwbyO','pemilik_toko',NULL,NULL,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(10,'Pemilik WM Pak Ndut Kare','pemilik7@jajanyuk.test',NULL,'$2y$12$0aniyTCSTfz.2AggWt/aN.Imv9ZcdOCPlohsWyCvxHeix306Lr.Im','pemilik_toko',NULL,NULL,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(11,'Pemilik Namdwa Headquarters','pemilik8@jajanyuk.test',NULL,'$2y$12$RAXxtI1M5qyt.BeUGoyQu.NZ9JpNqaTStCuH2z/BFy.E4Vlgvh.oi','pemilik_toko',NULL,NULL,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(12,'Pemilik Mie Oilin','pemilik9@jajanyuk.test',NULL,'$2y$12$ZQQVS.OFssJxMZRjO5P.UuP5.JSNvjHDZbzzGLao5XRkFycbChR7.','pemilik_toko',NULL,NULL,'2026-12-27 17:29:45','2026-12-27 17:29:45'),
(13,'Pemilik Captain Chicken','pemilik10@jajanyuk.test',NULL,'$2y$12$fqppoFpu76tPw408rpurB.5u9gzBRHgtVLrLaicxZAb.DOh1xqvR2','pemilik_toko',NULL,NULL,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(14,'Pemilik Umayumcha UMS','pemilik11@jajanyuk.test',NULL,'$2y$12$E.1db1vlcCz.r3RxBiZTs.7oGBFu4y7BJA..gwnhdZWDHaGpfkRcy','pemilik_toko',NULL,NULL,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(15,'Pemilik We Cook Noodle UMS','pemilik12@jajanyuk.test',NULL,'$2y$12$ip4fZsvPzYaDAPCdfRls4u8yP9MH2UdPS1ZE2ANPEX1ujACWd9VS6','pemilik_toko',NULL,NULL,'2026-12-27 17:29:46','2026-12-27 17:29:46'),
(16,'Pemilik Mie Kalia UMS','pemilik13@jajanyuk.test',NULL,'$2y$12$yLc01a3HVkckVlGPI/e.ouPoqgxxGV0X0VobrEpyRI4iHv6SofMRi','pemilik_toko',NULL,NULL,'2026-12-27 17:29:46','2026-12-27 17:29:46');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

