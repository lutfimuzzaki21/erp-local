<?php
namespace App\Models;

use CodeIgniter\Model;

class ActivityLogModel extends Model
{
    protected $table      = 'activity_logs';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'username','role','action','method','ip_address','user_agent','status_code','created_at'
    ];
    public $useTimestamps = false;
}
