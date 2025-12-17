<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDetailPenjualan extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type'=>'int','auto_increment'=>true],
            'riwayat_id'  => ['type'=>'int','null'=>false],
            'sku'         => ['type'=>'varchar','constraint'=>50,'null'=>false],
            'nama_barang' => ['type'=>'varchar','constraint'=>255,'null'=>false],
            'harga_jual'  => ['type'=>'decimal','constraint'=>'15,2','null'=>false],
            'qty'         => ['type'=>'int','null'=>false],
            'diskon'      => ['type'=>'decimal','constraint'=>'15,2','default'=>0],
            'subtotal'    => ['type'=>'decimal','constraint'=>'15,2','null'=>false],
            'created_at'  => ['type'=>'datetime','null'=>true],
            'updated_at'  => ['type'=>'datetime','null'=>true]
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('detail_penjualan');
    }

    public function down()
    {
        $this->forge->dropTable('detail_penjualan');
    }
}
