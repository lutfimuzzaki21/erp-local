<?php
namespace App\Models;

use CodeIgniter\Model;

class JenisModel extends Model
{
    protected $table         = 'jenis';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['nama'];
    protected $useTimestamps = true;      // pakai created_at & updated_at
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // helper pencarian
    public function search(?string $q)
    {
        if (!$q) return $this;
        return $this->like('nama', $q);
    }
}
