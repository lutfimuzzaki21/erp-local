<?php
namespace App\Models;

use CodeIgniter\Model;

class SyncLogModel extends Model
{
    protected $table = 'sync_logs';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'sync_type',
        'action',
        'woo_order_id',
        'status',
        'message',
        'data',
        'branch_id',
        'created_at'
    ];
    protected $useTimestamps = false;

    /**
     * Log sync activity
     */
    public function logActivity($type, $action, $status, $message, $data = null, $wooOrderId = null, $branchId = null)
    {
        return $this->insert([
            'sync_type' => $type,
            'action' => $action,
            'woo_order_id' => $wooOrderId,
            'status' => $status,
            'message' => $message,
            'data' => $data ? json_encode($data) : null,
            'branch_id' => $branchId,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Get logs with filters and pagination
     */
    public function getLogs($filters = [], $perPage = 50, $page = 1)
    {
        $builder = $this->orderBy('created_at', 'DESC');

        if (!empty($filters['sync_type'])) {
            $builder->where('sync_type', $filters['sync_type']);
        }

        if (!empty($filters['status'])) {
            $builder->where('status', $filters['status']);
        }

        if (!empty($filters['start_date'])) {
            $builder->where('DATE(created_at) >=', $filters['start_date']);
        }

        if (!empty($filters['end_date'])) {
            $builder->where('DATE(created_at) <=', $filters['end_date']);
        }

        if (!empty($filters['woo_order_id'])) {
            $builder->where('woo_order_id', $filters['woo_order_id']);
        }

        if (!empty($filters['branch_id'])) {
            $builder->where('branch_id', $filters['branch_id']);
        }

        return $builder->paginate($perPage, 'default', $page);
    }

    /**
     * Get statistics
     */
    public function getStats($startDate = null, $endDate = null)
    {
        $builder = $this->db->table($this->table);

        if ($startDate) {
            $builder->where('DATE(created_at) >=', $startDate);
        }

        if ($endDate) {
            $builder->where('DATE(created_at) <=', $endDate);
        }

        return [
            'total' => $builder->countAllResults(false),
            'success' => $builder->where('status', 'success')->countAllResults(false),
            'failed' => $builder->where('status', 'failed')->countAllResults(false),
            'warning' => $builder->where('status', 'warning')->countAllResults(false),
            'by_type' => $this->getCountByType($startDate, $endDate),
            'by_action' => $this->getCountByAction($startDate, $endDate)
        ];
    }

    private function getCountByType($startDate = null, $endDate = null)
    {
        $builder = $this->db->table($this->table)
            ->select('sync_type, COUNT(*) as count')
            ->groupBy('sync_type');

        if ($startDate) {
            $builder->where('DATE(created_at) >=', $startDate);
        }

        if ($endDate) {
            $builder->where('DATE(created_at) <=', $endDate);
        }

        $result = $builder->get()->getResultArray();
        
        $data = [];
        foreach ($result as $row) {
            $data[$row['sync_type']] = $row['count'];
        }

        return $data;
    }

    private function getCountByAction($startDate = null, $endDate = null)
    {
        $builder = $this->db->table($this->table)
            ->select('action, COUNT(*) as count')
            ->groupBy('action');

        if ($startDate) {
            $builder->where('DATE(created_at) >=', $startDate);
        }

        if ($endDate) {
            $builder->where('DATE(created_at) <=', $endDate);
        }

        $result = $builder->get()->getResultArray();
        
        $data = [];
        foreach ($result as $row) {
            $data[$row['action']] = $row['count'];
        }

        return $data;
    }

    /**
     * Clean old logs (older than X days)
     */
    public function cleanOldLogs($daysToKeep = 90)
    {
        $cutoffDate = date('Y-m-d', strtotime("-{$daysToKeep} days"));
        return $this->where('DATE(created_at) <', $cutoffDate)->delete();
    }
}
