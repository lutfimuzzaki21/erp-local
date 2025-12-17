<?php

namespace App\Models;

use CodeIgniter\Model;

class ReturnModel extends Model
{
    protected $table            = 'returns';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'branch_id',
        'no_retur',
        'tanggal',
        'customer_name',
        'customer_phone',
        'alasan_retur',
        'alasan_lainnya',
        'status_verifikasi',
        'status_barang',
        'catatan',
        'verified_by',
        'verified_at',
        'created_by',
        'created_at',
        'updated_at'
    ];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules      = [
        'branch_id'        => 'required|integer',
        'no_retur'         => 'required|string|max_length[50]',
        'tanggal'          => 'required|valid_date[Y-m-d]',
        'customer_name'    => 'required|string|max_length[255]',
        'customer_phone'   => 'permit_empty|string|max_length[20]',
        'alasan_retur'     => 'required|in_list[rusak,salah_ukuran,salah_warna,tidak_suka,lainnya]',
        'alasan_lainnya'   => 'permit_empty|string',
        'status_verifikasi'=> 'permit_empty|in_list[pending,disetujui,ditolak]',
        'status_barang'    => 'permit_empty|in_list[pending,dijual_kembali,rusak,ditukar]',
        'catatan'          => 'permit_empty|string',
        'verified_by'      => 'permit_empty|string|max_length[255]',
        'verified_at'      => 'permit_empty|valid_date',
        'created_by'       => 'permit_empty|integer'
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = ['setCreatedAt'];
    protected $afterInsert    = [];
    protected $beforeUpdate   = ['setUpdatedAt'];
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

    protected function setUpdatedAt(array $data)
    {
        $data['data']['updated_at'] = date('Y-m-d H:i:s');
        return $data;
    }

    /**
     * Generate nomor retur otomatis
     */
    public function generateNoRetur($branchId)
    {
        $prefix = 'RT-' . date('Ymd') . '-';
        $lastReturn = $this->where('branch_id', $branchId)
                          ->like('no_retur', $prefix, 'after')
                          ->orderBy('id', 'DESC')
                          ->first();

        if ($lastReturn) {
            $lastNumber = (int) substr($lastReturn['no_retur'], -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Get returns with details
     */
    public function getReturnsWithDetails($branchId = null, $filters = [])
    {
        $builder = $this->select('returns.*, u.username as creator_name')
                       ->join('users u', 'u.id = returns.created_by', 'left');

        if ($branchId) {
            $builder->where('returns.branch_id', $branchId);
        }

        // Apply filters
        if (!empty($filters['tanggal_awal'])) {
            $builder->where('returns.tanggal >=', $filters['tanggal_awal']);
        }
        if (!empty($filters['tanggal_akhir'])) {
            $builder->where('returns.tanggal <=', $filters['tanggal_akhir']);
        }
        if (!empty($filters['status'])) {
            $builder->where('returns.status_verifikasi', $filters['status']);
        } else {
            // Secara default, sembunyikan retur yang dibatalkan
            $builder->where('returns.status_verifikasi !=', 'dibatalkan');
        }
        if (!empty($filters['keyword'])) {
            $builder->groupStart()
                    ->like('returns.no_retur', $filters['keyword'])
                    ->orLike('returns.customer_name', $filters['keyword'])
                    ->orLike('returns.catatan', $filters['keyword'])
                    ->groupEnd();
        }

        $returns = $builder->orderBy('returns.tanggal', 'DESC')
                           ->orderBy('returns.id', 'DESC')
                           ->findAll();

        // Add details for each return
        foreach ($returns as &$return) {
            $return['details'] = $this->getReturnDetails($return['id']);
            $return['total_qty'] = array_sum(array_column($return['details'], 'qty_return'));
            $return['total_value'] = array_sum(array_column($return['details'], 'subtotal'));
        }

        return $returns;
    }

    /**
     * Get return details with barang info
     */
    public function getReturnDetails($returnId)
    {
        return $this->db->table('return_details rd')
                       ->select('
                           rd.*,
                           b.nama as barang_nama,
                           b.sku,
                           b.msku,
                           eb.nama as exchange_barang_nama,
                           eb.sku as exchange_barang_sku
                       ')
                       ->join('barang b', 'b.id = rd.barang_id', 'left')
                       ->join('barang eb', 'eb.id = rd.exchange_barang_id', 'left')
                       ->where('rd.return_id', $returnId)
                       ->get()
                       ->getResultArray();
    }

    /**
     * Approve return and update stock accordingly
     */
    public function approveReturn($returnId, $user, $statusBarang, $catatan = null)
    {
        $return = $this->find($returnId);
        if (!$return) {
            throw new \Exception('Return tidak ditemukan');
        }

        if ($return['status_verifikasi'] !== 'pending') {
            throw new \Exception('Return sudah diproses');
        }

        // Update return status
        $this->update($returnId, [
            'status_verifikasi' => 'disetujui',
            'status_barang'     => $statusBarang,
            'verified_by'       => $user['username'] . ' (' . $user['role'] . ')',
            'verified_at'       => date('Y-m-d H:i:s'),
            'catatan'           => $catatan
        ]);

        // Get return details
        $details = $this->getReturnDetails($returnId);

        // Handle stock adjustments based on status_barang
        $barangLogModel = new BarangLogModel();

        foreach ($details as $detail) {
            $barangModel = new BarangModel();
            $barang = $barangModel->find($detail['barang_id']);

            if (!$barang) continue;

            $stokAwal = (int) $barang['stok'];

            if ($statusBarang === 'dijual_kembali') {
                // Barang dikembalikan ke stok untuk dijual lagi
                $stokAkhir = $stokAwal + $detail['qty_return'];
                $aksi = 'return_dijual_kembali';

                $barangModel->update($barang['id'], [
                    'stok' => $stokAkhir
                ]);

            } elseif ($statusBarang === 'rusak') {
                // Barang rusak, tetap di stok tapi dicatat sebagai rusak
                $stokAkhir = $stokAwal; // stok tidak berubah
                $aksi = 'return_rusak';

            } elseif ($statusBarang === 'ditukar') {
                // Handle exchange logic
                if ($detail['is_exchange'] && $detail['exchange_barang_id']) {
                    // Kurangi stok barang yang diretur
                    $stokAkhirReturn = $stokAwal - $detail['qty_return'];
                    $barangModel->update($barang['id'], [
                        'stok' => max(0, $stokAkhirReturn)
                    ]);

                    // Tambah stok barang pengganti
                    $exchangeBarang = $barangModel->find($detail['exchange_barang_id']);
                    if ($exchangeBarang) {
                        $stokAkhirExchange = (int) $exchangeBarang['stok'] + $detail['exchange_qty'];
                        $barangModel->update($exchangeBarang['id'], [
                            'stok' => $stokAkhirExchange
                        ]);

                        // Log untuk barang pengganti
                        $barangLogModel->insert([
                            'barang_id'  => $exchangeBarang['id'],
                            'aksi'       => 'return_exchange_in',
                            'stok_awal'  => $exchangeBarang['stok'],
                            'stok_akhir' => $stokAkhirExchange,
                            'user_id'    => $user['id'] ?? null,
                            'keterangan' => "Penukaran return #{$return['no_retur']} - mendapat {$detail['exchange_qty']} {$exchangeBarang['nama']}",
                            'created_at' => date('Y-m-d H:i:s')
                        ]);
                    }

                    $stokAkhir = $stokAkhirReturn;
                    $aksi = 'return_exchange_out';
                } else {
                    $stokAkhir = $stokAwal;
                    $aksi = 'return_pending_exchange';
                }
            } else {
                $stokAkhir = $stokAwal;
                $aksi = 'return_' . $statusBarang;
            }

            // Log untuk barang yang diretur
            $barangLogModel->insert([
                'barang_id'  => $barang['id'],
                'aksi'       => $aksi,
                'stok_awal'  => $stokAwal,
                'stok_akhir' => $stokAkhir,
                'user_id'    => $user['id'] ?? null,
                'keterangan' => "Return #{$return['no_retur']} - {$detail['keterangan']}",
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }

        return true;
    }

    /**
     * Reject return
     */
    public function rejectReturn($returnId, $user, $catatan = null)
    {
        $return = $this->find($returnId);
        if (!$return) {
            throw new \Exception('Return tidak ditemukan');
        }

        if ($return['status_verifikasi'] !== 'pending') {
            throw new \Exception('Return sudah diproses');
        }

        $this->update($returnId, [
            'status_verifikasi' => 'ditolak',
            'verified_by'       => $user['username'] . ' (' . $user['role'] . ')',
            'verified_at'       => date('Y-m-d H:i:s'),
            'catatan'           => $catatan
        ]);

        return true;
    }

    /**
     * Cancel return - mengurangi stok yang sebelumnya sudah ditambahkan
     */
    public function cancelReturn($returnId, $user)
    {
        $return = $this->find($returnId);
        if (!$return) {
            throw new \Exception('Return tidak ditemukan');
        }

        if ($return['status_verifikasi'] !== 'disetujui') {
            throw new \Exception('Hanya return yang sudah disetujui yang bisa dibatalkan');
        }

        // Get return details
        $details = $this->getReturnDetails($returnId);
        $barangLogModel = new BarangLogModel();
        $barangModel = new BarangModel();

        // Process each item - KURANGI stok yang sebelumnya ditambahkan
        foreach ($details as $detail) {
            $barang = $barangModel->find($detail['barang_id']);
            if (!$barang) continue;

            $stokAwal = (int) $barang['stok'];
            
            // Kurangi stok berdasarkan qty return yang sebelumnya ditambahkan
            // Jika stok tidak cukup, set ke 0 (bisa negatif jadi minus)
            $stokAkhir = $stokAwal - $detail['qty_return'];
            
            // Update stok barang
            $barangModel->update($barang['id'], [
                'stok' => $stokAkhir  // Bisa jadi negatif/minus jika stok awal < qty return
            ]);

            // Log aktivitas pembatalan
            $barangLogModel->insert([
                'barang_id'  => $barang['id'],
                'aksi'       => 'return_cancelled',
                'stok_awal'  => $stokAwal,
                'stok_akhir' => $stokAkhir,
                'user_id'    => $user['id'] ?? null,
                'keterangan' => "Pembatalan Return #{$return['no_retur']} - mengurangi {$detail['qty_return']} unit {$barang['nama']}",
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }

        // Update return status menjadi dibatalkan
        $updateData = [
            'status_verifikasi' => 'dibatalkan',
            'verified_by'       => ($return['verified_by'] ?? '') . ' | DIBATALKAN oleh ' . $user['username'] . ' (' . $user['role'] . ')',
            'catatan'           => ($return['catatan'] ?? '') . ' [DIBATALKAN pada ' . date('Y-m-d H:i:s') . ']'
        ];
        
        $result = $this->update($returnId, $updateData);
        
        if (!$result) {
            throw new \Exception('Gagal mengupdate status return ke dibatalkan');
        }

        return true;
    }
}