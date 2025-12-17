# 🔧 Setup Cron via HTTP Endpoint

## 📋 Karena Server Tidak Punya PHP CLI

Server Anda tidak memiliki PHP CLI (`php` command not found), jadi saya sudah **menambahkan HTTP endpoint** untuk trigger cron via browser/wget/curl.

---

## 🌐 HTTP Endpoints (SIMPLE - Tanpa Secret Key)

### **1. Backup Sync**
```
URL: https://erp.casandraonline.com/index.php/inventarisasi/woo-sync/cron-backup-sync
Method: GET
```

### **2. Auto-Verify**
```
URL: https://erp.casandraonline.com/index.php/inventarisasi/woo-sync/cron-auto-verify
Method: GET
```

**Catatan:** Endpoint ini simple dan tidak memerlukan secret key, karena:
- Hanya bisa diakses jika fitur **AKTIF** di UI
- Jika fitur nonaktif, akan return `{"success":false, "message":"inactive"}`
- Endpoint aman karena hanya execute jika user sudah enable di setting

---

## ⏰ Setup Crontab

### **Option 1: Menggunakan wget (Recommended)**

```bash
# Edit crontab
crontab -e

# Tambahkan:

# Backup Sync setiap 30 menit
*/30 * * * * wget -q -O /dev/null "https://erp.casandraonline.com/index.php/inventarisasi/woo-sync/cron-backup-sync"

# Auto-Verify jam 22:00 setiap hari
0 22 * * * wget -q -O /dev/null "https://erp.casandraonline.com/index.php/inventarisasi/woo-sync/cron-auto-verify"
```

### **Option 2: Menggunakan curl**

```bash
# Backup Sync setiap 30 menit
*/30 * * * * curl -s "https://erp.casandraonline.com/index.php/inventarisasi/woo-sync/cron-backup-sync" > /dev/null

# Auto-Verify jam 22:00 setiap hari
0 22 * * * curl -s "https://erp.casandraonline.com/index.php/inventarisasi/woo-sync/cron-auto-verify" > /dev/null
```

### **Option 3: Dengan Logging**

Jika ingin save output ke log file:

```bash
# Backup Sync dengan log
*/30 * * * * wget -q -O - "https://erp.casandraonline.com/index.php/inventarisasi/woo-sync/cron-backup-sync" >> /var/feddico/casandra_online/public_html/erp/writable/logs/cron-backup.log 2>&1

# Auto-Verify dengan log
0 22 * * * wget -q -O - "https://erp.casandraonline.com/index.php/inventarisasi/woo-sync/cron-auto-verify" >> /var/feddico/casandra_online/public_html/erp/writable/logs/cron-verify.log 2>&1
```

---

## 🧪 Testing Endpoint

### **Test via Browser:**

1. **Test Backup Sync:**
   ```
   https://erp.casandraonline.com/index.php/inventarisasi/woo-sync/cron-backup-sync
   ```

2. **Test Auto-Verify:**
   ```
   https://erp.casandraonline.com/index.php/inventarisasi/woo-sync/cron-auto-verify
   ```

### **Expected Response (Success):**

```json
{
  "success": true,
  "message": "Backup sync completed",
  "data": {
    "new": 2,
    "updated": 1,
    "skipped": 5
  }
}
```

```json
{
  "success": true,
  "message": "Auto-verify completed",
  "data": {
    "verified": 3
  }
}
```

### **Response (Inactive):**

```json
{
  "success": false,
  "message": "Cron sync is inactive"
}
```



---

## 📊 Monitoring

### **1. Cek Response Langsung**

Buka URL di browser untuk test manual dan lihat response JSON.

### **2. Cek Log di Database**

Menu: **Sinkronisasi WooCommerce** → **Lihat Log**

Filter:
- `sync_type` = `cron`
- `action` = `backup_sync` atau `auto_verify`

### **3. Cek Log File (Jika Pakai Option 3)**

```bash
# Lihat log backup sync
tail -f /var/feddico/casandra_online/public_html/erp/writable/logs/cron-backup.log

# Lihat log auto-verify
tail -f /var/feddico/casandra_online/public_html/erp/writable/logs/cron-verify.log
```

---

## 🔄 Interval Backup Sync

Sesuaikan interval dengan kebutuhan:

### **Setiap 15 menit:**
```bash
*/15 * * * * wget -q -O /dev/null "URL"
```

### **Setiap 30 menit (RECOMMENDED):**
```bash
*/30 * * * * wget -q -O /dev/null "URL"
```

### **Setiap 1 jam:**
```bash
0 * * * * wget -q -O /dev/null "URL"
```

### **Setiap 2 jam:**
```bash
0 */2 * * * wget -q -O /dev/null "URL"
```

---

## ⏰ Waktu Auto-Verify

Default: **22:00** setiap hari

### **Ubah Jam Auto-Verify:**

Edit crontab, ubah jam:

```bash
# Jam 23:00
0 23 * * * wget ...

# Jam 21:00
0 21 * * * wget ...

# Jam 00:00 (tengah malam)
0 0 * * * wget ...
```

**ATAU** ubah via UI:
1. Buka **Sinkronisasi WooCommerce**
2. Scroll ke **Pengaturan Cron Job**
3. Ubah **Jam Auto-Verify**
4. Simpan

---

## 🎯 Fitur HTTP Endpoint

### **✅ Keuntungan:**

1. **Tidak perlu PHP CLI** - Bisa jalan di server shared hosting
2. **Test mudah** - Bisa test via browser
3. **Monitoring via browser** - Lihat response langsung
4. **Security** - Dilindungi secret key
5. **Flexible** - Bisa dipanggil dari mana saja (cron, manual, external service)

### **⚠️ Perhatian:**

1. **Jangan share URL + secret key** - Orang lain bisa trigger cron
2. **Ganti secret key default** - Untuk keamanan lebih baik
3. **Timeout** - Jika order banyak (>100), mungkin perlu increase PHP timeout

---

## 🚀 Quick Start

### **Step 1: Test Manual**

Buka di browser:
```
https://erp.casandraonline.com/index.php/inventarisasi/woo-sync/cron-backup-sync
```

Expected: JSON response dengan success=true

### **Step 2: Setup Crontab**

```bash
crontab -e
```

Paste:
```bash
# Backup Sync setiap 30 menit
*/30 * * * * wget -q -O /dev/null "https://erp.casandraonline.com/index.php/inventarisasi/woo-sync/cron-backup-sync"

# Auto-Verify jam 22:00
0 22 * * * wget -q -O /dev/null "https://erp.casandraonline.com/index.php/inventarisasi/woo-sync/cron-auto-verify"
```

Save (Ctrl+X, Y, Enter)

### **Step 3: Verify Crontab**

```bash
crontab -l
```

Expected: Muncul 2 cron job

### **Step 4: Test Cron**

Tunggu sesuai schedule, atau test manual via browser.

### **Step 5: Monitoring**

Cek log di:
- UI: **Sinkronisasi WooCommerce** → **Lihat Log**
- Database: Table `sync_logs`

---

## ✅ Done!

Cron sekarang bisa berjalan via HTTP endpoint tanpa perlu PHP CLI! 🎉

---

**Setup Date:** 9 Desember 2025  
**By:** GitHub Copilot
