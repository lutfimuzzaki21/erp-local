# Setup Permission Edit Pembelian

## Cara Install Permission Baru

Jalankan SQL file berikut di database:

```bash
mysql -u username -p database_name < sql/add_edit_pembelian_permission.sql
```

Atau copy paste isi file `sql/add_edit_pembelian_permission.sql` ke phpMyAdmin atau MySQL client.

## Permission Yang Ditambahkan

### 1. `edit_pembelian`
- **Display Name**: Edit Pembelian
- **Deskripsi**: Dapat mengedit pembelian yang masih pending
- **Diberikan ke**: Owner, Admin
- **Fungsi**: Mengontrol siapa yang bisa mengedit detail pembelian pending (harga, qty, dll)

### 2. `edit_pembelian_verified`
- **Display Name**: Edit Pembelian Terverifikasi
- **Deskripsi**: Dapat mengedit pembelian yang sudah diverifikasi (mengubah stok)
- **Diberikan ke**: Owner saja (paling sensitif!)
- **Fungsi**: Mengontrol siapa yang bisa mengedit pembelian yang sudah diverifikasi (akan mengubah stok barang)

### 3. `verify_pembelian`
- **Display Name**: Verifikasi Pembelian
- **Deskripsi**: Dapat memverifikasi pembelian (sama dengan approve_pembelian)
- **Diberikan ke**: Owner, Admin, Gudang
- **Fungsi**: Mengontrol siapa yang bisa approve/verifikasi pembelian

## Perubahan di Sistem

### View (index.php)
- Tombol edit pembelian muncul berdasarkan status dan permission:
  - **Status pending**: Butuh permission `edit_pembelian`
  - **Status disetujui**: Butuh permission `edit_pembelian_verified`
  - **Status ditolak**: Tidak bisa diedit

### Controller (Pembelian.php)
- Method `updateDetail()`: 
  - Cek permission `edit_pembelian` untuk status pending
  - Cek permission `edit_pembelian_verified` untuk status disetujui
  - Menolak edit untuk status ditolak
- Method `verifikasi()`: Cek permission `verify_pembelian` atau `approve_pembelian`
- Method `tolak()`: Cek permission `verify_pembelian` atau `approve_pembelian`
- Method `verifikasiBulk()`: Cek permission `verify_pembelian` atau `approve_pembelian`

## Hak Akses Role Default

| Role | edit_pembelian (pending) | edit_pembelian_verified (disetujui) | verify_pembelian |
|------|--------------------------|--------------------------------------|------------------|
| Owner | ✅ | ✅ | ✅ |
| Admin | ✅ | ❌ | ✅ |
| Gudang | ❌ | ❌ | ✅ |
| Kasir | ❌ | ❌ | ❌ |
| User lain | ❌ | ❌ | ❌ |

**Catatan Penting:**
- Edit pembelian **pending** (belum verifikasi): Admin & Owner bisa edit
- Edit pembelian **disetujui** (sudah verifikasi): **Hanya Owner** yang bisa edit karena akan mengubah stok barang

## Testing

1. Login sebagai **Owner** → bisa edit pembelian pending DAN disetujui
2. Login sebagai **Admin** → bisa edit pembelian pending saja, tidak bisa edit yang sudah disetujui
3. Login sebagai **Gudang** → bisa verifikasi tapi tidak bisa edit
4. Login sebagai **Kasir/User** → tidak bisa edit maupun verifikasi

## Troubleshooting

Jika tombol edit tidak muncul setelah install:
1. Pastikan SQL sudah dijalankan
2. Logout dan login ulang
3. Cek di menu Role Management apakah permission sudah ter-assign
4. Clear browser cache
