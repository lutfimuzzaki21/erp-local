<?php
namespace App\Controllers\Inventarisasi;

use App\Controllers\BaseController;
use App\Models\SyncSettingModel;
use App\Models\SyncLogModel;
use App\Models\BarangModel;
use App\Models\RiwayatPenjualanModel;
use App\Models\DetailPenjualanModel;
use App\Models\ReturnModel;

class WooSyncController extends BaseController
{
    protected $syncSettingModel;
    protected $syncLogModel;
    protected $barangModel;
    protected $riwayatPenjualanModel;
    protected $detailPenjualanModel;
    protected $returnModel;

    public function __construct()
    {
        $this->syncSettingModel = new SyncSettingModel();
        $this->syncLogModel = new SyncLogModel();
        $this->barangModel = new BarangModel();
        $this->riwayatPenjualanModel = new RiwayatPenjualanModel();
        $this->detailPenjualanModel = new DetailPenjualanModel();
        $this->returnModel = new ReturnModel();
    }

    /**
     * Get active branch ID for sync operations
     */
    private function getActiveBranchId()
    {
        // For logged-in users, use their branch
        $user = session('user');
        if ($user && isset($user['branch_id'])) {
            return $user['branch_id'];
        }

        // For webhook/cron (no session), get from active sync settings
        $setting = $this->syncSettingModel->where('is_active', 1)->first();
        return $setting['branch_id'] ?? 1; // Default to branch 1 if not found
    }

    /**
     * Halaman setting sinkronisasi
     */
    public function index()
    {
        if (!hasPermission('view_woo_sync')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $user = session('user');
        $branchId = $user['branch_id'] ?? null;

        // Get current settings (create if not exists)
        $webhookSetting = $this->syncSettingModel->getSetting('woo_webhook', $branchId);
        if (!$webhookSetting) {
            $this->syncSettingModel->insert([
                'feature_name' => 'woo_webhook',
                'is_active' => 0,
                'branch_id' => $branchId,
                'test_passed' => 0,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            $webhookSetting = $this->syncSettingModel->getSetting('woo_webhook', $branchId);
        }

        $cronSetting = $this->syncSettingModel->getSetting('woo_cron', $branchId);
        if (!$cronSetting) {
            $this->syncSettingModel->insert([
                'feature_name' => 'woo_cron',
                'is_active' => 0,
                'branch_id' => $branchId,
                'auto_verify_time' => '22:00:00',
                'sync_interval' => 30,
                'test_passed' => 0,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            $cronSetting = $this->syncSettingModel->getSetting('woo_cron', $branchId);
        }

        $autoVerifySetting = $this->syncSettingModel->getSetting('woo_auto_verify', $branchId);
        if (!$autoVerifySetting) {
            $this->syncSettingModel->insert([
                'feature_name' => 'woo_auto_verify',
                'is_active' => 0,
                'branch_id' => $branchId,
                'auto_verify_time' => '22:00:00',
                'test_passed' => 1, // Auto-verify doesn't need test
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            $autoVerifySetting = $this->syncSettingModel->getSetting('woo_auto_verify', $branchId);
        }

        // Get recent logs
        $recentLogs = $this->syncLogModel->getLogs([
            'branch_id' => $branchId
        ]);
        $recentLogs = array_slice($recentLogs, 0, 20); // Last 20 logs

        // Get stats for today
        $stats = $this->syncLogModel->getStats(date('Y-m-d'), date('Y-m-d'));

        $data = [
            'title' => 'Sinkronisasi WooCommerce',
            'webhook_setting' => $webhookSetting,
            'cron_setting' => $cronSetting,
            'auto_verify_setting' => $autoVerifySetting,
            'recent_logs' => $recentLogs,
            'stats' => $stats
        ];

        return view('inventarisasi/woo_sync/index', $data);
    }

    /**
     * Test connection ke WooCommerce API
     */
    public function testConnection()
    {
        if (!hasPermission('manage_woo_sync')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ]);
        }

        try {
            // Load WooCommerce config
            $wooConfig = $this->getWooConfig();
            $client = \Config\Services::curlrequest();

            // Test request - get orders dengan limit 1
            $params = [
                'consumer_key' => $wooConfig['consumer_key'],
                'consumer_secret' => $wooConfig['consumer_secret'],
                'per_page' => 1
            ];

            $response = $client->request('GET', $wooConfig['url'] . '/wp-json/wc/v3/orders', [
                'query' => $params,
                'http_errors' => false
            ]);

            $statusCode = $response->getStatusCode();

            if ($statusCode === 200) {
                $data = json_decode($response->getBody(), true);

                // Log success
                $this->syncLogModel->logActivity(
                    'manual',
                    'test_connection',
                    'success',
                    'Test koneksi berhasil'
                );

                return $this->response->setJSON([
                    'success' => true,
                    'message' => '✅ Koneksi WooCommerce berhasil!',
                    'data' => [
                        'site_url' => $wooConfig['url'],
                        'status' => 'Connected',
                        'test_orders' => count($data) . ' order(s) found'
                    ]
                ]);
            } else {
                throw new \Exception('HTTP Status: ' . $statusCode);
            }

        } catch (\Exception $e) {
            // Log error
            $this->syncLogModel->logActivity(
                'manual',
                'test_connection',
                'failed',
                'Test koneksi gagal: ' . $e->getMessage()
            );

            return $this->response->setJSON([
                'success' => false,
                'message' => '❌ Koneksi gagal: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Test fetch orders (DRY RUN - tidak insert ke database)
     */
    public function testFetchOrders()
    {
        if (!hasPermission('manage_woo_sync')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ]);
        }

        $tanggal = $this->request->getPost('tanggal');

        if (!$tanggal) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Tanggal harus diisi'
            ]);
        }

        try {
            $wooConfig = $this->getWooConfig();
            $client = \Config\Services::curlrequest();

            // Fetch orders untuk tanggal tersebut
            $params = [
                'consumer_key' => $wooConfig['consumer_key'],
                'consumer_secret' => $wooConfig['consumer_secret'],
                'after' => $tanggal . 'T00:00:00',
                'before' => $tanggal . 'T23:59:59',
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

            // Parse & validate data
            $previewData = [];
            $stats = [
                'total_orders' => 0,
                'total_amount' => 0,
                'status_breakdown' => [],
                'warnings' => [],
                'missing_skus' => []
            ];

            $user = session('user');
            $branchId = $user['branch_id'] ?? 1;

            foreach ($orders as $order) {
                $warnings = [];
                $missingSkus = [];

                // Get customer name (use default if empty, like old Penjualan controller)
                $customerName = trim(($order['billing']['first_name'] ?? '') . ' ' . ($order['billing']['last_name'] ?? ''));
                if (empty($customerName)) {
                    $customerName = 'Customer Online #' . $order['id'];
                }

                // Validate items & check SKU
                if (empty($order['line_items'])) {
                    $warnings[] = 'Tidak ada item';
                } else {
                    foreach ($order['line_items'] as $item) {
                        // Check if SKU exists in database
                        $barang = $this->barangModel
                            ->where('branch_id', $branchId)
                            ->where('sku', $item['sku'])
                            ->first();

                        if (!$barang) {
                            $missingSkus[] = $item['sku'];
                            $warnings[] = "SKU {$item['sku']} tidak ditemukan di database";
                        } else {
                            // Check stock (only for completed orders)
                            if (in_array($order['status'], ['completed', 'processing'])) {
                                if ($barang['stok'] < $item['quantity']) {
                                    $warnings[] = "Stok {$item['name']} tidak cukup (tersedia: {$barang['stok']}, dibutuhkan: {$item['quantity']})";
                                }
                            }
                        }
                    }
                }

                $previewData[] = [
                    'order_id' => $order['id'],
                    'order_number' => $order['number'],
                    'tanggal' => $order['date_created'],
                    'customer' => $customerName,
                    'phone' => $order['billing']['phone'] ?? '-',
                    'status' => $order['status'],
                    'total' => (float)$order['total'],
                    'items_count' => count($order['line_items']),
                    'items' => array_map(function($item) {
                        // Hitung harga asli (sebelum diskon)
                        $qty = (int)($item['quantity'] ?? 0);
                        $subtotalBeforeDiscount = (float)($item['subtotal'] ?? 0);
                        $hargaAsli = $qty > 0 ? ($subtotalBeforeDiscount / $qty) : 0;
                        
                        // Subtotal setelah diskon
                        $subtotalAfterDiscount = (float)($item['total'] ?? 0);
                        
                        // Diskon per item
                        $diskonPerItem = $qty > 0 ? (($subtotalBeforeDiscount - $subtotalAfterDiscount) / $qty) : 0;
                        
                        return [
                            'sku' => $item['sku'],
                            'name' => $item['name'],
                            'qty' => $qty,
                            'price' => $hargaAsli, // Harga SEBELUM diskon
                            'diskon' => $diskonPerItem,
                            'subtotal' => $subtotalAfterDiscount
                        ];
                    }, $order['line_items']),
                    'warnings' => $warnings,
                    'will_be_verified' => $order['status'] == 'completed' ? 'Ya (otomatis jam 22:00)' : 'Tidak (masih pending)',
                    'has_issues' => !empty($warnings)
                ];

                // Update stats
                $stats['total_orders']++;
                $stats['total_amount'] += (float)$order['total'];

                if (!isset($stats['status_breakdown'][$order['status']])) {
                    $stats['status_breakdown'][$order['status']] = 0;
                }
                $stats['status_breakdown'][$order['status']]++;

                if (!empty($warnings)) {
                    $stats['warnings'] = array_merge($stats['warnings'], $warnings);
                }

                if (!empty($missingSkus)) {
                    $stats['missing_skus'] = array_merge($stats['missing_skus'], $missingSkus);
                }
            }

            // Remove duplicates from warnings and missing SKUs
            $stats['warnings'] = array_unique($stats['warnings']);
            $stats['missing_skus'] = array_unique($stats['missing_skus']);

            // Log test
            $this->syncLogModel->logActivity(
                'manual',
                'test_fetch',
                'success',
                "Test fetch {$stats['total_orders']} orders untuk tanggal {$tanggal}",
                ['tanggal' => $tanggal, 'total_orders' => $stats['total_orders']]
            );

            return $this->response->setJSON([
                'success' => true,
                'message' => '✅ Test berhasil! Silakan review data di bawah.',
                'data' => [
                    'orders' => $previewData,
                    'stats' => $stats
                ]
            ]);

        } catch (\Exception $e) {
            $this->syncLogModel->logActivity(
                'manual',
                'test_fetch',
                'failed',
                'Test fetch gagal: ' . $e->getMessage()
            );

            return $this->response->setJSON([
                'success' => false,
                'message' => '❌ Error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Mark test as passed
     */
    public function markTestPassed()
    {
        if (!hasPermission('manage_woo_sync')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ]);
        }

        $user = session('user');
        $userId = $user['id'];
        $branchId = $user['branch_id'] ?? null;

        // Mark both features as test passed
        $this->syncSettingModel->markTestPassed('woo_webhook', $userId, $branchId);
        $this->syncSettingModel->markTestPassed('woo_cron', $userId, $branchId);

        $this->syncLogModel->logActivity(
            'manual',
            'test_passed',
            'success',
            'Test berhasil dilakukan oleh ' . $user['username']
        );

        return $this->response->setJSON([
            'success' => true,
            'message' => '✅ Test berhasil! Anda sekarang bisa mengaktifkan fitur sinkronisasi.'
        ]);
    }

    /**
     * Enable/disable features
     */
    public function toggleFeature()
    {
        if (!hasPermission('manage_woo_sync')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ]);
        }

        $featureName = $this->request->getPost('feature');
        $isActive = $this->request->getPost('is_active');

        $user = session('user');
        $userId = $user['id'];
        $branchId = $user['branch_id'] ?? null;

        // Validate feature
        if (!in_array($featureName, ['woo_webhook', 'woo_cron'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Feature tidak valid'
            ]);
        }

        // Check if test passed
        $setting = $this->syncSettingModel->getSetting($featureName, $branchId);
        if (!$setting || $setting['test_passed'] != 1) {
            return $this->response->setJSON([
                'success' => false,
                'message' => '❌ Anda harus melakukan test terlebih dahulu!'
            ]);
        }

        // Toggle feature
        if ($isActive == '1') {
            $result = $this->syncSettingModel->activateFeature($featureName, $userId, $branchId);
            $action = 'activated';
        } else {
            $result = $this->syncSettingModel->deactivateFeature($featureName, $userId, $branchId);
            $action = 'deactivated';
        }

        if ($result) {
            $this->syncLogModel->logActivity(
                'manual',
                'feature_' . $action,
                'success',
                "Feature {$featureName} {$action} oleh " . $user['username']
            );

            return $this->response->setJSON([
                'success' => true,
                'message' => "✅ Feature {$featureName} berhasil " . ($action == 'activated' ? 'diaktifkan' : 'dinonaktifkan')
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => '❌ Gagal mengubah status feature'
        ]);
    }

    /**
     * Update cron settings (jam auto-verify dan interval sync)
     */
    public function updateCronSettings()
    {
        if (!hasPermission('manage_woo_sync')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ]);
        }

        $autoVerifyTime = $this->request->getPost('auto_verify_time');
        $syncInterval = $this->request->getPost('sync_interval');
        $autoVerifyEnabled = $this->request->getPost('auto_verify_enabled') === 'true' ? 1 : 0;

        // Validate
        if (!$autoVerifyTime || !$syncInterval) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Jam auto-verify dan interval sync harus diisi'
            ]);
        }

        // Validate time format (HH:MM)
        if (!preg_match('/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/', $autoVerifyTime)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Format jam tidak valid. Gunakan format HH:MM (contoh: 22:00)'
            ]);
        }

        // Validate interval (15, 30, 60, 120 minutes)
        if (!in_array($syncInterval, ['15', '30', '60', '120'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Interval sync harus 15, 30, 60, atau 120 menit'
            ]);
        }

        $user = session('user');
        $userId = $user['id'];
        $branchId = $user['branch_id'] ?? null;

        // Update settings untuk cron
        $cronSetting = $this->syncSettingModel->getSetting('woo_cron', $branchId);
        
        if ($cronSetting) {
            $this->syncSettingModel->updateSetting('woo_cron', [
                'auto_verify_time' => $autoVerifyTime . ':00',
                'sync_interval' => $syncInterval,
                'updated_by' => $userId
            ], $branchId);
        } else {
            // Create if not exists
            $this->syncSettingModel->insert([
                'feature_name' => 'woo_cron',
                'auto_verify_time' => $autoVerifyTime . ':00',
                'sync_interval' => $syncInterval,
                'branch_id' => $branchId,
                'updated_by' => $userId,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }

        // Update/Create auto_verify setting
        $autoVerifySetting = $this->syncSettingModel->getSetting('woo_auto_verify', $branchId);
        
        if ($autoVerifySetting) {
            $this->syncSettingModel->updateSetting('woo_auto_verify', [
                'is_active' => $autoVerifyEnabled,
                'auto_verify_time' => $autoVerifyTime . ':00',
                'test_passed' => 1, // Auto-verify doesn't need test
                'updated_by' => $userId
            ], $branchId);
        } else {
            // Create if not exists
            $this->syncSettingModel->insert([
                'feature_name' => 'woo_auto_verify',
                'is_active' => $autoVerifyEnabled,
                'auto_verify_time' => $autoVerifyTime . ':00',
                'branch_id' => $branchId,
                'test_passed' => 1, // Auto-verify doesn't need test
                'updated_by' => $userId,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }

        $autoVerifyStatus = $autoVerifyEnabled ? 'AKTIF' : 'NONAKTIF';
        $this->syncLogModel->logActivity(
            'manual',
            'update_cron_settings',
            'success',
            "Setting cron diupdate: Auto-verify {$autoVerifyStatus} jam {$autoVerifyTime}, Interval {$syncInterval} menit oleh " . $user['username']
        );

        return $this->response->setJSON([
            'success' => true,
            'message' => '✅ Setting cron berhasil diupdate'
        ]);
    }

    /**
     * Get WooCommerce configuration
     */
    private function getWooConfig()
    {
        return [
            'url' => 'https://casandraonline.com',
            'consumer_key' => 'ck_9a8f2d9f3ca00b77aed966e3a6d84a7b68bb27fb',
            'consumer_secret' => 'cs_e5b6ec67b14c8c5016b74c9bccb6810662fa0d3a'
        ];
    }

    /**
     * Webhook endpoint - terima order dari WooCommerce
     */
    public function webhook()
    {
        // Handle GET request (for testing)
        if ($this->request->getMethod() === 'get') {
            return $this->response->setJSON([
                'status' => 'ok',
                'message' => 'Webhook endpoint is ready',
                'url' => current_url(),
                'method' => 'POST required for actual webhook'
            ]);
        }

        // Get raw POST data
        $rawData = file_get_contents('php://input');
        $webhookData = json_decode($rawData, true);

        // Get active branch ID
        $branchId = $this->getActiveBranchId();

        // Check if webhook is enabled (ambil setting dari branch 1 atau NULL)
        $isWebhookActive = $this->syncSettingModel->isActive('woo_webhook', 1) || 
                          $this->syncSettingModel->isActive('woo_webhook', null);

        if (!$isWebhookActive) {
            $this->syncLogModel->logActivity('webhook', 'order_received', 'failed', 
                'Webhook nonaktif', ['raw_data' => substr($rawData, 0, 500)], null, $branchId);
            return $this->response->setJSON(['status' => 'webhook_disabled']);
        }

        try {
            // Validate webhook data
            if (empty($webhookData) || !isset($webhookData['id'])) {
                throw new \Exception('Invalid webhook data');
            }

            $order = $webhookData;
            $orderId = $order['id'];
            $orderNumber = $order['number'] ?? $orderId;
            $orderStatus = $order['status'] ?? 'unknown';

            // Check if order already exists
            $existing = $this->riwayatPenjualanModel
                ->where('order_id', $orderId)
                ->where('sumber', 'WooCommerce')
                ->first();

            // Handle CANCELLED orders
            if ($orderStatus === 'cancelled') {
                $this->handleCancelOrder($order, 'webhook', $existing);
                return $this->response->setJSON(['status' => 'success', 'action' => 'cancelled']);
            }

            // Handle REFUNDS - TETAP masuk ke penjualan (untuk fitur retur konsumen)
            $refunds = $order['refunds'] ?? [];
            if (!empty($refunds)) {
                // REFUND TETAP MASUK KE PENJUALAN - tidak dihapus
                // User akan handle manual via fitur retur konsumen
                $this->handleRefund($order, 'webhook', $existing);
                // Tetap lanjutkan proses insert/update order
            }

            // Accept PROCESSING and COMPLETED orders
            if (!in_array($orderStatus, ['processing', 'completed'])) {
                $this->syncLogModel->logActivity('webhook', 'order_skipped', 'warning', 
                    "Order #{$orderNumber} skipped (status: {$orderStatus})", 
                    ['order_id' => $orderId], $orderId, $branchId);
                return $this->response->setJSON(['status' => 'skipped', 'reason' => 'invalid_status']);
            }

            // If order already exists, UPDATE it
            if ($existing) {
                // Update existing order
                $result = $this->updateOrder($order, $existing, 'webhook');
                
                if ($result['success']) {
                    return $this->response->setJSON([
                        'status' => 'success',
                        'action' => 'updated',
                        'message' => $result['message'],
                        'riwayat_id' => $existing['id']
                    ]);
                } else {
                    return $this->response->setJSON([
                        'status' => 'failed',
                        'action' => 'update',
                        'message' => $result['message']
                    ]);
                }
            }

            // Process order
            $result = $this->processOrder($order, 'webhook');

            if ($result['success']) {
                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => $result['message'],
                    'riwayat_id' => $result['riwayat_id']
                ]);
            } else {
                return $this->response->setJSON([
                    'status' => 'failed',
                    'message' => $result['message']
                ]);
            }

        } catch (\Exception $e) {
            $this->syncLogModel->logActivity('webhook', 'error', 'failed', 
                'Webhook error: ' . $e->getMessage(), ['raw_data' => substr($rawData, 0, 500)], null, $branchId);
            
            return $this->response->setJSON([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Update existing order in riwayat_penjualan
     */
    private function updateOrder($order, $existing, $syncType = 'webhook')
    {
        $orderId = $order['id'];
        $orderNumber = $order['number'] ?? $orderId;
        $orderStatus = $order['status'] ?? 'unknown';
        $riwayatId = $existing['id'];
        
        try {
            // Get current order data
            $tanggal = date('Y-m-d H:i:s', strtotime($order['date_created']));
            $total = (float)$order['total'];
            
            // Prepare update data
            $updateData = [
                'tanggal' => $tanggal,
                'total' => $total
            ];
            
            // If status changed from processing to completed, keep verifikasi = 0 (pending)
            // Auto-verify akan handle ini di jam 22:00
            $statusChanged = false;
            if ($existing['verifikasi'] == 0 && $orderStatus == 'completed') {
                $statusChanged = true;
                $this->syncLogModel->logActivity(
                    $syncType,
                    'order_status_changed',
                    'success',
                    "Order #{$orderNumber} status changed: processing → completed (tetap pending, tunggu auto-verify)",
                    ['order_id' => $orderId, 'riwayat_id' => $riwayatId]
                );
            }
            
            // Update riwayat_penjualan
            $this->riwayatPenjualanModel->update($riwayatId, $updateData);
            
            // Delete old details
            $this->detailPenjualanModel
                ->where('riwayat_id', $riwayatId)
                ->delete();
            
            // Re-insert detail penjualan with latest data
            $branchId = $existing['branch_id'];
            foreach ($order['line_items'] as $item) {
                $sku = $item['sku'] ?? '';
                $nama = $item['name'] ?? '';
                $qty = (int)($item['quantity'] ?? 0);
                
                $subtotalBeforeDiscount = (float)($item['subtotal'] ?? 0);
                $hargaAsli = $qty > 0 ? ($subtotalBeforeDiscount / $qty) : 0;
                $subtotalAfterDiscount = (float)($item['total'] ?? 0);
                $diskonTotal = $subtotalBeforeDiscount - $subtotalAfterDiscount;
                $diskonPerItem = $qty > 0 ? ($diskonTotal / $qty) : 0;
                
                $barang = $this->barangModel
                    ->where('branch_id', $branchId)
                    ->where('sku', $sku)
                    ->first();
                
                if ($barang) {
                    $this->detailPenjualanModel->insert([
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
            
            $action = $statusChanged ? 'updated (status changed)' : 'updated (data refresh)';
            $this->syncLogModel->logActivity(
                $syncType,
                'order_updated',
                'success',
                "Order #{$orderNumber} {$action}",
                ['order_id' => $orderId, 'riwayat_id' => $riwayatId, 'status' => $orderStatus]
            );
            
            return [
                'success' => true,
                'message' => "Order #{$orderNumber} berhasil diupdate"
            ];
            
        } catch (\Exception $e) {
            $this->syncLogModel->logActivity(
                $syncType,
                'order_update_failed',
                'failed',
                "Order #{$orderNumber} gagal diupdate: " . $e->getMessage(),
                ['order_id' => $orderId, 'riwayat_id' => $riwayatId]
            );
            
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Process WooCommerce order - insert ke riwayat_penjualan dengan status pending
     */
    private function processOrder($order, $syncType = 'webhook')
    {
        $orderId = $order['id'];
        $orderNumber = $order['number'] ?? $orderId;
        $tanggal = date('Y-m-d H:i:s', strtotime($order['date_created']));
        
        // Get customer name (use default if empty)
        $customerName = trim(($order['billing']['first_name'] ?? '') . ' ' . ($order['billing']['last_name'] ?? ''));
        if (empty($customerName)) {
            $customerName = 'Customer Online #' . $orderId;
        }

        $phone = $order['billing']['phone'] ?? '-';
        $total = (float)$order['total'];
        
        // Default branch_id (bisa disesuaikan)
        $branchId = 1;

        try {
            // Validate line items
            if (empty($order['line_items'])) {
                throw new \Exception('Order tidak ada item');
            }

            // Prepare items data
            $items = [];
            $totalQty = 0;
            $grandTotal = 0;

            foreach ($order['line_items'] as $item) {
                $sku = $item['sku'] ?? '';
                $nama = $item['name'] ?? '';
                $qty = (int)($item['quantity'] ?? 0);
                
                // Harga asli (sebelum diskon) dari subtotal / qty
                $subtotalBeforeDiscount = (float)($item['subtotal'] ?? 0);
                $hargaAsli = $qty > 0 ? ($subtotalBeforeDiscount / $qty) : 0;
                
                // Subtotal akhir (setelah diskon) dari total
                $subtotalAfterDiscount = (float)($item['total'] ?? 0);
                
                // Hitung diskon total untuk item ini
                $diskonTotal = $subtotalBeforeDiscount - $subtotalAfterDiscount;
                
                // Diskon per item (untuk tampilan)
                $diskonPerItem = $qty > 0 ? ($diskonTotal / $qty) : 0;

                // Check SKU di database
                $barang = $this->barangModel
                    ->where('branch_id', $branchId)
                    ->where('sku', $sku)
                    ->first();

                if (!$barang) {
                    throw new \Exception("SKU {$sku} tidak ditemukan di database");
                }

                $items[] = [
                    'sku' => $sku,
                    'nama_barang' => $nama,
                    'harga_jual' => $hargaAsli, // Harga SEBELUM diskon
                    'qty' => $qty,
                    'diskon' => $diskonPerItem, // Diskon per item
                    'subtotal' => $subtotalAfterDiscount, // Subtotal SETELAH diskon
                    'barang_id' => $barang['id']
                ];

                $totalQty += $qty;
                $grandTotal += $subtotalAfterDiscount;
            }

            // Insert ke riwayat_penjualan dengan status pending
            $riwayatId = $this->riwayatPenjualanModel->insert([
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
                $this->detailPenjualanModel->insert([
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

            // Log success
            $this->syncLogModel->logActivity(
                $syncType,
                'order_created',
                'success',
                "Order #{$orderNumber} berhasil diimport ke riwayat (status: pending)",
                [
                    'order_id' => $orderId,
                    'riwayat_id' => $riwayatId,
                    'customer' => $customerName,
                    'total' => $grandTotal
                ]
            );

            return [
                'success' => true,
                'message' => "Order #{$orderNumber} berhasil diimport",
                'riwayat_id' => $riwayatId
            ];

        } catch (\Exception $e) {
            // Log error
            $this->syncLogModel->logActivity(
                $syncType,
                'order_failed',
                'failed',
                "Order #{$orderNumber} gagal diimport: " . $e->getMessage(),
                ['order_id' => $orderId]
            );

            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Handle order cancellation from WooCommerce
     * Jika masih pending (verifikasi=0) → delete dari riwayat
     * Jika sudah verified (verifikasi=1) → tidak dihapus (sudah masuk laporan penjualan)
     */
    private function handleCancelOrder($order, $syncType = 'webhook', $existing = null)
    {
        $orderId = $order['id'];
        $orderNumber = $order['number'] ?? $orderId;

        try {
            // Gunakan existing jika sudah di-pass, atau cari lagi
            $riwayat = $existing;
            if (!$riwayat) {
                $riwayat = $this->riwayatPenjualanModel
                    ->where('order_id', $orderId)
                    ->where('sumber', 'WooCommerce')
                    ->first();
            }

            if (!$riwayat) {
                $this->syncLogModel->logActivity(
                    $syncType,
                    'order_cancel_not_found',
                    'warning',
                    "Order #{$orderNumber} dibatalkan tapi tidak ditemukan di riwayat",
                    ['order_id' => $orderId]
                );
                return;
            }

            // Jika masih pending (belum verified), hapus dari riwayat
            if ($riwayat['verifikasi'] == 0) {
                // Hapus detail terlebih dahulu
                $this->detailPenjualanModel
                    ->where('riwayat_id', $riwayat['id'])
                    ->delete();

                // Hapus riwayat
                $this->riwayatPenjualanModel->delete($riwayat['id']);

                $this->syncLogModel->logActivity(
                    $syncType,
                    'order_cancelled',
                    'success',
                    "Order #{$orderNumber} dibatalkan & dihapus dari riwayat (masih pending)",
                    ['order_id' => $orderId, 'riwayat_id' => $riwayat['id']]
                );
            } else {
                // Sudah verified → JANGAN DIHAPUS, biarkan tetap di laporan penjualan
                $this->syncLogModel->logActivity(
                    $syncType,
                    'order_cancelled_verified',
                    'warning',
                    "Order #{$orderNumber} dibatalkan tapi sudah verified (Rp " . number_format($riwayat['total'], 0, ',', '.') . "). Order TIDAK dihapus dari laporan penjualan. Silakan buat retur konsumen jika diperlukan.",
                    ['order_id' => $orderId, 'riwayat_id' => $riwayat['id']]
                );
            }

        } catch (\Exception $e) {
            $this->syncLogModel->logActivity(
                $syncType,
                'order_cancel_error',
                'failed',
                "Error cancel order #{$orderNumber}: " . $e->getMessage(),
                ['order_id' => $orderId]
            );
        }
    }

    /**
     * Handle refund from WooCommerce
     * REFUND TETAP MASUK KE PENJUALAN - User punya fitur retur konsumen untuk handle ini
     * Refund yang terjadi di tanggal X akan diproses manual via retur konsumen
     * sehingga tidak memotong penjualan di tanggal asli order, tapi di tanggal retur
     */
    private function handleRefund($order, $syncType = 'webhook', $existing = null)
    {
        $orderId = $order['id'];
        $orderNumber = $order['number'] ?? $orderId;
        
        // Get refund info dari order
        $refunds = $order['refunds'] ?? [];
        $totalRefunded = 0;
        $refundDetails = [];
        
        foreach ($refunds as $refund) {
            $totalRefunded += abs(floatval($refund['total'] ?? 0));
            $refundDate = isset($refund['date_created']) ? date('d/m/Y H:i', strtotime($refund['date_created'])) : '-';
            $refundDetails[] = "Refund #{$refund['id']} (Rp " . number_format(abs(floatval($refund['total'] ?? 0)), 0, ',', '.') . ") tanggal {$refundDate}";
        }

        try {
            // Gunakan existing jika sudah di-pass, atau cari lagi
            $riwayat = $existing;
            if (!$riwayat) {
                $riwayat = $this->riwayatPenjualanModel
                    ->where('order_id', $orderId)
                    ->where('sumber', 'WooCommerce')
                    ->first();
            }

            if (!$riwayat) {
                $this->syncLogModel->logActivity(
                    $syncType,
                    'refund_order_not_found',
                    'warning',
                    "Refund untuk order #{$orderNumber} (Rp " . number_format($totalRefunded, 0, ',', '.') . ") tapi order tidak ditemukan di riwayat",
                    ['order_id' => $orderId]
                );
                return;
            }

            // PENTING: Order TETAP MASUK KE PENJUALAN (tidak dihapus)
            // User akan handle refund manual via fitur RETUR KONSUMEN
            // Dengan cara ini, penjualan di tanggal X tetap tercatat,
            // dan retur akan memotong penjualan di tanggal retur diproses
            $message = "⚠️ Order #{$orderNumber} ada REFUND (Rp " . number_format($totalRefunded, 0, ',', '.') . "). "
                     . "Order TETAP MASUK ke penjualan. "
                     . "Detail: " . implode(', ', $refundDetails) . ". "
                     . "⚠️ PENTING: Silakan buat RETUR KONSUMEN secara manual untuk order ini, "
                     . "agar pengembalian dana tercatat di tanggal retur (bukan tanggal penjualan asli).";
                     
            $this->syncLogModel->logActivity(
                $syncType,
                'refund_detected',
                'warning',
                $message,
                [
                    'order_id' => $orderId,
                    'riwayat_id' => $riwayat['id'],
                    'refund_amount' => $totalRefunded,
                    'refund_count' => count($refunds)
                ]
            );

        } catch (\Exception $e) {
            $this->syncLogModel->logActivity(
                $syncType,
                'refund_error',
                'failed',
                "Error handle refund order #{$orderNumber}: " . $e->getMessage(),
                ['order_id' => $orderId]
            );
        }
    }

    /**
     * HTTP Endpoint untuk Cron Backup Sync
     * URL: /inventarisasi/woo-sync/cron-backup-sync
     */
    public function cronBackupSync()
    {
        // Check if cron is active
        if (!$this->syncSettingModel->isActive('woo_cron')) {
            die(json_encode(['success' => false, 'message' => 'Cron sync is inactive']));
        }

        try {
            $client = \Config\Services::curlrequest();
            $wooConfig = $this->getWooConfig();
            $branchId = $this->getActiveBranchId();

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
                throw new \Exception('WooCommerce API Error: ' . $response->getStatusCode());
            }

            $orders = json_decode($response->getBody(), true);
            
            if (empty($orders)) {
                $this->syncLogModel->logActivity('cron', 'backup_sync', 'success', 'Backup sync: 0 orders found', null, null, $branchId);
                die(json_encode(['success' => true, 'message' => 'No orders to sync', 'data' => ['new' => 0, 'updated' => 0, 'skipped' => 0]]));
            }
            
            $newOrders = 0;
            $updated = 0;
            $skipped = 0;

            foreach ($orders as $order) {
                $orderId = $order['id'];
                $status = $order['status'];
                $total = floatval($order['total']);

                // Skip only if status is not valid (allow total 0 for 100% discount orders)
                if (!in_array($status, ['processing', 'completed', 'cancelled'])) {
                    $skipped++;
                    continue;
                }

                $existing = $this->riwayatPenjualanModel
                    ->where('order_id', $orderId)
                    ->where('sumber', 'WooCommerce')
                    ->first();

                if ($status === 'cancelled') {
                    if ($existing && $existing['verifikasi'] == 0) {
                        $this->detailPenjualanModel->where('riwayat_id', $existing['id'])->delete();
                        $this->riwayatPenjualanModel->delete($existing['id']);
                    }
                    $skipped++;
                    continue;
                }

                if ($existing) {
                    $this->updateOrder($order, $existing, 'cron');
                    $updated++;
                } else {
                    $result = $this->processOrder($order, 'cron');
                    if ($result['success']) {
                        $newOrders++;
                    } else {
                        $skipped++;
                    }
                }
            }

            // Update last_sync
            $this->syncSettingModel->updateSetting('woo_cron', [
                'last_sync' => date('Y-m-d H:i:s')
            ], $branchId);

            $this->syncLogModel->logActivity('cron', 'backup_sync', 'success', "Backup sync: {$newOrders} new, {$updated} updated, {$skipped} skipped", null, null, $branchId);

            die(json_encode(['success' => true, 'message' => 'Backup sync completed', 'data' => ['new' => $newOrders, 'updated' => $updated, 'skipped' => $skipped]]));

        } catch (\Exception $e) {
            $branchId = $branchId ?? $this->getActiveBranchId();
            $this->syncLogModel->logActivity('cron', 'backup_sync', 'failed', 'Error: ' . $e->getMessage(), null, null, $branchId);
            
            http_response_code(500);
            die(json_encode(['success' => false, 'message' => $e->getMessage()]));
        }
    }

    /**
     * HTTP Endpoint untuk Cron Auto-Verify
     * URL: /inventarisasi/woo-sync/cron-auto-verify
     */
    public function cronAutoVerify()
    {
        // Check if auto_verify is active
        if (!$this->syncSettingModel->isActive('woo_auto_verify')) {
            die(json_encode(['success' => false, 'message' => 'Auto-verify is inactive']));
        }

        try {
            $branchId = $this->getActiveBranchId();
            $today = date('Y-m-d');

            // Get pending orders
            $pendingOrders = $this->riwayatPenjualanModel
                ->where('sumber', 'WooCommerce')
                ->where('branch_id', $branchId)
                ->where('verifikasi', 0)
                ->where('DATE(tanggal)', $today)
                ->findAll();

            if (empty($pendingOrders)) {
                $this->syncLogModel->logActivity('cron', 'auto_verify', 'success', 'Auto-verify: 0 orders to verify', null, null, $branchId);
                die(json_encode(['success' => true, 'message' => 'No pending orders to verify', 'data' => ['verified' => 0]]));
            }

            $verifiedCount = 0;

            foreach ($pendingOrders as $riwayat) {
                $riwayatId = $riwayat['id'];
                $orderId = $riwayat['order_id'];

                // Get items
                $items = $this->detailPenjualanModel
                    ->where('riwayat_id', $riwayatId)
                    ->findAll();

                if (empty($items)) {
                    continue;
                }

                // Reduce stock
                foreach ($items as $item) {
                    $barang = $this->barangModel
                        ->where('sku', $item['sku'])
                        ->where('branch_id', $branchId)
                        ->first();

                    if ($barang) {
                        $stokAwal = intval($barang['stok']);
                        $stokAkhir = $stokAwal - intval($item['qty']);

                        $this->barangModel->update($barang['id'], ['stok' => $stokAkhir]);

                        // Log
                        $barangLogModel = new \App\Models\BarangLogModel();
                        $barangLogModel->insert([
                            'barang_id' => $barang['id'],
                            'aksi' => 'auto_verify_woocommerce',
                            'stok_awal' => $stokAwal,
                            'stok_akhir' => $stokAkhir,
                            'user_id' => null,
                            'keterangan' => "Auto-verify Order #{$orderId}",
                            'created_at' => date('Y-m-d H:i:s')
                        ]);
                    }
                }

                // Update verifikasi
                $this->riwayatPenjualanModel->update($riwayatId, [
                    'verifikasi' => 1,
                    'verified_by' => 'system_auto_verify',
                    'verified_at' => date('Y-m-d H:i:s')
                ]);

                $verifiedCount++;
            }

            $this->syncLogModel->logActivity('cron', 'auto_verify', 'success', "Auto-verify: {$verifiedCount} orders verified", null, null, $branchId);

            die(json_encode(['success' => true, 'message' => 'Auto-verify completed', 'data' => ['verified' => $verifiedCount]]));

        } catch (\Exception $e) {
            $branchId = $branchId ?? $this->getActiveBranchId();
            $this->syncLogModel->logActivity('cron', 'auto_verify', 'failed', 'Error: ' . $e->getMessage(), null, null, $branchId);
            
            http_response_code(500);
            die(json_encode(['success' => false, 'message' => $e->getMessage()]));
        }
    }

    /**
     * View logs
     */
    public function logs()
    {
        if (!hasPermission('view_woo_sync')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $filters = [
            'sync_type' => $this->request->getGet('sync_type'),
            'status' => $this->request->getGet('status'),
            'start_date' => $this->request->getGet('start_date') ?: date('Y-m-d', strtotime('-7 days')),
            'end_date' => $this->request->getGet('end_date') ?: date('Y-m-d')
        ];

        $perPage = 50; // 50 logs per page
        $page = $this->request->getGet('page') ?: 1;

        $logs = $this->syncLogModel->getLogs($filters, $perPage, $page);
        $pager = $this->syncLogModel->pager;
        $stats = $this->syncLogModel->getStats($filters['start_date'], $filters['end_date']);

        $data = [
            'title' => 'Log Sinkronisasi',
            'logs' => $logs,
            'pager' => $pager,
            'stats' => $stats,
            'filters' => $filters
        ];

        return view('inventarisasi/woo_sync/logs', $data);
    }
}
