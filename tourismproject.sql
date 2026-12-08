-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1:3306
-- Üretim Zamanı: 08 Ara 2026, 13:52:49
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
-- Veritabanı: `tourismproject`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `cache`
--

DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `contact_inquiries`
--

DROP TABLE IF EXISTS `contact_inquiries`;
CREATE TABLE IF NOT EXISTS `contact_inquiries` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `destinations`
--

DROP TABLE IF EXISTS `destinations`;
CREATE TABLE IF NOT EXISTS `destinations` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `country` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `region` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `excerpt` varchar(300) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_url` varchar(2048) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tag` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` smallint UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `destinations`
--

INSERT INTO `destinations` (`id`, `name`, `slug`, `country`, `region`, `latitude`, `longitude`, `excerpt`, `description`, `image_url`, `tag`, `is_featured`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Amalfi Coast', 'amalfi-coast', 'Italy', 'Southern Europe', NULL, NULL, 'Pastel villages, lemon groves and the slow rhythm of the Mediterranean.', 'Follow the curve of Italy’s most captivating coastline, where colorful villages cling to the cliffs and the sea is never far away. Spend your days wandering old lanes, tasting local flavors and finding a quiet spot to watch the sun go down.', 'https://images.unsplash.com/photo-1533587851505-d119e13fa0d7?auto=format&fit=crop&w=1400&q=85', 'Coastal escape', 1, 1, '2026-12-04 11:01:24', '2026-12-04 11:01:24'),
(2, 'Kyoto', 'kyoto', 'Japan', 'East Asia', NULL, NULL, 'A quieter kind of magic, tucked between temple gardens and lantern-lit streets.', 'Find a softer pace in Kyoto. Walk beneath the vermilion gates of Fushimi Inari, pause in a tucked-away tea house and explore neighborhoods where craft and tradition are part of everyday life.', 'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&w=1400&q=85', 'Culture & calm', 1, 2, '2026-12-04 11:01:24', '2026-12-04 11:01:24'),
(3, 'Marrakech', 'marrakech', 'Morocco', 'North Africa', NULL, NULL, 'Get wonderfully lost in the colors, courtyards and aromas of the medina.', 'Marrakech rewards the curious. Discover hidden riads, lively souks and generous local hospitality, then step beyond the city for a glimpse of the Atlas Mountains.', 'https://images.unsplash.com/photo-1539020140153-e479b8c22e70?auto=format&fit=crop&w=1400&q=85', 'City of color', 1, 3, '2026-12-04 11:01:24', '2026-12-04 11:01:24'),
(4, 'Madeira', 'madeira', 'Portugal', 'Atlantic Islands', NULL, NULL, 'Dramatic green peaks, ocean air and trails that lead somewhere beautiful.', 'Madeira is made for outdoor days and slow evenings. Hike old levada paths through lush forests, take in the island from a clifftop viewpoint and savor fresh seafood by the water.', 'https://images.unsplash.com/photo-1518509562904-e7ef99cdcc86?auto=format&fit=crop&w=1400&q=85', 'Island nature', 0, 4, '2026-12-04 11:01:24', '2026-12-04 11:01:24'),
(5, 'Patagonia', 'patagonia', 'Argentina & Chile', 'South America', NULL, NULL, 'Big skies, wild trails and the kind of silence that stays with you.', 'Come for the legendary mountain scenery and stay for the feeling of space. Patagonia brings together glacier viewpoints, welcoming refuges and unforgettable days outside.', 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1400&q=85', 'Wild & remote', 0, 5, '2026-12-04 11:01:24', '2026-12-04 11:01:24'),
(6, 'Bali', 'bali', 'Indonesia', 'Southeast Asia', NULL, NULL, 'A little adventure, a little stillness, and a lot of island warmth.', 'Balance waterfall swims and rice-field walks with restorative mornings and memorable meals. Bali invites you to make the days your own.', 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1400&q=85', 'Island reset', 0, 6, '2026-12-04 11:01:24', '2026-12-04 11:01:24');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uuid` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_12_03_000000_create_tourism_content_tables', 1),
(6, '2026_12_04_000000_create_reservations_table', 2),
(7, '2026_12_06_000000_create_cache_tables', 3),
(8, '2026_12_07_000000_add_coordinates_to_destinations_table', 3);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `token` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `reservations`
--

DROP TABLE IF EXISTS `reservations`;
CREATE TABLE IF NOT EXISTS `reservations` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tour_package_id` bigint UNSIGNED NOT NULL,
  `customer_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `guests` smallint UNSIGNED NOT NULL,
  `preferred_departure_date` date DEFAULT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reservations_tour_package_id_foreign` (`tour_package_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `tourismproject`
--

DROP TABLE IF EXISTS `tourismproject`;
CREATE TABLE IF NOT EXISTS `tourismproject` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text,
  `location` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `tour_packages`
--

DROP TABLE IF EXISTS `tour_packages`;
CREATE TABLE IF NOT EXISTS `tour_packages` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `destination_id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `excerpt` varchar(300) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_url` varchar(2048) COLLATE utf8mb4_unicode_ci NOT NULL,
  `duration_days` smallint UNSIGNED NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `tag` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` smallint UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `tour_packages_destination_id_foreign` (`destination_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `tour_packages`
--

INSERT INTO `tour_packages` (`id`, `destination_id`, `title`, `slug`, `excerpt`, `description`, `image_url`, `duration_days`, `price`, `tag`, `is_featured`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'The Amalfi slow road', 'amalfi-slow-road', 'A sun-drenched week of coastal walks, family kitchens and sea-view stays.', 'Settle into the coastline instead of rushing through it. Share a home-cooked meal, take a boat between villages and wander a stretch of the Path of the Gods with a local guide. Every day leaves room for a long lunch and an unhurried swim.', 'https://images.unsplash.com/photo-1516483638261-f4dbaf036963?auto=format&fit=crop&w=1400&q=85', 7, 1890.00, 'Small group', 1, 1, '2026-12-04 11:01:24', '2026-12-04 11:01:24'),
(2, 2, 'Kyoto, beyond the gates', 'kyoto-beyond-the-gates', 'Temple mornings, neighborhood evenings and the craft of a great cup of tea.', 'Meet Kyoto at a gentle pace, with early walks through quiet temple grounds, a hands-on craft visit and an evening food stroll led by a local host. Thoughtful stays and time to explore on your own are part of the plan.', 'https://images.unsplash.com/photo-1478436127897-769e1b3f0f36?auto=format&fit=crop&w=1400&q=85', 6, 2240.00, 'Culture trip', 1, 2, '2026-12-04 11:01:24', '2026-12-04 11:01:24'),
(3, 3, 'Marrakech & the Atlas', 'marrakech-and-the-atlas', 'A medina-to-mountain escape filled with good food and open horizons.', 'Start in the medina with a local guide who knows its quieter corners, then head into the foothills of the Atlas for fresh air and village hospitality. This small-group journey pairs rich city days with a restorative mountain stay.', 'https://images.unsplash.com/photo-1489749798305-4fea3ae63d43?auto=format&fit=crop&w=1400&q=85', 8, 1560.00, 'City & nature', 1, 3, '2026-12-04 11:01:24', '2026-12-04 11:01:24'),
(4, 4, 'Madeira on foot', 'madeira-on-foot', 'A restorative island week linking levada paths, mountain air and the coast.', 'Follow scenic walking routes through Madeira’s green interior with a local guide, then return to the coast for relaxed evenings and excellent island cooking.', 'https://images.unsplash.com/photo-1518509562904-e7ef99cdcc86?auto=format&fit=crop&w=1400&q=85', 7, 1725.00, 'Active escape', 0, 4, '2026-12-04 11:01:24', '2026-12-04 11:01:24'),
(5, 5, 'Patagonia, up close', 'patagonia-up-close', 'A once-in-a-lifetime trail journey among the southern Andes.', 'Spend your days exploring renowned trails and glacier country with experienced local guides. Comfortable lodge stays and a flexible pace make this wild corner feel welcoming.', 'https://images.unsplash.com/photo-1464278533981-50106e6176b1?auto=format&fit=crop&w=1400&q=85', 10, 3480.00, 'Adventure', 0, 5, '2026-12-04 11:01:24', '2026-12-04 11:01:24'),
(6, 6, 'Bali, your own pace', 'bali-your-own-pace', 'Rice terraces, coastal afternoons and space to find your island rhythm.', 'Move between a peaceful inland hideaway and a laid-back coastal stay. Enjoy a guided rice-field walk, a waterfall day and plenty of free time to make the island yours.', 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1400&q=85', 9, 1980.00, 'Island escape', 0, 6, '2026-12-04 11:01:24', '2026-12-04 11:01:24');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dökümü yapılmış tablolar için kısıtlamalar
--

--
-- Tablo kısıtlamaları `tour_packages`
--
ALTER TABLE `tour_packages`
  ADD CONSTRAINT `tour_packages_destination_id_foreign` FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
