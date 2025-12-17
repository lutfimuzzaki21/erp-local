<?php
namespace App\Models;

use CodeIgniter\Model;

class ResepModel extends Model
{
    protected $table         = 'resep';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'nama_barang', 'jenis_id', 'hpp', 'plant_id',
        'user_id', 'hidden'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Get resep with relations
    public function getResepWithRelations($plantId = null)
    {
        $builder = $this->select('resep.*, jenis.nama as nama_jenis, users.username,
                                 COUNT(resep_kategori.kategori_id) as jumlah_kategori')
                       ->join('jenis', 'jenis.id = resep.jenis_id', 'left')
                       ->join('users', 'users.id = resep.user_id', 'left')
                       ->join('resep_kategori', 'resep_kategori.resep_id = resep.id', 'left')
                       ->where('resep.hidden', 0)
                       ->groupBy('resep.id');

        if ($plantId) {
            $builder->where('resep.plant_id', $plantId);
        }

        return $builder->orderBy('resep.nama_barang', 'ASC')->get()->getResultArray();
    }

    // Insert kategori resep relationship
    public function insertKategoriResep($resepId, $kategoriId)
    {
        $db = \Config\Database::connect();
        $data = [
            'resep_id' => $resepId,
            'kategori_id' => $kategoriId
        ];
        return $db->table('resep_kategori')->insert($data);
    }
}