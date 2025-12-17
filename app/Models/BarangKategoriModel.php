<?php
namespace App\Models;

use CodeIgniter\Model;

class BarangKategoriModel extends Model
{
    protected $table      = 'barang_kategori';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['barang_id', 'kategori_id'];
    protected $useTimestamps = true;

    /**
     * Get all kategori for a barang
     */
    public function getKategoriByBarang($barangId)
    {
        return $this->select('kategori.*')
            ->join('kategori', 'kategori.id = barang_kategori.kategori_id')
            ->where('barang_kategori.barang_id', $barangId)
            ->findAll();
    }

    /**
     * Get all barang for a kategori
     */
    public function getBarangByKategori($kategoriId)
    {
        return $this->select('barang.*')
            ->join('barang', 'barang.id = barang_kategori.barang_id')
            ->where('barang_kategori.kategori_id', $kategoriId)
            ->findAll();
    }

    /**
     * Set kategori for a barang (replace all existing)
     */
    public function setKategoriForBarang($barangId, array $kategoriIds)
    {
        // Delete existing
        $this->db->table('barang_kategori')->where('barang_id', $barangId)->delete();

        // Insert new
        $data = [];
        foreach ($kategoriIds as $kategoriId) {
            if (!empty($kategoriId)) {
                $data[] = [
                    'barang_id' => $barangId,
                    'kategori_id' => $kategoriId
                ];
            }
        }

        if (!empty($data)) {
            $this->insertBatch($data);
        }
    }

    /**
     * Get kategori IDs for a barang
     */
    public function getKategoriIdsByBarang($barangId)
    {
        $result = $this->db->table('barang_kategori')
            ->select('kategori_id')
            ->where('barang_id', $barangId)
            ->get()
            ->getResultArray();

        return array_column($result, 'kategori_id');
    }

    /**
     * Check if barang has specific kategori
     */
    public function hasKategori($barangId, $kategoriId)
    {
        $result = $this->db->table('barang_kategori')
            ->where('barang_id', $barangId)
            ->where('kategori_id', $kategoriId)
            ->get()
            ->getRow();

        return $result !== null;
    }
}