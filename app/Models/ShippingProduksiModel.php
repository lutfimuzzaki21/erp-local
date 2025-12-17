<?php
namespace App\Models;

use CodeIgniter\Model;

class ShippingProduksiModel extends Model
{
    protected $table         = 'shipping_produksi';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'data_barang_produksi_id', 'qty', 'biaya_layanan', 'tanggal_kirim', 'tanggal_terima',
        'branch_id', 'plant_id', 'user_kirim_id', 'user_terima_id',
        'status', 'notes'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Get shipping with details
    public function getShippingWithDetails($plantId = null)
    {
        $builder = $this->select('shipping_produksi.*,
                                 data_barang_produksi.nama_barang,
                                 data_barang_produksi.hpp,
                                 branches.name as branch_name,
                                 plants.name as plant_name,
                                 users_kirim.username as user_kirim,
                                 users_terima.username as user_terima')
                        ->join('data_barang_produksi', 'data_barang_produksi.id = shipping_produksi.data_barang_produksi_id', 'left')
                        ->join('branches', 'branches.id = shipping_produksi.branch_id', 'left')
                        ->join('plants', 'plants.id = shipping_produksi.plant_id', 'left')
                        ->join('users as users_kirim', 'users_kirim.id = shipping_produksi.user_kirim_id', 'left')
                        ->join('users as users_terima', 'users_terima.id = shipping_produksi.user_terima_id', 'left');

        if ($plantId) {
            $builder->where('shipping_produksi.plant_id', $plantId);
        }

        return $builder->orderBy('shipping_produksi.created_at', 'DESC')->get()->getResultArray();
    }

    // Get shipping by branch for receiving
    public function getShippingByBranch($branchId, $status = 'pending')
    {
        return $this->select('shipping_produksi.*,
                             data_barang_produksi.nama_barang,
                             data_barang_produksi.hpp,
                             data_barang_produksi.msku,
                             data_barang_produksi.sku,
                             plants.name as plant_name,
                             users_kirim.username as user_kirim,
                             users_terima.username as user_terima')
                    ->join('data_barang_produksi', 'data_barang_produksi.id = shipping_produksi.data_barang_produksi_id', 'left')
                    ->join('plants', 'plants.id = shipping_produksi.plant_id', 'left')
                    ->join('users as users_kirim', 'users_kirim.id = shipping_produksi.user_kirim_id', 'left')
                    ->join('users as users_terima', 'users_terima.id = shipping_produksi.user_terima_id', 'left')
                    ->where('shipping_produksi.branch_id', $branchId)
                    ->where('shipping_produksi.status', $status)
                    ->orderBy('shipping_produksi.created_at', 'DESC')
                    ->get()->getResultArray();
    }
}