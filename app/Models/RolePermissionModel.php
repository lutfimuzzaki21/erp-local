<?php
namespace App\Models;

use CodeIgniter\Model;

class RolePermissionModel extends Model
{
    protected $table         = 'role_permissions';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['role_id', 'permission_id', 'created_at'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    /**
     * Get permissions for a specific role
     */
    public function getPermissionsByRole($roleId)
    {
        return $this->select('permissions.*')
                    ->join('permissions', 'permissions.id = role_permissions.permission_id')
                    ->where('role_permissions.role_id', $roleId)
                    ->orderBy('permissions.category', 'ASC')
                    ->orderBy('permissions.display_name', 'ASC')
                    ->findAll();
    }

    /**
     * Get permission IDs for a specific role
     */
    public function getPermissionIdsByRole($roleId)
    {
        $results = $this->select('permission_id')
                        ->where('role_id', $roleId)
                        ->findAll();
        
        return array_column($results, 'permission_id');
    }

    /**
     * Check if role has specific permission
     */
    public function hasPermission($roleId, $permissionName)
    {
        $result = $this->select('role_permissions.id')
                       ->join('permissions', 'permissions.id = role_permissions.permission_id')
                       ->where('role_permissions.role_id', $roleId)
                       ->where('permissions.name', $permissionName)
                       ->first();
        
        return $result !== null;
    }

    /**
     * Sync permissions for a role
     */
    public function syncPermissions($roleId, $permissionIds = [])
    {
        // Delete existing permissions
        $this->where('role_id', $roleId)->delete();
        
        // Insert new permissions
        if (!empty($permissionIds)) {
            $data = [];
            foreach ($permissionIds as $permId) {
                $data[] = [
                    'role_id' => $roleId,
                    'permission_id' => $permId,
                    'created_at' => date('Y-m-d H:i:s'),
                ];
            }
            $this->insertBatch($data);
        }
        
        return true;
    }
}
