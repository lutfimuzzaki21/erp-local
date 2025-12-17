<?php
namespace App\Models;

use CodeIgniter\Model;

class KategoriModel extends Model
{
    protected $table            = 'kategori';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $allowedFields    = ['nama','woocommerce_id','kode_fdc','kode_bigseller','kode_tiktok','kode_shopee'];
    protected $useTimestamps    = true; // gunakan created_at & updated_at
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    // helper pencarian
    public function search($q)
    {
        if (!$q) return $this;
        return $this->groupStart()
            ->like('nama', $q)
            ->orLike('woocommerce_id', $q)
            ->orLike('kode_fdc', $q)
            ->orLike('kode_bigseller', $q)
            ->orLike('kode_tiktok', $q)
            ->orLike('kode_shopee', $q)
        ->groupEnd();
    }
}
