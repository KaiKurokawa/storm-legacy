-- ========================================================================
-- Буферы и ревизии бюллетеней
-- ========================================================================
--
-- Буфер сохраняет промежуточное состояние под постоянным ключом. Ревизия
-- фиксирует неизменяемый снимок при публикации. Обе таблицы используют
-- UTF-8 и JSON как текст, совместимый с MariaDB 10.4 и PHP 5.6.

CREATE TABLE IF NOT EXISTS `bulletin_buffer` (
    `buffer_key` VARCHAR(120) NOT NULL,
    `data_json` LONGTEXT CHARACTER SET utf8mb4
        COLLATE utf8mb4_unicode_ci NOT NULL,
    `revision` INT UNSIGNED NOT NULL DEFAULT 1,
    `updated_at` DATETIME NOT NULL,
    `updated_by` VARCHAR(100) DEFAULT NULL,
    PRIMARY KEY (`buffer_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `bulletin_revision` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `area` VARCHAR(8) NOT NULL,
    `release_number` VARCHAR(30) NOT NULL,
    `data_json` LONGTEXT CHARACTER SET utf8mb4
        COLLATE utf8mb4_unicode_ci NOT NULL,
    `source_revision` INT UNSIGNED DEFAULT NULL,
    `published_at` DATETIME NOT NULL,
    `published_by` VARCHAR(100) DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `area_release` (`area`, `release_number`),
    KEY `area_published` (`area`, `published_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    COLLATE=utf8mb4_unicode_ci;

-- Сообщения разделов. Ранее они дублировались отдельными JSON-файлами.
CREATE TABLE IF NOT EXISTS `bulletin_message` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `created_at` DATETIME NOT NULL,
    `event_type` VARCHAR(30) NOT NULL,
    `source` VARCHAR(30) NOT NULL,
    `message_type` VARCHAR(30) NOT NULL,
    `priority` VARCHAR(30) NOT NULL,
    `text` TEXT CHARACTER SET utf8mb4
        COLLATE utf8mb4_unicode_ci NOT NULL,
    `created_by` VARCHAR(100) NOT NULL,
    `remote_address` VARCHAR(45) DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `created_source` (`created_at`, `source`),
    KEY `source_created` (`source`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    COLLATE=utf8mb4_unicode_ci;
