<?php
namespace App\Models;
use CodeIgniter\Model;

class KeranjangPenjualanModel extends Model
{
    protected $table = 'keranjang_penjualan';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'branch_id','tanggal','sumber','order_id','sku','nama_barang','harga_jual','qty','diskon','subtotal'
    ];
    protected $useTimestamps = true;
}
