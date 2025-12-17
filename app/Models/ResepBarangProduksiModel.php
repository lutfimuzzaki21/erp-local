<?php
namespace App\Models;

use CodeIgniter\Model;

class ResepBarangProduksiModel extends Model
{
    protected $table         = 'resep_barang_produksi';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'resep_master_id', 'nama_barang', 'warna_id', 'ukuran_id',
        'hpp', 'plant_id', 'user_id', 'hidden'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Get resep barang with details
    public function getResepBarangWithDetails($plantId = null)
    {
        $builder = $this->select('resep_barang_produksi.*, resep.nama_barang as nama_resep_master,
                                warna.nama as nama_warna, ukuran.nama as nama_ukuran, users.username')
                       ->join('resep', 'resep.id = resep_barang_produksi.resep_master_id', 'left')
                       ->join('warna', 'warna.id = resep_barang_produksi.warna_id', 'left')
                       ->join('ukuran', 'ukuran.id = resep_barang_produksi.ukuran_id', 'left')
                       ->join('users', 'users.id = resep_barang_produksi.user_id', 'left')
                       ->where('resep_barang_produksi.hidden', 0);

        if ($plantId) {
            $builder->where('resep_barang_produksi.plant_id', $plantId);
        }

        return $builder->orderBy('resep_barang_produksi.nama_barang', 'ASC')->get()->getResultArray();
    }

    // Get bahan baku by resep
    public function getBahanBakuByResep($resepBarangProduksiId)
    {
        return $this->db->table('resep_barang_produksi_bahan_baku')
                       ->select('resep_barang_produksi_bahan_baku.*, bahan_baku.nama, bahan_baku.satuan_id')
                       ->join('bahan_baku', 'bahan_baku.id = resep_barang_produksi_bahan_baku.bahan_baku_id', 'left')
                       ->where('resep_barang_produksi_bahan_baku.resep_barang_produksi_id', $resepBarangProduksiId)
                       ->get()->getResultArray();
    }

    // Insert bahan baku relationship
    public function insertBahanBaku($data)
    {
        $db = \Config\Database::connect();
        return $db->table('resep_barang_produksi_bahan_baku')->insert($data);
    }
}