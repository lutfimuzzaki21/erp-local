<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRiwayatPenjualan extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type'=>'int','auto_increment'=>true],
            'tanggal'     => ['type'=>'date','null'=>false],
            'sumber'      => ['type'=>'varchar','constraint'=>50,'default'=>'Manual'],
            'order_id'    => ['type'=>'varchar','constraint'=>50,'null'=>true],
            'total'       => ['type'=>'decimal','constraint'=>'15,2','null'=>false],
            'verifikasi'  => ['type'=>'tinyint','default'=>0],
            'verified_by' => ['type'=>'varchar','constraint'=>50,'null'=>true],
            'verified_at' => ['type'=>'datetime','null'=>true],
            'created_at'  => ['type'=>'datetime','null'=>true],
            'updated_at'  => ['type'=>'datetime','null'=>true]
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('riwayat_penjualan');
    }

    public function down()
    {
        $this->forge->dropTable('riwayat_penjualan');
    }
}
