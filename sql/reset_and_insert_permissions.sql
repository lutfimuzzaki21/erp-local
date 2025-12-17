-- ============================================
-- RESET dan INSERT ULANG PERMISSIONS
-- File ini akan menghapus semua permission lama
-- dan insert 42 permissions yang benar
-- ============================================

-- STEP 1: Hapus semua data lama (HATI-HATI!)
DELETE FROM role_permissions;
DELETE FROM permissions;

-- STEP 2: Reset auto increment
ALTER TABLE permissions AUTO_INCREMENT = 1;

-- STEP 3: Insert 42 permissions yang benar
-- User Management (4)
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('view_users', 'Lihat Daftar User', 'Dapat melihat daftar user', 'User Management', NOW());
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('create_user', 'Buat User Baru', 'Dapat membuat user baru', 'User Management', NOW());
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('edit_user', 'Edit User', 'Dapat mengedit data user', 'User Management', NOW());
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('delete_user', 'Hapus User', 'Dapat menghapus user', 'User Management', NOW());

-- Role Management (2)
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('manage_roles', 'Kelola Role', 'Dapat mengelola role dan permission', 'Role Management', NOW());
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('manage_permissions', 'Kelola Permission', 'Dapat mengelola permission', 'Role Management', NOW());

-- Inventarisasi - Barang (4)
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('view_barang', 'Lihat Barang', 'Dapat melihat daftar barang', 'Inventarisasi', NOW());
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('create_barang', 'Buat Barang', 'Dapat membuat barang baru', 'Inventarisasi', NOW());
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('edit_barang', 'Edit Barang', 'Dapat mengedit data barang', 'Inventarisasi', NOW());
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('delete_barang', 'Hapus Barang', 'Dapat menghapus barang', 'Inventarisasi', NOW());

-- Inventarisasi - Pembelian (4)
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('view_pembelian', 'Lihat Pembelian', 'Dapat melihat data pembelian', 'Inventarisasi', NOW());
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('create_pembelian', 'Input Pembelian', 'Dapat menginput pembelian baru', 'Inventarisasi', NOW());
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('approve_pembelian', 'Approve Pembelian', 'Dapat approve pembelian', 'Inventarisasi', NOW());
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('delete_pembelian', 'Hapus Pembelian', 'Dapat menghapus pembelian', 'Inventarisasi', NOW());

-- Inventarisasi - Penjualan (4)
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('view_penjualan', 'Lihat Penjualan', 'Dapat melihat data penjualan', 'Inventarisasi', NOW());
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('create_penjualan', 'Input Penjualan', 'Dapat menginput penjualan baru', 'Inventarisasi', NOW());
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('approve_penjualan', 'Approve Penjualan', 'Dapat approve/verifikasi penjualan', 'Inventarisasi', NOW());
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('delete_penjualan', 'Hapus Penjualan', 'Dapat menghapus penjualan', 'Inventarisasi', NOW());

-- Inventarisasi - Stok Opname (4)
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('view_opname', 'Lihat Stok Opname', 'Dapat melihat stok opname', 'Inventarisasi', NOW());
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('create_opname', 'Buat Stok Opname', 'Dapat membuat stok opname', 'Inventarisasi', NOW());
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('input_opname', 'Input Data Opname', 'Dapat menginput data stok opname', 'Inventarisasi', NOW());
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('approve_opname', 'Approve Stok Opname', 'Dapat approve stok opname', 'Inventarisasi', NOW());

-- Inventarisasi - Retur (3)
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('view_retur', 'Lihat Retur', 'Dapat melihat data retur', 'Inventarisasi', NOW());
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('create_retur', 'Buat Retur', 'Dapat membuat retur', 'Inventarisasi', NOW());
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('approve_retur', 'Approve Retur', 'Dapat approve retur', 'Inventarisasi', NOW());

-- Inventarisasi - Transfer (3)
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('view_transfer', 'Lihat Transfer', 'Dapat melihat transfer barang', 'Inventarisasi', NOW());
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('create_transfer', 'Buat Transfer', 'Dapat membuat transfer barang', 'Inventarisasi', NOW());
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('approve_transfer', 'Approve Transfer', 'Dapat approve transfer barang', 'Inventarisasi', NOW());

-- Laporan (2)
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('view_laporan', 'Lihat Laporan', 'Dapat melihat semua laporan', 'Laporan', NOW());
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('export_laporan', 'Export Laporan', 'Dapat export laporan', 'Laporan', NOW());

-- Keuangan (3)
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('view_keuangan', 'Lihat Keuangan', 'Dapat melihat data keuangan', 'Keuangan', NOW());
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('input_keuangan', 'Input Keuangan', 'Dapat menginput data keuangan', 'Keuangan', NOW());
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('approve_keuangan', 'Approve Laporan Keuangan', 'Dapat approve laporan keuangan', 'Keuangan', NOW());

-- Produksi (4)
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('view_produksi', 'Lihat Produksi', 'Dapat melihat data produksi', 'Produksi', NOW());
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('create_produksi', 'Buat Produksi', 'Dapat membuat order produksi', 'Produksi', NOW());
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('manage_bahan_baku', 'Kelola Bahan Baku', 'Dapat mengelola bahan baku', 'Produksi', NOW());
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('manage_resep', 'Kelola Resep', 'Dapat mengelola resep produksi', 'Produksi', NOW());

-- Pengaturan (3)
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('manage_cabang', 'Kelola Cabang', 'Dapat mengelola cabang/toko', 'Pengaturan', NOW());
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('manage_plant', 'Kelola Plant', 'Dapat mengelola plant produksi', 'Pengaturan', NOW());
INSERT INTO permissions (name, display_name, description, category, created_at) VALUES ('view_activity_logs', 'Lihat Activity Logs', 'Dapat melihat activity logs', 'Pengaturan', NOW());

-- STEP 4: Verifikasi hasil
SELECT 'SELESAI! Total permissions:' as status, COUNT(*) as total FROM permissions;
SELECT category, COUNT(*) as jumlah FROM permissions GROUP BY category ORDER BY category;
