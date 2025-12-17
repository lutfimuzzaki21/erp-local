# 🔐 Permission System - Quick Reference Guide

## 📖 Cara Menggunakan Permission System

### 1️⃣ Melihat Status Permission
**URL:** `/test-permissions`

Halaman ini akan menampilkan:
- ✅ Session user saat ini
- ✅ Permission yang dimiliki
- ✅ Status database
- ✅ Helper function test

---

### 2️⃣ Mengelola Permission untuk Role

#### Via UI (Recommended):
1. Login sebagai **admin** atau **owner**
2. Buka menu **Pengaturan → Manajemen Role**
3. Klik tombol **🔑** di role yang ingin diatur
4. Centang/uncentang permission yang diinginkan
5. Klik **Simpan Permission**
6. User dengan role tersebut **HARUS LOGOUT dan LOGIN ulang**

#### Via Database:
```sql
-- Assign permission ke role
INSERT INTO role_permissions (role_id, permission_id, created_at) 
VALUES (3, 1, NOW());

-- Remove permission dari role
DELETE FROM role_permissions 
WHERE role_id = 3 AND permission_id = 1;

-- Lihat permission yang sudah di-assign
SELECT r.name as role_name, p.display_name, p.name as permission_code
FROM role_permissions rp
JOIN roles r ON r.id = rp.role_id
JOIN permissions p ON p.id = rp.permission_id
WHERE r.id = 3;
```

---

### 3️⃣ Menambah Permission Check di Controller

```php
<?php
namespace App\Controllers;

class ContohController extends BaseController
{
    public function index()
    {
        // Check single permission
        if (!hasPermission('view_barang')) {
            session()->setFlashdata('swal', [
                'icon' => 'error',
                'title' => 'Akses Ditolak',
                'text' => 'Anda tidak memiliki akses untuk melihat barang.'
            ]);
            return redirect()->to('/');
        }
        
        // Your code here...
    }
    
    public function create()
    {
        // Check any permission
        if (!hasAnyPermission(['create_barang', 'edit_barang'])) {
            return redirect()->back()->with('error', 'Akses ditolak');
        }
        
        // Your code here...
    }
    
    public function special()
    {
        // Check all permissions required
        if (!hasAllPermissions(['view_barang', 'edit_barang', 'delete_barang'])) {
            return redirect()->back()->with('error', 'Akses tidak lengkap');
        }
        
        // Your code here...
    }
}
```

---

### 4️⃣ Menambah Permission Check di View

```php
<!-- Di view blade/php -->
<?php if (hasPermission('create_barang')): ?>
    <a href="/barang/create" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Barang
    </a>
<?php endif; ?>

<!-- Untuk multiple permissions -->
<?php if (hasAnyPermission(['edit_barang', 'delete_barang'])): ?>
    <div class="action-buttons">
        <?php if (hasPermission('edit_barang')): ?>
            <a href="/barang/edit/<?= $id ?>" class="btn btn-warning">Edit</a>
        <?php endif; ?>
        
        <?php if (hasPermission('delete_barang')): ?>
            <a href="/barang/delete/<?= $id ?>" class="btn btn-danger">Hapus</a>
        <?php endif; ?>
    </div>
<?php endif; ?>
```

---

### 5️⃣ Membuat Permission Baru

#### Via UI:
1. Login sebagai admin
2. Buka **Pengaturan → Manajemen Permission**
3. Klik **Tambah Permission**
4. Isi form:
   - **Name:** `nama_permission` (lowercase, underscore)
   - **Display Name:** Label yang user-friendly
   - **Category:** Kelompok permission
   - **Description:** Penjelasan (optional)
5. Simpan

#### Via Database:
```sql
INSERT INTO permissions (name, display_name, category, description, created_at) VALUES
('view_laporan', 'Lihat Laporan', 'Laporan', 'Akses untuk melihat laporan', NOW()),
('export_laporan', 'Export Laporan', 'Laporan', 'Akses untuk export laporan ke Excel/PDF', NOW());
```

---

## 🎯 Helper Functions Available

### 1. hasPermission($permissionName)
Check single permission
```php
if (hasPermission('view_users')) {
    // User punya permission
}
```

### 2. hasAnyPermission($permissions)
Check if user has ANY of the permissions
```php
if (hasAnyPermission(['create_user', 'edit_user'])) {
    // User punya salah satu permission
}
```

### 3. hasAllPermissions($permissions)
Check if user has ALL permissions
```php
if (hasAllPermissions(['view_users', 'edit_user', 'delete_user'])) {
    // User punya semua permission
}
```

### 4. getUserPermissions()
Get all permissions for current user
```php
$permissions = getUserPermissions();
// Returns array of permission objects
foreach ($permissions as $perm) {
    echo $perm['display_name'];
}
```

### 5. canAccess($permissionName)
Alias for hasPermission (more readable)
```php
if (canAccess('delete_user')) {
    // Can delete user
}
```

---

## 🔄 Workflow Typical Use Case

### Skenario: Tambah Fitur Export Laporan dengan Permission Check

#### Step 1: Buat Permission Baru
```sql
INSERT INTO permissions (name, display_name, category, description, created_at) VALUES
('export_laporan_keuangan', 'Export Laporan Keuangan', 'Laporan', 'Export laporan ke Excel/PDF', NOW());
```

#### Step 2: Assign ke Role yang Sesuai
```php
// Via UI: Pengaturan → Manajemen Role → Owner → 🔑 → Centang "Export Laporan Keuangan"
```

#### Step 3: Tambah Check di Controller
```php
public function export()
{
    if (!hasPermission('export_laporan_keuangan')) {
        session()->setFlashdata('swal', [
            'icon' => 'error',
            'title' => 'Akses Ditolak',
            'text' => 'Anda tidak memiliki akses untuk export laporan.'
        ]);
        return redirect()->back();
    }
    
    // Export logic here...
}
```

#### Step 4: Sembunyikan Button di View
```php
<?php if (hasPermission('export_laporan_keuangan')): ?>
    <a href="/laporan/export" class="btn btn-success">
        <i class="fas fa-file-excel"></i> Export Excel
    </a>
<?php endif; ?>
```

#### Step 5: User Logout/Login untuk Apply Permission

---

## ⚠️ Important Notes

### Admin & Owner Bypass
```php
// Role 'admin' dan 'owner' SELALU punya akses penuh
// Tidak perlu assign permission di database
if (in_array(strtolower($role), ['admin', 'owner'])) {
    return true; // Always granted
}
```

### Session Refresh Required
**Setelah assign/remove permission:**
- User **HARUS LOGOUT dan LOGIN ulang**
- Permission tersimpan di session saat login
- Tanpa logout/login, perubahan tidak akan terlihat

### Permission Naming Convention
- Lowercase only
- Use underscore for spaces
- Format: `{action}_{resource}`
- Examples:
  - ✅ `view_users`
  - ✅ `create_barang`
  - ✅ `export_laporan_keuangan`
  - ❌ `ViewUsers` (CamelCase not recommended)
  - ❌ `create-barang` (hyphens not recommended)

---

## 🐛 Troubleshooting

### Problem: Permission tidak bekerja
**Solution:**
1. Cek helper loaded: Buka `/test-permissions`
2. Cek role_id di session: Pastikan ada di session
3. Logout dan login ulang
4. Cek database: `SELECT * FROM role_permissions WHERE role_id = ?`

### Problem: Admin ditolak aksesnya
**Solution:**
1. Cek role name di database: Harus persis `admin` atau `owner` (lowercase)
2. Jika role adalah `Admin` atau `ADMIN`, ubah di database atau di helper

### Problem: Setelah assign permission masih ditolak
**Solution:**
- **LOGOUT dan LOGIN ulang!** (Ini yang paling sering lupa)
- Session perlu di-refresh untuk load permission baru

### Problem: Helper function not found
**Solution:**
1. Cek `app/Config/Autoload.php`: Pastikan `public $helpers = ['permission'];`
2. Clear cache: `php spark cache:clear`
3. Restart web server jika perlu

---

## 📊 Permission List Tersedia

Jalankan query ini untuk melihat semua permission:
```sql
SELECT category, COUNT(*) as jumlah 
FROM permissions 
GROUP BY category 
ORDER BY category;
```

Atau buka: **Pengaturan → Manajemen Permission**

---

## 💡 Tips & Best Practices

1. **Granular Permissions**: Buat permission yang spesifik
   - ✅ `view_users`, `create_user`, `edit_user`, `delete_user`
   - ❌ `manage_users` (terlalu general)

2. **Logical Grouping**: Group permission by category
   - User Management
   - Role Management
   - Barang
   - Laporan
   - dst.

3. **Check at Controller Level**: Jangan hanya di view
   - View: Hide/show UI elements
   - Controller: Actual access control

4. **Descriptive Display Names**: User-friendly labels
   - ✅ "Lihat Daftar User"
   - ❌ "view_users"

5. **Document Custom Permissions**: Jika buat permission baru, document untuk team

---

**Happy Coding with Permission System!** 🚀
