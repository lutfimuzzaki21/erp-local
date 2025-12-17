<?php

namespace App\Models;

use CodeIgniter\Model;

class ReturnDetailModel extends Model
{
    protected $table            = 'return_details';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'return_id',
        'barang_id',
        'qty_return',
        'harga_satuan',
        'subtotal',
        'keterangan',
        'is_exchange',
        'exchange_barang_id',
        'exchange_qty',
        'created_at'
    ];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';

    // Validation
    protected $validationRules      = [
        'return_id'             => 'required|integer',
        'barang_id'             => 'required|integer',
        'qty_return'            => 'required|integer|greater_than[0]',
        'harga_satuan'          => 'required|decimal',
        'subtotal'              => 'required|decimal',
        'keterangan'            => 'permit_empty|string',
        'is_exchange'           => 'permit_empty|integer|in_list[0,1]',
        'exchange_barang_id'    => 'permit_empty|integer',
        'exchange_qty'          => 'permit_empty|integer|greater_than_equal_to[0]'
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = ['setCreatedAt'];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    protected function setCreatedAt(array $data)
    {
        $data['data']['created_at'] = date('Y-m-d H:i:s');
        return $data;
    }

    /**
     * Get details for a specific return
     */
    public function getByReturnId($returnId)
    {
        return $this->where('return_id', $returnId)
                   ->findAll();
    }

    /**
     * Get details with barang information
     */
    public function getDetailsWithBarang($returnId)
    {
        return $this->select('
                        return_details.*,
                        b.nama as barang_nama,
                        b.sku,
                        b.msku,
                        b.harga_jual,
                        eb.nama as exchange_barang_nama,
                        eb.sku as exchange_barang_sku
                    ')
                   ->join('barang b', 'b.id = return_details.barang_id', 'left')
                   ->join('barang eb', 'eb.id = return_details.exchange_barang_id', 'left')
                   ->where('return_details.return_id', $returnId)
                   ->findAll();
    }

    /**
     * Validate exchange logic
     * - Exchange only allowed for same master item (msku)
     * - Only color (warna) or size (ukuran) differences allowed
     */
    public function validateExchange($barangId, $exchangeBarangId)
    {
        if (!$barangId || !$exchangeBarangId || $barangId == $exchangeBarangId) {
            return ['valid' => false, 'message' => 'Barang tukar harus berbeda'];
        }

        $barangModel = new BarangModel();

        $barang = $barangModel->find($barangId);
        $exchangeBarang = $barangModel->find($exchangeBarangId);

        if (!$barang || !$exchangeBarang) {
            return ['valid' => false, 'message' => 'Barang tidak ditemukan'];
        }

        // Must be same master item (same msku)
        if ($barang['msku'] !== $exchangeBarang['msku']) {
            return ['valid' => false, 'message' => 'Barang tukar harus dari master yang sama'];
        }

        // Must have different color or size (not both same)
        $sameColor = $barang['warna_id'] == $exchangeBarang['warna_id'];
        $sameSize = $barang['ukuran_id'] == $exchangeBarang['ukuran_id'];

        if ($sameColor && $sameSize) {
            return ['valid' => false, 'message' => 'Barang tukar harus berbeda warna atau ukuran'];
        }

        return ['valid' => true, 'message' => 'Valid exchange'];
    }

    /**
     * Get available exchange options for a barang
     */
    public function getExchangeOptions($barangId, $branchId)
    {
        $barangModel = new BarangModel();
        $barang = $barangModel->find($barangId);

        if (!$barang || empty($barang['msku'])) {
            return [];
        }

        // Get all variants with same MSKU but different color/size
        return $barangModel->select('barang.*, w.nama as warna_nama, u.nama as ukuran_nama')
                          ->join('warna w', 'w.id = barang.warna_id', 'left')
                          ->join('ukuran u', 'u.id = barang.ukuran_id', 'left')
                          ->where('barang.msku', $barang['msku'])
                          ->where('barang.branch_id', $branchId)
                          ->where('barang.id !=', $barangId)
                          ->where('barang.hidden', 0)
                          ->where('barang.stok >', 0)
                          ->orderBy('barang.nama', 'ASC')
                          ->findAll();
    }
}