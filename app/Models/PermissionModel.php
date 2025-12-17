<?php
namespace App\Models;

use CodeIgniter\Model;

class PermissionModel extends Model
{
    protected $table         = 'permissions';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['name', 'display_name', 'description', 'category', 'created_at'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    /**
     * Get permissions by category
     */
    public function getByCategory()
    {
        return $this->orderBy('category', 'ASC')
                    ->orderBy('display_name', 'ASC')
                    ->findAll();
    }

    /**
     * Get permissions grouped by category
     */
    public function getGroupedByCategory()
    {
        $permissions = $this->getByCategory();
        $grouped = [];
        
        foreach ($permissions as $perm) {
            $category = $perm['category'] ?? 'Lainnya';
            if (!isset($grouped[$category])) {
                $grouped[$category] = [];
            }
            $grouped[$category][] = $perm;
        }
        
        return $grouped;
    }
}
