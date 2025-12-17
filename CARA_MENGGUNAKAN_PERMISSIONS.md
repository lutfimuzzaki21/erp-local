# 🔐 Cara Menggunakan Permission Management System

## 📋 Langkah-Langkah Setup

### ✅ Step 1: Pastikan Data Sudah Ada
- [x] Tabel `permissions` dan `role_permissions` sudah dibuat
- [x] 42 permissions sudah di-insert
- [x] Menu sudah tersedia di **Pengaturan**

---

### 🎯 Step 2: Assign Permissions ke Role

1. **Login** sebagai admin/owner
2. Buka menu **Pengaturan > Manajemen Role**
3. Klik tombol **🔑 (Key icon)** pada role yang ingin diatur
4. **Centang** permissions yang ingin diberikan
5. Klik **Simpan Permission**

#### Contoh Skenario:

**Role: Manager**
- ✅ view_users (bisa lihat user)
- ✅ view_barang (bisa lihat barang)
- ✅ create_barang (bisa buat barang)
- ✅ edit_barang (bisa edit barang)
- ❌ delete_barang (TIDAK bisa hapus barang)
- ✅ view_pembelian
- ✅ approve_pembelian (bisa approve pembelian)
- ✅ view_laporan
- ✅ export_laporan

**Role: Staff Gudang**
- ✅ view_barang
- ✅ view_pembelian
- ✅ create_pembelian (input pembelian)
- ❌ approve_pembelian (TIDAK bisa approve)
- ❌ delete_pembelian (TIDAK bisa hapus)
- ✅ view_penjualan
- ✅ create_penjualan (input penjualan)
- ❌ approve_penjualan (TIDAK bisa approve)

---

### 💻 Step 3: Implementasi di Controller (Sudah Contoh)

Saya sudah menambahkan permission check di **UserManagement** controller sebagai contoh:

```php
public function index()
{
    // Check permission
    if (!hasPermission('view_users')) {
        session()->setFlashdata('swal', [
            'icon'=>'error',
            'title'=>'Akses Ditolak',
            'text'=>'Anda tidak memiliki akses untuk melihat user.'
        ]);
        return redirect()->to('/');
    }
    
    // ... kode lainnya
}
```

**File yang sudah diupdate:**
- ✅ `app/Controllers/UserManagement.php` - Semua method sudah ada permission check
- ✅ `app/Views/users/index.php` - Button hide/show berdasarkan permission

---

### 🔨 Step 4: Implementasi di Controller Lain

Untuk menerapkan ke controller lain, gunakan pola yang sama:

#### **A. Di Controller** - Check Permission

```php
// Di awal method
if (!hasPermission('nama_permission')) {
    session()->setFlashdata('swal', [
        'icon'=>'error',
        'title'=>'Akses Ditolak',
        'text'=>'Anda tidak memiliki akses.'
    ]);
    return redirect()->back();
}
```

#### **B. Di View** - Hide/Show Button

```php
<?php if(hasPermission('create_barang')): ?>
    <a href="/inventarisasi/barang/create" class="btn btn-primary">
        <i class="bi bi-plus"></i> Tambah Barang
    </a>
<?php endif; ?>

<?php if(hasPermission('delete_barang')): ?>
    <button class="btn btn-danger">Hapus</button>
<?php endif; ?>
```

---

### 📝 Mapping Permission ke Controller

Berikut daftar permission yang perlu diterapkan:

#### **User Management**
| Permission | Controller | Method |
|------------|------------|--------|
| `view_users` | UserManagement | index() |
| `create_user` | UserManagement | create(), store() |
| `edit_user` | UserManagement | edit(), update() |
| `delete_user` | UserManagement | delete() |

#### **Inventarisasi - Barang**
| Permission | Controller | Method |
|------------|------------|--------|
| `view_barang` | Inventarisasi\Barang | index() |
| `create_barang` | Inventarisasi\Barang | create(), store*() |
| `edit_barang` | Inventarisasi\Barang | edit(), update() |
| `delete_barang` | Inventarisasi\Barang | delete() |

#### **Inventarisasi - Pembelian**
| Permission | Controller | Method |
|------------|------------|--------|
| `view_pembelian` | Inventarisasi\Pembelian | index(), detail() |
| `create_pembelian` | Inventarisasi\Pembelian | simpan() |
| `approve_pembelian` | Inventarisasi\Pembelian | verifikasi(), verifikasiBulk() |
| `delete_pembelian` | Inventarisasi\Pembelian | delete() |

#### **Inventarisasi - Penjualan**
| Permission | Controller | Method |
|------------|------------|--------|
| `view_penjualan` | Inventarisasi\Penjualan | index() |
| `create_penjualan` | Inventarisasi\Penjualan | inputManual(), simpan() |
| `approve_penjualan` | Inventarisasi\Penjualan | verifikasi(), bulkVerifikasi() |
| `delete_penjualan` | Inventarisasi\Penjualan | hapusRiwayat() |

#### **Stok Opname**
| Permission | Controller | Method |
|------------|------------|--------|
| `view_opname` | Inventarisasi\StokOpnameController | index(), show() |
| `create_opname` | Inventarisasi\StokOpnameController | create(), store() |
| `input_opname` | Inventarisasi\StokOpnameController | inputForm(), submitInput() |
| `approve_opname` | Inventarisasi\StokOpnameController | approve() |

#### **Dan seterusnya...**

---

### ⚠️ Catatan Penting

1. **Admin & Owner BYPASS semua permission** - Mereka selalu punya akses penuh
2. **Helper sudah auto-load** di BaseController
3. **Permission check berlaku** untuk role lain: manager, staff, gudang, dll
4. **Jangan lupa assign permission** ke role sebelum testing

---

### 🧪 Cara Testing

1. **Buat user test** dengan role "manager" atau "staff"
2. **Assign permission** terbatas ke role tersebut (misalnya hanya view, tanpa delete)
3. **Login** dengan user tersebut
4. **Coba akses menu** yang tidak punya permission → Harus muncul "Akses Ditolak"
5. **Coba akses menu** yang punya permission → Harus berhasil

#### Contoh Test Case:

**User: staff_gudang (role: staff)**
**Permission:**
- ✅ view_barang
- ✅ create_barang
- ❌ delete_barang

**Test:**
1. Akses `/inventarisasi/barang` → ✅ **Berhasil** (ada permission view_barang)
2. Klik "Tambah Barang" → ✅ **Berhasil** (ada permission create_barang)
3. Klik tombol "Hapus" → ❌ **Button tidak muncul** (tidak ada permission delete_barang)
4. Akses langsung `/inventarisasi/barang/delete/1` → ❌ **Redirect dengan error** "Akses Ditolak"

---

### 🚀 Next Steps

Untuk implementasi lengkap ke seluruh controller:

1. **Identifikasi controller** yang perlu diproteksi
2. **Tambahkan permission check** di awal setiap method
3. **Update view** untuk hide/show button
4. **Test** dengan user berbeda role

---

### 📞 Butuh Bantuan?

Jika ada controller yang ingin ditambahkan permission check, beritahu saya dan saya akan bantu implementasinya!

**Contoh:**
- "Tambahkan permission check di Pembelian controller"
- "Tambahkan permission check di Penjualan controller"
- "Hide button approve jika tidak punya permission"

---

## ✅ Summary

1. ✅ **SQL permissions sudah di-insert**
2. ✅ **Menu sudah tersedia**
3. ✅ **Helper function sudah ready**
4. ✅ **Contoh implementasi di UserManagement sudah ada**
5. ⏳ **Tinggal assign permission ke role** (melalui UI)
6. ⏳ **Tinggal implementasi di controller lain** (sesuai kebutuhan)

**Permission system SUDAH AKTIF dan SIAP DIGUNAKAN!** 🎉
