-- Table untuk menyimpan setting sinkronisasi WooCommerce
CREATE TABLE IF NOT EXISTS `sync_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `feature_name` varchar(50) NOT NULL COMMENT 'woo_webhook, woo_cron, auto_verify',
  `is_active` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0=OFF, 1=ON',
  `branch_id` int(11) DEFAULT NULL,
  `auto_verify_time` time DEFAULT '22:00:00' COMMENT 'Jam auto verify penjualan (default 22:00)',
  `sync_interval` int(11) DEFAULT 30 COMMENT 'Interval backup sync dalam menit (default 30)',
  `last_sync` datetime DEFAULT NULL,
  `test_passed` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Apakah sudah lulus test',
  `test_date` datetime DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `feature_branch` (`feature_name`, `branch_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table untuk log aktivitas sinkronisasi
CREATE TABLE IF NOT EXISTS `sync_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sync_type` varchar(50) NOT NULL COMMENT 'webhook, cron, manual',
  `action` varchar(100) NOT NULL COMMENT 'order_created, order_cancelled, etc',
  `woo_order_id` varchar(50) DEFAULT NULL,
  `status` enum('success','failed','warning') NOT NULL,
  `message` text DEFAULT NULL,
  `data` text DEFAULT NULL COMMENT 'JSON data',
  `branch_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_woo_order` (`woo_order_id`),
  KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default settings
INSERT INTO `sync_settings` (`feature_name`, `is_active`, `sync_interval`, `test_passed`) 
VALUES 
('woo_webhook', 0, NULL, 0),
('woo_cron', 0, 30, 0)
ON DUPLICATE KEY UPDATE `feature_name` = VALUES(`feature_name`);
