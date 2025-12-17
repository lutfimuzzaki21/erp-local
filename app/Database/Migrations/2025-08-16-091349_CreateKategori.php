<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKategori extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'nama'           => ['type'=>'VARCHAR','constraint'=>100],
            'kode_fdc'       => ['type'=>'VARCHAR','constraint'=>50,'null'=>true],
            'kode_bigseller' => ['type'=>'VARCHAR','constraint'=>50,'null'=>true],
            'kode_tiktok'    => ['type'=>'VARCHAR','constraint'=>50,'null'=>true],
            'kode_shopee'    => ['type'=>'VARCHAR','constraint'=>50,'null'=>true],
            'created_at'     => ['type'=>'DATETIME','null'=>true],
            'updated_at'     => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('nama'); // biasanya kategori unik
        $this->forge->createTable('kategori', true);
    }

    public function down()
    {
        $this->forge->dropTable('kategori', true);
    }
}
