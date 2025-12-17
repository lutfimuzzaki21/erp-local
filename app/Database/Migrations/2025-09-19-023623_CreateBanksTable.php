<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBanksTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT','constraint' => 11,'unsigned' => true,'auto_increment' => true],
            'nama_bank'   => ['type' => 'VARCHAR','constraint' => 100,'null' => false],
            'jenis'       => ['type' => 'ENUM("EDC","Transfer")','null' => false],
            'no_rekening' => ['type' => 'VARCHAR','constraint' => 50,'null' => false],
            'atas_nama'   => ['type' => 'VARCHAR','constraint' => 100,'null' => false],
            'status'      => ['type' => 'TINYINT','constraint' => 1,'default' => 1],
            'created_at'  => ['type' => 'DATETIME','null' => true],
            'updated_at'  => ['type' => 'DATETIME','null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('jenis');
        $this->forge->addKey('status');
        $this->forge->createTable('banks');
    }

    public function down()
    {
        $this->forge->dropTable('banks');
    }
}
