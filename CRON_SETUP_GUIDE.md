# Panduan Setup Cron Job untuk WooCommerce Sync

## Masalah
Toggle ON/OFF di halaman WooSync hanya mengatur setting di database. Cron job **tidak berjalan otomatis** tanpa setup di server atau external service.

## Solusi 1: Setup Cron Job di Server (Recommended)

### 1. Login ke server via SSH

### 2. Edit crontab
```bash
crontab -e
```

### 3. Tambahkan baris berikut:

```bash
# Backup Sync WooCommerce - Setiap 2 jam (interval bisa disesuaikan)
0 */2 * * * curl -s "https://erp.casandraonline.com/index.php/inventarisasi/woo-sync/cron-backup-sync" > /dev/null 2>&1

# Auto-Verify Orders - Setiap hari jam 22:00
0 22 * * * curl -s "https://erp.casandraonline.com/index.php/inventarisasi/woo-sync/cron-auto-verify" > /dev/null 2>&1
```

**Penjelasan:**
- `0 */2 * * *` = Setiap 2 jam
- `0 22 * * *` = Setiap hari jam 22:00
- `curl -s` = Silent mode (tanpa output)
- `> /dev/null 2>&1` = Buang output

### 4. Verifikasi cron terdaftar
```bash
crontab -l
```

### 5. Cek log cron (optional)
```bash
tail -f /var/log/syslog | grep CRON
```

---

## Solusi 2: Gunakan External Cron Service (Tanpa Akses Server)

Jika tidak ada akses SSH ke server, gunakan layanan online gratis:

### Opsi A: cron-job.org (Recommended)
1. Daftar di https://cron-job.org
2. Buat 2 cron job:

**Backup Sync:**
- Title: `ERP Backup Sync`
- URL: `https://erp.casandraonline.com/index.php/inventarisasi/woo-sync/cron-backup-sync`
- Schedule: Every 2 hours
- Method: GET

**Auto-Verify:**
- Title: `ERP Auto Verify`
- URL: `https://erp.casandraonline.com/index.php/inventarisasi/woo-sync/cron-auto-verify`
- Schedule: Daily at 22:00
- Method: GET

### Opsi B: EasyCron
1. Daftar di https://www.easycron.com
2. Setup sama seperti di atas

### Opsi C: UptimeRobot (Monitoring + Cron)
1. Daftar di https://uptimerobot.com
2. Buat HTTP(s) monitor untuk kedua endpoint
3. Interval minimal: 5 menit

---

## Testing

### Test Manual (Tanpa Cron)
Buka URL berikut di browser untuk test apakah endpoint berfungsi:

**Backup Sync:**
```
https://erp.casandraonline.com/index.php/inventarisasi/woo-sync/cron-backup-sync
```

Expected response:
```json
{
  "success": true,
  "message": "Backup sync completed",
  "data": {
    "new": 0,
    "updated": 27,
    "skipped": 0
  }
}
```

**Auto-Verify:**
```
https://erp.casandraonline.com/index.php/inventarisasi/woo-sync/cron-auto-verify
```

Expected response:
```json
{
  "success": true,
  "message": "Auto-verify completed",
  "data": {
    "verified": 5
  }
}
```

---

## Monitoring & Troubleshooting

### Cek Log Sync
Buka: https://erp.casandraonline.com/index.php/inventarisasi/woo-sync/logs

Filter berdasarkan:
- **Tipe Sync**: Pilih "cron"
- **Action**: backup_sync atau auto_verify

### Cek Status Setting
```sql
SELECT * FROM sync_settings WHERE feature_name IN ('woo_cron', 'woo_auto_verify');
```

Pastikan:
- `is_active = 1`
- `test_passed = 1`

### Jika Cron Tidak Jalan

1. **Cek apakah endpoint bisa diakses:**
   ```bash
   curl "https://erp.casandraonline.com/index.php/inventarisasi/woo-sync/cron-backup-sync"
   ```

2. **Cek log sync di database:**
   ```sql
   SELECT * FROM sync_logs 
   WHERE sync_type = 'cron' 
   ORDER BY created_at DESC 
   LIMIT 10;
   ```

3. **Cek crontab terdaftar:**
   ```bash
   crontab -l
   ```

4. **Cek user yang menjalankan cron:**
   ```bash
   ps aux | grep cron
   ```

---

## Alternatif: Webhook dari WooCommerce (Real-time)

Jika cron sulit di-setup, gunakan webhook WooCommerce untuk real-time sync:

1. Login ke WordPress Admin
2. WooCommerce → Settings → Advanced → Webhooks
3. Add webhook:
   - **Status**: Active
   - **Topic**: Order updated
   - **Delivery URL**: `https://erp.casandraonline.com/index.php/inventarisasi/woo-sync/webhook`
   - **API Version**: WP REST API Integration v3
   - **Secret**: (kosongkan)

Webhook akan otomatis kirim data saat order dibuat/diupdate.

---

## FAQ

**Q: Apakah toggle ON/OFF otomatis menjalankan cron?**  
A: Tidak. Toggle hanya mengatur setting di database. Cron job harus di-setup terpisah.

**Q: Berapa interval yang ideal untuk backup sync?**  
A: 2 jam sudah cukup. Webhook sudah handle real-time, backup sync hanya untuk missed webhooks.

**Q: Apakah auto-verify bisa dijalankan lebih dari 1x sehari?**  
A: Bisa, tapi tidak recommended. Auto-verify untuk verify pending orders di akhir hari (22:00).

**Q: Bagaimana cara stop cron?**  
A: Toggle OFF di UI, atau hapus dari crontab (`crontab -e` lalu delete baris).

---

## Checklist Setup

- [ ] Cron job terdaftar di server (atau external service)
- [ ] Test endpoint manual (dapat response JSON)
- [ ] Toggle aktif di UI (woo_cron & woo_auto_verify)
- [ ] Cek log sync setelah beberapa jam
- [ ] Verifikasi order masuk dan ter-verify otomatis
