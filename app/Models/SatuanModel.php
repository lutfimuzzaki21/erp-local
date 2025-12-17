<?php
// app/Models/SatuanModel.php
namespace App\Models;

use CodeIgniter\Model;

class SatuanModel extends Model
{
    protected $table      = 'satuan';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['nama', 'kode', 'keterangan'];
    protected $useTimestamps = true;
}
