-- Smart Blood Inventory Temperature Monitoring System
-- Generated: 2026-07-13T16:26:03+00:00
-- Database: bloodbank
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;
SET SQL_MODE='NO_AUTO_VALUE_ON_ZERO';

CREATE DATABASE IF NOT EXISTS `bloodbank` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `bloodbank`;

DROP TABLE IF EXISTS `alerts`;
CREATE TABLE `alerts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `refrigerator_id` bigint unsigned NOT NULL,
  `type` varchar(191) NOT NULL,
  `severity` varchar(191) NOT NULL,
  `message` varchar(191) NOT NULL,
  `trigger_temperature` decimal(5,2) DEFAULT NULL,
  `duration_minutes` int unsigned DEFAULT NULL,
  `started_at` timestamp NOT NULL,
  `ended_at` timestamp NULL DEFAULT NULL,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `alerts_refrigerator_id_severity_created_at_index` (`refrigerator_id`,`severity`,`created_at`),
  KEY `alerts_type_resolved_at_index` (`type`,`resolved_at`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `alerts` (`id`,`refrigerator_id`,`type`,`severity`,`message`,`trigger_temperature`,`duration_minutes`,`started_at`,`ended_at`,`resolved_at`,`created_at`,`updated_at`) VALUES
('5','3','temperature','warning','Temperature entered warning band (6-8 C) for Fridge C - North.','7.40','12','2026-07-13 10:14:35','2026-07-13 10:26:35','2026-07-13 10:44:35','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('6','6','temperature','critical','Critical temperature streak resolved after cooling cycle on FR-F1.','9.10','14','2026-07-12 16:14:35','2026-07-12 16:28:35','2026-07-12 16:54:35','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('7','1','expiry','warning','Multiple bags approaching expiry within 24 hours in Fridge A - Main.',NULL,NULL,'2026-07-13 14:14:35',NULL,NULL,'2026-07-13 16:14:35','2026-07-13 16:14:35'),
('8','2','temperature','critical','Refrigerator FR-B1 exceeded 8°C continuously for 15 minutes (latest 9.72°C).','9.72','15','2026-07-13 16:00:00','2026-07-13 16:14:00',NULL,'2026-07-13 16:14:35','2026-07-13 16:14:35');

DROP TABLE IF EXISTS `blood_bags`;
CREATE TABLE `blood_bags` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `refrigerator_id` bigint unsigned NOT NULL,
  `bag_number` varchar(191) NOT NULL,
  `blood_group` varchar(5) NOT NULL,
  `donor_name` varchar(191) NOT NULL,
  `collection_date` date NOT NULL,
  `expiry_date` date NOT NULL,
  `quantity_ml` int unsigned NOT NULL,
  `status` varchar(191) NOT NULL DEFAULT 'available',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blood_bags_bag_number_unique` (`bag_number`),
  KEY `blood_bags_refrigerator_id_foreign` (`refrigerator_id`),
  KEY `blood_bags_status_index` (`status`),
  KEY `blood_bags_expiry_date_index` (`expiry_date`),
  KEY `blood_bags_blood_group_status_index` (`blood_group`,`status`)
) ENGINE=MyISAM AUTO_INCREMENT=83 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `blood_bags` (`id`,`refrigerator_id`,`bag_number`,`blood_group`,`donor_name`,`collection_date`,`expiry_date`,`quantity_ml`,`status`,`created_at`,`updated_at`) VALUES
('47','1','BAG-1001','A+','John Donor','2026-07-03','2026-08-07','450','available','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('48','1','BAG-1002','O+','Jane Donor','2026-06-23','2026-07-14','450','available','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('49','1','BAG-1003','B+','Alex Donor','2026-06-13','2026-07-12','350','expired','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('50','1','BAG-1004','A-','Riley Donor','2026-07-07','2026-07-31','450','available','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('51','1','BAG-1005','O+','Casey Donor','2026-07-11','2026-08-17','450','available','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('52','1','BAG-1006','B-','Quinn Donor','2026-06-29','2026-07-14','300','available','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('53','1','BAG-1007','AB+','Drew Donor','2026-07-04','2026-08-04','450','reserved','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('54','2','BAG-2001','AB+','Sam Donor','2026-07-08','2026-08-12','450','reserved','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('55','2','BAG-2002','O-','Chris Donor','2026-07-05','2026-08-02','450','available','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('56','2','BAG-2003','A-','Pat Donor','2026-06-28','2026-07-18','300','dispatched','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('57','2','BAG-2004','B+','Jamie Donor','2026-07-09','2026-08-10','450','available','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('58','2','BAG-2005','O+','Avery Donor','2026-06-25','2026-07-14','450','available','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('59','2','BAG-2006','AB-','Skyler Donor','2026-06-21','2026-07-11','350','expired','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('60','5','BAG-5001','A+','Cameron Donor','2026-07-06','2026-08-08','450','available','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('61','5','BAG-5002','O+','Harper Donor','2026-07-02','2026-07-29','450','available','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('62','5','BAG-5003','B+','Logan Donor','2026-07-10','2026-08-22','450','available','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('63','5','BAG-5004','O-','Parker Donor','2026-06-27','2026-07-22','300','reserved','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('64','5','BAG-5005','A-','Reese Donor','2026-06-18','2026-07-09','450','expired','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('65','3','BAG-3001','B-','Taylor Donor','2026-07-01','2026-07-14','450','available','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('66','3','BAG-3002','AB-','Jordan Donor','2026-06-03','2026-07-10','450','expired','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('67','3','BAG-3003','O+','Morgan Donor','2026-07-10','2026-08-22','450','available','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('68','3','BAG-3004','A+','Finley Donor','2026-07-05','2026-08-03','450','available','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('69','3','BAG-3005','O-','Hayden Donor','2026-06-24','2026-07-13','450','expired','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('70','3','BAG-3006','B+','Emerson Donor','2026-07-12','2026-08-24','450','dispatched','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('71','4','BAG-4001','A+','Legacy Donor','2026-05-24','2026-07-03','450','expired','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('72','6','BAG-6001','O+','River Donor','2026-07-08','2026-08-14','450','available','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('73','6','BAG-6002','A+','Sage Donor','2026-07-04','2026-08-06','450','available','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('74','6','BAG-6003','B-','Blake Donor','2026-06-30','2026-07-14','300','available','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('75','6','BAG-6004','AB+','Kai Donor','2026-07-07','2026-08-11','450','reserved','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('76','6','BAG-6005','O-','Nova Donor','2026-06-22','2026-07-17','450','available','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('77','6','BAG-6006','A-','Phoenix Donor','2026-06-15','2026-07-12','350','expired','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('78','7','BAG-7001','O-','Trauma Pack 1','2026-07-11','2026-08-20','450','available','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('79','7','BAG-7002','O+','Trauma Pack 2','2026-07-11','2026-08-20','450','available','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('80','7','BAG-7003','A+','Trauma Pack 3','2026-07-09','2026-08-15','450','available','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('81','7','BAG-7004','B+','Trauma Pack 4','2026-07-09','2026-08-15','450','reserved','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('82','7','BAG-7005','AB-','Trauma Pack 5','2026-06-26','2026-07-14','450','available','2026-07-13 16:14:35','2026-07-13 16:14:35');

DROP TABLE IF EXISTS `blood_bank_user`;
CREATE TABLE `blood_bank_user` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `blood_bank_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blood_bank_user_blood_bank_id_user_id_unique` (`blood_bank_id`,`user_id`),
  KEY `blood_bank_user_user_id_foreign` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `blood_bank_user` (`id`,`blood_bank_id`,`user_id`,`created_at`,`updated_at`) VALUES
('1','1','2','2026-07-13 15:24:45','2026-07-13 15:24:45'),
('2','1','3','2026-07-13 15:24:45','2026-07-13 15:24:45'),
('3','2','3','2026-07-13 15:24:45','2026-07-13 15:24:45'),
('4','1','1','2026-07-13 15:24:45','2026-07-13 15:24:45'),
('5','2','1','2026-07-13 15:24:45','2026-07-13 15:24:45'),
('6','3','4','2026-07-13 16:13:20','2026-07-13 16:13:20'),
('7','3','3','2026-07-13 16:13:20','2026-07-13 16:13:20'),
('8','3','1','2026-07-13 16:13:20','2026-07-13 16:13:20');

DROP TABLE IF EXISTS `blood_banks`;
CREATE TABLE `blood_banks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `code` varchar(191) NOT NULL,
  `address` varchar(191) DEFAULT NULL,
  `phone` varchar(191) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blood_banks_code_unique` (`code`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `blood_banks` (`id`,`name`,`code`,`address`,`phone`,`is_active`,`created_at`,`updated_at`) VALUES
('1','Central City Blood Bank','CCBB','100 Health Avenue','+1-555-0100','1','2026-07-13 15:24:45','2026-07-13 15:24:45'),
('2','North Valley Blood Center','NVBC','88 Valley Road','+1-555-0200','1','2026-07-13 15:24:45','2026-07-13 15:24:45'),
('3','East Harbor Transfusion Hub','EHTH','12 Harbor Pier','+1-555-0300','1','2026-07-13 16:13:20','2026-07-13 16:13:20');

DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` varchar(191) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `cache` (`key`,`value`,`expiration`) VALUES
('5c785c036466adea360111aa28563bfd556b5fba:timer','i:1783959095;','1783959095'),
('5c785c036466adea360111aa28563bfd556b5fba','i:2;','1783959095'),
('risk:fridge:1:2026-07-13','a:10:{s:4:\"date\";s:10:\"2026-07-13\";s:13:\"total_minutes\";i:48;s:14:\"unsafe_minutes\";i:0;s:15:\"warning_minutes\";i:0;s:16:\"critical_minutes\";i:0;s:25:\"daily_average_temperature\";d:4.43;s:19:\"highest_temperature\";d:5.05;s:18:\"lowest_temperature\";d:3.8;s:15:\"risk_percentage\";d:0;s:12:\"health_score\";d:100;}','1783959979'),
('risk:fridge:3:2026-07-13','a:10:{s:4:\"date\";s:10:\"2026-07-13\";s:13:\"total_minutes\";i:36;s:14:\"unsafe_minutes\";i:20;s:15:\"warning_minutes\";i:20;s:16:\"critical_minutes\";i:0;s:25:\"daily_average_temperature\";d:5.76;s:19:\"highest_temperature\";d:7.4;s:18:\"lowest_temperature\";d:4;s:15:\"risk_percentage\";d:55.56;s:12:\"health_score\";d:44.44;}','1783959979'),
('risk:fridge:5:2026-07-13','a:10:{s:4:\"date\";s:10:\"2026-07-13\";s:13:\"total_minutes\";i:30;s:14:\"unsafe_minutes\";i:6;s:15:\"warning_minutes\";i:6;s:16:\"critical_minutes\";i:0;s:25:\"daily_average_temperature\";d:5.2;s:19:\"highest_temperature\";d:6.8;s:18:\"lowest_temperature\";d:4.5;s:15:\"risk_percentage\";d:20;s:12:\"health_score\";d:80;}','1783959979'),
('risk:fridge:6:2026-07-13','a:10:{s:4:\"date\";s:10:\"2026-07-13\";s:13:\"total_minutes\";i:40;s:14:\"unsafe_minutes\";i:2;s:15:\"warning_minutes\";i:2;s:16:\"critical_minutes\";i:0;s:25:\"daily_average_temperature\";d:4.44;s:19:\"highest_temperature\";d:7.1;s:18:\"lowest_temperature\";d:3.9;s:15:\"risk_percentage\";d:5;s:12:\"health_score\";d:95;}','1783959979'),
('risk:fridge:7:2026-07-13','a:10:{s:4:\"date\";s:10:\"2026-07-13\";s:13:\"total_minutes\";i:26;s:14:\"unsafe_minutes\";i:0;s:15:\"warning_minutes\";i:0;s:16:\"critical_minutes\";i:0;s:25:\"daily_average_temperature\";d:4.21;s:19:\"highest_temperature\";d:4.7;s:18:\"lowest_temperature\";d:3.5;s:15:\"risk_percentage\";d:0;s:12:\"health_score\";d:100;}','1783959979'),
('dashboard:overview:user:1','a:9:{s:16:\"total_blood_bags\";i:36;s:30:\"available_stock_by_blood_group\";O:29:\"Illuminate\\Support\\Collection\":2:{s:8:\"\0*\0items\";a:7:{i:0;a:3:{s:11:\"blood_group\";s:2:\"A-\";s:5:\"count\";i:1;s:8:\"total_ml\";i:450;}i:1;a:3:{s:11:\"blood_group\";s:2:\"A+\";s:5:\"count\";i:5;s:8:\"total_ml\";i:2250;}i:2;a:3:{s:11:\"blood_group\";s:3:\"AB-\";s:5:\"count\";i:1;s:8:\"total_ml\";i:450;}i:3;a:3:{s:11:\"blood_group\";s:2:\"B-\";s:5:\"count\";i:3;s:8:\"total_ml\";i:1050;}i:4;a:3:{s:11:\"blood_group\";s:2:\"B+\";s:5:\"count\";i:2;s:8:\"total_ml\";i:900;}i:5;a:3:{s:11:\"blood_group\";s:2:\"O-\";s:5:\"count\";i:3;s:8:\"total_ml\";i:1350;}i:6;a:3:{s:11:\"blood_group\";s:2:\"O+\";s:5:\"count\";i:7;s:8:\"total_ml\";i:3150;}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:25:\"refrigerator_health_score\";d:79.43;s:29:\"refrigerator_health_breakdown\";O:29:\"Illuminate\\Support\\Collection\":2:{s:8:\"\0*\0items\";a:6:{i:0;a:10:{s:15:\"refrigerator_id\";i:1;s:4:\"name\";s:15:\"Fridge A - Main\";s:4:\"code\";s:5:\"FR-A1\";s:10:\"blood_bank\";s:23:\"Central City Blood Bank\";s:14:\"current_status\";s:4:\"safe\";s:12:\"health_score\";d:100;s:15:\"risk_percentage\";d:0;s:16:\"blood_bags_count\";i:7;s:16:\"today_logs_count\";i:48;s:26:\"open_critical_alerts_count\";i:0;}i:1;a:10:{s:15:\"refrigerator_id\";i:2;s:4:\"name\";s:20:\"Fridge B - Platelets\";s:4:\"code\";s:5:\"FR-B1\";s:10:\"blood_bank\";s:23:\"Central City Blood Bank\";s:14:\"current_status\";s:8:\"critical\";s:12:\"health_score\";d:57.14;s:15:\"risk_percentage\";d:42.86;s:16:\"blood_bags_count\";i:6;s:16:\"today_logs_count\";i:35;s:26:\"open_critical_alerts_count\";i:1;}i:2;a:10:{s:15:\"refrigerator_id\";i:3;s:4:\"name\";s:16:\"Fridge C - North\";s:4:\"code\";s:5:\"FR-C1\";s:10:\"blood_bank\";s:25:\"North Valley Blood Center\";s:14:\"current_status\";s:4:\"safe\";s:12:\"health_score\";d:44.44;s:15:\"risk_percentage\";d:55.56;s:16:\"blood_bags_count\";i:6;s:16:\"today_logs_count\";i:36;s:26:\"open_critical_alerts_count\";i:0;}i:3;a:10:{s:15:\"refrigerator_id\";i:5;s:4:\"name\";s:17:\"Fridge E - Plasma\";s:4:\"code\";s:5:\"FR-E1\";s:10:\"blood_bank\";s:23:\"Central City Blood Bank\";s:14:\"current_status\";s:4:\"safe\";s:12:\"health_score\";d:80;s:15:\"risk_percentage\";d:20;s:16:\"blood_bags_count\";i:5;s:16:\"today_logs_count\";i:30;s:26:\"open_critical_alerts_count\";i:0;}i:4;a:10:{s:15:\"refrigerator_id\";i:6;s:4:\"name\";s:17:\"Fridge F - Harbor\";s:4:\"code\";s:5:\"FR-F1\";s:10:\"blood_bank\";s:27:\"East Harbor Transfusion Hub\";s:14:\"current_status\";s:4:\"safe\";s:12:\"health_score\";d:95;s:15:\"risk_percentage\";d:5;s:16:\"blood_bags_count\";i:6;s:16:\"today_logs_count\";i:40;s:26:\"open_critical_alerts_count\";i:0;}i:5;a:10:{s:15:\"refrigerator_id\";i:7;s:4:\"name\";s:17:\"Fridge G - Trauma\";s:4:\"code\";s:5:\"FR-G1\";s:10:\"blood_bank\";s:27:\"East Harbor Transfusion Hub\";s:14:\"current_status\";s:4:\"safe\";s:12:\"health_score\";d:100;s:15:\"risk_percentage\";d:0;s:16:\"blood_bags_count\";i:5;s:16:\"today_logs_count\";i:26;s:26:\"open_critical_alerts_count\";i:0;}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:27:\"critical_temperature_alerts\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:1:{i:0;O:16:\"App\\Models\\Alert\":30:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:6:\"alerts\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:12:{s:2:\"id\";i:8;s:15:\"refrigerator_id\";i:2;s:4:\"type\";s:11:\"temperature\";s:8:\"severity\";s:8:\"critical\";s:7:\"message\";s:78:\"Refrigerator FR-B1 exceeded 8°C continuously for 15 minutes (latest 9.72°C).\";s:19:\"trigger_temperature\";s:4:\"9.72\";s:16:\"duration_minutes\";i:15;s:10:\"started_at\";s:19:\"2026-07-13 16:00:00\";s:8:\"ended_at\";s:19:\"2026-07-13 16:14:00\";s:11:\"resolved_at\";N;s:10:\"created_at\";s:19:\"2026-07-13 16:14:35\";s:10:\"updated_at\";s:19:\"2026-07-13 16:14:35\";}s:11:\"\0*\0original\";a:12:{s:2:\"id\";i:8;s:15:\"refrigerator_id\";i:2;s:4:\"type\";s:11:\"temperature\";s:8:\"severity\";s:8:\"critical\";s:7:\"message\";s:78:\"Refrigerator FR-B1 exceeded 8°C continuously for 15 minutes (latest 9.72°C).\";s:19:\"trigger_temperature\";s:4:\"9.72\";s:16:\"duration_minutes\";i:15;s:10:\"started_at\";s:19:\"2026-07-13 16:00:00\";s:8:\"ended_at\";s:19:\"2026-07-13 16:14:00\";s:11:\"resolved_at\";N;s:10:\"created_at\";s:19:\"2026-07-13 16:14:35\";s:10:\"updated_at\";s:19:\"2026-07-13 16:14:35\";}s:10:\"\0*\0changes\";a:0:{}s:8:\"\0*\0casts\";a:7:{s:4:\"type\";s:19:\"App\\Enums\\AlertType\";s:8:\"severity\";s:23:\"App\\Enums\\AlertSeverity\";s:19:\"trigger_temperature\";s:5:\"float\";s:16:\"duration_minutes\";s:7:\"integer\";s:10:\"started_at\";s:8:\"datetime\";s:8:\"ended_at\";s:8:\"datetime\";s:11:\"resolved_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:1:{s:12:\"refrigerator\";O:23:\"App\\Models\\Refrigerator\":30:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:13:\"refrigerators\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:2;s:13:\"blood_bank_id\";i:1;s:4:\"name\";s:20:\"Fridge B - Platelets\";s:4:\"code\";s:5:\"FR-B1\";s:8:\"location\";s:14:\"Storage Room 2\";s:9:\"is_active\";i:1;s:13:\"min_safe_temp\";s:3:\"2.0\";s:13:\"max_safe_temp\";s:3:\"6.0\";s:10:\"created_at\";s:19:\"2026-07-13 15:24:45\";s:10:\"updated_at\";s:19:\"2026-07-13 15:24:45\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:2;s:13:\"blood_bank_id\";i:1;s:4:\"name\";s:20:\"Fridge B - Platelets\";s:4:\"code\";s:5:\"FR-B1\";s:8:\"location\";s:14:\"Storage Room 2\";s:9:\"is_active\";i:1;s:13:\"min_safe_temp\";s:3:\"2.0\";s:13:\"max_safe_temp\";s:3:\"6.0\";s:10:\"created_at\";s:19:\"2026-07-13 15:24:45\";s:10:\"updated_at\";s:19:\"2026-07-13 15:24:45\";}s:10:\"\0*\0changes\";a:0:{}s:8:\"\0*\0casts\";a:3:{s:9:\"is_active\";s:7:\"boolean\";s:13:\"min_safe_temp\";s:5:\"float\";s:13:\"max_safe_temp\";s:5:\"float\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:1:{i:0;s:14:\"current_status\";}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:1:{s:9:\"bloodBank\";O:20:\"App\\Models\\BloodBank\":30:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:11:\"blood_banks\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:1;s:4:\"name\";s:23:\"Central City Blood Bank\";s:4:\"code\";s:4:\"CCBB\";s:7:\"address\";s:17:\"100 Health Avenue\";s:5:\"phone\";s:11:\"+1-555-0100\";s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-07-13 15:24:45\";s:10:\"updated_at\";s:19:\"2026-07-13 15:24:45\";}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:1;s:4:\"name\";s:23:\"Central City Blood Bank\";s:4:\"code\";s:4:\"CCBB\";s:7:\"address\";s:17:\"100 Health Avenue\";s:5:\"phone\";s:11:\"+1-555-0100\";s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-07-13 15:24:45\";s:10:\"updated_at\";s:19:\"2026-07-13 15:24:45\";}s:10:\"\0*\0changes\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:9:\"is_active\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:5:{i:0;s:4:\"name\";i:1;s:4:\"code\";i:2;s:7:\"address\";i:3;s:5:\"phone\";i:4;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:10:\"\0*\0touches\";a:0:{}s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:13:\"blood_bank_id\";i:1;s:4:\"name\";i:2;s:4:\"code\";i:3;s:8:\"location\";i:4;s:9:\"is_active\";i:5;s:13:\"min_safe_temp\";i:6;s:13:\"max_safe_temp\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:10:\"\0*\0touches\";a:0:{}s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:9:{i:0;s:15:\"refrigerator_id\";i:1;s:4:\"type\";i:2;s:8:\"severity\";i:3;s:7:\"message\";i:4;s:19:\"trigger_temperature\";i:5;s:16:\"duration_minutes\";i:6;s:10:\"started_at\";i:7;s:8:\"ended_at\";i:8;s:11:\"resolved_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:25:\"average_temperature_today\";d:5.06;s:18:\"total_expired_bags\";i:7;s:20:\"active_refrigerators\";i:6;s:19:\"near_risk_inventory\";a:6:{s:15:\"total_inventory\";i:34;s:21:\"expiring_within_hours\";i:24;s:15:\"near_risk_count\";i:6;s:13:\"expired_count\";i:7;s:20:\"near_risk_percentage\";d:17.65;s:18:\"expired_percentage\";d:20.59;}}','1783959979'),
('dashboard:revision','i:1783959275663;','2099319275'),
('risk:fridge:2:2026-07-13','a:10:{s:4:\"date\";s:10:\"2026-07-13\";s:13:\"total_minutes\";i:35;s:14:\"unsafe_minutes\";i:15;s:15:\"warning_minutes\";i:0;s:16:\"critical_minutes\";i:15;s:25:\"daily_average_temperature\";d:6.45;s:19:\"highest_temperature\";d:9.72;s:18:\"lowest_temperature\";d:4.2;s:15:\"risk_percentage\";d:42.86;s:12:\"health_score\";d:57.14;}','1783959979');

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` varchar(191) NOT NULL,
  `owner` varchar(191) NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE `job_batches` (
  `id` varchar(191) NOT NULL,
  `name` varchar(191) NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(191) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=MyISAM AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `jobs` (`id`,`queue`,`payload`,`attempts`,`reserved_at`,`available_at`,`created_at`) VALUES
('16','default','{\"uuid\":\"e6472c56-a677-48a7-93bf-4c8ea3261109\",\"displayName\":\"App\\\\Notifications\\\\CriticalTemperatureNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:1;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:49:\\\"App\\\\Notifications\\\\CriticalTemperatureNotification\\\":3:{s:5:\\\"alert\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:16:\\\"App\\\\Models\\\\Alert\\\";s:2:\\\"id\\\";i:8;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"refrigerator\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Refrigerator\\\";s:2:\\\"id\\\";i:2;s:9:\\\"relations\\\";a:1:{i:0;s:9:\\\"bloodBank\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"a7e32de3-d55c-4f01-a675-0c5851cbef5c\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"}}','0',NULL,'1783959275','1783959275'),
('17','default','{\"uuid\":\"111250dd-8903-4098-b6e1-ab5645173dcd\",\"displayName\":\"App\\\\Notifications\\\\CriticalTemperatureNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:2;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:49:\\\"App\\\\Notifications\\\\CriticalTemperatureNotification\\\":3:{s:5:\\\"alert\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:16:\\\"App\\\\Models\\\\Alert\\\";s:2:\\\"id\\\";i:8;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"refrigerator\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Refrigerator\\\";s:2:\\\"id\\\";i:2;s:9:\\\"relations\\\";a:1:{i:0;s:9:\\\"bloodBank\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"3d617292-0101-4c32-b776-6458bd7aaa09\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:8:\\\"database\\\";}}\"}}','0',NULL,'1783959275','1783959275'),
('18','default','{\"uuid\":\"5adea001-20b0-4630-809b-0a9194cbd005\",\"displayName\":\"App\\\\Notifications\\\\CriticalTemperatureNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:2;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:49:\\\"App\\\\Notifications\\\\CriticalTemperatureNotification\\\":3:{s:5:\\\"alert\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:16:\\\"App\\\\Models\\\\Alert\\\";s:2:\\\"id\\\";i:8;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"refrigerator\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Refrigerator\\\";s:2:\\\"id\\\";i:2;s:9:\\\"relations\\\";a:1:{i:0;s:9:\\\"bloodBank\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"3d617292-0101-4c32-b776-6458bd7aaa09\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"}}','0',NULL,'1783959275','1783959275'),
('19','default','{\"uuid\":\"2942285b-9a66-4b09-9c81-c169e1f5ad8f\",\"displayName\":\"App\\\\Notifications\\\\CriticalTemperatureNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:3;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:49:\\\"App\\\\Notifications\\\\CriticalTemperatureNotification\\\":3:{s:5:\\\"alert\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:16:\\\"App\\\\Models\\\\Alert\\\";s:2:\\\"id\\\";i:8;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"refrigerator\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Refrigerator\\\";s:2:\\\"id\\\";i:2;s:9:\\\"relations\\\";a:1:{i:0;s:9:\\\"bloodBank\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"117684f3-91cc-447e-9851-d99e27dcf9c6\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:8:\\\"database\\\";}}\"}}','0',NULL,'1783959275','1783959275'),
('20','default','{\"uuid\":\"965e64d5-a31f-47a2-9133-35cebcd12232\",\"displayName\":\"App\\\\Notifications\\\\CriticalTemperatureNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:3;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:49:\\\"App\\\\Notifications\\\\CriticalTemperatureNotification\\\":3:{s:5:\\\"alert\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:16:\\\"App\\\\Models\\\\Alert\\\";s:2:\\\"id\\\";i:8;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"refrigerator\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Refrigerator\\\";s:2:\\\"id\\\";i:2;s:9:\\\"relations\\\";a:1:{i:0;s:9:\\\"bloodBank\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"117684f3-91cc-447e-9851-d99e27dcf9c6\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"}}','0',NULL,'1783959275','1783959275');

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES
('1','0001_01_01_000000_create_users_table','1'),
('2','0001_01_01_000001_create_cache_table','1'),
('3','0001_01_01_000002_create_jobs_table','1'),
('4','2026_07_13_145734_create_personal_access_tokens_table','1'),
('5','2026_07_13_150000_add_role_and_two_factor_to_users_table','1'),
('6','2026_07_13_150100_create_blood_banks_table','1'),
('7','2026_07_13_150200_create_refrigerators_table','1'),
('8','2026_07_13_150300_create_blood_bags_table','1'),
('9','2026_07_13_150400_create_temperature_logs_table','1'),
('10','2026_07_13_150500_create_alerts_and_notifications_tables','1');

DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
  `id` char(36) NOT NULL,
  `type` varchar(191) NOT NULL,
  `notifiable_type` varchar(191) NOT NULL,
  `notifiable_id` bigint unsigned NOT NULL,
  `data` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `notifications` (`id`,`type`,`notifiable_type`,`notifiable_id`,`data`,`read_at`,`created_at`,`updated_at`) VALUES
('a75e4988-21c1-44d7-84e5-d7bdf62437ea','App\\Notifications\\CriticalTemperatureNotification','App\\Models\\User','1','{\"alert_id\":8,\"refrigerator_id\":2,\"refrigerator_code\":\"FR-B1\",\"blood_bank\":\"Central City Blood Bank\",\"severity\":\"critical\",\"message\":\"Refrigerator FR-B1 exceeded 8\\u00b0C continuously for 15 minutes (latest 9.72\\u00b0C).\",\"trigger_temperature\":9.72,\"duration_minutes\":15,\"started_at\":\"2026-07-13T16:00:00+00:00\"}',NULL,'2026-07-13 16:14:35','2026-07-13 16:14:35'),
('5f0ea227-3157-4e3d-a2f7-98ec2aea70fe','App\\Notifications\\CriticalTemperatureNotification','App\\Models\\User','2','{\"alert_id\":8,\"refrigerator_id\":2,\"refrigerator_code\":\"FR-B1\",\"blood_bank\":\"Central City Blood Bank\",\"severity\":\"critical\",\"message\":\"Refrigerator FR-B1 exceeded 8\\u00b0C continuously for 15 minutes (latest 9.72\\u00b0C).\",\"trigger_temperature\":9.72,\"duration_minutes\":15,\"started_at\":\"2026-07-13T16:00:00+00:00\"}',NULL,'2026-07-13 16:14:35','2026-07-13 16:14:35'),
('b6c3a5e2-1540-405e-91f0-657afb33639f','App\\Notifications\\CriticalTemperatureNotification','App\\Models\\User','3','{\"alert_id\":8,\"refrigerator_id\":2,\"refrigerator_code\":\"FR-B1\",\"blood_bank\":\"Central City Blood Bank\",\"severity\":\"critical\",\"message\":\"Refrigerator FR-B1 exceeded 8\\u00b0C continuously for 15 minutes (latest 9.72\\u00b0C).\",\"trigger_temperature\":9.72,\"duration_minutes\":15,\"started_at\":\"2026-07-13T16:00:00+00:00\"}',NULL,'2026-07-13 16:14:35','2026-07-13 16:14:35'),
('a7e32de3-d55c-4f01-a675-0c5851cbef5c','App\\Notifications\\CriticalTemperatureNotification','App\\Models\\User','1','{\"alert_id\":8,\"refrigerator_id\":2,\"refrigerator_code\":\"FR-B1\",\"blood_bank\":\"Central City Blood Bank\",\"severity\":\"critical\",\"message\":\"Refrigerator FR-B1 exceeded 8\\u00b0C continuously for 15 minutes (latest 9.72\\u00b0C).\",\"trigger_temperature\":9.72,\"duration_minutes\":15,\"started_at\":\"2026-07-13T16:00:00+00:00\"}',NULL,'2026-07-13 16:14:35','2026-07-13 16:14:35');

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(191) NOT NULL,
  `token` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(191) NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `personal_access_tokens` (`id`,`tokenable_type`,`tokenable_id`,`name`,`token`,`abilities`,`last_used_at`,`expires_at`,`created_at`,`updated_at`) VALUES
('1','App\\Models\\User','1','postman','39628abb9c0bfced1ef2ba1b33d310573b61ed62eadb7ad027b160c2c90b905d','[\"*\"]',NULL,NULL,'2026-07-13 15:27:20','2026-07-13 15:27:20'),
('2','App\\Models\\User','1','postman','f5535de3edf6ea5fdf395bb82eff6c852d78bd98048e361d9c999adb1059de48','[\"*\"]','2026-07-13 15:30:33',NULL,'2026-07-13 15:27:22','2026-07-13 15:30:33'),
('3','App\\Models\\User','1','check','e90688cec573f5ce50cdf70eb88d881d14e79e04260b2b6dc9ce1bbff201ad05','[\"*\"]',NULL,NULL,'2026-07-13 15:32:19','2026-07-13 15:32:19'),
('4','App\\Models\\User','1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8655','f439ec038cd003e7397d772a0437109858b4a56ccde86fbde1f19ab50efa05b0','[\"*\"]','2026-07-13 15:42:31',NULL,'2026-07-13 15:42:31','2026-07-13 15:42:31'),
('5','App\\Models\\User','1','debug','afaff733ee70bed58c2c5b3651ade639cec9ef97103ab7563283efbf2efbbad3','[\"*\"]',NULL,NULL,'2026-07-13 15:48:38','2026-07-13 15:48:38'),
('6','App\\Models\\User','1','debug','0be0ad7f97f7a00f4addd2c5ddd3b706460ed3a3ce14c2c93d8942176149f87d','[\"*\"]',NULL,NULL,'2026-07-13 15:49:29','2026-07-13 15:49:29'),
('7','App\\Models\\User','1','browser','d61d22c48a9e3a3e58b431dd94e48aeaec5f0fc8d485e3c34da31fd595b86e33','[\"*\"]',NULL,NULL,'2026-07-13 15:52:48','2026-07-13 15:52:48'),
('11','App\\Models\\User','1','browser-console','69f2b79b450d9a8a0691e4140b837484c738ebffe737aa61e7806cb2d26581b7','[\"*\"]','2026-07-13 16:25:19',NULL,'2026-07-13 16:11:11','2026-07-13 16:25:19'),
('10','App\\Models\\User','1','live-test','efec96159bf7d0d18fd2b49b2c38af708e11bf2d3b7b6512287825e6dffbc101','[\"*\"]','2026-07-13 16:10:35',NULL,'2026-07-13 16:10:35','2026-07-13 16:10:35');

DROP TABLE IF EXISTS `refrigerators`;
CREATE TABLE `refrigerators` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `blood_bank_id` bigint unsigned NOT NULL,
  `name` varchar(191) NOT NULL,
  `code` varchar(191) NOT NULL,
  `location` varchar(191) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `min_safe_temp` decimal(4,1) NOT NULL DEFAULT '2.0',
  `max_safe_temp` decimal(4,1) NOT NULL DEFAULT '6.0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `refrigerators_blood_bank_id_code_unique` (`blood_bank_id`,`code`),
  KEY `refrigerators_is_active_index` (`is_active`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `refrigerators` (`id`,`blood_bank_id`,`name`,`code`,`location`,`is_active`,`min_safe_temp`,`max_safe_temp`,`created_at`,`updated_at`) VALUES
('1','1','Fridge A - Main','FR-A1','Storage Room 1','1','2.0','6.0','2026-07-13 15:24:45','2026-07-13 15:24:45'),
('2','1','Fridge B - Platelets','FR-B1','Storage Room 2','1','2.0','6.0','2026-07-13 15:24:45','2026-07-13 15:24:45'),
('3','2','Fridge C - North','FR-C1','Cold Room','1','2.0','6.0','2026-07-13 15:24:45','2026-07-13 15:24:45'),
('4','2','Fridge D - Backup','FR-D1','Backup Room','0','2.0','6.0','2026-07-13 15:24:45','2026-07-13 15:24:45'),
('5','1','Fridge E - Plasma','FR-E1','Plasma Bay','1','2.0','6.0','2026-07-13 16:13:20','2026-07-13 16:13:20'),
('6','3','Fridge F - Harbor','FR-F1','Dock Cold Chain','1','2.0','6.0','2026-07-13 16:13:20','2026-07-13 16:13:20'),
('7','3','Fridge G - Trauma','FR-G1','ER Staging','1','2.0','6.0','2026-07-13 16:13:20','2026-07-13 16:13:20');

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(191) NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `payload` longtext NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `sessions` (`id`,`user_id`,`ip_address`,`user_agent`,`payload`,`last_activity`) VALUES
('MMKhYDESwxexKwXnJtCSKQojjh7ueAdvzRbKVf24',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Cursor/3.11.13 Chrome/144.0.7559.236 Electron/40.10.3 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiMlNFSmp0U1hHMWdJQVFhVnZLSzI3Rk9KUDBDcEJLb3Q4bG9Fc0RtYiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=','1783956349'),
('utgiu9FwWARnt1GNhz2rh8CxAQDmjBAbDYSlXC1C',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8655','YTozOntzOjY6Il90b2tlbiI7czo0MDoiNUdrNXNzTlpsdEtra2VIUnJWMG5LM1pyZk8yQ2FwNU5BWlVDRmFkeCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=','1783956812'),
('vRALftbQkdk7aIKBZscRYcQbCNVs4Xg6253Mg0xt',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8655','YTozOntzOjY6Il90b2tlbiI7czo0MDoiVWF3MEFtZzkxTkhSbFJlbFhuUFZCQWtrME03aUR1QUVDaTh6d1J2MCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=','1783957624'),
('YDl6cPQo8jLIKWfDIDNP8AKcsBO7HxTHSQ3NdTr6',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiTHNQdXhUVnBHelJvTzFBWEEwRUNyNE9tVlZnUUJQOFZrRnRXNVhuZiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=','1783959320'),
('TYv7uXMk4UCnhSRKnBRu1ZsyZDJxI549dE2YQmLF',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8655','YTozOntzOjY6Il90b2tlbiI7czo0MDoiNTg3ZG91dkJhRWRMNVRCSGtHbXJBREJ3U3ZWZkNyQWRxbGtpdGJoOSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=','1783957995');

DROP TABLE IF EXISTS `temperature_logs`;
CREATE TABLE `temperature_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `refrigerator_id` bigint unsigned NOT NULL,
  `temperature` decimal(5,2) NOT NULL,
  `recorded_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `temperature_logs_refrigerator_id_recorded_at_index` (`refrigerator_id`,`recorded_at`)
) ENGINE=MyISAM AUTO_INCREMENT=517 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `temperature_logs` (`id`,`refrigerator_id`,`temperature`,`recorded_at`,`created_at`,`updated_at`) VALUES
('294','1','3.80','2026-07-13 15:14:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('295','1','4.05','2026-07-13 15:15:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('296','1','4.30','2026-07-13 15:16:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('297','1','4.55','2026-07-13 15:17:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('298','1','4.80','2026-07-13 15:18:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('299','1','5.05','2026-07-13 15:19:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('300','1','3.80','2026-07-13 15:20:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('301','1','4.05','2026-07-13 15:21:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('302','1','4.30','2026-07-13 15:22:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('303','1','4.55','2026-07-13 15:23:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('304','1','4.80','2026-07-13 15:24:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('305','1','5.05','2026-07-13 15:25:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('306','1','3.80','2026-07-13 15:26:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('307','1','4.05','2026-07-13 15:27:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('308','1','4.30','2026-07-13 15:28:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('309','1','4.55','2026-07-13 15:29:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('310','1','4.80','2026-07-13 15:30:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('311','1','5.05','2026-07-13 15:31:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('312','1','3.80','2026-07-13 15:32:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('313','1','4.05','2026-07-13 15:33:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('314','1','4.30','2026-07-13 15:34:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('315','1','4.55','2026-07-13 15:35:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('316','1','4.80','2026-07-13 15:36:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('317','1','5.05','2026-07-13 15:37:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('318','1','3.80','2026-07-13 15:38:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('319','1','4.05','2026-07-13 15:39:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('320','1','4.30','2026-07-13 15:40:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('321','1','4.55','2026-07-13 15:41:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('322','1','4.80','2026-07-13 15:42:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('323','1','5.05','2026-07-13 15:43:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('324','1','3.80','2026-07-13 15:44:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('325','1','4.05','2026-07-13 15:45:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('326','1','4.30','2026-07-13 15:46:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('327','1','4.55','2026-07-13 15:47:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('328','1','4.80','2026-07-13 15:48:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('329','1','5.05','2026-07-13 15:49:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('330','1','3.80','2026-07-13 15:50:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('331','1','4.05','2026-07-13 15:51:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('332','1','4.30','2026-07-13 15:52:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('333','1','4.55','2026-07-13 15:53:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('334','1','4.80','2026-07-13 15:54:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('335','1','5.05','2026-07-13 15:55:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('336','1','3.80','2026-07-13 15:56:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('337','1','4.05','2026-07-13 15:57:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('338','1','4.30','2026-07-13 15:58:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('339','1','4.55','2026-07-13 15:59:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('340','1','4.80','2026-07-13 16:00:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('341','1','5.05','2026-07-13 16:01:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('342','2','4.20','2026-07-13 15:34:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('343','2','4.35','2026-07-13 15:35:00','2026-07-13 16:14:35','2026-07-13 16:14:35');

INSERT INTO `temperature_logs` (`id`,`refrigerator_id`,`temperature`,`recorded_at`,`created_at`,`updated_at`) VALUES
('344','2','4.50','2026-07-13 15:36:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('345','2','4.65','2026-07-13 15:37:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('346','2','4.20','2026-07-13 15:38:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('347','2','4.35','2026-07-13 15:39:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('348','2','4.50','2026-07-13 15:40:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('349','2','4.65','2026-07-13 15:41:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('350','2','4.20','2026-07-13 15:42:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('351','2','4.35','2026-07-13 15:43:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('352','2','4.50','2026-07-13 15:44:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('353','2','4.65','2026-07-13 15:45:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('354','2','4.20','2026-07-13 15:46:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('355','2','4.35','2026-07-13 15:47:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('356','2','4.50','2026-07-13 15:48:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('357','2','4.65','2026-07-13 15:49:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('358','2','4.20','2026-07-13 15:50:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('359','2','4.35','2026-07-13 15:51:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('360','2','4.50','2026-07-13 15:52:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('361','2','4.65','2026-07-13 15:53:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('362','2','8.60','2026-07-13 16:00:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('363','2','8.68','2026-07-13 16:01:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('364','2','8.76','2026-07-13 16:02:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('365','2','8.84','2026-07-13 16:03:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('366','2','8.92','2026-07-13 16:04:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('367','2','9.00','2026-07-13 16:05:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('368','2','9.08','2026-07-13 16:06:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('369','2','9.16','2026-07-13 16:07:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('370','2','9.24','2026-07-13 16:08:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('371','2','9.32','2026-07-13 16:09:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('372','2','9.40','2026-07-13 16:10:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('373','2','9.48','2026-07-13 16:11:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('374','2','9.56','2026-07-13 16:12:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('375','2','9.64','2026-07-13 16:13:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('376','2','9.72','2026-07-13 16:14:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('377','5','6.80','2026-07-13 15:39:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('378','5','4.80','2026-07-13 15:40:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('379','5','5.10','2026-07-13 15:41:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('380','5','4.50','2026-07-13 15:42:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('381','5','4.80','2026-07-13 15:43:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('382','5','6.80','2026-07-13 15:44:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('383','5','4.50','2026-07-13 15:45:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('384','5','4.80','2026-07-13 15:46:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('385','5','5.10','2026-07-13 15:47:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('386','5','4.50','2026-07-13 15:48:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('387','5','6.80','2026-07-13 15:49:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('388','5','5.10','2026-07-13 15:50:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('389','5','4.50','2026-07-13 15:51:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('390','5','4.80','2026-07-13 15:52:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('391','5','5.10','2026-07-13 15:53:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('392','5','6.80','2026-07-13 15:54:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('393','5','4.80','2026-07-13 15:55:00','2026-07-13 16:14:35','2026-07-13 16:14:35');

INSERT INTO `temperature_logs` (`id`,`refrigerator_id`,`temperature`,`recorded_at`,`created_at`,`updated_at`) VALUES
('394','5','5.10','2026-07-13 15:56:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('395','5','4.50','2026-07-13 15:57:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('396','5','4.80','2026-07-13 15:58:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('397','5','6.80','2026-07-13 15:59:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('398','5','4.50','2026-07-13 16:00:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('399','5','4.80','2026-07-13 16:01:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('400','5','5.10','2026-07-13 16:02:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('401','5','4.50','2026-07-13 16:03:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('402','5','6.80','2026-07-13 16:04:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('403','5','5.10','2026-07-13 16:05:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('404','5','4.50','2026-07-13 16:06:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('405','5','4.80','2026-07-13 16:07:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('406','5','5.10','2026-07-13 16:08:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('407','3','7.40','2026-07-13 15:29:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('408','3','7.40','2026-07-13 15:30:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('409','3','7.40','2026-07-13 15:31:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('410','3','7.40','2026-07-13 15:32:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('411','3','7.40','2026-07-13 15:33:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('412','3','7.40','2026-07-13 15:34:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('413','3','7.40','2026-07-13 15:35:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('414','3','7.40','2026-07-13 15:36:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('415','3','7.40','2026-07-13 15:37:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('416','3','7.40','2026-07-13 15:38:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('417','3','7.40','2026-07-13 15:39:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('418','3','7.40','2026-07-13 15:40:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('419','3','6.20','2026-07-13 15:41:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('420','3','6.20','2026-07-13 15:42:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('421','3','6.20','2026-07-13 15:43:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('422','3','6.20','2026-07-13 15:44:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('423','3','6.20','2026-07-13 15:45:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('424','3','6.20','2026-07-13 15:46:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('425','3','6.20','2026-07-13 15:47:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('426','3','6.20','2026-07-13 15:48:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('427','3','4.00','2026-07-13 15:49:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('428','3','4.20','2026-07-13 15:50:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('429','3','4.40','2026-07-13 15:51:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('430','3','4.60','2026-07-13 15:52:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('431','3','4.00','2026-07-13 15:53:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('432','3','4.20','2026-07-13 15:54:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('433','3','4.40','2026-07-13 15:55:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('434','3','4.60','2026-07-13 15:56:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('435','3','4.00','2026-07-13 15:57:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('436','3','4.20','2026-07-13 15:58:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('437','3','4.40','2026-07-13 15:59:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('438','3','4.60','2026-07-13 16:00:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('439','3','4.00','2026-07-13 16:01:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('440','3','4.20','2026-07-13 16:02:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('441','3','4.40','2026-07-13 16:03:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('442','3','4.60','2026-07-13 16:04:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('443','4','5.10','2026-07-11 16:14:00','2026-07-13 16:14:35','2026-07-13 16:14:35');

INSERT INTO `temperature_logs` (`id`,`refrigerator_id`,`temperature`,`recorded_at`,`created_at`,`updated_at`) VALUES
('444','4','5.10','2026-07-11 19:14:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('445','4','5.10','2026-07-11 22:14:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('446','4','5.10','2026-07-12 01:14:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('447','4','5.10','2026-07-12 04:14:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('448','4','5.10','2026-07-12 07:14:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('449','4','5.10','2026-07-12 10:14:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('450','4','5.10','2026-07-12 13:14:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('451','6','3.90','2026-07-13 15:24:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('452','6','4.10','2026-07-13 15:25:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('453','6','4.30','2026-07-13 15:26:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('454','6','4.50','2026-07-13 15:27:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('455','6','4.70','2026-07-13 15:28:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('456','6','3.90','2026-07-13 15:29:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('457','6','4.10','2026-07-13 15:30:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('458','6','4.30','2026-07-13 15:31:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('459','6','4.50','2026-07-13 15:32:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('460','6','4.70','2026-07-13 15:33:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('461','6','3.90','2026-07-13 15:34:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('462','6','4.10','2026-07-13 15:35:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('463','6','4.30','2026-07-13 15:36:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('464','6','4.50','2026-07-13 15:37:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('465','6','4.70','2026-07-13 15:38:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('466','6','3.90','2026-07-13 15:39:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('467','6','4.10','2026-07-13 15:40:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('468','6','4.30','2026-07-13 15:41:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('469','6','4.50','2026-07-13 15:42:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('470','6','4.70','2026-07-13 15:43:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('471','6','3.90','2026-07-13 15:44:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('472','6','4.10','2026-07-13 15:45:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('473','6','7.10','2026-07-13 15:46:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('474','6','7.10','2026-07-13 15:47:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('475','6','4.70','2026-07-13 15:48:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('476','6','3.90','2026-07-13 15:49:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('477','6','4.10','2026-07-13 15:50:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('478','6','4.30','2026-07-13 15:51:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('479','6','4.50','2026-07-13 15:52:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('480','6','4.70','2026-07-13 15:53:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('481','6','3.90','2026-07-13 15:54:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('482','6','4.10','2026-07-13 15:55:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('483','6','4.30','2026-07-13 15:56:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('484','6','4.50','2026-07-13 15:57:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('485','6','4.70','2026-07-13 15:58:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('486','6','3.90','2026-07-13 15:59:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('487','6','4.10','2026-07-13 16:00:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('488','6','4.30','2026-07-13 16:01:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('489','6','4.50','2026-07-13 16:02:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('490','6','4.70','2026-07-13 16:03:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('491','7','4.10','2026-07-13 15:49:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('492','7','4.30','2026-07-13 15:50:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('493','7','4.47','2026-07-13 15:51:00','2026-07-13 16:14:35','2026-07-13 16:14:35');

INSERT INTO `temperature_logs` (`id`,`refrigerator_id`,`temperature`,`recorded_at`,`created_at`,`updated_at`) VALUES
('494','7','4.60','2026-07-13 15:52:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('495','7','4.68','2026-07-13 15:53:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('496','7','4.70','2026-07-13 15:54:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('497','7','4.65','2026-07-13 15:55:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('498','7','4.53','2026-07-13 15:56:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('499','7','4.37','2026-07-13 15:57:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('500','7','4.18','2026-07-13 15:58:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('501','7','3.99','2026-07-13 15:59:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('502','7','3.80','2026-07-13 16:00:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('503','7','3.65','2026-07-13 16:01:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('504','7','3.54','2026-07-13 16:02:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('505','7','3.50','2026-07-13 16:03:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('506','7','3.52','2026-07-13 16:04:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('507','7','3.61','2026-07-13 16:05:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('508','7','3.75','2026-07-13 16:06:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('509','7','3.93','2026-07-13 16:07:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('510','7','4.13','2026-07-13 16:08:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('511','7','4.32','2026-07-13 16:09:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('512','7','4.49','2026-07-13 16:10:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('513','7','4.62','2026-07-13 16:11:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('514','7','4.69','2026-07-13 16:12:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('515','7','4.69','2026-07-13 16:13:00','2026-07-13 16:14:35','2026-07-13 16:14:35'),
('516','7','4.63','2026-07-13 16:14:00','2026-07-13 16:14:35','2026-07-13 16:14:35');

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) NOT NULL,
  `role` varchar(191) NOT NULL DEFAULT 'monitoring',
  `two_factor_enabled` tinyint(1) NOT NULL DEFAULT '0',
  `two_factor_secret` varchar(191) DEFAULT NULL,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `users` (`id`,`name`,`email`,`email_verified_at`,`password`,`role`,`two_factor_enabled`,`two_factor_secret`,`two_factor_confirmed_at`,`remember_token`,`created_at`,`updated_at`) VALUES
('1','System Admin','admin@bloodbank.test',NULL,'$2y$12$fbYOeshV/u5iJ8jqrj0K..CbB.Y0hyWncho9yGebfDuXq8ULvDzpS','admin','0',NULL,NULL,NULL,'2026-07-13 15:24:45','2026-07-13 16:14:34'),
('2','Blood Bank Staff','staff@bloodbank.test',NULL,'$2y$12$yLiii.WqtkqszuVEiJiI/.E5XFUGby/O3sVK4pd0N2iabj8j6wqA6','staff','0',NULL,NULL,NULL,'2026-07-13 15:24:45','2026-07-13 16:14:35'),
('3','Monitoring User','monitor@bloodbank.test',NULL,'$2y$12$JKSyZ5B9F.8TMtwvLICxXOowdCvmmLQ1XA9v1bGRud.do4wOtNdi.','monitoring','0',NULL,NULL,NULL,'2026-07-13 15:24:45','2026-07-13 16:14:35'),
('4','East Wing Staff','staff.east@bloodbank.test',NULL,'$2y$12$vdfSNWR8NO6BmKFkG73z8uvXUXMcqn2r8w974kAaa0T7lJghlPfZq','staff','0',NULL,NULL,NULL,'2026-07-13 16:13:20','2026-07-13 16:14:35');

SET FOREIGN_KEY_CHECKS=1;
