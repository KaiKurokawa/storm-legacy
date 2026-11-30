-- New tables only. Existing legacy tables and their data are not changed.
CREATE TABLE IF NOT EXISTS `bulletin_buffer` (
  `buffer_key` varchar(120) NOT NULL,
  `data_json` longtext NOT NULL,
  `revision` int(10) unsigned NOT NULL DEFAULT 1,
  `updated_at` datetime NOT NULL,
  `updated_by` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`buffer_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `bulletin_revision` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `area` varchar(8) NOT NULL,
  `release_number` varchar(30) NOT NULL,
  `data_json` longtext NOT NULL,
  `source_revision` int(10) unsigned DEFAULT NULL,
  `published_at` datetime NOT NULL,
  `published_by` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `area_release` (`area`, `release_number`),
  KEY `area_published` (`area`, `published_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `bulletin_message` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` datetime NOT NULL,
  `event_type` varchar(30) NOT NULL,
  `source` varchar(30) NOT NULL,
  `message_type` varchar(30) NOT NULL,
  `priority` varchar(30) NOT NULL,
  `text` text NOT NULL,
  `created_by` varchar(100) NOT NULL,
  `remote_address` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `created_source` (`created_at`, `source`),
  KEY `source_created` (`source`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
