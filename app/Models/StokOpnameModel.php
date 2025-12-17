<?php
namespace App\Models;

use CodeIgniter\Model;

class StokOpnameModel extends Model
{
    protected $table      = 'stok_opname';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'branch_id',
        'tanggal',
        'nama_opname',
        'status',
        'created_by',
        'verified_by',
        'verified_at',
        'notes'
    ];
    protected $useTimestamps = true;

    public function withBranch()
    {
        return $this->select('
            stok_opname.*,
            branches.name as branch_name,
            users.username as created_by_name,
            verifier.username as verified_by_name
        ')
        ->join('branches', 'branches.id = stok_opname.branch_id', 'left')
        ->join('users', 'users.id = stok_opname.created_by', 'left')
        ->join('users verifier', 'verifier.id = stok_opname.verified_by', 'left');
    }

    /**
     * Get summary of opname including system stock vs physical stock differences
     */
    public function getSummary($opnameId)
    {
        $detailModel = new StokOpnameDetailModel();

        $details = $detailModel->select('
            stok_opname_detail.*,
            barang.nama as barang_nama,
            barang.sku,
            barang.harga_beli,
            barang.harga_jual,
            barang.stok as stok_sistem
        ')
        ->join('barang', 'barang.id = stok_opname_detail.barang_id', 'left')
        ->where('stok_opname_detail.stok_opname_id', $opnameId)
        ->findAll();

        $summary = [
            'total_items' => count($details),
            'total_sistem' => 0,
            'total_fisik' => 0,
            'total_selisih' => 0,
            'net_nilai_selisih' => 0,
            'items_selisih' => 0,
            'details' => $details
        ];

        foreach ($details as $detail) {
            $stokSistem = $detail['stok_sistem'] ?? 0;
            $stokFisik = $detail['stok_fisik'] ?? 0;
            $hargaBeli = $detail['harga_beli'] ?? 0;
            $hargaJual = $detail['harga_jual'] ?? 0;

            $selisih = $stokFisik - $stokSistem;

            $summary['total_sistem'] += $stokSistem;
            $summary['total_fisik'] += $stokFisik;
            $summary['total_selisih'] += $selisih;

            // Calculate nilai selisih based on harga beli for negative stock, harga jual for positive
            if ($selisih < 0) {
                $summary['net_nilai_selisih'] += abs($selisih) * $hargaBeli;
            } elseif ($selisih > 0) {
                $summary['net_nilai_selisih'] += $selisih * $hargaJual;
            }

            if ($selisih != 0) {
                $summary['items_selisih']++;
            }
        }

        return $summary;
    }

    /**
     * Get opname by status
     */
    public function getByStatus($status, $branchId = null)
    {
        $query = $this->withBranch()->where('stok_opname.status', $status);

        if ($branchId) {
            $query->where('stok_opname.branch_id', $branchId);
        }

        return $query->findAll();
    }

    /**
     * Approve opname (admin only)
     */
    public function approve($opnameId, $userId)
    {
        return $this->update($opnameId, [
            'status' => 'approved',
            'verified_by' => $userId,
            'verified_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Reject opname (admin only)
     */
    public function reject($opnameId, $userId, $notes = null)
    {
        return $this->update($opnameId, [
            'status' => 'rejected',
            'verified_by' => $userId,
            'verified_at' => date('Y-m-d H:i:s'),
            'notes' => $notes
        ]);
    }
}