-- ============================================
-- Add WooCommerce Sync Permissions
-- ============================================

-- Check if permissions already exist
SELECT COUNT(*) as existing_count FROM permissions WHERE category = 'WooCommerce';

-- Add WooCommerce Sync permissions
INSERT INTO permissions (name, display_name, description, category, created_at) 
VALUES 
('view_woo_sync', 'Lihat WooCommerce Sync', 'Dapat melihat halaman sinkronisasi WooCommerce', 'WooCommerce', NOW()),
('manage_woo_sync', 'Kelola WooCommerce Sync', 'Dapat mengelola pengaturan webhook dan cron WooCommerce', 'WooCommerce', NOW()),
('run_woo_sync', 'Jalankan Sync Manual', 'Dapat menjalankan sinkronisasi manual WooCommerce', 'WooCommerce', NOW());

-- Grant to Super Admin role (assuming role_id = 1)
INSERT INTO role_permissions (role_id, permission_id) 
SELECT 1, id FROM permissions WHERE category = 'WooCommerce' 
ON DUPLICATE KEY UPDATE role_id = role_id;

-- Verify
SELECT * FROM permissions WHERE category = 'WooCommerce' ORDER BY id;

-- Check role permissions
SELECT rp.*, p.name, p.display_name 
FROM role_permissions rp 
JOIN permissions p ON rp.permission_id = p.id 
WHERE p.category = 'WooCommerce';
