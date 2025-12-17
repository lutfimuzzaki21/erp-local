<?php
namespace App\Models;

use CodeIgniter\Model;

class TransferModel extends Model
{
    protected $table      = 'transfer';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'branch_asal','branch_tujuan','user_id'
    ];
    protected $useTimestamps = true;

    public function withRelations()
    {
        return $this->select('
                transfer.*,
                cab_asal.name AS cabang_asal,
                cab_tujuan.name AS cabang_tujuan,
                u.username,
                b.nama AS barang_nama,
                td.jumlah AS jumlah_barang
            ')
            ->join('transfer_detail td', 'td.transfer_id = transfer.id', 'left')
            ->join('barang b', 'b.id = td.barang_id', 'left')
            ->join('branches cab_asal','cab_asal.id = transfer.branch_asal','left')
            ->join('branches cab_tujuan','cab_tujuan.id = transfer.branch_tujuan','left')
            ->join('users u','u.id = transfer.user_id','left');
    }
}
