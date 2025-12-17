<?php
namespace App\Models;

use CodeIgniter\Model;

class ProduksiModel extends Model
{
    protected $table         = 'produksi';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'resep_barang_produksi_id', 'qty_produksi', 'tanggal_mulai',
        'tanggal_selesai', 'ongkos_produksi', 'total_ongkos',
        'hpp', 'total_hpp', 'total_bahan_terpakai', 'status',
        'plant_id', 'user_id'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Get produksi with details
    public function getProduksiWithDetails($plantId = null)
    {
        $builder = $this->select('produksi.*, resep_barang_produksi.nama_barang,
                                data_barang_produksi.nama_barang as nama_barang_produksi,
                                users.username')
                       ->join('resep_barang_produksi', 'resep_barang_produksi.id = produksi.resep_barang_produksi_id', 'left')
                       ->join('data_barang_produksi', 'data_barang_produksi.resep_barang_produksi_id = produksi.resep_barang_produksi_id', 'left')
                       ->join('users', 'users.id = produksi.user_id', 'left');

        if ($plantId) {
            $builder->where('produksi.plant_id', $plantId);
        }

        return $builder->orderBy('produksi.created_at', 'DESC')->get()->getResultArray();
    }

    // Get existing barang produksi
    public function getExistingBarangProduksi($resepBarangProduksiId)
    {
        return $this->db->table('data_barang_produksi')
                       ->where('resep_barang_produksi_id', $resepBarangProduksiId)
                       ->get()
                       ->getFirstRow('array');
    }

    // Update barang produksi
    public function updateBarangProduksi($barangProduksiId, $data)
    {
        $db = \Config\Database::connect();
        return $db->table('data_barang_produksi')->where('id', $barangProduksiId)->update($data);
    }

    // Insert barang produksi
    public function insertBarangProduksi($data)
    {
        $db = \Config\Database::connect();
        return $db->table('data_barang_produksi')->insert($data);
    }

    // Delete barang produksi
    public function deleteBarangProduksi($barangProduksiId)
    {
        $db = \Config\Database::connect();
        return $db->table('data_barang_produksi')->where('id', $barangProduksiId)->delete();
    }
}