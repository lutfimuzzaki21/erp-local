<?php
namespace App\Models;
use CodeIgniter\Model;

class RiwayatPenjualanModel extends Model
{
    protected $table = 'riwayat_penjualan';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'branch_id','tanggal','sumber','order_id','total','verifikasi','verified_by','verified_at'
    ];
    protected $useTimestamps = true;
}
