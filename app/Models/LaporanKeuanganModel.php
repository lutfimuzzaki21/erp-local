<?php
namespace App\Models;

use CodeIgniter\Model;

class LaporanKeuanganModel extends Model
{
    protected $table = 'laporan_keuangan';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'branch_id', 'tanggal', 'penjualan_web', 'marketplace', 'edc_transfer', 
        'diskon', 'uang_fisik', 'pengeluaran', 'setoran', 'link_bukti', 
        'status', 'keterangan_revisi', 'created_by', 'verified_by', 'verified_at', 
        'created_at', 'updated_at'
    ];
}