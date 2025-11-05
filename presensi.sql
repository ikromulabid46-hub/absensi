/*
SQLyog Community v13.3.0 (64 bit)
MySQL - 8.4.3 : Database - presensi
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`presensi` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `presensi`;

/*Table structure for table `cache` */

DROP TABLE IF EXISTS `cache`;

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `cache` */

/*Table structure for table `cache_locks` */

DROP TABLE IF EXISTS `cache_locks`;

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `cache_locks` */

/*Table structure for table `departemen` */

DROP TABLE IF EXISTS `departemen`;

CREATE TABLE `departemen` (
  `kode_dept` char(3) NOT NULL,
  `nama_dept` varchar(50) NOT NULL,
  PRIMARY KEY (`kode_dept`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `departemen` */

insert  into `departemen`(`kode_dept`,`nama_dept`) values 
('APN','Agung Putra Niaga Mandiri'),
('KIR','Kirana'),
('SMS','Sukses Mekar Sari'),
('TAA','Teknologi Arindama Andra');

/*Table structure for table `failed_jobs` */

DROP TABLE IF EXISTS `failed_jobs`;

CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `failed_jobs` */

/*Table structure for table `job_batches` */

DROP TABLE IF EXISTS `job_batches`;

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
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `job_batches` */

/*Table structure for table `jobs` */

DROP TABLE IF EXISTS `jobs`;

CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `jobs` */

/*Table structure for table `karyawan` */

DROP TABLE IF EXISTS `karyawan`;

CREATE TABLE `karyawan` (
  `nik` char(5) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `jabatan` varchar(20) NOT NULL,
  `no_hp` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `kode_dept` char(3) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  PRIMARY KEY (`nik`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `karyawan` */

insert  into `karyawan`(`nik`,`nama_lengkap`,`jabatan`,`no_hp`,`kode_dept`,`foto`,`password`,`created_at`,`updated_at`,`remember_token`) values 
('12111','Sabda Adjie','Supervisor','081365955288','KIR',NULL,'$2y$12$lp11/BxHCL6ltZ/0/SNpVOPN0RMGk5MvqRQJLPWuf1Y87Ugz7bO6.','2025-09-28 21:50:49','2025-09-28 21:50:49',NULL),
('12112','Sinta Marino','Manager','0813934839','KIR','1759071193_statistik.png','$2y$12$EQO7/wwV3YkSSR7VwOEsMuuV9ciB28CEiOe6LlJzBFpMpV3GLCYs6','2025-09-28 21:53:13','2025-09-28 21:53:13',NULL),
('12333','Chandra','IT','081329182919','APN',NULL,'$2y$12$0QjpvDe53P1wNZP5EKeuuej94RNSfYcFh6hnxbOrVCJM3VWWKCpjq',NULL,NULL,'QvOShypsmOmwvGQK6xiUTC8o0LQpgKE4NL1dGHVVxFrKPSRFc23V8mqC20nL'),
('1234','Ridik widiyanto','IT','089283921910','TAA',NULL,'$2y$12$XO5FqdD01/qVeax7J2HuHuBTWsZEPQBgQIt9rFkSfAqeAfIbTmXbO',NULL,NULL,'i11tIj5gXADlN2x50nQt98o3Ya1vG6rtxzAeIPEniOGplVQLzfcctdsbjMNp'),
('12344','Agung Geri','IT','081239489348','KIR',NULL,'$2y$12$0QjpvDe53P1wNZP5EKeuuej94RNSfYcFh6hnxbOrVCJM3VWWKCpjq',NULL,NULL,'-'),
('12345','IkromulAbid1234','Direktur','081365955280','APN','12345-1758121399.png','$2y$12$0QjpvDe53P1wNZP5EKeuuej94RNSfYcFh6hnxbOrVCJM3VWWKCpjq',NULL,NULL,'awoVsWp1u0lx3OBM3e3YktW5CyhJmQBT26TOpLIgNHbCxxwDpLQx46JCxt0i'),
('12356','Novaldi','IT','081239842389','SMS',NULL,'$2y$12$0QjpvDe53P1wNZP5EKeuuej94RNSfYcFh6hnxbOrVCJM3VWWKCpjq',NULL,NULL,'-'),
('12387','JAY','Manager','081238932982','TAA',NULL,'$2y$12$0QjpvDe53P1wNZP5EKeuuej94RNSfYcFh6hnxbOrVCJM3VWWKCpjq',NULL,NULL,'-');

/*Table structure for table `migrations` */

DROP TABLE IF EXISTS `migrations`;

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `migrations` */

insert  into `migrations`(`id`,`migration`,`batch`) values 
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1);

/*Table structure for table `password_reset_tokens` */

DROP TABLE IF EXISTS `password_reset_tokens`;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `password_reset_tokens` */

/*Table structure for table `pengajuan_izin` */

DROP TABLE IF EXISTS `pengajuan_izin`;

CREATE TABLE `pengajuan_izin` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nik` char(5) NOT NULL,
  `tgl_izin` date DEFAULT NULL,
  `status` char(1) DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `status_approved` char(1) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `pengajuan_izin` */

insert  into `pengajuan_izin`(`id`,`nik`,`tgl_izin`,`status`,`keterangan`,`status_approved`) values 
(1,'12345','2025-09-26','s','das','1'),
(2,'12345','2025-09-26','s','fds','2'),
(3,'12345','2025-09-21','i','dsaAS','1'),
(4,'12345','2025-10-21','i','sakit','1'),
(5,'12345','2025-11-12','i','Putus Cinta','0'),
(6,'12345','2025-11-14','i','Liburan Keluarga','0'),
(7,'12345','2025-11-16','i','Lagi Mager','0'),
(8,'12345','2025-11-02','i','Liburan','0'),
(9,'12345','2025-11-27','i','Liburan Ke Eropa','0'),
(10,'1234','2025-11-05','s','Sakit Hati','0'),
(11,'1234','2025-11-07','s','Sakit Mag','0'),
(12,'1234','2025-11-19','s','Sakit Gigi','0'),
(13,'1234','2025-11-26','s','Sakit Demam Berdarah','0'),
(14,'1234','2025-11-28','s','Sakit Tifus','0'),
(15,'1234','2025-11-30','s','Sakit karena di tinggalkan oleh dirinya','2');

/*Table structure for table `presensi` */

DROP TABLE IF EXISTS `presensi`;

CREATE TABLE `presensi` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nik` char(5) NOT NULL,
  `tgl_presensi` date NOT NULL,
  `jam_in` time NOT NULL,
  `jam_out` time DEFAULT NULL,
  `foto_in` varchar(255) NOT NULL,
  `foto_out` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `lokasi_in` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `lokasi_out` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `presensi` */

insert  into `presensi`(`id`,`nik`,`tgl_presensi`,`jam_in`,`jam_out`,`foto_in`,`foto_out`,`lokasi_in`,`lokasi_out`) values 
(33,'12345','2025-09-16','01:13:16','01:13:29','12345-2025-09-16-in.png','12345-2025-09-16-out.png','-5.3936128, 105.2639232','-5.3936128, 105.2639232'),
(34,'12345','2025-09-15','01:14:02','01:14:15','12345-2025-09-15-in.png','12345-2025-09-15-out.png','-5.3936128, 105.2639232','-5.3936128, 105.2639232'),
(35,'1234','2025-09-15','03:24:12','03:24:43','1234-2025-09-15-in.png','1234-2025-09-15-out.png','-5.358758, 105.2898772','-5.3936128, 105.2639232'),
(36,'12345','2025-09-30','17:49:37','17:49:53','12345-2025-09-21-in.png','12345-2025-09-21-out.png','-5.358564, 105.28989','-5.358564, 105.28989'),
(37,'12345','2025-09-30','23:34:42','23:34:57','12345-2025-09-30-in.png','12345-2025-09-30-out.png','-5.3659, 105.2294','-5.3659, 105.2294'),
(38,'12111','2025-09-30','23:36:57','23:37:10','12111-2025-09-30-in.png','12111-2025-09-30-out.png','-5.3659, 105.2294','-5.3659, 105.2294'),
(39,'12112','2025-09-30','23:37:42','23:37:58','12112-2025-09-30-in.png','12112-2025-09-30-out.png','-5.3659, 105.2294','-5.3659, 105.2294'),
(40,'12333','2025-09-30','23:38:42','23:40:43','12333-2025-09-30-in.png','12333-2025-09-30-out.png','-5.3659, 105.2294','-5.3659, 105.2294'),
(41,'1234','2025-09-30','07:42:43','23:42:58','1234-2025-09-30-in.png','1234-2025-09-30-out.png','-5.3659, 105.2294','-5.3659, 105.2294'),
(42,'12344','2025-09-30','07:43:40','23:43:52','12344-2025-09-30-in.png','12344-2025-09-30-out.png','-5.3659, 105.2294','-5.3659, 105.2294'),
(43,'12345','2025-10-01','00:02:50',NULL,'12345-2025-10-01-in.png',NULL,'-5.3659, 105.2294',NULL);

/*Table structure for table `sessions` */

DROP TABLE IF EXISTS `sessions`;

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `sessions` */

insert  into `sessions`(`id`,`user_id`,`ip_address`,`user_agent`,`payload`,`last_activity`) values 
('1tVQsvI1zfGUTlu957320d4o99mWROzXo5vAPq3z',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36','YTo1OntzOjY6Il90b2tlbiI7czo0MDoiWm9PSXc0ZFVEa0kyRkNWcFBVSlQ4eFFFWGtIRHJHRWY0RFlhc3JoaiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9pemluL3NlcnZpY2Utd29ya2VyLmpzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MToibG9naW5fdXNlcl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czo1NToibG9naW5fa2FyeWF3YW5fNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7czo0OiIxMjM0Ijt9',1762230097),
('JbcpTcLhokTfFwna3qvIBIgYgshefoasDv8RWXvX',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoicDlpMnR5djVPZk1OZXBWWWZKYVhFV1hWcmZzS0plZ043R0VudWhUYyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9fX21hbmlmZXN0Lmpzb24iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1762225538),
('rrJBgmNEOsRAVQHsgZIpg0cy6b6kGlkVZV5vsU5x',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiaXRiWXg4Tjd4cFVnUmk0N252U0xwM1V4dHRLZTFtRDJhUFYwUkVkNSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9fX21hbmlmZXN0Lmpzb24iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1762225545),
('YPa7VAU2ZCUdR9leKhxzuA1dEgXehiG6u6kPV16h',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoib1BiN0tiYmRaUTFqYmxqc21hcDJHaGxtMVViU212S3EyUWlqQklORCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wYW5lbCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1762317704);

/*Table structure for table `users` */

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `users` */

insert  into `users`(`id`,`name`,`email`,`email_verified_at`,`password`,`remember_token`,`created_at`,`updated_at`) values 
(1,'abid','abid@gmail.com',NULL,'$2y$12$0QjpvDe53P1wNZP5EKeuuej94RNSfYcFh6hnxbOrVCJM3VWWKCpjq',NULL,NULL,NULL);

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
