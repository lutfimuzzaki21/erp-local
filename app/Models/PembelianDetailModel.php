<?php
namespace App\Models;

use CodeIgniter\Model;

class PembelianDetailModel extends Model
{
    protected $table      = 'pembelian_detail';
    protected $primaryKey = 'id';

    protected $useTimestamps = true;

    protected $allowedFields = [
        'pembelian_id','barang_id','supplier_id','sku','sku_supplier',
        'nama_barang','harga_beli','harga_jual','qty','subtotal','jenis_pembelian','msku',
        'woocommerce_product_id','woocommerce_variation_id','created_at','updated_at'
    ];
}
