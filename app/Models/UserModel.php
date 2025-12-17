<?php
namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'username','password_hash','role_id','branch_id','plant_id','active'
    ];
    public $useTimestamps = false;

    public function withJoins()
    {
        return $this->select('users.*, roles.name AS role_name, branches.name AS branch_name, plants.name AS plant_name')
                    ->join('roles','roles.id=users.role_id','left')
                    ->join('branches','branches.id=users.branch_id','left')
                    ->join('plants','plants.id=users.plant_id','left');
    }
}
