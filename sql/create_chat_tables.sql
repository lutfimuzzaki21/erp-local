-- Tabel chat_rooms
CREATE TABLE IF NOT EXISTS `chat_rooms` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `type` enum('channel','direct','group') DEFAULT 'channel' COMMENT 'channel=public, direct=1on1, group=private group',
  `description` text DEFAULT NULL,
  `is_readonly` tinyint(1) DEFAULT 0 COMMENT '1 = only owner can post (for announcements)',
  `created_by` int(11) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `type` (`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel chat_participants
CREATE TABLE IF NOT EXISTS `chat_participants` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `room_id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `last_read_at` datetime DEFAULT NULL,
  `joined_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `room_user` (`room_id`, `user_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel chat_messages
CREATE TABLE IF NOT EXISTS `chat_messages` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `room_id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `message` text NOT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `is_system` tinyint(1) DEFAULT 0 COMMENT '1 = system message',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `room_time` (`room_id`, `created_at`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default rooms
INSERT INTO `chat_rooms` (`name`, `type`, `description`, `is_readonly`, `created_by`, `created_at`) VALUES
('pengumuman', 'channel', 'Channel untuk pengumuman dari Owner/Admin. Hanya Owner yang bisa posting.', 1, NULL, NOW()),
('general', 'channel', 'Channel umum untuk diskusi semua staff', 0, NULL, NOW());
