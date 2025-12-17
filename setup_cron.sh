#!/bin/bash
# Script untuk setup cron job WooCommerce Sync
# Usage: ./setup_cron.sh

echo "=========================================="
echo "Setup Cron Job WooCommerce Sync"
echo "=========================================="
echo ""

# Backup crontab existing
echo "Backup crontab existing..."
crontab -l > crontab_backup_$(date +%Y%m%d_%H%M%S).txt 2>/dev/null
echo "✓ Backup saved"
echo ""

# Tambahkan cron jobs
echo "Menambahkan cron jobs..."

# Get current crontab
crontab -l > mycron 2>/dev/null

# Check if already exists
if grep -q "woo-sync/cron-backup-sync" mycron; then
    echo "⚠ Cron backup-sync sudah ada, skip..."
else
    echo "# ERP - WooCommerce Backup Sync (Every 2 hours)" >> mycron
    echo "0 */2 * * * curl -s \"https://erp.casandraonline.com/index.php/inventarisasi/woo-sync/cron-backup-sync\" > /dev/null 2>&1" >> mycron
    echo "✓ Backup sync ditambahkan"
fi

if grep -q "woo-sync/cron-auto-verify" mycron; then
    echo "⚠ Cron auto-verify sudah ada, skip..."
else
    echo "# ERP - WooCommerce Auto Verify (Daily at 22:00)" >> mycron
    echo "0 22 * * * curl -s \"https://erp.casandraonline.com/index.php/inventarisasi/woo-sync/cron-auto-verify\" > /dev/null 2>&1" >> mycron
    echo "✓ Auto-verify ditambahkan"
fi

# Install new crontab
crontab mycron
rm mycron

echo ""
echo "=========================================="
echo "Cron jobs berhasil di-setup!"
echo "=========================================="
echo ""
echo "Cron jobs yang terdaftar:"
echo ""
crontab -l | grep -E "woo-sync|ERP"
echo ""
echo "Untuk melihat semua cron: crontab -l"
echo "Untuk edit cron: crontab -e"
echo "Untuk hapus semua cron: crontab -r"
echo ""
echo "Test manual endpoint:"
echo "1. Backup Sync: curl https://erp.casandraonline.com/index.php/inventarisasi/woo-sync/cron-backup-sync"
echo "2. Auto Verify: curl https://erp.casandraonline.com/index.php/inventarisasi/woo-sync/cron-auto-verify"
echo ""
