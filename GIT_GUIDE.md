# 📚 Panduan Git untuk ERP Casandra Online

Dokumen ini menjelaskan cara menggunakan Git untuk project ERP Casandra Online dengan mudah dan efisien.

---

## 🎯 Daftar Isi
1. [Setup Awal](#setup-awal)
2. [Workflow Dasar](#workflow-dasar)
3. [Perintah Git yang Sering Digunakan](#perintah-git-yang-sering-digunakan)
4. [Branching Strategy](#branching-strategy)
5. [Best Practices](#best-practices)
6. [Troubleshooting](#troubleshooting)

---

## 🔧 Setup Awal

### 1. Clone Repository (untuk pertama kali)
```bash
git clone <URL_REPOSITORY>
cd erp
```

### 2. Setup Konfigurasi User (hanya sekali)
```bash
# Lokal (untuk project ini saja)
git config user.name "Nama Anda"
git config user.email "email@domain.com"

# Global (untuk semua project di komputer)
git config --global user.name "Nama Anda"
git config --global user.email "email@domain.com"

# Cek konfigurasi yang sudah diset
git config --list
```

### 3. Buat SSH Key (untuk authentikasi lebih aman)
```bash
# Generate SSH key
ssh-keygen -t ed25519 -C "email@domain.com"

# Copy public key dan paste ke GitHub/GitLab settings
cat ~/.ssh/id_ed25519.pub
```

---

## 📊 Workflow Dasar

### Siklus Kerja Standar (3 tahap utama):

```
1. WORKING DIRECTORY → 2. STAGING AREA → 3. REPOSITORY
   (Edit file)           (git add)        (git commit)
   [Lokal]               [Lokal]          [Lokal + Remote]
```

### Contoh Workflow Lengkap:

```bash
# 1. Update kode dari server (sebelum mulai kerja)
git pull origin main

# 2. Buat branch baru untuk fitur yang akan dikerjakan
git checkout -b feature/nama-fitur

# 3. Edit file sesuai kebutuhan
# ... edit file di editor ...

# 4. Cek status - file apa saja yang berubah
git status

# 5. Lihat perubahan detail di file
git diff

# 6. Staging - tambahkan file ke "waiting list" untuk di-commit
git add nama_file.php
# atau tambahkan semua file yang berubah:
git add .

# 7. Commit - simpan perubahan ke history lokal dengan pesan deskriptif
git commit -m "Tambah fitur login dan validasi"

# 8. Push ke server (upload kode ke remote)
git push origin feature/nama-fitur

# 9. Buat Pull Request (PR) di GitHub/GitLab untuk review
# 10. Setelah disetujui, merge ke branch main
git checkout main
git pull origin main
git merge feature/nama-fitur
git push origin main
```

---

## 📖 Perintah Git yang Sering Digunakan

### ✅ Perintah Dasar

| Perintah | Fungsi | Contoh |
|----------|--------|--------|
| `git status` | Lihat file mana saja yang berubah | `git status` |
| `git add <file>` | Staging file tertentu | `git add app/Controllers/Home.php` |
| `git add .` | Staging semua file yang berubah | `git add .` |
| `git commit -m "pesan"` | Simpan perubahan dengan pesan | `git commit -m "Fix bug di login"` |
| `git push` | Upload ke server | `git push origin main` |
| `git pull` | Download update dari server | `git pull origin main` |
| `git diff` | Lihat perubahan detail | `git diff` |
| `git log` | Lihat history commit | `git log --oneline` |

### 🌿 Perintah Branch (Cabang)

```bash
# Lihat semua branch
git branch -a

# Buat branch baru
git branch feature/login-system
# atau langsung switch ke branch baru
git checkout -b feature/login-system

# Switch ke branch lain
git checkout main

# Rename branch
git branch -m feature/login-system feature/user-authentication

# Hapus branch lokal
git branch -d feature/login-system

# Hapus branch di server
git push origin --delete feature/login-system

# Merge branch ke main
git checkout main
git merge feature/login-system
```

### 🔄 Perintah Sinkronisasi

```bash
# Fetch - download info update dari server (tidak merge)
git fetch origin

# Pull - fetch + merge dalam satu perintah
git pull origin main

# Push - upload ke server
git push origin main

# Pull dengan rebase (lebih clean)
git pull --rebase origin main
```

### 🔍 Perintah Investigasi

```bash
# Lihat history commit (singkat)
git log --oneline

# Lihat history commit dengan author & tanggal
git log --oneline --graph --all --decorate

# Lihat perubahan di commit tertentu
git show <commit_hash>

# Lihat siapa yang mengubah baris tertentu
git blame app/Controllers/Home.php

# Cari commit yang mengandung kata tertentu
git log --grep="bug fix"

# Lihat perbedaan antara 2 branch
git diff main feature/login
```

### ↩️ Perintah Membatalkan Perubahan

```bash
# Batalkan perubahan di file (belum di-commit)
git restore app/Controllers/Home.php
# atau (versi lama):
git checkout -- app/Controllers/Home.php

# Unstaging file (batalkan git add)
git restore --staged app/Controllers/Home.php
# atau (versi lama):
git reset HEAD app/Controllers/Home.php

# Batalkan commit terakhir (perubahan masih ada)
git reset --soft HEAD~1

# Batalkan commit terakhir (hapus perubahan juga)
git reset --hard HEAD~1

# Batalkan commit tertentu sambil buat commit baru
git revert <commit_hash>
```

### 🏷️ Perintah Tag (Versi Release)

```bash
# Buat tag untuk versi release
git tag v1.0.0

# Push tag ke server
git push origin v1.0.0

# Lihat semua tag
git tag -l

# Hapus tag lokal
git tag -d v1.0.0

# Hapus tag di server
git push origin --delete v1.0.0
```

---

## 🌳 Branching Strategy (Gitflow)

Kami menggunakan **Gitflow** strategy:

```
main (production)
  ↑
  └── release/v1.0.0 → hotfix/fix-login
  ↑
develop (staging)
  ↑
  └── feature/login ✓ (merge ke develop)
  └── feature/dashboard ✓ (merge ke develop)
  └── feature/reports ✓ (merge ke develop)
```

### Tipe Branch:

1. **main** - Produksi yang stable, setiap commit harus tested
2. **develop** - Staging/testing, kumpulan fitur terbaru
3. **feature/xxx** - Untuk fitur baru, cabang dari develop
4. **bugfix/xxx** - Untuk fix bug di develop
5. **hotfix/xxx** - Untuk fix bug di production, cabang dari main
6. **release/xxx** - Persiapan release baru

### Contoh Workflow:

```bash
# 1. Membuat fitur baru
git checkout develop
git pull origin develop
git checkout -b feature/user-profile

# ... edit file ...

git add .
git commit -m "Add user profile page"
git push origin feature/user-profile

# 2. Buat Pull Request di GitHub → Review → Approve

# 3. Merge ke develop
git checkout develop
git pull origin develop
git merge feature/user-profile
git push origin develop

# 4. Saat siap release
git checkout -b release/v2.1.0
git checkout main
git merge release/v2.1.0
git tag v2.1.0
git push origin main --tags

# 5. Merge kembali ke develop
git checkout develop
git merge main
git push origin develop
```

---

## ✨ Best Practices

### 1. **Commit Message yang Baik**
```bash
# ❌ Buruk
git commit -m "fix"
git commit -m "update"

# ✅ Baik
git commit -m "Fix: Perbaiki validasi form login"
git commit -m "Feat: Tambah fitur export PDF barang"
git commit -m "Refactor: Improve database query performance"
git commit -m "Docs: Update README installation guide"
```

Format yang disarankan:
```
<type>: <subject>

<body (opsional)>

<footer (opsional)>
```

Tipe:
- `feat:` - Fitur baru
- `fix:` - Perbaikan bug
- `refactor:` - Perubahan kode tanpa mengubah fungsionalitas
- `perf:` - Peningkatan performa
- `docs:` - Perubahan dokumentasi
- `style:` - Perubahan style/format kode
- `test:` - Perubahan test

### 2. **Commit Sering, Tapi Meaningful**
```bash
# ❌ Jarang commit dengan banyak perubahan
git add .
git commit -m "Satu commit besar"

# ✅ Commit sesering mungkin tapi logical
git add app/Models/BarangModel.php
git commit -m "Fix: Update query performance di BarangModel"
git add app/Controllers/Barang.php
git commit -m "Feat: Add filter barang by kategori"
```

### 3. **Update Dari Server Sebelum Mulai**
```bash
# Selalu pull terbaru sebelum mulai kerja
git pull origin develop
```

### 4. **Jangan Commit File Sensitif**
Pastikan `.gitignore` sudah benar:
- ❌ `.env` (sudah excluded)
- ❌ `vendor/` (sudah excluded)
- ❌ `writable/uploads/` (sudah excluded)

### 5. **Buat Feature Branch Untuk Setiap Fitur**
```bash
# Jangan langsung kerja di main/develop
git checkout -b feature/nama-fitur
```

### 6. **Pull Request Sebelum Merge ke Main**
Selalu ada review dari developer lain.

### 7. **Rebase Sebelum Merge** (untuk history yang clean)
```bash
git pull --rebase origin develop
```

---

## 🆘 Troubleshooting

### Problem 1: "Please commit your changes or stash them"
```bash
# Solusi 1: Commit perubahan
git add .
git commit -m "WIP: Work in progress"

# Solusi 2: Simpan perubahan sementara (stash)
git stash
# Lalu kembalikan nanti:
git stash pop
```

### Problem 2: "Your branch is behind origin/main"
```bash
# Update dari server
git pull origin main
```

### Problem 3: "Permission denied (publickey)"
```bash
# Atur SSH key
ssh-keygen -t ed25519 -C "email@domain.com"
# Copy public key ke GitHub settings
cat ~/.ssh/id_ed25519.pub
```

### Problem 4: "Merge conflict"
```bash
# Lihat file yang conflict
git status

# Edit file untuk resolve conflict (lihat <<<, >>>, ===)
# Setelah selesai:
git add .
git commit -m "Resolve merge conflict"
```

### Problem 5: "Undo last commit"
```bash
# Jika belum push:
git reset --soft HEAD~1
# (perubahan masih ada di working directory)

# Atau:
git reset --hard HEAD~1
# (hapus perubahan juga)
```

### Problem 6: "Ganti URL remote"
```bash
# Lihat URL saat ini
git remote -v

# Ubah URL
git remote set-url origin https://github.com/casandra/erp.git
```

---

## 📋 Cheat Sheet Cepat

```bash
# Setup
git config --global user.name "Nama"
git config --global user.email "email@domain.com"

# Clone repository baru
git clone <URL>

# Workflow normal
git pull origin main              # Ambil update
git checkout -b feature/xxx       # Buat branch baru
git add .                         # Stage semua
git commit -m "Pesan"            # Commit
git push origin feature/xxx       # Push

# Update dari server
git pull origin main
git pull --rebase origin main     # Lebih clean

# Lihat perubahan
git status                        # File mana saja yang berubah
git diff                          # Detail perubahan
git log --oneline                 # History commit

# Branch
git branch -a                     # Lihat semua branch
git checkout -b feature/xxx       # Buat branch baru
git checkout main                 # Pindah branch
git merge feature/xxx             # Merge branch

# Batalkan perubahan
git restore file.php              # Batalkan perubahan file
git reset HEAD~1                  # Batalkan commit terakhir
git revert <hash>                 # Buat commit baru yang batalkan commit lama

# Tag
git tag v1.0.0                    # Buat tag
git push origin v1.0.0            # Push tag
```

---

## 🔗 Setup Remote Repository

### Untuk GitHub:

1. **Login ke GitHub**: https://github.com/login
2. **Buat repository baru**: https://github.com/new
   - Repository name: `erp-casandra`
   - Description: `ERP System for Casandra Online`
   - Privacy: Private (untuk security)
3. **Copy HTTPS atau SSH URL**
4. **Setup remote lokal:**

```bash
cd /var/feddico/casandra_online/public_html/erp

# Jika belum ada remote:
git remote add origin https://github.com/USERNAME/erp-casandra.git

# Atau jika sudah ada, update:
git remote set-url origin https://github.com/USERNAME/erp-casandra.git

# Verify:
git remote -v

# Push initial commit:
git push -u origin master
```

---

## 📞 Bantuan Lebih Lanjut

```bash
# Dokumentasi git
git help
git help commit
git help branch

# Versi git
git --version
```

---

**Happy Coding! 🚀**

*Last Updated: November 2025*
