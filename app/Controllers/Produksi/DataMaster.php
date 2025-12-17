<?php
namespace App\Controllers\Produksi;

use App\Controllers\BaseController;

class DataMaster extends BaseController
{
    public function index()
    {
        return view('produksi/data_master');
    }
}