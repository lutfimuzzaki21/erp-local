<?php
namespace App\Controllers\Inventarisasi;

use App\Controllers\BaseController;
use App\Models\RiwayatPenjualanModel;
use App\Models\DetailPenjualanModel;
use App\Models\SyncLogModel;
use App\Models\SyncSettingModel;

class BackupController extends BaseController
{
    protected $riwayatPenjualanModel;
    protected $detailPenjualanModel;
    protected $syncLogModel;
    protected $syncSettingModel;
    protected $backupPath;

    public function __construct()
    {
        $this->riwayatPenjualanModel = new RiwayatPenjualanModel();
        $this->detailPenjualanModel = new DetailPenjualanModel();
        $this->syncLogModel = new SyncLogModel();
        $this->syncSettingModel = new SyncSettingModel();
        
        // Backup directory
        $this->backupPath = WRITEPATH . 'backups/woocommerce/';
        
        // Create directory if not exists
        if (!is_dir($this->backupPath)) {
            mkdir($this->backupPath, 0755, true);
        }
    }

    /**
     * Backup WooCommerce Orders to JSON file
     */
    public function backupOrders()
    {
        try {
            $date = $this->request->getGet('date') ?: date('Y-m-d');
            $branchId = session('user.branch_id') ?? 1;

            // Get orders for the date
            $orders = $this->riwayatPenjualanModel
                ->where('sumber', 'WooCommerce')
                ->where('branch_id', $branchId)
                ->where('DATE(tanggal)', $date)
                ->findAll();

            if (empty($orders)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'No orders found for ' . $date
                ]);
            }

            // Get order details
            foreach ($orders as &$order) {
                $order['items'] = $this->detailPenjualanModel
                    ->where('riwayat_id', $order['id'])
                    ->findAll();
            }

            // Create backup file
            $filename = 'orders_' . str_replace('-', '', $date) . '_' . time() . '.json';
            $filepath = $this->backupPath . $filename;

            $backupData = [
                'backup_date' => date('Y-m-d H:i:s'),
                'order_date' => $date,
                'branch_id' => $branchId,
                'total_orders' => count($orders),
                'orders' => $orders
            ];

            file_put_contents($filepath, json_encode($backupData, JSON_PRETTY_PRINT));

            // Log backup
            $this->syncLogModel->logActivity(
                'backup',
                'orders_backup',
                'success',
                "Backup created: {$filename} (" . count($orders) . " orders)",
                ['filename' => $filename, 'filepath' => $filepath],
                null,
                $branchId
            );

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Backup created successfully',
                'data' => [
                    'filename' => $filename,
                    'filepath' => $filepath,
                    'total_orders' => count($orders),
                    'file_size' => $this->formatBytes(filesize($filepath))
                ]
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Backup failed: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Backup Sync Logs to JSON file
     */
    public function backupLogs()
    {
        try {
            $startDate = $this->request->getGet('start_date') ?: date('Y-m-d', strtotime('-7 days'));
            $endDate = $this->request->getGet('end_date') ?: date('Y-m-d');

            // Get logs
            $logs = $this->syncLogModel
                ->where('DATE(created_at) >=', $startDate)
                ->where('DATE(created_at) <=', $endDate)
                ->orderBy('created_at', 'DESC')
                ->findAll();

            if (empty($logs)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'No logs found for date range'
                ]);
            }

            // Create backup file
            $filename = 'logs_' . str_replace('-', '', $startDate) . '_to_' . str_replace('-', '', $endDate) . '_' . time() . '.json';
            $filepath = $this->backupPath . $filename;

            $backupData = [
                'backup_date' => date('Y-m-d H:i:s'),
                'start_date' => $startDate,
                'end_date' => $endDate,
                'total_logs' => count($logs),
                'logs' => $logs
            ];

            file_put_contents($filepath, json_encode($backupData, JSON_PRETTY_PRINT));

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Log backup created successfully',
                'data' => [
                    'filename' => $filename,
                    'filepath' => $filepath,
                    'total_logs' => count($logs),
                    'file_size' => $this->formatBytes(filesize($filepath))
                ]
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Log backup failed: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Auto backup (called by cron)
     */
    public function autoBackup()
    {
        try {
            $date = date('Y-m-d');
            $branchId = 1;

            // Backup orders
            $orders = $this->riwayatPenjualanModel
                ->where('sumber', 'WooCommerce')
                ->where('branch_id', $branchId)
                ->where('DATE(tanggal)', $date)
                ->findAll();

            $orderCount = count($orders);

            if ($orderCount > 0) {
                // Get order details
                foreach ($orders as &$order) {
                    $order['items'] = $this->detailPenjualanModel
                        ->where('riwayat_id', $order['id'])
                        ->findAll();
                }

                // Create backup file
                $filename = 'auto_backup_' . str_replace('-', '', $date) . '.json';
                $filepath = $this->backupPath . $filename;

                $backupData = [
                    'backup_date' => date('Y-m-d H:i:s'),
                    'order_date' => $date,
                    'branch_id' => $branchId,
                    'total_orders' => $orderCount,
                    'orders' => $orders
                ];

                file_put_contents($filepath, json_encode($backupData, JSON_PRETTY_PRINT));

                // Log backup
                $this->syncLogModel->logActivity(
                    'cron',
                    'auto_backup',
                    'success',
                    "Auto backup: {$filename} ({$orderCount} orders)",
                    ['filename' => $filename],
                    null,
                    $branchId
                );
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Auto backup completed',
                'data' => [
                    'orders_backed_up' => $orderCount,
                    'filename' => $orderCount > 0 ? $filename : null
                ]
            ]);

        } catch (\Exception $e) {
            $this->syncLogModel->logActivity(
                'cron',
                'auto_backup',
                'failed',
                'Auto backup failed: ' . $e->getMessage(),
                null,
                null,
                1
            );

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Auto backup failed: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * List all backup files
     */
    public function listBackups()
    {
        $files = glob($this->backupPath . '*.json');
        $backups = [];

        foreach ($files as $file) {
            $backups[] = [
                'filename' => basename($file),
                'filepath' => $file,
                'size' => $this->formatBytes(filesize($file)),
                'created' => date('Y-m-d H:i:s', filemtime($file))
            ];
        }

        // Sort by created date desc
        usort($backups, function($a, $b) {
            return strtotime($b['created']) - strtotime($a['created']);
        });

        return $this->response->setJSON([
            'success' => true,
            'data' => $backups
        ]);
    }

    /**
     * Download backup file
     */
    public function downloadBackup($filename)
    {
        $filepath = $this->backupPath . $filename;

        if (!file_exists($filepath)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Backup file not found'
            ])->setStatusCode(404);
        }

        return $this->response->download($filepath, null);
    }

    /**
     * Delete old backups (keep last 30 days)
     */
    public function cleanOldBackups()
    {
        $files = glob($this->backupPath . '*.json');
        $deleted = 0;
        $keepDays = 30;

        foreach ($files as $file) {
            $fileAge = (time() - filemtime($file)) / (60 * 60 * 24); // days
            
            if ($fileAge > $keepDays) {
                unlink($file);
                $deleted++;
            }
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => "Cleaned {$deleted} old backup files (older than {$keepDays} days)"
        ]);
    }

    /**
     * Format bytes to human readable
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);
        
        return round($bytes, $precision) . ' ' . $units[$pow];
    }

    /**
     * UI Page for backup management
     */
    public function index()
    {
        $data = [
            'title' => 'Backup WooCommerce'
        ];

        return view('inventarisasi/backup/index', $data);
    }
}
