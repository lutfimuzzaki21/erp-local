<?php
namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\SyncSettingModel;
use App\Models\SyncLogModel;
use App\Models\BarangModel;
use App\Models\RiwayatPenjualanModel;
use App\Models\DetailPenjualanModel;

class WooSyncOrders extends BaseCommand
{
    protected $group = 'WooCommerce';
    protected $name = 'woo:sync-orders';
    protected $description = 'Backup sync orders from WooCommerce (catch missed webhooks)';

    public function run(array $params)
    {
        CLI::write('Starting WooCommerce backup sync...', 'yellow');

        $syncSettingModel = new SyncSettingModel();
        $syncLogModel = new SyncLogModel();
        $barangModel = new BarangModel();
        $riwayatModel = new RiwayatPenjualanModel();
        $detailModel = new DetailPenjualanModel();

        // Check if cron is active
        if (!$syncSettingModel->isActive('woo_cron')) {
            CLI::write('Cron sync is inactive. Skipping...', 'red');
            $syncLogModel->logActivity(
                'cron',
                'backup_sync_skipped',
                'warning',
                'Backup sync skipped: fitur tidak aktif'
            );
            return;
        }

        try {
            $client = \Config\Services::curlrequest();
            $wooConfig = $this->getWooConfig();
            $branchId = 1; // Default branch

            // Fetch orders for today
            $today = date('Y-m-d');
            $params = [
                'consumer_key' => $wooConfig['consumer_key'],
                'consumer_secret' => $wooConfig['consumer_secret'],
                'after' => $today . 'T00:00:00',
                'before' => $today . 'T23:59:59',
                'status' => 'any',
                'per_page' => 100
            ];

            $response = $client->request('GET', $wooConfig['url'] . '/wp-json/wc/v3/orders', [
                'query' => $params,
                'http_errors' => false
            ]);

            if ($response->getStatusCode() !== 200) {
                throw new \Exception('HTTP Status: ' . $response->getStatusCode());
            }

            $orders = json_decode($response->getBody(), true);
            
            if (empty($orders)) {
                CLI::write('No orders found for today', 'yellow');
                $syncLogModel->logActivity(
                    'cron',
                    'backup_sync',
                    'success',
                    'Backup sync completed: 0 orders found'
                );
                return;
            }
            
            $newOrders = 0;
            $updated = 0;
            $skipped = 0;

            foreach ($orders as $order) {
                $orderId = $order['id'];
                $orderNumber = $order['number'] ?? $orderId;
                $status = $order['status'];
                $total = floatval($order['total']);

                // Skip jika total = 0
                if ($total <= 0) {
                    $skipped++;
                    CLI::write("⊘ Order #{$orderNumber} skipped (total = 0)", 'yellow');
                    continue;
                }

                // Skip status yang tidak valid
                if (!in_array($status, ['processing', 'completed', 'cancelled'])) {
                    $skipped++;
                    CLI::write("⊘ Order #{$orderNumber} skipped (status: {$status})", 'yellow');
                    continue;
                }

                // Check if already exists
                $existing = $riwayatModel
                    ->where('order_id', $orderId)
                    ->where('sumber', 'WooCommerce')
                    ->first();

                // Handle cancelled order
                if ($status === 'cancelled') {
                    if ($existing) {
                        if ($existing['verifikasi'] == 0) {
                            // Delete if still pending
                            $detailModel->where('riwayat_id', $existing['id'])->delete();
                            $riwayatModel->delete($existing['id']);
                            CLI::write("✓ Order #{$orderNumber} cancelled & deleted (was pending)", 'green');
                        } else {
                            CLI::write("⚠ Order #{$orderNumber} cancelled but already verified (kept in records)", 'yellow');
                        }
                    }
                    $skipped++;
                    continue;
                }

                // Process order (processing or completed)
                if ($existing) {
                    // Update existing order
                    $this->updateOrder($order, $existing, $barangModel, $riwayatModel, $detailModel, $branchId);
                    $updated++;
                    CLI::write("↻ Order #{$orderNumber} updated", 'cyan');
                } else {
                    // Insert new order
                    $result = $this->insertOrder($order, $barangModel, $riwayatModel, $detailModel, $branchId);
                    if ($result['success']) {
                        $newOrders++;
                        CLI::write("✓ Order #{$orderNumber} synced (new)", 'green');
                    } else {
                        $skipped++;
                        CLI::write("✗ Order #{$orderNumber} failed: {$result['message']}", 'red');
                    }
                }
            }

            // Update last_sync
            $syncSettingModel->updateSetting('woo_cron', [
                'last_sync' => date('Y-m-d H:i:s')
            ], $branchId);

            // Log
            $syncLogModel->logActivity(
                'cron',
                'backup_sync',
                'success',
                "Backup sync completed: {$newOrders} new, {$updated} updated, {$skipped} skipped"
            );

            CLI::write("Sync completed: {$newOrders} new, {$updated} updated, {$skipped} skipped", 'green');

        } catch (\Exception $e) {
            CLI::error('Error: ' . $e->getMessage());
            
            $syncLogModel->logActivity(
                'cron',
                'backup_sync',
                'failed',
                'Backup sync failed: ' . $e->getMessage()
            );
        }
    }

    /**
     * Insert new order to riwayat_penjualan
     */
    private function insertOrder($order, $barangModel, $riwayatModel, $detailModel, $branchId)
    {
        $orderId = $order['id'];
        $orderNumber = $order['number'] ?? $orderId;
        $tanggal = date('Y-m-d H:i:s', strtotime($order['date_created']));
        $total = (float)$order['total'];

        try {
            // Validate line items
            if (empty($order['line_items'])) {
                return ['success' => false, 'message' => 'No line items'];
            }

            // Prepare items data
            $items = [];
            $grandTotal = 0;

            foreach ($order['line_items'] as $item) {
                $sku = $item['sku'] ?? '';
                $nama = $item['name'] ?? '';
                $qty = (int)($item['quantity'] ?? 0);
                
                $subtotalBeforeDiscount = (float)($item['subtotal'] ?? 0);
                $hargaAsli = $qty > 0 ? ($subtotalBeforeDiscount / $qty) : 0;
                $subtotalAfterDiscount = (float)($item['total'] ?? 0);
                $diskonTotal = $subtotalBeforeDiscount - $subtotalAfterDiscount;
                $diskonPerItem = $qty > 0 ? ($diskonTotal / $qty) : 0;

                // Check SKU di database
                $barang = $barangModel
                    ->where('branch_id', $branchId)
                    ->where('sku', $sku)
                    ->first();

                if (!$barang) {
                    return ['success' => false, 'message' => "SKU {$sku} not found"];
                }

                $items[] = [
                    'sku' => $sku,
                    'nama_barang' => $nama,
                    'harga_jual' => $hargaAsli,
                    'qty' => $qty,
                    'diskon' => $diskonPerItem,
                    'subtotal' => $subtotalAfterDiscount,
                    'barang_id' => $barang['id']
                ];

                $grandTotal += $subtotalAfterDiscount;
            }

            // Insert ke riwayat_penjualan dengan status pending
            $riwayatId = $riwayatModel->insert([
                'tanggal' => $tanggal,
                'sumber' => 'WooCommerce',
                'order_id' => $orderId,
                'total' => $grandTotal,
                'branch_id' => $branchId,
                'verifikasi' => 0, // Status pending
                'verified_by' => null,
                'verified_at' => null
            ]);

            // Insert detail penjualan
            foreach ($items as $item) {
                $detailModel->insert([
                    'riwayat_id' => $riwayatId,
                    'sku' => $item['sku'],
                    'nama_barang' => $item['nama_barang'],
                    'harga_jual' => $item['harga_jual'],
                    'qty' => $item['qty'],
                    'diskon' => $item['diskon'],
                    'subtotal' => $item['subtotal'],
                    'branch_id' => $branchId
                ]);
            }

            return ['success' => true, 'message' => 'Order inserted'];

        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Update existing order in riwayat_penjualan
     */
    private function updateOrder($order, $existing, $barangModel, $riwayatModel, $detailModel, $branchId)
    {
        $riwayatId = $existing['id'];
        $tanggal = date('Y-m-d H:i:s', strtotime($order['date_created']));
        $total = (float)$order['total'];

        try {
            // Update riwayat_penjualan
            $riwayatModel->update($riwayatId, [
                'tanggal' => $tanggal,
                'total' => $total
            ]);

            // Delete old details
            $detailModel->where('riwayat_id', $riwayatId)->delete();

            // Re-insert detail penjualan with latest data
            foreach ($order['line_items'] as $item) {
                $sku = $item['sku'] ?? '';
                $nama = $item['name'] ?? '';
                $qty = (int)($item['quantity'] ?? 0);
                
                $subtotalBeforeDiscount = (float)($item['subtotal'] ?? 0);
                $hargaAsli = $qty > 0 ? ($subtotalBeforeDiscount / $qty) : 0;
                $subtotalAfterDiscount = (float)($item['total'] ?? 0);
                $diskonTotal = $subtotalBeforeDiscount - $subtotalAfterDiscount;
                $diskonPerItem = $qty > 0 ? ($diskonTotal / $qty) : 0;

                $barang = $barangModel
                    ->where('branch_id', $branchId)
                    ->where('sku', $sku)
                    ->first();

                if ($barang) {
                    $detailModel->insert([
                        'riwayat_id' => $riwayatId,
                        'sku' => $sku,
                        'nama_barang' => $nama,
                        'harga_jual' => $hargaAsli,
                        'qty' => $qty,
                        'diskon' => $diskonPerItem,
                        'subtotal' => $subtotalAfterDiscount,
                        'branch_id' => $branchId
                    ]);
                }
            }

        } catch (\Exception $e) {
            CLI::write("Error updating order: " . $e->getMessage(), 'red');
        }
    }

    private function getWooConfig()
    {
        return [
            'url' => 'https://casandraonline.com',
            'consumer_key' => 'ck_9a8f2d9f3ca00b77aed966e3a6d84a7b68bb27fb',
            'consumer_secret' => 'cs_e5b6ec67b14c8c5016b74c9bccb6810662fa0d3a'
        ];
    }
}
