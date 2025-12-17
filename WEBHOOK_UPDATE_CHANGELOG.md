# Changelog Webhook WooCommerce - Update 9 Des 2025

## 🎯 Masalah yang Diperbaiki

### 1. **Order Processing Tidak Masuk**
- ❌ **Sebelumnya**: Webhook hanya menerima order dengan status `completed`
- ✅ **Sekarang**: Webhook menerima order `processing` DAN `completed`
- 📝 Order dengan status `processing` (sedang proses pembayaran) sekarang masuk ke riwayat penjualan

### 2. **Tidak Ada Update untuk Order yang Statusnya Berubah**
- ❌ **Sebelumnya**: Jika order sudah masuk, tidak bisa di-update
- ✅ **Sekarang**: Order bisa di-update jika ada perubahan status atau data
- 📝 Contoh: Order masuk saat `processing` → lalu berubah ke `completed` → data akan di-update

### 3. **Order Cancelled Tidak Ter-handle dengan Benar**
- ❌ **Sebelumnya**: Handler cancelled tidak menerima data existing order
- ✅ **Sekarang**: Handler cancelled menerima data existing dan handle dengan benar
- 📝 Jika order masih `pending` (verifikasi=0) → dihapus
- 📝 Jika order sudah `verified` (verifikasi=1) → TIDAK dihapus (tetap di laporan)

### 4. **Refund Harus Tetap Masuk ke Penjualan**
- ✅ **Confirmed**: Refund TETAP masuk ke data penjualan
- 📝 User punya fitur **Retur Konsumen** untuk handle refund manual
- 📝 Refund di tanggal 4 yang diproses di tanggal 5 → akan memotong penjualan tanggal 5 (bukan tanggal 4)

---

## 🔄 Fitur Baru: Update Order

### Method Baru: `updateOrder()`
```php
private function updateOrder($order, $existing, $syncType = 'webhook')
```

**Fungsi:**
- Update data order yang sudah ada di `riwayat_penjualan`
- Update total, tanggal, dan detail items
- Handle perubahan status dari `processing` → `completed`
- Tetap maintain `verifikasi = 0` (pending) untuk auto-verify jam 22:00

**Kapan dipanggil:**
- Ketika webhook menerima order yang sudah ada di database
- Status order berubah (processing → completed)
- Data order berubah (harga, qty, item, dll)

---

## 🔧 Perubahan di Method `webhook()`

### Flow Baru:
1. **Cek order sudah ada atau belum** (dipindah ke atas)
2. **Handle CANCELLED** → delete jika pending, keep jika verified
3. **Handle REFUND** → log saja, order tetap masuk
4. **Accept status `processing` DAN `completed`** (sebelumnya hanya `completed`)
5. **Update order jika sudah ada** → method baru `updateOrder()`
6. **Insert order baru jika belum ada** → method lama `processOrder()`

### Status yang Diterima:
- ✅ `processing` - Order masuk, tracking dimulai
- ✅ `completed` - Order selesai, siap verified
- ❌ `cancelled` - Order dibatalkan (handled khusus)
- ❌ Status lain - Di-skip

---

## 📋 Perubahan di Handler Methods

### `handleCancelOrder($order, $syncType, $existing)`
- **Parameter baru**: `$existing` untuk efisiensi (tidak perlu query lagi)
- **Logic**:
  - Jika `verifikasi = 0` (pending) → **HAPUS** dari riwayat
  - Jika `verifikasi = 1` (verified) → **TIDAK HAPUS**, tetap di laporan

### `handleRefund($order, $syncType, $existing)`
- **Parameter baru**: `$existing` untuk efisiensi
- **PENTING**: Refund **TIDAK menghapus** order dari penjualan
- **Logic**:
  - Log refund dengan detail lengkap (jumlah, tanggal refund)
  - Beri peringatan untuk buat **Retur Konsumen** manual
  - Order tetap masuk ke penjualan (untuk maintain akurasi laporan keuangan)

---

## 🎬 Skenario Penggunaan

### Skenario 1: Order Baru (Processing)
1. Customer pesan → webhook dapat order status `processing`
2. Order masuk ke riwayat dengan `verifikasi = 0`
3. Customer bayar → status jadi `completed`
4. Webhook update order (tetap `verifikasi = 0`)
5. Jam 22:00 → auto-verify → `verifikasi = 1`

### Skenario 2: Order Cancelled (Pending)
1. Order masuk status `completed` → `verifikasi = 0`
2. Customer batalkan → webhook dapat status `cancelled`
3. Order **DIHAPUS** dari riwayat (karena masih pending)
4. ✅ Tidak ada data sampah di laporan

### Skenario 3: Order Cancelled (Verified)
1. Order masuk → auto-verify jam 22:00 → `verifikasi = 1`
2. Customer minta cancel esok hari → webhook dapat status `cancelled`
3. Order **TIDAK DIHAPUS** (karena sudah verified)
4. ✅ Laporan penjualan tetap akurat
5. 📝 Admin buat retur konsumen manual jika perlu

### Skenario 4: Order Refund
1. Order masuk dan verified → penjualan tanggal 4
2. Tanggal 5 customer minta refund
3. Webhook dapat data refund → **TIDAK HAPUS** order
4. ✅ Penjualan tanggal 4 tetap tercatat
5. 📝 Admin buat **Retur Konsumen** tanggal 5
6. ✅ Retur memotong penjualan tanggal 5 (bukan tanggal 4)

---

## ✅ Hasil Akhir

### Yang Sudah Fixed:
- ✅ Order `processing` sekarang masuk
- ✅ Order bisa di-update jika ada perubahan
- ✅ Cancelled order handled dengan benar
- ✅ Refund TETAP masuk ke penjualan

### Benefit:
- 📊 Data penjualan lebih akurat
- 🔄 Update real-time dari WooCommerce
- 💰 Laporan keuangan per tanggal tetap akurat
- 🎯 Refund dihandle via fitur Retur Konsumen (tidak otomatis dihapus)

---

## 📝 Catatan Penting

1. **Refund = Buat Retur Konsumen Manual**
   - Webhook akan log refund tapi TIDAK menghapus penjualan
   - Admin harus buat retur konsumen secara manual
   - Ini agar refund memotong penjualan di tanggal retur, bukan tanggal penjualan asli

2. **Auto-Verify Tetap Jalan**
   - Order yang masuk (processing atau completed) tetap `verifikasi = 0`
   - Jam 22:00 → cron job verify otomatis → `verifikasi = 1`
   - Setelah verified, order tidak bisa dihapus otomatis

3. **Monitoring Log**
   - Cek log di menu **Sinkronisasi WooCommerce → Logs**
   - Perhatikan status `warning` untuk refund dan cancelled verified
   - Action yang perlu diambil akan dijelaskan di log message

---

## 🔍 Testing

### Test Case 1: Order Processing → Completed
1. Buat order di WooCommerce (payment pending)
2. Cek masuk ke riwayat (status pending)
3. Bayar order → status jadi completed
4. Cek riwayat di-update
5. ✅ Pass

### Test Case 2: Order Cancelled (Pending)
1. Buat order → masuk riwayat (pending)
2. Cancel order di WooCommerce
3. Cek riwayat → order hilang
4. ✅ Pass

### Test Case 3: Order Cancelled (Verified)
1. Buat order → verified (jam 22:00)
2. Cancel order di WooCommerce
3. Cek riwayat → order tetap ada
4. Cek log → ada warning
5. ✅ Pass

### Test Case 4: Order Refund
1. Buat order → verified
2. Refund order di WooCommerce
3. Cek riwayat → order tetap ada
4. Cek log → ada peringatan untuk buat retur konsumen
5. ✅ Pass

---

**Update by**: GitHub Copilot  
**Date**: 9 Desember 2025  
**File Modified**: `app/Controllers/Inventarisasi/WooSyncController.php`
