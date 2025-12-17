# Update Auto-Verify Feature - 9 Des 2025

## 🎯 Perubahan

### **Fitur Auto-Verify yang Bisa Di-setting**

Sebelumnya auto-verify **hardcoded** dan tidak bisa dikontrol. Sekarang:

✅ **Bisa di-setting waktu auto-verify** (default: 22:00)  
✅ **Bisa di-ON/OFF kan** via toggle switch  
✅ **Tersimpan di database** (`sync_settings` table)

---

## 📋 Penjelasan Cron Job

### **Fungsi Cron:**

1. **Backup Sync (woo_cron)**
   - Sync order dari WooCommerce secara berkala
   - Untuk catch missed webhooks
   - Interval bisa diatur: 15, 30, 60, 120 menit

2. **Auto-Verify (woo_auto_verify)** ⭐ **BARU**
   - Verify order pending secara otomatis
   - Potong stok otomatis saat verify
   - Waktu bisa diatur (default: 22:00)
   - Bisa di-ON/OFF kan

---

## 🔧 Cara Kerja Auto-Verify

### **Flow:**

```
Order masuk via Webhook (processing/completed)
  ↓
Masuk ke riwayat_penjualan (verifikasi = 0)
  ↓
Jam 22:00 → Cron Auto-Verify jalan
  ↓
Cek: Auto-Verify AKTIF?
  ├─ TIDAK → Skip
  └─ YA → Lanjut
      ↓
      Ambil semua order pending hari ini
      ↓
      Untuk setiap order:
        1. Update verifikasi = 1
        2. Potong stok barang
        3. Log ke barang_log
      ↓
      Selesai (order sudah masuk laporan penjualan)
```

---

## ⚙️ Setting di UI

### **Lokasi:**
Menu: **Sinkronisasi WooCommerce** → Bagian **Pengaturan Cron Job**

### **Field:**

1. **Jam Auto-Verify & Backup Sync**
   - Input: Time picker (HH:MM)
   - Default: 22:00
   - Fungsi: Jam untuk jalankan auto-verify dan backup sync

2. **Interval Backup Sync**
   - Dropdown: 15, 30, 60, 120 menit
   - Default: 30 menit
   - Fungsi: Seberapa sering cron sync order (backup untuk missed webhooks)

3. **Auto-Verify Order** ⭐ **BARU**
   - Toggle: AKTIF / NONAKTIF
   - Default: NONAKTIF
   - Fungsi: Enable/disable auto-verify order pending

---

## 🗄️ Database

### **Table: `sync_settings`**

Auto-verify disimpan sebagai record baru:

```sql
INSERT INTO sync_settings 
(feature_name, is_active, branch_id, auto_verify_time, test_passed) 
VALUES 
('woo_auto_verify', 0, 1, '22:00:00', 1);
```

**Field:**
- `feature_name` = `woo_auto_verify`
- `is_active` = `1` (aktif) / `0` (nonaktif)
- `auto_verify_time` = Jam verify (format: HH:MM:SS)
- `test_passed` = `1` (tidak perlu test, langsung bisa diaktifkan)

---

## 💻 Command Cron

### **File:** `app/Commands/WooAutoVerify.php`

### **Cara Manual Run (Testing):**
```bash
php spark woo:auto-verify
```

### **Cron Setup di Server:**
```bash
# Auto-verify jam 22:00 setiap hari
0 22 * * * cd /path/to/erp && php spark woo:auto-verify >> /path/to/logs/auto-verify.log 2>&1
```

### **Update Logic:**

**Sebelumnya:**
- Ambil order dari `keranjang_penjualan`
- Insert ke `riwayat_penjualan`
- Potong stok

**Sekarang:**
- Ambil order dari `riwayat_penjualan` yang `verifikasi = 0`
- Update `verifikasi = 1`
- Potong stok
- ✅ **Lebih simple dan sesuai dengan flow webhook baru**

---

## 📊 Monitoring

### **Log Activity:**

Auto-verify akan log ke `sync_logs`:

- **Skipped:** "Auto-verify skipped: fitur tidak aktif"
- **Success:** "Auto-verify completed: X orders verified"
- **Failed:** "Auto-verify failed: [error message]"

### **Cek di UI:**
Menu: **Sinkronisasi WooCommerce** → **Lihat Log**

Filter berdasarkan:
- `sync_type` = `cron`
- `action` = `auto_verify`

---

## ✅ Testing

### **Test 1: Enable/Disable Auto-Verify**

1. Buka **Sinkronisasi WooCommerce**
2. Scroll ke **Pengaturan Cron Job**
3. Toggle **Auto-Verify Order** → AKTIF
4. Set jam: 22:00
5. Klik **Simpan Pengaturan**
6. ✅ Cek database: `sync_settings` → `woo_auto_verify` → `is_active = 1`

### **Test 2: Auto-Verify Manual Run**

1. Buat order test di WooCommerce → masuk ke riwayat (pending)
2. Run command:
   ```bash
   php spark woo:auto-verify
   ```
3. ✅ Cek:
   - Order di riwayat → `verifikasi = 1`
   - Stok barang → berkurang
   - Log di `barang_log` → ada entry baru
   - Log di `sync_logs` → "Auto-verify completed"

### **Test 3: Auto-Verify Disabled**

1. Toggle **Auto-Verify Order** → NONAKTIF
2. Run command:
   ```bash
   php spark woo:auto-verify
   ```
3. ✅ Output: "Auto-verify is inactive. Skipping..."

---

## 🎬 Skenario Lengkap

### **Skenario 1: Auto-Verify AKTIF**

```
09:00 → Order #100 masuk via webhook (status: processing)
        └─ Masuk riwayat_penjualan (verifikasi = 0)

12:00 → Customer bayar → webhook update order (status: completed)
        └─ Update riwayat (tetap verifikasi = 0)

22:00 → Cron auto-verify jalan
        ├─ Cek: Auto-verify AKTIF? ✅ YA
        ├─ Ambil order pending hari ini → Order #100
        ├─ Update verifikasi = 1
        ├─ Potong stok
        └─ Log: "Order #100 verified (Rp 432.000)"

22:01 → Order sudah masuk laporan penjualan ✅
```

### **Skenario 2: Auto-Verify NONAKTIF**

```
09:00 → Order #101 masuk via webhook
        └─ Masuk riwayat_penjualan (verifikasi = 0)

22:00 → Cron auto-verify jalan
        ├─ Cek: Auto-verify AKTIF? ❌ TIDAK
        └─ Skip → Order tetap pending

Admin harus verify manual via menu Penjualan
```

---

## 🔄 Integrasi dengan Webhook

### **Webhook + Auto-Verify:**

1. **Webhook menerima order:**
   - Status `processing` atau `completed` → Masuk riwayat (pending)
   - Order bisa di-update jika statusnya berubah

2. **Auto-verify proses order:**
   - Jam yang ditentukan (default 22:00)
   - Verify semua order pending hari ini
   - Potong stok otomatis

3. **Benefit:**
   - Order masuk **real-time** via webhook
   - Verify **batch** di jam tertentu
   - Tidak perlu verify manual satu-satu

---

## ⚠️ Catatan Penting

1. **Auto-verify hanya untuk order hari ini**
   - Order kemarin yang masih pending → tidak akan di-verify
   - Harus verify manual via menu Penjualan

2. **Cron harus di-setup di server**
   - Command tidak jalan otomatis
   - Perlu setup crontab di server

3. **Setting bisa diubah kapan saja**
   - Ubah jam verify sesuai kebutuhan
   - ON/OFF kapan saja tanpa perlu edit code

---

## 📝 Summary

| Feature | Sebelumnya | Sekarang |
|---------|------------|----------|
| **Auto-verify** | Hardcoded | Bisa di-setting via UI |
| **Waktu verify** | Fixed jam 22:00 | Bisa diubah (input time) |
| **ON/OFF** | Tidak bisa | Toggle switch (bisa) |
| **Source data** | keranjang_penjualan | riwayat_penjualan |
| **Logic** | Insert baru | Update existing |

---

**Update by**: GitHub Copilot  
**Date**: 9 Desember 2025  
**Files Modified**:
- `app/Controllers/Inventarisasi/WooSyncController.php`
- `app/Commands/WooAutoVerify.php`
- `app/Views/inventarisasi/woo_sync/index.php`
