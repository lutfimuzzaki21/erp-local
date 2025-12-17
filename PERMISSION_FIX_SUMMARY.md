# Permission System - Perbaikan dan Implementasi

## Tanggal: 14 November 2025

## Masalah yang Ditemukan
1. **Helper tidak ter-autoload** - `permission_helper.php` tidak di-load otomatis
2. **Session access tidak konsisten** - Menggunakan `session('user')` yang tidak reliable
3. **Permission checks tidak ada di semua method** - Beberapa controller method tidak memiliki permission check

## Perbaikan yang Dilakukan

### 1. Autoload Helper (CRITICAL FIX)
**File:** `app/Config/Autoload.php`
```php
public $helpers = ['permission'];
```
✅ Helper sekarang otomatis ter-load di seluruh aplikasi

### 2. Perbaikan Session Access
**File:** `app/Helpers/permission_helper.php`

**Sebelum:**
```php
$user = session('user');
```

**Sesudah:**
```php
$session = session();
$user = $session->get('user');

if (!$user || !is_array($user)) {
    return false;
}
```
✅ Session diakses dengan cara yang lebih reliable dan aman

### 3. Menghapus Hardcoded Role Filters
**File:** `app/Config/Routes.php`

Menghapus semua `['filter' => 'role:admin,owner']` dari:
- ReturController (approve/reject)
- ReturSupplier (approve/reject)
- Keuangan (verifikasi)
- Produksi\PembelianBahanBaku (delete)
- UserManagement (semua routes)
- RoleManagement (semua routes + permission management)
- PermissionManagement (semua routes)

✅ Access control sekarang sepenuhnya database-driven

### 4. Menambahkan Permission Checks di Controllers

#### UserManagement.php
- ✅ `index()` - check `view_users`
- ✅ `create()` - check `create_user`
- ✅ `store()` - check `create_user`
- ✅ `edit($id)` - check `edit_user`
- ✅ `update($id)` - check `edit_user`
- ✅ `delete($id)` - check `delete_user`

#### RoleManagement.php
- ✅ `index()` - check `view_roles`
- ✅ `create()` - check `create_role`
- ✅ `store()` - check `create_role`
- ✅ `edit($id)` - check `edit_role`
- ✅ `update($id)` - check `edit_role`
- ✅ `delete($id)` - check `delete_role`
- ✅ `permissions($roleId)` - check `manage_permissions`
- ✅ `updatePermissions($roleId)` - check `manage_permissions`

#### PermissionManagement.php
- ✅ `index()` - check `view_permissions`
- ✅ `create()` - check `create_permission`
- ✅ `store()` - check `create_permission`
- ✅ `edit($id)` - check `edit_permission`
- ✅ `update($id)` - check `edit_permission`
- ✅ `delete($id)` - check `delete_permission`

## Cara Kerja Permission System

### 1. Admin/Owner Bypass
Role `admin` dan `owner` **SELALU** punya akses penuh ke semua fitur (bypass permission check)

### 2. Role Lain
Role selain admin/owner akan dicek permissionnya di database melalui tabel `role_permissions`

### 3. Helper Functions
```php
// Check single permission
if (hasPermission('view_users')) {
    // user punya akses
}

// Check any permission
if (hasAnyPermission(['create_user', 'edit_user'])) {
    // user punya salah satu permission
}

// Check all permissions
if (hasAllPermissions(['view_users', 'edit_user'])) {
    // user punya semua permission
}

// Get all user permissions
$permissions = getUserPermissions();
```

## Testing Checklist

### Untuk Admin/Owner:
- ✅ Harus bisa akses semua fitur tanpa batasan
- ✅ Tidak perlu assign permission

### Untuk Role Lain:
1. Login sebagai user dengan role non-admin
2. Coba akses `/users` → harus ditolak jika tidak punya `view_users` permission
3. Assign permission `view_users` ke role tersebut
4. **LOGOUT dan LOGIN lagi** (penting untuk refresh session)
5. Coba akses `/users` → harus berhasil
6. Coba klik "Tambah User" → harus ditolak jika tidak punya `create_user`
7. Dst...

## Permissions yang Tersedia

### User Management (6)
- `view_users` - Melihat daftar user
- `create_user` - Membuat user baru
- `edit_user` - Mengedit user
- `delete_user` - Menghapus user

### Role Management (7)
- `view_roles` - Melihat daftar role
- `create_role` - Membuat role baru
- `edit_role` - Mengedit role
- `delete_role` - Menghapus role
- `manage_permissions` - Mengelola permission untuk role

### Permission Management (6)
- `view_permissions` - Melihat daftar permission
- `create_permission` - Membuat permission baru
- `edit_permission` - Mengedit permission
- `delete_permission` - Menghapus permission

### ... dan 29 permission lainnya untuk modul lain

## Troubleshooting

### Permission tidak bekerja?
1. **Cek helper sudah autoload** - Lihat `app/Config/Autoload.php`
2. **Logout dan login ulang** - Session perlu refresh untuk mendapat role_id
3. **Cek role_id di session** - Pastikan Auth::attempt() menyimpan role_id
4. **Cek database** - Pastikan permission sudah di-assign ke role
5. **Cek log** - Lihat `writable/logs/log-*.log` untuk error

### Akses ditolak untuk admin?
- Pastikan role di database persis "admin" atau "owner" (lowercase)
- Jika role "Admin" atau "ADMIN", ubah di helper atau database

### Permission tidak muncul?
- Jalankan SQL: `SELECT COUNT(*) FROM permissions;` → harus 42
- Jika 0, jalankan file `sql/reset_and_insert_permissions.sql`

## File Penting

1. **app/Config/Autoload.php** - Autoload helper
2. **app/Helpers/permission_helper.php** - Helper functions
3. **app/Controllers/Auth.php** - Session dengan role_id
4. **app/Models/RolePermissionModel.php** - Query permissions
5. **app/Config/Routes.php** - Tidak ada hardcoded filters
6. **sql/reset_and_insert_permissions.sql** - Seed permissions

## Next Steps

Jika ada modul lain yang perlu permission check:
1. Buat permission baru di database
2. Tambahkan check di controller: `if (!hasPermission('nama_permission')) { ... }`
3. Assign permission ke role yang sesuai
4. User logout/login untuk refresh session
