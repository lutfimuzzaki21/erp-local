-- Migration: Create Permissions and Role Permissions Tables
-- Created: 2025-11-13

-- Create permissions table
CREATE TABLE IF NOT EXISTS `permissions` (
  `id` INT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL COMMENT 'Nama permission (contoh: create_user, approve_pembelian)',
  `display_name` VARCHAR(100) NOT NULL COMMENT 'Nama yang ditampilkan di UI',
  `description` TEXT NULL COMMENT 'Deskripsi permission',
  `category` VARCHAR(50) NULL COMMENT 'Kategori permission (users, inventory, production, etc)',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create role_permissions pivot table
CREATE TABLE IF NOT EXISTS `role_permissions` (
  `id` INT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_id` INT(20) UNSIGNED NOT NULL,
  `permission_id` INT(20) UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `role_permission_unique` (`role_id`, `permission_id`),
  KEY `role_id` (`role_id`),
  KEY `permission_id` (`permission_id`),
  CONSTRAINT `role_permissions_role_fk` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `role_permissions_permission_fk` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
