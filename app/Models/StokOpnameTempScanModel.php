<?php
namespace App\Models;

use CodeIgniter\Model;

class StokOpnameTempScanModel extends Model
{
    protected $table      = 'stok_opname_temp_scans';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'stok_opname_id',
        'user_id',
        'barang_id',
        'stok_fisik',
        'scan_timestamp'
    ];
    protected $useTimestamps = true;

    /**
     * Add a scan entry
     */
    public function addScan($opnameId, $userId, $barangId, $stokFisik = 1)
    {
        return $this->insert([
            'stok_opname_id' => $opnameId,
            'user_id' => $userId,
            'barang_id' => $barangId,
            'stok_fisik' => $stokFisik,
            'scan_timestamp' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Get scans for a specific opname and user
     */
    public function getScans($opnameId, $userId = null)
    {
        $query = $this->select('
            stok_opname_temp_scans.*,
            barang.nama,
            barang.sku,
            barang.harga_beli,
            barang.harga_jual
        ')
        ->join('barang', 'barang.id = stok_opname_temp_scans.barang_id', 'left')
        ->where('stok_opname_temp_scans.stok_opname_id', $opnameId);

        if ($userId) {
            $query->where('stok_opname_temp_scans.user_id', $userId);
        }

        return $query->orderBy('stok_opname_temp_scans.id', 'DESC')->findAll();
    }

    /**
     * Get consolidated scans (grouped by barang_id)
     */
    public function getConsolidatedScans($opnameId, $userId = null)
    {
        $query = $this->select('
            barang_id,
            barang.nama,
            barang.sku,
            barang.harga_beli,
            barang.harga_jual,
            SUM(stok_fisik) as total_qty,
            COUNT(*) as scan_count,
            MAX(scan_timestamp) as last_scan
        ')
        ->join('barang', 'barang.id = stok_opname_temp_scans.barang_id', 'left')
        ->where('stok_opname_temp_scans.stok_opname_id', $opnameId);

        if ($userId) {
            $query->where('stok_opname_temp_scans.user_id', $userId);
        }

        return $query->groupBy('barang_id, barang.nama, barang.sku, barang.harga_beli, barang.harga_jual')
                    ->orderBy('barang.nama', 'ASC')
                    ->findAll();
    }

    /**
     * Delete a specific scan
     */
    public function deleteScan($scanId, $userId)
    {
        $existingScan = $this->where('id', $scanId)
                            ->where('user_id', $userId)
                            ->first();

        if (!$existingScan) {
            return false;
        }

        return $this->delete($scanId);
    }

    /**
     * Update scan quantity
     */
    public function updateScanQty($scanId, $userId, $newQty)
    {
        $existingScan = $this->where('id', $scanId)
                            ->where('user_id', $userId)
                            ->first();

        if (!$existingScan) {
            return false;
        }

        return $this->update($scanId, ['stok_fisik' => $newQty]);
    }

    /**
     * Clear all scans for an opname (when finalizing)
     */
    public function clearScans($opnameId, $userId = null)
    {
        $query = $this->where('stok_opname_id', $opnameId);
        if ($userId) {
            $query->where('user_id', $userId);
        }
        return $query->delete();
    }
}
