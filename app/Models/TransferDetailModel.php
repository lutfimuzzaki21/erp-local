<?php
namespace App\Models;

use CodeIgniter\Model;

class TransferDetailModel extends Model
{
    protected $table      = 'transfer_detail';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'transfer_id','barang_id','jumlah'
    ];
    protected $useTimestamps = true;
}
