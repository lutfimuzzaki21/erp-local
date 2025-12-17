# Permission Management System - Setup Instructions

## 📋 Fitur yang Sudah Dibuat

### 1. **Database Tables**
- `permissions` - Menyimpan semua permission
- `role_permissions` - Pivot table untuk relasi role dan permission

### 2. **Models**
- `PermissionModel` - Manage permissions
- `RolePermissionModel` - Manage role-permission relations

### 3. **Controllers**
- `RoleManagement` - Ditambahkan method untuk manage permissions per role
- `PermissionManagement` - CRUD untuk permissions

### 4. **Views**
- `/roles` - List roles dengan button untuk manage permissions
- `/roles/permissions/{id}` - UI untuk assign permissions ke role
- `/permissions` - List dan manage permissions
- `/permissions/create` - Form create permission
- `/permissions/edit/{id}` - Form edit permission

### 5. **Helper Functions**
Helper `permission_helper.php` dengan fungsi:
- `hasPermission($permissionName)` - Cek apakah user punya permission
- `hasAnyPermission($permissions)` - Cek apakah user punya salah satu permission
- `hasAllPermissions($permissions)` - Cek apakah user punya semua permissions
- `getUserPermissions()` - Get all permissions untuk user
- `canAccess($permissionName)` - Alias untuk hasPermission

### 6. **Filter**
- `PermissionFilter` - Filter untuk cek permission di routing

---

## 🚀 Cara Setup

### Step 1: Jalankan SQL Migration

Buka **phpMyAdmin** atau database tool Anda, pilih database `erp`, lalu jalankan SQL berikut:

```sql
-- Create permissions table
CREATE TABLE IF NOT EXISTS `permissions` (
  `id` INT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL COMMENT 'Nama permission',
  `display_name` VARCHAR(100) NOT NULL COMMENT 'Display name',
  `description` TEXT NULL,
  `category` VARCHAR(50) NULL COMMENT 'Kategori',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create role_permissions table
CREATE TABLE IF NOT EXISTS `role_permissions` (
  `id` INT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_id` INT(20) UNSIGNED NOT NULL,
  `permission_id` INT(20) UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `role_permission_unique` (`role_id`, `permission_id`),
  CONSTRAINT `role_permissions_role_fk` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_permissions_permission_fk` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### Step 2: Seed Default Permissions

Jalankan SQL ini untuk insert default permissions:

```sql
INSERT INTO `permissions` (`name`, `display_name`, `description`, `category`, `created_at`) VALUES
-- User Management
('view_users', 'Lihat Daftar User', 'Dapat melihat daftar user', 'User Management', NOW()),
('create_user', 'Buat User Baru', 'Dapat membuat user baru', 'User Management', NOW()),
('edit_user', 'Edit User', 'Dapat mengedit data user', 'User Management', NOW()),
('delete_user', 'Hapus User', 'Dapat menghapus user', 'User Management', NOW()),

-- Role & Permission Management
('manage_roles', 'Kelola Role', 'Dapat mengelola role dan permission', 'Role Management', NOW()),
('manage_permissions', 'Kelola Permission', 'Dapat mengelola permission', 'Role Management', NOW()),

-- Inventarisasi - Barang
('view_barang', 'Lihat Barang', 'Dapat melihat daftar barang', 'Inventarisasi', NOW()),
('create_barang', 'Buat Barang', 'Dapat membuat barang baru', 'Inventarisasi', NOW()),
('edit_barang', 'Edit Barang', 'Dapat mengedit data barang', 'Inventarisasi', NOW()),
('delete_barang', 'Hapus Barang', 'Dapat menghapus barang', 'Inventarisasi', NOW()),

-- Inventarisasi - Pembelian
('view_pembelian', 'Lihat Pembelian', 'Dapat melihat data pembelian', 'Inventarisasi', NOW()),
('create_pembelian', 'Input Pembelian', 'Dapat menginput pembelian baru', 'Inventarisasi', NOW()),
('approve_pembelian', 'Approve Pembelian', 'Dapat approve pembelian', 'Inventarisasi', NOW()),
('delete_pembelian', 'Hapus Pembelian', 'Dapat menghapus pembelian', 'Inventarisasi', NOW()),

-- Inventarisasi - Penjualan
('view_penjualan', 'Lihat Penjualan', 'Dapat melihat data penjualan', 'Inventarisasi', NOW()),
('create_penjualan', 'Input Penjualan', 'Dapat menginput penjualan baru', 'Inventarisasi', NOW()),
('approve_penjualan', 'Approve Penjualan', 'Dapat approve/verifikasi penjualan', 'Inventarisasi', NOW()),
('delete_penjualan', 'Hapus Penjualan', 'Dapat menghapus penjualan', 'Inventarisasi', NOW()),

-- Inventarisasi - Stok Opname
('view_opname', 'Lihat Stok Opname', 'Dapat melihat stok opname', 'Inventarisasi', NOW()),
('create_opname', 'Buat Stok Opname', 'Dapat membuat stok opname', 'Inventarisasi', NOW()),
('input_opname', 'Input Data Opname', 'Dapat menginput data stok opname', 'Inventarisasi', NOW()),
('approve_opname', 'Approve Stok Opname', 'Dapat approve stok opname', 'Inventarisasi', NOW()),

-- Inventarisasi - Retur
('view_retur', 'Lihat Retur', 'Dapat melihat data retur', 'Inventarisasi', NOW()),
('create_retur', 'Buat Retur', 'Dapat membuat retur', 'Inventarisasi', NOW()),
('approve_retur', 'Approve Retur', 'Dapat approve retur', 'Inventarisasi', NOW()),

-- Inventarisasi - Transfer
('view_transfer', 'Lihat Transfer', 'Dapat melihat transfer barang', 'Inventarisasi', NOW()),
('create_transfer', 'Buat Transfer', 'Dapat membuat transfer barang', 'Inventarisasi', NOW()),
('approve_transfer', 'Approve Transfer', 'Dapat approve transfer barang', 'Inventarisasi', NOW()),

-- Laporan
('view_laporan', 'Lihat Laporan', 'Dapat melihat semua laporan', 'Laporan', NOW()),
('export_laporan', 'Export Laporan', 'Dapat export laporan', 'Laporan', NOW()),

-- Keuangan
('view_keuangan', 'Lihat Keuangan', 'Dapat melihat data keuangan', 'Keuangan', NOW()),
('input_keuangan', 'Input Keuangan', 'Dapat menginput data keuangan', 'Keuangan', NOW()),
('approve_keuangan', 'Approve Laporan Keuangan', 'Dapat approve laporan keuangan', 'Keuangan', NOW()),

-- Produksi
('view_produksi', 'Lihat Produksi', 'Dapat melihat data produksi', 'Produksi', NOW()),
('create_produksi', 'Buat Produksi', 'Dapat membuat order produksi', 'Produksi', NOW()),
('manage_bahan_baku', 'Kelola Bahan Baku', 'Dapat mengelola bahan baku', 'Produksi', NOW()),
('manage_resep', 'Kelola Resep', 'Dapat mengelola resep produksi', 'Produksi', NOW()),

-- Settings
('manage_cabang', 'Kelola Cabang', 'Dapat mengelola cabang/toko', 'Pengaturan', NOW()),
('manage_plant', 'Kelola Plant', 'Dapat mengelola plant produksi', 'Pengaturan', NOW()),
('view_activity_logs', 'Lihat Activity Logs', 'Dapat melihat activity logs', 'Pengaturan', NOW());
```

---

## 🎯 Cara Menggunakan

### 1. **Manage Permissions**
- Buka menu **Pengaturan > Manajemen Permission**
- Tambah, edit, atau hapus permission sesuai kebutuhan

### 2. **Assign Permissions ke Role**
- Buka menu **Pengaturan > Manajemen Role**
- Klik tombol **Key (🔑)** pada role yang ingin diatur
- Centang permissions yang ingin diberikan
- Klik **Simpan**

### 3. **Cek Permission di Controller**
```php
// Di dalam method controller
if (!hasPermission('delete_user')) {
    session()->setFlashdata('swal', [
        'icon' => 'error',
        'title' => 'Akses Ditolak'
    ]);
    return redirect()->back();
}
```

### 4. **Cek Permission di View**
```php
<?php if(hasPermission('delete_user')): ?>
    <button class="btn btn-danger">Hapus</button>
<?php endif; ?>
```

### 5. **Gunakan Filter di Routing**
```php
// Di Routes.php
$routes->get('delete/(:num)', 'Controller::delete/$1', ['filter' => 'permission:delete_user']);
```

---

## ⚙️ Menu Navigasi

Sudah ditambahkan di menu **Pengaturan**:
- ✅ Manajemen Role (dengan button manage permissions)
- ✅ Manajemen Permission

---

## 🔐 Catatan Penting

1. **Admin & Owner** selalu bypass permission check (punya akses penuh)
2. Permission check hanya berlaku untuk role lain (manager, staff, gudang, dll)
3. Helper `permission_helper` otomatis loaded di BaseController
4. Foreign keys sudah diatur CASCADE, jadi kalau role/permission dihapus, relasi otomatis terhapus

---

## 📝 Contoh Use Case

**Scenario**: Role "Staff Gudang" hanya boleh lihat dan input data, tidak boleh approve/delete

1. Buat role "staff_gudang"
2. Assign permissions:
   - ✅ view_barang
   - ✅ view_pembelian
   - ✅ create_pembelian
   - ✅ view_penjualan
   - ✅ create_penjualan
   - ❌ approve_pembelian
   - ❌ delete_pembelian
   - ❌ approve_penjualan
3. Di controller, cek permission sebelum action:
```php
// Hanya admin/owner atau yang punya permission approve_pembelian yang bisa approve
if (!hasPermission('approve_pembelian')) {
    return redirect()->back()->with('error', 'Tidak punya akses');
}
```

---

## 🎉 Done!

Sistem Permission Management sudah siap digunakan! 🚀
