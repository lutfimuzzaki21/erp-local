<?php
namespace App\Models;

use CodeIgniter\Model;

class BankModel extends Model
{
    protected $table = 'banks';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'nama_bank', 'jenis', 'no_rekening', 'atas_nama', 'status', 'created_at', 'updated_at'
    ];
}