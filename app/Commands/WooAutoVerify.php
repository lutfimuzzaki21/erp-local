<?php
namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\SyncSettingModel;
use App\Models\SyncLogModel;
use App\Models\KeranjangPenjualanModel;
use App\Models\RiwayatPenjualanModel;
use App\Models\DetailPenjualanModel;
use App\Models\BarangModel;
use App\Models\BarangLogModel;

class WooAutoVerify extends BaseCommand
{
    protected $group = 'WooCommerce';
    protected $name = 'woo:auto-verify';
    protected $description = 'Auto-verify pending WooCommerce orders and reduce stock';

    public function run(array $params)
    {
        CLI::write('Starting auto-verify WooCommerce orders...', 'yellow');

        $syncSettingModel = new SyncSettingModel();
        $syncLogModel = new SyncLogModel();
        $riwayatModel = new RiwayatPenjualanModel();
        $detailModel = new DetailPenjualanModel();
        $barangModel = new BarangModel();
        $barangLogModel = new BarangLogModel();

        // Check if auto_verify is active
        if (!$syncSettingModel->isActive('woo_auto_verify')) {
            CLI::write('Auto-verify is inactive. Skipping...', 'red');
            $syncLogModel->logActivity(
                'cron',
                'auto_verify_skipped',
                'warning',
                'Auto-verify skipped: fitur tidak aktif'
            );
            return;
        }

        try {
            $branchId = 1; // Default branch
            $today = date('Y-m-d');

            // Get all pending WooCommerce orders (verifikasi = 0)
            $db = \Config\Database::connect();
            $builder = $db->table('riwayat_penjualan');
            $builder->where('sumber', 'WooCommerce')
                    ->where('branch_id', $branchId)
                    ->where('verifikasi', 0)
                    ->where('DATE(tanggal)', $today);
            
            $pendingOrders = $builder->get()->getResultArray();

            if (empty($pendingOrders)) {
                CLI::write('No pending orders to verify', 'yellow');
                $syncLogModel->logActivity(
                    'cron',
                    'auto_verify',
                    'success',
                    'Auto-verify completed: 0 orders to verify'
                );
                return;
            }

            $verifiedCount = 0;

            foreach ($pendingOrders as $riwayat) {
                $riwayatId = $riwayat['id'];
                $orderId = $riwayat['order_id'];

                // Get all items for this order
                $items = $detailModel
                    ->where('riwayat_id', $riwayatId)
                    ->findAll();

                if (empty($items)) {
                    CLI::write("⚠ Order #{$orderId} tidak ada detail items, skip", 'yellow');
                    continue;
                }

                // Reduce stock for each item
                foreach ($items as $item) {
                    $barang = $barangModel
                        ->where('sku', $item['sku'])
                        ->where('branch_id', $branchId)
                        ->first();

                    if ($barang) {
                        $stokAwal = intval($barang['stok']);
                        $stokAkhir = $stokAwal - intval($item['qty']);

                        $barangModel->update($barang['id'], [
                            'stok' => $stokAkhir
                        ]);

                        // Log
                        $barangLogModel->insert([
                            'barang_id' => $barang['id'],
                            'aksi' => 'auto_verify_woocommerce',
                            'stok_awal' => $stokAwal,
                            'stok_akhir' => $stokAkhir,
                            'user_id' => 0,
                            'keterangan' => "Auto-verify WooCommerce Order #{$orderId}",
                            'created_at' => date('Y-m-d H:i:s')
                        ]);
                    } else {
                        CLI::write("⚠ SKU {$item['sku']} tidak ditemukan di database", 'yellow');
                    }
                }

                // Update riwayat: set verified
                $riwayatModel->update($riwayatId, [
                    'verifikasi' => 1,
                    'verified_by' => 'system_auto_verify',
                    'verified_at' => date('Y-m-d H:i:s')
                ]);

                $verifiedCount++;
                CLI::write("✓ Order #{$orderId} verified (Rp " . number_format($riwayat['total'], 0, ',', '.') . ")", 'green');
            }

            // Log
            $syncLogModel->logActivity(
                'cron',
                'auto_verify',
                'success',
                "Auto-verify completed: {$verifiedCount} orders verified"
            );

            CLI::write("Auto-verify completed: {$verifiedCount} orders verified", 'green');

        } catch (\Exception $e) {
            CLI::error('Error: ' . $e->getMessage());
            
            $syncLogModel->logActivity(
                'cron',
                'auto_verify',
                'failed',
                'Auto-verify failed: ' . $e->getMessage()
            );
        }
    }
}
