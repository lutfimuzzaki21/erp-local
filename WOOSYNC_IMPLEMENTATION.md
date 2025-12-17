# Implementasi Sinkronisasi WooCommerce dengan Test Mode

## 📋 Apa yang Sudah Dibuat?

### 1. **Database Tables**
- `sync_settings` - Menyimpan konfigurasi fitur sync (webhook/cron)
- `sync_logs` - Log semua aktivitas sinkronisasi

**File SQL:**
- `sql/create_sync_settings.sql` - Buat tabel
- `sql/add_sync_permission.sql` - Tambah permission

### 2. **Models**
- `SyncSettingModel` - Manage setting sync
- `SyncLogModel` - Manage log aktivitas

### 3. **Controller**
- `WooSyncController` - Handle semua operasi sync
  - `index()` - Halaman setting
  - `testConnection()` - Test API connection
  - `testFetchOrders()` - Test ambil data (dry run)
  - `markTestPassed()` - Tandai test berhasil
  - `toggleFeature()` - Aktifkan/nonaktifkan fitur
  - `logs()` - Lihat log aktivitas

### 4. **Views**
- `inventarisasi/woo_sync/index.php` - Halaman setting dengan 4 steps

### 5. **Routes**
```
/inventarisasi/woo-sync
/inventarisasi/woo-sync/test-connection
/inventarisasi/woo-sync/test-fetch
/inventarisasi/woo-sync/mark-test-passed
/inventarisasi/woo-sync/toggle-feature
/inventarisasi/woo-sync/logs
```

### 6. **Permission**
- `manage_sync` - Kelola sinkronisasi (admin & owner only)

---

## 🚀 Cara Install

### Step 1: Jalankan SQL
```bash
# Di DBeaver atau MySQL client
mysql -h 72.61.208.200 -P 3399 -u root -p erp < sql/create_sync_settings.sql
mysql -h 72.61.208.200 -P 3399 -u root -p erp < sql/add_sync_permission.sql
```

### Step 2: Install WooCommerce PHP Library
```bash
cd /var/feddico/casandra_online/public_html/erp
composer require automattic/woocommerce
```

### Step 3: Setup Environment Variables
Edit file `.env` (bukan `env`):
```env
WOO_URL=https://casandraonline.com
WOO_CONSUMER_KEY=ck_xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
WOO_CONSUMER_SECRET=cs_xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
```

**Cara dapat Consumer Key & Secret:**
1. Login ke WordPress Admin
2. WooCommerce → Settings → Advanced → REST API
3. Klik "Add Key"
4. Description: "ERP Sync"
5. User: pilih admin user
6. Permissions: **Read/Write**
7. Generate API Key
8. Copy Key & Secret ke `.env`

### Step 4: Test Akses
Buka browser: `https://erp.casandraonline.com/inventarisasi/woo-sync`

---

## 🧪 Cara Menggunakan (Test Mode)

### Step 1: Test Connection
1. Klik tombol **"Test Connection"**
2. Pastikan muncul ✅ dan info WooCommerce version

### Step 2: Test Data (Dry Run)
1. Pilih tanggal (misal: hari ini)
2. Klik **"Test Ambil Data"**
3. Review tabel preview:
   - Lihat order yang akan masuk
   - Perhatikan warnings (SKU tidak ditemukan, stok kurang, dll)

### Step 3: Review & Confirm
1. Cek semua data di tabel
2. Baca warnings jika ada
3. Centang ☑️ "Saya sudah review data dan semuanya benar"
4. Klik **"Tandai Test Berhasil"**

### Step 4: Aktifkan Fitur
Setelah test berhasil, toggle akan aktif:
- **Webhook Real-time**: ON/OFF
- **Cron Job Backup**: ON/OFF

---

## ⚙️ Alur Kerja

### Webhook (Real-time)
```
Order WooCommerce → Webhook endpoint → Validasi → Insert penjualan (pending) → Log
```

### Cron Job (Backup)
```
Setiap 30 menit → Fetch orders yang miss → Validasi → Insert/Update → Log
```

### Auto-Verify (Jam 22:00)
```
Cron setiap 22:00 → Ambil semua penjualan pending hari ini → Verify → Kurangi stok
```

---

## 📊 Monitoring

### Dashboard Sync
- Total sync hari ini
- Success/Failed/Warning count
- Recent logs (20 terakhir)

### View Logs
`/inventarisasi/woo-sync/logs`
- Filter by type, status, tanggal
- Detail setiap sync activity

---

## 🔐 Security & Validation

### Pre-Activation Checks
✅ Test connection harus berhasil
✅ Test data harus berhasil
✅ User harus confirm review
✅ Hanya admin/owner yang bisa aktifkan

### Data Validation
- SKU harus ada di database
- Stok harus cukup (untuk completed orders)
- Customer info tidak boleh kosong
- Duplicate detection by WooCommerce order_id

---

## 🐛 Troubleshooting

### Error: "Connection failed"
- Cek `WOO_URL`, `WOO_CONSUMER_KEY`, `WOO_CONSUMER_SECRET` di `.env`
- Pastikan WooCommerce REST API enabled
- Cek firewall/network

### Error: "SKU tidak ditemukan"
- Sync master data barang dulu
- Pastikan SKU di WooCommerce sama dengan ERP

### Error: "Stok tidak cukup"
- Cek stok barang di ERP
- Order akan tetap masuk tapi warning dicatat

---

## 📝 Next Steps (Belum Implementasi)

1. **Webhook Handler** - Terima request dari WooCommerce
2. **Cron Command** - Script untuk backup sync
3. **Auto-Verify Command** - Script jam 22:00
4. **Handle Cancellation** - Update status + restore stok
5. **Handle Refund** - Buat retur otomatis

---

## 💡 Tips

1. **Test dulu dengan 1 tanggal** yang punya sedikit order
2. **Review warnings** sebelum aktivasi
3. **Monitor logs** setelah aktivasi
4. **Backup database** sebelum aktivasi pertama kali

---

## 🎯 Status Implementasi

- [x] Database schema
- [x] Models
- [x] Controller (test mode)
- [x] Views (UI test mode)
- [x] Routes
- [x] Permission
- [ ] Webhook handler (incoming)
- [ ] Cron command
- [ ] Auto-verify command
- [ ] Cancellation handler
- [ ] Refund handler

**Status: Phase 1 (Test Mode) - COMPLETE ✅**
**Next: Phase 2 (Webhook & Cron Implementation)**
