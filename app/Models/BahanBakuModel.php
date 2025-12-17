<?php
namespace App\Models;

use CodeIgniter\Model;

class BahanBakuModel extends Model
{
    protected $table         = 'bahan_baku';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'kode', 'nama', 'satuan_id', 'harga', 'stok',
        'plant_id', 'keterangan', 'hidden', 'user_id'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Get bahan baku with satuan information
    public function getBahanBakuWithSatuan($plantId = null)
    {
        $builder = $this->select('bahan_baku.*, satuan.nama as nama_satuan, satuan.kode as kode_satuan')
                       ->join('satuan', 'satuan.id = bahan_baku.satuan_id', 'left')
                       ->where('bahan_baku.hidden', 0);

        if ($plantId) {
            $builder->where('bahan_baku.plant_id', $plantId);
        }

        return $builder->orderBy('bahan_baku.nama', 'ASC')->get()->getResultArray();
    }

    // Get bahan baku with nilai total
    public function getBahanBakuWithNilai($plantId = null)
    {
        $builder = $this->select('bahan_baku.*, satuan.nama as nama_satuan,
                                (bahan_baku.stok * bahan_baku.harga) as total_nilai')
                       ->join('satuan', 'satuan.id = bahan_baku.satuan_id', 'left')
                       ->where('bahan_baku.hidden', 0);

        if ($plantId) {
            $builder->where('bahan_baku.plant_id', $plantId);
        }

        return $builder->orderBy('bahan_baku.nama', 'ASC')->get()->getResultArray();
    }
}