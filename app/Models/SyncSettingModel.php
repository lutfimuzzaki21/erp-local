<?php
namespace App\Models;

use CodeIgniter\Model;

class SyncSettingModel extends Model
{
    protected $table = 'sync_settings';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'feature_name',
        'is_active',
        'branch_id',
        'auto_verify_time',
        'sync_interval',
        'last_sync',
        'test_passed',
        'test_date',
        'updated_by',
        'updated_at'
    ];
    protected $useTimestamps = false;

    /**
     * Check if a feature is active
     */
    public function isActive($featureName, $branchId = null)
    {
        $builder = $this->where('feature_name', $featureName)
                        ->where('is_active', 1)
                        ->where('test_passed', 1); // Must pass test first
        
        if ($branchId) {
            $builder->where('branch_id', $branchId);
        }
        
        return $builder->countAllResults() > 0;
    }

    /**
     * Get setting by feature name
     */
    public function getSetting($featureName, $branchId = null)
    {
        $builder = $this->where('feature_name', $featureName);
        
        if ($branchId) {
            $builder->where('branch_id', $branchId);
        }
        
        return $builder->first();
    }

    /**
     * Update setting
     */
    public function updateSetting($featureName, $data, $branchId = null)
    {
        $builder = $this->where('feature_name', $featureName);
        
        if ($branchId !== null) {
            $builder->where('branch_id', $branchId);
        } else {
            $builder->where('branch_id IS NULL', null, false);
        }
        
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        return $builder->set($data)->update();
    }

    /**
     * Mark test as passed
     */
    public function markTestPassed($featureName, $userId, $branchId = null)
    {
        return $this->updateSetting($featureName, [
            'test_passed' => 1,
            'test_date' => date('Y-m-d H:i:s'),
            'updated_by' => $userId
        ], $branchId);
    }

    /**
     * Activate feature
     */
    public function activateFeature($featureName, $userId, $branchId = null)
    {
        // Check if test passed
        $setting = $this->getSetting($featureName, $branchId);
        if (!$setting || $setting['test_passed'] != 1) {
            return false;
        }
        
        return $this->updateSetting($featureName, [
            'is_active' => 1,
            'updated_by' => $userId
        ], $branchId);
    }

    /**
     * Deactivate feature
     */
    public function deactivateFeature($featureName, $userId, $branchId = null)
    {
        return $this->updateSetting($featureName, [
            'is_active' => 0,
            'updated_by' => $userId
        ], $branchId);
    }

    /**
     * Update last sync time
     */
    public function updateLastSync($featureName, $branchId = null)
    {
        return $this->updateSetting($featureName, [
            'last_sync' => date('Y-m-d H:i:s')
        ], $branchId);
    }
}
