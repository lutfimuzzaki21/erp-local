<?php
namespace App\Models;

use CodeIgniter\Model;

class WarnaModel extends Model
{
    protected $table = 'warna';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'kode_hex'];
    protected $useTimestamps = true;
}
