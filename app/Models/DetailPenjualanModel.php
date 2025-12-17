<?php
namespace App\Models;
use CodeIgniter\Model;

class DetailPenjualanModel extends Model
{
    protected $table = 'detail_penjualan';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'branch_id','riwayat_id','sku','nama_barang','harga_jual','qty','diskon','subtotal'
    ];
    protected $useTimestamps = true;

    /**
     * Get details with barang information
     */
    public function getDetailsWithBarang($riwayatId)
    {
        return $this->select('
                        detail_penjualan.*,
                        b.nama as nama_barang,
                        b.sku,
                        b.msku,
                        b.harga_jual
                    ')
                    ->join('barang b', 'b.sku = detail_penjualan.sku', 'left')
                    ->where('detail_penjualan.riwayat_id', $riwayatId)
                    ->findAll();
    }
}
