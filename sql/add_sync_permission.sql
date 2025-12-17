-- Tambahkan permission untuk manage sync WooCommerce
INSERT INTO permissions (name, description, category) 
VALUES ('manage_sync', 'Kelola Sinkronisasi WooCommerce', 'sync')
ON DUPLICATE KEY UPDATE description = VALUES(description);

-- Berikan permission ke admin dan owner
INSERT INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id
FROM roles r
CROSS JOIN permissions p
WHERE r.name IN ('admin', 'owner')
AND p.name = 'manage_sync'
AND NOT EXISTS (
    SELECT 1 FROM role_permissions rp
    WHERE rp.role_id = r.id AND rp.permission_id = p.id
);
