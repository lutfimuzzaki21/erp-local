<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUkuran extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'        => ['type' => 'INT','constraint' => 11,'unsigned' => true,'auto_increment' => true],
            'jenis_id'  => ['type' => 'INT','constraint' => 11,'unsigned' => true],
            'nama'      => ['type' => 'VARCHAR','constraint' => 100],
            'created_at'=> ['type' => 'DATETIME','null' => true],
            'updated_at'=> ['type' => 'DATETIME','null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('jenis_id', 'jenis', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('ukuran');
    }

    public function down()
    {
        $this->forge->dropTable('ukuran');
    }
}
