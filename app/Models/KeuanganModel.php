<?php
namespace App\Models;

use CodeIgniter\Model;

class KeuanganModel extends Model
{
    protected $table = 'keuangan';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'branch_id', 'tanggal', 'jenis', 'sumber', 'nama_pengirim', 'subtotal',
        'keterangan', 'woo_order_id', 'created_by', 'status', 'created_at', 'updated_at'
    ];
}