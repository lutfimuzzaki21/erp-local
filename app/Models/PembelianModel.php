<?php
namespace App\Models;

use CodeIgniter\Model;

class PembelianModel extends Model
{
    protected $table      = 'pembelian';
    protected $primaryKey = 'id';

    protected $returnType = 'array';
    
    protected $useTimestamps = true;

    protected $allowedFields = [
        'branch_id','no_faktur','tanggal','total','status_verifikasi',
        'catatan','created_by','verified_by','verified_at'
    ];

    public function generateNoFaktur(?int $branchId = null): string
    {
        $tgl    = date('Ymd');
        $prefix = 'PB' . $tgl;
        if ($branchId) {
            $prefix .= '-' . str_pad((string)$branchId, 2, '0', STR_PAD_LEFT);
        }

        // cari nomor terakhir yang mirip prefix
        $last = $this->like('no_faktur', $prefix, 'after')
                     ->orderBy('id', 'DESC')
                     ->first();

        $seq = 1;
        if ($last) {
            $parts   = explode('-', $last['no_faktur']);
            $lastSeq = (int) end($parts);
            $seq     = $lastSeq + 1;
        }

        return $prefix . '-' . str_pad((string)$seq, 4, '0', STR_PAD_LEFT);
    }
}
