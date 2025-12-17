<?php
namespace App\Models;

use CodeIgniter\Model;

class PembelianBahanBakuModel extends Model
{
    protected $table         = 'pembelian_bahan_baku';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'tanggal', 'supplier_id', 'total', 'status_verifikasi',
        'tanggal_verifikasi', 'plant_id', 'user_id'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Get pembelian with details
    public function getPembelianWithDetails($plantId = null)
    {
        $builder = $this->select('pembelian_bahan_baku.*, supplier.nama as nama_supplier, users.username')
                       ->join('supplier', 'supplier.id = pembelian_bahan_baku.supplier_id', 'left')
                       ->join('users', 'users.id = pembelian_bahan_baku.user_id', 'left');

        if ($plantId) {
            $builder->where('pembelian_bahan_baku.plant_id', $plantId);
        }

        return $builder->orderBy('pembelian_bahan_baku.tanggal', 'DESC')->get()->getResultArray();
    }

    // Insert detail pembelian
    public function insertDetail($data)
    {
        $db = \Config\Database::connect();
        return $db->table('pembelian_bahan_baku_detail')->insert($data);
    }

    // Get pembelian detail
    public function getPembelianDetail($pembelianId)
    {
        return $this->select('pembelian_bahan_baku_detail.*, bahan_baku.nama, bahan_baku.kode')
                   ->join('pembelian_bahan_baku_detail', 'pembelian_bahan_baku_detail.pembelian_id = pembelian_bahan_baku.id', 'left')
                   ->join('bahan_baku', 'bahan_baku.id = pembelian_bahan_baku_detail.bahan_baku_id', 'left')
                   ->where('pembelian_bahan_baku.id', $pembelianId)
                   ->get()->getResultArray();
    }
}