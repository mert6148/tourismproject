-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1:3306
-- Üretim Zamanı: 05 Ara 2026, 12:24:03
-- Sunucu sürümü: 9.1.0
-- PHP Sürümü: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `db_tool`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `db_tool`
--

DROP TABLE IF EXISTS `db_tool`;
CREATE TABLE IF NOT EXISTS `db_tool` (
  `id` int NOT NULL AUTO_INCREMENT,
  `command` varchar(255) NOT NULL,
  `description` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `db_tool_api_keys`
--

DROP TABLE IF EXISTS `db_tool_api_keys`;
CREATE TABLE IF NOT EXISTS `db_tool_api_keys` (
  `id` int NOT NULL AUTO_INCREMENT,
  `key_name` varchar(255) NOT NULL,
  `key_value` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `db_tool_api_logs`
--

DROP TABLE IF EXISTS `db_tool_api_logs`;
CREATE TABLE IF NOT EXISTS `db_tool_api_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `api_key_id` int NOT NULL,
  `endpoint` varchar(255) NOT NULL,
  `request_payload` text,
  `response_payload` text,
  PRIMARY KEY (`id`),
  KEY `api_key_id` (`api_key_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `db_tool_audit_logs`
--

DROP TABLE IF EXISTS `db_tool_audit_logs`;
CREATE TABLE IF NOT EXISTS `db_tool_audit_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `action` varchar(255) NOT NULL,
  `details` text,
  `logged_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `db_tool_audit_trail`
--

DROP TABLE IF EXISTS `db_tool_audit_trail`;
CREATE TABLE IF NOT EXISTS `db_tool_audit_trail` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `action` varchar(255) NOT NULL,
  `details` text,
  `timestamp` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `db_tool_backups`
--

DROP TABLE IF EXISTS `db_tool_backups`;
CREATE TABLE IF NOT EXISTS `db_tool_backups` (
  `id` int NOT NULL AUTO_INCREMENT,
  `backup_name` varchar(255) NOT NULL,
  `backup_path` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `db_tool_command_categories`
--

DROP TABLE IF EXISTS `db_tool_command_categories`;
CREATE TABLE IF NOT EXISTS `db_tool_command_categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `category_name` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `category_name` (`category_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `db_tool_command_category_mapping`
--

DROP TABLE IF EXISTS `db_tool_command_category_mapping`;
CREATE TABLE IF NOT EXISTS `db_tool_command_category_mapping` (
  `id` int NOT NULL AUTO_INCREMENT,
  `command_id` int NOT NULL,
  `category_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `command_id` (`command_id`),
  KEY `category_id` (`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `db_tool_command_dependencies`
--

DROP TABLE IF EXISTS `db_tool_command_dependencies`;
CREATE TABLE IF NOT EXISTS `db_tool_command_dependencies` (
  `id` int NOT NULL AUTO_INCREMENT,
  `command_id` int NOT NULL,
  `dependency_command_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `command_id` (`command_id`),
  KEY `dependency_command_id` (`dependency_command_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `db_tool_command_errors`
--

DROP TABLE IF EXISTS `db_tool_command_errors`;
CREATE TABLE IF NOT EXISTS `db_tool_command_errors` (
  `id` int NOT NULL AUTO_INCREMENT,
  `command_id` int NOT NULL,
  `error_message` text,
  `error_code` int DEFAULT NULL,
  `occurred_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `command_id` (`command_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `db_tool_command_execution_logs`
--

DROP TABLE IF EXISTS `db_tool_command_execution_logs`;
CREATE TABLE IF NOT EXISTS `db_tool_command_execution_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `command_id` int NOT NULL,
  `user_id` int NOT NULL,
  `output` text,
  `error` text,
  `executed_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `command_id` (`command_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `db_tool_command_history`
--

DROP TABLE IF EXISTS `db_tool_command_history`;
CREATE TABLE IF NOT EXISTS `db_tool_command_history` (
  `id` int NOT NULL AUTO_INCREMENT,
  `command_id` int NOT NULL,
  `user_id` int NOT NULL,
  `output` text,
  `error` text,
  `executed_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `command_id` (`command_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `db_tool_command_parameters`
--

DROP TABLE IF EXISTS `db_tool_command_parameters`;
CREATE TABLE IF NOT EXISTS `db_tool_command_parameters` (
  `id` int NOT NULL AUTO_INCREMENT,
  `command_id` int NOT NULL,
  `parameter_name` varchar(255) NOT NULL,
  `parameter_value` text,
  PRIMARY KEY (`id`),
  KEY `command_id` (`command_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `db_tool_command_results`
--

DROP TABLE IF EXISTS `db_tool_command_results`;
CREATE TABLE IF NOT EXISTS `db_tool_command_results` (
  `id` int NOT NULL AUTO_INCREMENT,
  `command_id` int NOT NULL,
  `result` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `command_id` (`command_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `db_tool_command_schedules`
--

DROP TABLE IF EXISTS `db_tool_command_schedules`;
CREATE TABLE IF NOT EXISTS `db_tool_command_schedules` (
  `id` int NOT NULL AUTO_INCREMENT,
  `command_id` int NOT NULL,
  `schedule_time` datetime NOT NULL,
  `status` enum('pending','executed','failed') DEFAULT 'pending',
  PRIMARY KEY (`id`),
  KEY `command_id` (`command_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `db_tool_command_tags`
--

DROP TABLE IF EXISTS `db_tool_command_tags`;
CREATE TABLE IF NOT EXISTS `db_tool_command_tags` (
  `id` int NOT NULL AUTO_INCREMENT,
  `command_id` int NOT NULL,
  `tag` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `command_id` (`command_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `db_tool_errors`
--

DROP TABLE IF EXISTS `db_tool_errors`;
CREATE TABLE IF NOT EXISTS `db_tool_errors` (
  `id` int NOT NULL AUTO_INCREMENT,
  `error_message` text NOT NULL,
  `error_code` int DEFAULT NULL,
  `occurred_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `db_tool_execution_history`
--

DROP TABLE IF EXISTS `db_tool_execution_history`;
CREATE TABLE IF NOT EXISTS `db_tool_execution_history` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `command_id` int NOT NULL,
  `output` text,
  `error` text,
  `executed_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `command_id` (`command_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `db_tool_logs`
--

DROP TABLE IF EXISTS `db_tool_logs`;
CREATE TABLE IF NOT EXISTS `db_tool_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `command_id` int NOT NULL,
  `output` text,
  `error` text,
  `executed_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `command_id` (`command_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `db_tool_migrations`
--

DROP TABLE IF EXISTS `db_tool_migrations`;
CREATE TABLE IF NOT EXISTS `db_tool_migrations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `migration_name` varchar(255) NOT NULL,
  `migration_path` text NOT NULL,
  `applied_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `db_tool_notifications`
--

DROP TABLE IF EXISTS `db_tool_notifications`;
CREATE TABLE IF NOT EXISTS `db_tool_notifications` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `message` text,
  `is_read` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `db_tool_performance_metrics`
--

DROP TABLE IF EXISTS `db_tool_performance_metrics`;
CREATE TABLE IF NOT EXISTS `db_tool_performance_metrics` (
  `id` int NOT NULL AUTO_INCREMENT,
  `metric_name` varchar(255) NOT NULL,
  `metric_value` float NOT NULL,
  `recorded_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `db_tool_permissions`
--

DROP TABLE IF EXISTS `db_tool_permissions`;
CREATE TABLE IF NOT EXISTS `db_tool_permissions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `command_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `command_id` (`command_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `db_tool_restores`
--

DROP TABLE IF EXISTS `db_tool_restores`;
CREATE TABLE IF NOT EXISTS `db_tool_restores` (
  `id` int NOT NULL AUTO_INCREMENT,
  `restore_name` varchar(255) NOT NULL,
  `restore_path` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `db_tool_schedules`
--

DROP TABLE IF EXISTS `db_tool_schedules`;
CREATE TABLE IF NOT EXISTS `db_tool_schedules` (
  `id` int NOT NULL AUTO_INCREMENT,
  `command_id` int NOT NULL,
  `schedule_time` datetime NOT NULL,
  `status` enum('pending','executed','failed') DEFAULT 'pending',
  PRIMARY KEY (`id`),
  KEY `command_id` (`command_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `db_tool_settings`
--

DROP TABLE IF EXISTS `db_tool_settings`;
CREATE TABLE IF NOT EXISTS `db_tool_settings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(255) NOT NULL,
  `setting_value` text,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `db_tool_users`
--

DROP TABLE IF EXISTS `db_tool_users`;
CREATE TABLE IF NOT EXISTS `db_tool_users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `db_tool_user_sessions`
--

DROP TABLE IF EXISTS `db_tool_user_sessions`;
CREATE TABLE IF NOT EXISTS `db_tool_user_sessions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `session_token` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dökümü yapılmış tablolar için kısıtlamalar
--

--
-- Tablo kısıtlamaları `db_tool_api_logs`
--
ALTER TABLE `db_tool_api_logs`
  ADD CONSTRAINT `db_tool_api_logs_ibfk_1` FOREIGN KEY (`api_key_id`) REFERENCES `db_tool_api_keys` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `db_tool_audit_logs`
--
ALTER TABLE `db_tool_audit_logs`
  ADD CONSTRAINT `db_tool_audit_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `db_tool_users` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `db_tool_audit_trail`
--
ALTER TABLE `db_tool_audit_trail`
  ADD CONSTRAINT `db_tool_audit_trail_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `db_tool_users` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `db_tool_command_category_mapping`
--
ALTER TABLE `db_tool_command_category_mapping`
  ADD CONSTRAINT `db_tool_command_category_mapping_ibfk_1` FOREIGN KEY (`command_id`) REFERENCES `db_tool` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `db_tool_command_category_mapping_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `db_tool_command_categories` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `db_tool_command_dependencies`
--
ALTER TABLE `db_tool_command_dependencies`
  ADD CONSTRAINT `db_tool_command_dependencies_ibfk_1` FOREIGN KEY (`command_id`) REFERENCES `db_tool` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `db_tool_command_dependencies_ibfk_2` FOREIGN KEY (`dependency_command_id`) REFERENCES `db_tool` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `db_tool_command_errors`
--
ALTER TABLE `db_tool_command_errors`
  ADD CONSTRAINT `db_tool_command_errors_ibfk_1` FOREIGN KEY (`command_id`) REFERENCES `db_tool` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `db_tool_command_execution_logs`
--
ALTER TABLE `db_tool_command_execution_logs`
  ADD CONSTRAINT `db_tool_command_execution_logs_ibfk_1` FOREIGN KEY (`command_id`) REFERENCES `db_tool` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `db_tool_command_execution_logs_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `db_tool_users` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `db_tool_command_history`
--
ALTER TABLE `db_tool_command_history`
  ADD CONSTRAINT `db_tool_command_history_ibfk_1` FOREIGN KEY (`command_id`) REFERENCES `db_tool` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `db_tool_command_history_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `db_tool_users` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `db_tool_command_parameters`
--
ALTER TABLE `db_tool_command_parameters`
  ADD CONSTRAINT `db_tool_command_parameters_ibfk_1` FOREIGN KEY (`command_id`) REFERENCES `db_tool` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `db_tool_command_results`
--
ALTER TABLE `db_tool_command_results`
  ADD CONSTRAINT `db_tool_command_results_ibfk_1` FOREIGN KEY (`command_id`) REFERENCES `db_tool` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `db_tool_command_schedules`
--
ALTER TABLE `db_tool_command_schedules`
  ADD CONSTRAINT `db_tool_command_schedules_ibfk_1` FOREIGN KEY (`command_id`) REFERENCES `db_tool` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `db_tool_command_tags`
--
ALTER TABLE `db_tool_command_tags`
  ADD CONSTRAINT `db_tool_command_tags_ibfk_1` FOREIGN KEY (`command_id`) REFERENCES `db_tool` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `db_tool_execution_history`
--
ALTER TABLE `db_tool_execution_history`
  ADD CONSTRAINT `db_tool_execution_history_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `db_tool_users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `db_tool_execution_history_ibfk_2` FOREIGN KEY (`command_id`) REFERENCES `db_tool` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `db_tool_logs`
--
ALTER TABLE `db_tool_logs`
  ADD CONSTRAINT `db_tool_logs_ibfk_1` FOREIGN KEY (`command_id`) REFERENCES `db_tool` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `db_tool_notifications`
--
ALTER TABLE `db_tool_notifications`
  ADD CONSTRAINT `db_tool_notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `db_tool_users` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `db_tool_permissions`
--
ALTER TABLE `db_tool_permissions`
  ADD CONSTRAINT `db_tool_permissions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `db_tool_users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `db_tool_permissions_ibfk_2` FOREIGN KEY (`command_id`) REFERENCES `db_tool` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `db_tool_schedules`
--
ALTER TABLE `db_tool_schedules`
  ADD CONSTRAINT `db_tool_schedules_ibfk_1` FOREIGN KEY (`command_id`) REFERENCES `db_tool` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `db_tool_user_sessions`
--
ALTER TABLE `db_tool_user_sessions`
  ADD CONSTRAINT `db_tool_user_sessions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `db_tool_users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
