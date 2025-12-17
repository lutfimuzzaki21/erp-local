# Penjelasan Backup Sync & Interval - WooCommerce

## 📋 **Pertanyaan yang Dijawab:**

### **1. Apakah catch missed webhooks dari cron sudah bisa berfungsi?**
✅ **YA, sudah bisa berfungsi** setelah update ini.

### **2. Apa tujuan backup sync?**
Backup sync berfungsi untuk **catch missed webhooks** - yaitu order yang TIDAK masuk via webhook karena berbagai alasan.

### **3. Apa hubungan backup sync dan interval backup sync?**
**Interval backup sync** menentukan **seberapa sering** cron backup sync berjalan untuk cek order baru dari WooCommerce.

---

## 🎯 **Tujuan Backup Sync**

### **Kenapa Perlu Backup Sync?**

Webhook bisa **GAGAL** mengirim data karena:

1. **Server down/maintenance** saat webhook dikirim
2. **Network error** antara WooCommerce dan server Anda
3. **Webhook tidak terpasang dengan benar** di WooCommerce
4. **Overload** - terlalu banyak order sekaligus
5. **Rate limiting** dari server

### **Solusi: Backup Sync**

Cron backup sync akan:
- **Fetch order langsung dari WooCommerce API** setiap interval tertentu
- **Compare dengan database** - cek order mana yang belum masuk
- **Insert order yang missed** (tidak masuk via webhook)
- **Update order yang berubah** (status atau data berubah)

---

## ⏰ **Interval Backup Sync**

### **Apa itu Interval?**

Interval adalah **seberapa sering** cron backup sync berjalan.

### **Pilihan Interval:**

| Interval | Frekuensi | Kapan Cocok? |
|----------|-----------|--------------|
| **15 menit** | 96x/hari | Traffic tinggi, order banyak |
| **30 menit** | 48x/hari | **RECOMMENDED** (balanced) |
| **60 menit** | 24x/hari | Traffic sedang |
| **120 menit** | 12x/hari | Traffic rendah |

### **Contoh:**

**Interval 30 menit:**
```
09:00 → Cron sync
09:30 → Cron sync
10:00 → Cron sync
10:30 → Cron sync
...
```

Setiap 30 menit, cron akan:
1. Fetch order dari WooCommerce
2. Cek order mana yang belum masuk
3. Insert/update order yang missed

---

## 🔄 **Cara Kerja Backup Sync**

### **Flow Lengkap:**

```
1. Cron Berjalan (sesuai interval)
   ↓
2. Fetch Order dari WooCommerce API
   - Tanggal: Hari ini
   - Status: Any (processing, completed, cancelled)
   - Limit: 100 orders
   ↓
3. Loop Setiap Order:
   ↓
4. Cek Order Sudah Ada di Database?
   ├─ TIDAK → Insert Order Baru (missed webhook!)
   └─ SUDAH → Update Order (jika ada perubahan)
   ↓
5. Handle Status:
   - processing/completed → Insert/Update
   - cancelled → Delete (jika masih pending)
   ↓
6. Update last_sync di database
   ↓
7. Log Activity (success/failed)
```

---

## 📊 **Skenario Real**

### **Skenario 1: Webhook Gagal (Server Down)**

```
09:15 → Customer pesan → WooCommerce kirim webhook
        ↓
        Server ERP lagi maintenance → Webhook GAGAL
        ↓
09:30 → Cron backup sync jalan
        ├─ Fetch order dari WooCommerce
        ├─ Cek database → Order belum ada
        └─ INSERT order → ✅ Order masuk!
```

**Hasil:** Order tidak hilang, masuk via backup sync.

---

### **Skenario 2: Order Status Berubah**

```
10:00 → Order #200 masuk via webhook (status: processing)
        └─ Masuk database (verifikasi = 0)

10:15 → Customer bayar → Status jadi completed
        └─ Webhook update → Berhasil masuk

10:30 → Cron backup sync jalan
        ├─ Fetch order #200
        ├─ Cek database → Order sudah ada
        ├─ Compare data → Ada perubahan status
        └─ UPDATE order → ✅ Data ter-sinkron
```

**Hasil:** Data selalu ter-update, meskipun webhook kadang gagal.

---

### **Skenario 3: Order Dibatalkan**

```
11:00 → Order #201 masuk via webhook (completed)
        └─ Masuk database (verifikasi = 0)

11:15 → Customer batalkan → Webhook cancelled → Berhasil
        └─ Order dihapus dari database (masih pending)

11:30 → Cron backup sync jalan
        ├─ Fetch order #201 (status: cancelled)
        ├─ Cek database → Order sudah dihapus
        └─ Skip (tidak perlu action)
```

**Hasil:** Order cancelled tidak ter-insert lagi.

---

## 🆚 **Webhook vs Backup Sync**

| Aspek | Webhook | Backup Sync |
|-------|---------|-------------|
| **Kecepatan** | Real-time (detik) | Tergantung interval (menit) |
| **Reliabilitas** | Bisa gagal | Lebih reliable (fetch langsung) |
| **Fungsi** | Primary (utama) | Secondary (backup) |
| **Load Server** | Rendah | Tinggi (jika interval kecil) |
| **Best Use** | Order masuk cepat | Catch missed webhooks |

### **Kesimpulan:**

✅ **Gunakan keduanya!**
- **Webhook** → Primary (order masuk real-time)
- **Backup Sync** → Safety net (catch missed orders)

---

## ⚙️ **Setup Backup Sync**

### **1. Aktifkan di UI**

1. Buka **Sinkronisasi WooCommerce**
2. Toggle **Cron Job Backup** → **AKTIF**
3. Set **Interval Backup Sync** → **30 menit** (recommended)
4. Klik **Simpan Pengaturan**

### **2. Setup Crontab di Server**

**Recommended: Jalankan setiap 30 menit**

```bash
# Edit crontab
crontab -e

# Tambahkan:
*/30 * * * * cd /var/feddico/casandra_online/public_html/erp && php spark woo:sync-orders >> /var/feddico/casandra_online/public_html/erp/writable/logs/backup-sync.log 2>&1
```

**Atau sesuai interval yang dipilih:**

```bash
# Setiap 15 menit
*/15 * * * * cd /path/to/erp && php spark woo:sync-orders

# Setiap 30 menit (RECOMMENDED)
*/30 * * * * cd /path/to/erp && php spark woo:sync-orders

# Setiap 1 jam
0 * * * * cd /path/to/erp && php spark woo:sync-orders

# Setiap 2 jam
0 */2 * * * cd /path/to/erp && php spark woo:sync-orders
```

---

## 💻 **Command Manual Test**

### **Test Backup Sync:**

```bash
cd /var/feddico/casandra_online/public_html/erp
php spark woo:sync-orders
```

### **Output Expected:**

```
Starting WooCommerce backup sync...
✓ Order #66172 synced (new)
↻ Order #66173 updated
⊘ Order #66174 skipped (status: pending)
Sync completed: 1 new, 1 updated, 1 skipped
```

### **Jika Cron Nonaktif:**

```
Starting WooCommerce backup sync...
Cron sync is inactive. Skipping...
```

---

## 📊 **Monitoring**

### **Cek Log di UI:**

Menu: **Sinkronisasi WooCommerce** → **Lihat Log**

Filter:
- `sync_type` = `cron`
- `action` = `backup_sync`

### **Log Message:**

- **Success:** "Backup sync completed: X new, Y updated, Z skipped"
- **Failed:** "Backup sync failed: [error message]"
- **Skipped:** "Backup sync skipped: fitur tidak aktif"

### **Cek Last Sync:**

Di UI, lihat card **Cron Job Backup**:
- Last sync: **09/12/2025 14:30**

---

## 🎬 **Flow Kombinasi Webhook + Backup Sync**

### **Timeline Hari Ini:**

```
09:00 → Order #100 masuk
        └─ Webhook ✅ → Langsung masuk database

09:30 → Backup sync jalan
        └─ Cek order #100 → Sudah ada → Skip

10:00 → Order #101 masuk
        └─ Webhook ❌ GAGAL (server error)

10:30 → Backup sync jalan
        └─ Fetch order #101 → Belum ada → INSERT ✅

11:00 → Order #102 masuk (processing)
        └─ Webhook ✅ → Masuk database

11:15 → Customer bayar → Order #102 (completed)
        └─ Webhook ✅ → Update database

11:30 → Backup sync jalan
        └─ Cek order #102 → Sudah up-to-date → Skip

12:00 → Order #103 masuk (completed)
        └─ Webhook ✅ → Masuk database

12:10 → Customer batalkan → Order #103 (cancelled)
        └─ Webhook ❌ GAGAL

12:30 → Backup sync jalan
        └─ Fetch order #103 (cancelled) → DELETE ✅
```

**Hasil:**
- Order #100: Masuk via webhook
- Order #101: Masuk via backup sync (webhook gagal)
- Order #102: Masuk via webhook, update via webhook
- Order #103: Masuk via webhook, delete via backup sync

✅ **Tidak ada order yang hilang!**

---

## ⚠️ **Best Practice**

### **1. Setting Interval**

- **Traffic Tinggi (>50 order/hari):** 15-30 menit
- **Traffic Sedang (10-50 order/hari):** 30-60 menit
- **Traffic Rendah (<10 order/hari):** 60-120 menit

### **2. Monitoring**

- Cek log setiap hari
- Perhatikan "missed orders" (new orders dari backup sync)
- Jika banyak missed → ada masalah dengan webhook

### **3. Troubleshooting**

**Jika banyak order missed:**
1. Cek webhook di WooCommerce → pastikan active
2. Cek log error server
3. Cek network/firewall
4. Perkecil interval backup sync (sementara)

---

## ✅ **Summary**

| Fitur | Fungsi | Interval |
|-------|--------|----------|
| **Webhook** | Real-time order insert/update | Instant |
| **Backup Sync** | Catch missed webhooks | 15-120 menit |
| **Auto-Verify** | Verify order pending otomatis | 1x/hari (jam 22:00) |

**3 Layer Protection:**
1. **Webhook** → Primary (real-time)
2. **Backup Sync** → Secondary (safety net)
3. **Auto-Verify** → Tertiary (auto-process)

---

**Update by**: GitHub Copilot  
**Date**: 9 Desember 2025  
**File Modified**: `app/Commands/WooSyncOrders.php`
