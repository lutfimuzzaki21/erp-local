<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateWarna extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nama'        => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'kode_hex'    => [
                'type'       => 'CHAR',
                'constraint' => 7, // format #RRGGBB
            ],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('warna', true);
    }

    public function down()
    {
        $this->forge->dropTable('warna');
    }
}
