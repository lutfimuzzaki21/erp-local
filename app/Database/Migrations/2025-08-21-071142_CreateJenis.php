<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateJenis extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type'=>'INT','constraint'=>10,'unsigned'=>true,'auto_increment'=>true],
            'nama'       => ['type'=>'VARCHAR','constraint'=>100,'null'=>false, 'unique'=>true],
            'created_at' => ['type'=>'DATETIME','null'=>true],
            'updated_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('jenis', true);
    }

    public function down()
    {
        $this->forge->dropTable('jenis', true);
    }
}
