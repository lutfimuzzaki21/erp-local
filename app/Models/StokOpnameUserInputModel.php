<?php
namespace App\Models;

use CodeIgniter\Model;

class StokOpnameUserInputModel extends Model
{
    protected $table      = 'stok_opname_user_input';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'stok_opname_id',
        'user_id',
        'barang_id',
        'stok_fisik',
        'keterangan',
        'status',
        'reviewed_by',
        'reviewed_at'
    ];
    protected $useTimestamps = true;

    /**
     * Get user inputs for a specific opname
     */
    public function getUserInputs($opnameId, $userId = null)
    {
        $query = $this->select('
            stok_opname_user_input.*,
            users.username as user_name,
            barang.nama as barang_nama,
            barang.sku,
            reviewer.username as reviewer_name
        ')
        ->join('users', 'users.id = stok_opname_user_input.user_id', 'left')
        ->join('barang', 'barang.id = stok_opname_user_input.barang_id', 'left')
        ->join('users reviewer', 'reviewer.id = stok_opname_user_input.reviewed_by', 'left')
        ->where('stok_opname_user_input.stok_opname_id', $opnameId);

        if ($userId) {
            $query->where('stok_opname_user_input.user_id', $userId);
        }

        return $query->orderBy('stok_opname_user_input.created_at', 'DESC')->findAll();
    }

    /**
     * Get pending inputs for review
     */
    public function getPendingInputs($opnameId)
    {
        $query = $this->select('
            stok_opname_user_input.*,
            users.username as user_name,
            barang.nama as barang_nama,
            barang.sku,
            reviewer.username as reviewer_name
        ')
        ->join('users', 'users.id = stok_opname_user_input.user_id', 'left')
        ->join('barang', 'barang.id = stok_opname_user_input.barang_id', 'left')
        ->join('users reviewer', 'reviewer.id = stok_opname_user_input.reviewed_by', 'left')
        ->where('stok_opname_user_input.stok_opname_id', $opnameId)
        ->where('stok_opname_user_input.status', 'pending');

        return $query->orderBy('stok_opname_user_input.created_at', 'DESC')->findAll();
    }

    /**
     * Submit user input for physical stock count
     */
    public function submitInput($opnameId, $userId, $barangId, $stokFisik, $keterangan = null)
    {
        // Check if user already submitted for this item
        $existing = $this->where('stok_opname_id', $opnameId)
                        ->where('user_id', $userId)
                        ->where('barang_id', $barangId)
                        ->first();

        $data = [
            'stok_opname_id' => $opnameId,
            'user_id' => $userId,
            'barang_id' => $barangId,
            'stok_fisik' => $stokFisik,
            'keterangan' => $keterangan,
            'status' => 'pending'
        ];

        if ($existing) {
            return $this->update($existing['id'], $data);
        } else {
            return $this->insert($data);
        }
    }

    /**
     * Approve user input
     */
    public function approveInput($inputId, $reviewerId)
    {
        return $this->update($inputId, [
            'status' => 'approved',
            'reviewed_by' => $reviewerId,
            'reviewed_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Reject user input
     */
    public function rejectInput($inputId, $reviewerId, $reason = null)
    {
        return $this->update($inputId, [
            'status' => 'rejected',
            'reviewed_by' => $reviewerId,
            'reviewed_at' => date('Y-m-d H:i:s'),
            'keterangan' => $reason
        ]);
    }

    /**
     * Get approved inputs for final consolidation
     */
    public function getApprovedInputs($opnameId)
    {
        return $this->select('
            barang_id,
            AVG(stok_fisik) as avg_stok_fisik,
            COUNT(*) as input_count,
            GROUP_CONCAT(keterangan SEPARATOR "; ") as keterangans
        ')
        ->where('stok_opname_id', $opnameId)
        ->where('status', 'approved')
        ->groupBy('barang_id')
        ->findAll();
    }

    /**
     * Get users who have submitted inputs for an opname
     */
    public function getParticipatingUsers($opnameId)
    {
        return $this->select('
            user_id,
            users.username,
            SUM(stok_fisik) as total_qty,
            COUNT(*) as total_inputs,
            COUNT(CASE WHEN status = "approved" THEN 1 END) as approved_inputs,
            COUNT(CASE WHEN status = "pending" THEN 1 END) as pending_inputs,
            COUNT(CASE WHEN status = "rejected" THEN 1 END) as rejected_inputs
        ')
        ->join('users', 'users.id = stok_opname_user_input.user_id', 'left')
        ->where('stok_opname_id', $opnameId)
        ->groupBy('user_id, users.username')
        ->distinct()
        ->findAll();
    }

    /**
     * Consolidate approved inputs into final detail records
     * Include ALL items with system stock > 0, even if not scanned (physical stock = 0)
     */
    public function consolidateToDetails($opnameId)
    {
        $approvedInputs = $this->getApprovedInputs($opnameId);

        $detailModel = new StokOpnameDetailModel();
        $barangModel = new BarangModel();
        $stokOpnameModel = new StokOpnameModel();

        // Get the opname to determine branch
        $opname = $stokOpnameModel->find($opnameId);
        if (!$opname) {
            return false;
        }

        $consolidatedData = [];

        // Create map of approved inputs for easy lookup
        $approvedMap = [];
        foreach ($approvedInputs as $input) {
            $approvedMap[$input['barang_id']] = $input;
        }

        // Get items that have user inputs (both approved and pending) to match review view
        // This ensures we use the same stock levels shown during review
        $itemsWithInputs = $this->select('barang_id')
                               ->distinct()
                               ->where('stok_opname_id', $opnameId)
                               ->findAll();

        $barangIds = array_column($itemsWithInputs, 'barang_id');

        $barangModel = new BarangModel();
        $allBarangWithStock = [];
        if (!empty($barangIds)) {
            $barangItems = $barangModel->whereIn('id', $barangIds)->findAll();
            foreach ($barangItems as $barang) {
                // Include ALL items that were submitted for review, regardless of current stock level
                // This ensures the totals match what was shown during review
                $allBarangWithStock[] = [
                    'barang_id' => $barang['id'],
                    'current_stok' => $barang['stok'],
                    'harga_beli' => $barang['harga_beli'],
                    'harga_jual' => $barang['harga_jual']
                ];
            }
        }

        // Also get newly scanned items not in system stock
        $newlyScannedItems = [];
        foreach ($approvedInputs as $input) {
            $found = false;
            foreach ($allBarangWithStock as $existing) {
                if ($existing['barang_id'] == $input['barang_id']) {
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                $barang = $barangModel->find($input['barang_id']);
                if ($barang) {
                    $newlyScannedItems[] = $barang;
                }
            }
        }

        // Combine all items: system stock items + newly scanned items
        $allRelevantItems = array_merge($allBarangWithStock, $newlyScannedItems);

        // Process all relevant items
        foreach ($allRelevantItems as $barang) {
            $barangId = $barang['barang_id'] ?? $barang['id'];
            $stokSistem = $barang['current_stok'] ?? $barang['stok'] ?? 0;
            $stokFisik = 0; // Default to 0 for unscanned items
            $keterangan = 'Tidak di-scan, dianggap stok fisik = 0';

            // If item was scanned and approved, use the scanned quantity
            if (isset($approvedMap[$barangId])) {
                $input = $approvedMap[$barangId];
                $stokFisik = round($input['avg_stok_fisik']);
                $keterangan = "Consolidated from {$input['input_count']} inputs: {$input['keterangans']}";
            }

            // Include ALL items that were submitted for review, even if current stock is 0 or negative
            // This ensures totals match the review phase
            // Only exclude items where both system and physical stock are 0
            if ($stokSistem != 0 || $stokFisik > 0) {
                $consolidatedData[] = [
                    'stok_opname_id' => $opnameId,
                    'barang_id' => $barangId,
                    'stok_sistem' => $stokSistem,
                    'stok_fisik' => $stokFisik,
                    'harga_beli' => $barang['harga_beli'] ?? 0,
                    'harga_jual' => $barang['harga_jual'] ?? 0,
                    'keterangan' => $keterangan
                ];
            }
        }

        return $detailModel->bulkInsert($opnameId, $consolidatedData);
    }

    /**
     * Capture current stock levels for all items before consolidation
     * This should be called when opname is moved to collecting status
     */
    public function captureCurrentStockLevels($opnameId)
    {
        $stokOpnameModel = new StokOpnameModel();
        $opname = $stokOpnameModel->find($opnameId);
        
        if (!$opname) {
            return false;
        }

        // Get all items that have user inputs for this opname
        $itemsWithInputs = $this->select('DISTINCT barang_id')
                               ->where('stok_opname_id', $opnameId)
                               ->where('status', 'approved')
                               ->findAll();

        $detailModel = new StokOpnameDetailModel();
        $barangModel = new BarangModel();

        // Clear existing detail records for this opname
        $detailModel->where('stok_opname_id', $opnameId)->delete();

        $consolidatedData = [];
        foreach ($itemsWithInputs as $item) {
            $barang = $barangModel->find($item['barang_id']);
            
            if ($barang) {
                // Get approved inputs for this item
                $inputs = $this->where('stok_opname_id', $opnameId)
                              ->where('barang_id', $item['barang_id'])
                              ->where('status', 'approved')
                              ->findAll();

                $totalStokFisik = 0;
                $keterangans = [];
                foreach ($inputs as $input) {
                    $totalStokFisik += $input['stok_fisik'];
                    if (!empty($input['keterangan'])) {
                        $keterangans[] = $input['keterangan'];
                    }
                }

                $consolidatedData[] = [
                    'stok_opname_id' => $opnameId,
                    'barang_id' => $item['barang_id'],
                    'stok_sistem' => $barang['stok'] ?? 0,
                    'stok_fisik' => $totalStokFisik,
                    'selisih' => $totalStokFisik - ($barang['stok'] ?? 0),
                    'harga_beli' => $barang['harga_beli'] ?? 0,
                    'harga_jual' => $barang['harga_jual'] ?? 0,
                    'keterangan' => "Stock captured from system at consolidation time"
                ];
            }
        }

        return $detailModel->bulkInsert($opnameId, $consolidatedData);
    }
}