<?php
namespace App\Models;

use CodeIgniter\Model;

class DataBarangProduksiModel extends Model
{
    protected $table         = 'data_barang_produksi';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'resep_barang_produksi_id', 'nama_barang', 'stok',
        'hpp', 'plant_id', 'user_id', 'hidden'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Get barang produksi with details
    public function getBarangProduksiWithDetails($plantId = null)
    {
        $builder = $this->select('data_barang_produksi.*, resep.nama_barang as nama_resep_master,
                                resep_barang_produksi.nama_barang as nama_resep_variasi,
                                warna.nama as nama_warna, ukuran.nama as nama_ukuran,
                                jenis.nama as nama_jenis, users.username,
                                resep.id as resep_master_id')
                       ->join('resep_barang_produksi', 'resep_barang_produksi.id = data_barang_produksi.resep_barang_produksi_id', 'left')
                       ->join('resep', 'resep.id = resep_barang_produksi.resep_master_id', 'left')
                       ->join('jenis', 'jenis.id = resep.jenis_id', 'left')
                       ->join('warna', 'warna.id = resep_barang_produksi.warna_id', 'left')
                       ->join('ukuran', 'ukuran.id = resep_barang_produksi.ukuran_id', 'left')
                       ->join('users', 'users.id = data_barang_produksi.user_id', 'left')
                       ->where('data_barang_produksi.hidden', 0);

        if ($plantId) {
            $builder->where('data_barang_produksi.plant_id', $plantId);
        }

        $results = $builder->orderBy('data_barang_produksi.nama_barang', 'ASC')->get()->getResultArray();

        // Add kategori for each result
        foreach ($results as &$result) {
            if ($result['resep_barang_produksi_id']) {
                $kategori = $this->db->table('resep_kategori')
                                   ->select('kategori.nama')
                                   ->join('kategori', 'kategori.id = resep_kategori.kategori_id', 'left')
                                   ->where('resep_kategori.resep_id', $result['resep_master_id'] ?? 0)
                                   ->get()
                                   ->getResultArray();
                $result['kategori'] = array_column($kategori, 'nama');
            } else {
                $result['kategori'] = [];
            }
        }

        return $results;
    }

    // Get barang produksi with nilai total
    public function getBarangProduksiWithNilai($plantId = null)
    {
        $builder = $this->select('data_barang_produksi.*, resep_barang_produksi.nama_barang as nama_resep,
                                (data_barang_produksi.stok * data_barang_produksi.hpp) as total_nilai')
                       ->join('resep_barang_produksi', 'resep_barang_produksi.id = data_barang_produksi.resep_barang_produksi_id', 'left')
                       ->where('data_barang_produksi.hidden', 0);

        if ($plantId) {
            $builder->where('data_barang_produksi.plant_id', $plantId);
        }

        return $builder->orderBy('data_barang_produksi.nama_barang', 'ASC')->get()->getResultArray();
    }

    // Get barang produksi by plant for shipping
    public function getBarangByPlant($plantId)
    {
        return $this->select('data_barang_produksi.*, resep_barang_produksi.nama_barang as nama_resep')
                   ->join('resep_barang_produksi', 'resep_barang_produksi.id = data_barang_produksi.resep_barang_produksi_id', 'left')
                   ->where('data_barang_produksi.plant_id', $plantId)
                   ->where('data_barang_produksi.hidden', 0)
                   ->where('data_barang_produksi.stok >', 0)
                   ->orderBy('data_barang_produksi.nama_barang', 'ASC')
                   ->get()->getResultArray();
    }
}