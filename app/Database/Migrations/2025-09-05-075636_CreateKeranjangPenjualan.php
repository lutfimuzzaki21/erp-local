<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKeranjangPenjualan extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type'=>'int','auto_increment'=>true],
            'tanggal'    => ['type'=>'date','null'=>false],
            'sumber'     => ['type'=>'varchar','constraint'=>50,'default'=>'Manual'],
            'order_id'   => ['type'=>'varchar','constraint'=>50,'null'=>true],
            'sku'        => ['type'=>'varchar','constraint'=>50,'null'=>false],
            'nama_barang'=> ['type'=>'varchar','constraint'=>255,'null'=>false],
            'harga_jual' => ['type'=>'decimal','constraint'=>'15,2','null'=>false],
            'qty'        => ['type'=>'int','null'=>false],
            'diskon'     => ['type'=>'decimal','constraint'=>'15,2','default'=>0],
            'subtotal'   => ['type'=>'decimal','constraint'=>'15,2','null'=>false],
            'created_at' => ['type'=>'datetime','null'=>true],
            'updated_at' => ['type'=>'datetime','null'=>true]
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('keranjang_penjualan');
    }

    public function down()
    {
        $this->forge->dropTable('keranjang_penjualan');
    }
}
