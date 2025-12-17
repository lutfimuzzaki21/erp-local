<?php

namespace App\Models;

use CodeIgniter\Model;

class UkuranModel extends Model
{
    protected $table = 'ukuran';
    protected $primaryKey = 'id';
    protected $allowedFields = ['jenis_id', 'nama'];

    protected $useTimestamps = true;
}
