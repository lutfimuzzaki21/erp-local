<?php
namespace App\Models;

use CodeIgniter\Model;

class BarangLogModel extends Model
{
    protected $table      = 'barang_log';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'barang_id','aksi','keterangan',
        'stok_awal','stok_akhir','user_id'
    ];
    protected $useTimestamps = true;

    public function withUser()
    {
        return $this->select('barang_log.*, users.username')
                    ->join('users','users.id=barang_log.user_id','left');
    }
}
