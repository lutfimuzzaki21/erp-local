<?php
namespace App\Models;

use CodeIgniter\Model;

class StokOpnameDetailModel extends Model
{
    protected $table      = 'stok_opname_detail';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'stok_opname_id',
        'barang_id',
        'stok_sistem',
        'stok_fisik',
        'selisih',
        'harga_beli',
        'harga_jual',
        'keterangan'
    ];
    protected $useTimestamps = true;

    /**
     * Get details with barang information - shows all items that had stock during opname or have differences
     */
    public function getDetailsWithBarang($opnameId)
    {
        return $this->select('
            stok_opname_detail.*,
            barang.nama as barang_nama,
            barang.sku
        ')
        ->join('barang', 'barang.id = stok_opname_detail.barang_id', 'left')
        ->where('stok_opname_detail.stok_opname_id', $opnameId)
        ->orderBy('barang.sku', 'ASC')
        ->findAll();
    }

    /**
     * Get summary for a specific opname
     */
    public function getSummary($opnameId)
    {
        $details = $this->getDetailsWithBarang($opnameId);

        $summary = [
            'total_items' => count($details),
            'total_sistem' => 0,
            'total_fisik' => 0,
            'total_selisih' => 0,
            'nilai_opname' => 0,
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

            // Calculate nilai opname based on harga jual * stok fisik
            $summary['nilai_opname'] += $stokFisik * $hargaJual;

            // Calculate nilai selisih based on harga jual for all differences
            $summary['net_nilai_selisih'] += abs($selisih) * $hargaJual;

            if ($selisih != 0) {
                $summary['items_selisih']++;
            }
        }

        return $summary;
    }

    /**
     * Bulk insert details for an opname
     */
    public function bulkInsert($opnameId, $details)
    {
        $data = [];
        foreach ($details as $detail) {
            $data[] = [
                'stok_opname_id' => $opnameId,
                'barang_id' => $detail['barang_id'],
                'stok_sistem' => $detail['stok_sistem'] ?? 0,
                'stok_fisik' => $detail['stok_fisik'] ?? 0,
                'selisih' => ($detail['stok_fisik'] ?? 0) - ($detail['stok_sistem'] ?? 0),
                'harga_beli' => $detail['harga_beli'] ?? 0,
                'harga_jual' => $detail['harga_jual'] ?? 0,
                'keterangan' => $detail['keterangan'] ?? null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
        }

        return $this->insertBatch($data);
    }

    /**
     * Update stock fisik for a specific item
     */
    public function updateStokFisik($opnameId, $barangId, $stokFisik, $keterangan = null)
    {
        // First get the current record
        $existing = $this->where('stok_opname_id', $opnameId)
                        ->where('barang_id', $barangId)
                        ->first();

        if ($existing) {
            $selisih = $stokFisik - $existing['stok_sistem'];
            return $this->update($existing['id'], [
                'stok_fisik' => $stokFisik,
                'selisih' => $selisih,
                'keterangan' => $keterangan,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }

        return false;
    }

    /**
     * Get items with differences only
     */
    public function getItemsWithDifferences($opnameId)
    {
        return $this->select('
            stok_opname_detail.*,
            barang.nama as barang_nama,
            barang.sku,
            barang.harga_beli,
            barang.harga_jual
        ')
        ->join('barang', 'barang.id = stok_opname_detail.barang_id', 'left')
        ->where('stok_opname_detail.stok_opname_id', $opnameId)
        ->where('stok_opname_detail.selisih !=', 0)
        ->orderBy('ABS(stok_opname_detail.selisih)', 'DESC')
        ->findAll();
    }

    /**
     * Get single detail with barang information
     */
    public function getDetailWithBarang($detailId)
    {
        return $this->select('
            stok_opname_detail.*,
            barang.nama as barang_nama,
            barang.sku,
            barang.harga_beli,
            barang.harga_jual
        ')
        ->join('barang', 'barang.id = stok_opname_detail.barang_id', 'left')
        ->where('stok_opname_detail.id', $detailId)
        ->first();
    }
}