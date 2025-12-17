<?php
namespace App\Models;

use CodeIgniter\Model;

class PengeluaranJenisModel extends Model
{
    protected $table = 'pengeluaran_jenis';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'nama_jenis', 'deskripsi', 'status', 'created_at', 'updated_at'
    ];
}