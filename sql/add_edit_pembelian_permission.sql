-- ============================================
-- Add edit_pembelian permission
-- Untuk mengontrol siapa yang bisa edit pembelian
-- ============================================

-- Tambah permission edit_pembelian
INSERT INTO permissions (name, display_name, description, category, created_at) 
VALUES ('edit_pembelian', 'Edit Pembelian', 'Dapat mengedit pembelian yang masih pending', 'Inventarisasi', NOW());

-- Tambah permission verify_pembelian untuk verifikasi
INSERT INTO permissions (name, display_name, description, category, created_at) 
VALUES ('verify_pembelian', 'Verifikasi Pembelian', 'Dapat memverifikasi pembelian (sama dengan approve_pembelian)', 'Inventarisasi', NOW());

-- Tambah permission edit_pembelian_verified untuk edit pembelian yang sudah diverifikasi
INSERT INTO permissions (name, display_name, description, category, created_at) 
VALUES ('edit_pembelian_verified', 'Edit Pembelian Terverifikasi', 'Dapat mengedit pembelian yang sudah diverifikasi (mengubah stok)', 'Inventarisasi', NOW());

-- Grant ke role owner (semua permission)
INSERT INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id
FROM roles r, permissions p
WHERE r.name = 'owner' 
AND p.name IN ('edit_pembelian', 'verify_pembelian')
AND NOT EXISTS (
    SELECT 1 FROM role_permissions rp 
    WHERE rp.role_id = r.id AND rp.permission_id = p.id
);

-- Grant ke role admin (semua permission kecuali user management)
INSERT INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id
FROM roles r, permissions p
WHERE r.name = 'admin' 
AND p.name IN ('edit_pembelian', 'verify_pembelian')
AND NOT EXISTS (
    SELECT 1 FROM role_permissions rp 
    WHERE rp.role_id = r.id AND rp.permission_id = p.id
);

-- Grant ke role gudang (hanya verify_pembelian, tidak bisa edit)
INSERT INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id
FROM roles r, permissions p
WHERE r.name = 'gudang' 
AND p.name = 'verify_pembelian'
AND NOT EXISTS (
    SELECT 1 FROM role_permissions rp 
    WHERE rp.role_id = r.id AND rp.permission_id = p.id
);

-- Grant edit_pembelian_verified hanya ke owner (paling sensitif karena mengubah data terverifikasi)
INSERT INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id
FROM roles r, permissions p
WHERE r.name = 'owner' 
AND p.name = 'edit_pembelian_verified'
AND NOT EXISTS (
    SELECT 1 FROM role_permissions rp 
    WHERE rp.role_id = r.id AND rp.permission_id = p.id
);

-- Verifikasi hasil
SELECT 
    r.name as role_name,
    p.name as permission_name,
    p.display_name
FROM roles r
JOIN role_permissions rp ON r.id = rp.role_id
JOIN permissions p ON p.id = rp.permission_id
WHERE p.name IN ('edit_pembelian', 'verify_pembelian', 'edit_pembelian_verified')
ORDER BY r.name, p.name;
