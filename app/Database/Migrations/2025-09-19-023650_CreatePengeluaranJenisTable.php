<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePengeluaranJenisTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT','constraint' => 11,'unsigned' => true,'auto_increment' => true],
            'nama_jenis'  => ['type' => 'VARCHAR','constraint' => 100,'null' => false],
            'deskripsi'   => ['type' => 'TEXT','null' => true],
            'status'      => ['type' => 'TINYINT','constraint' => 1,'default' => 1],
            'created_at'  => ['type' => 'DATETIME','null' => true],
            'updated_at'  => ['type' => 'DATETIME','null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('status');
        $this->forge->createTable('pengeluaran_jenis');
    }

    public function down()
    {
        $this->forge->dropTable('pengeluaran_jenis');
    }
}
