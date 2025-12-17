<?php
namespace App\Models;

use CodeIgniter\Model;

class PlantModel extends Model
{
    protected $table         = 'plants';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['name','location'];
}
