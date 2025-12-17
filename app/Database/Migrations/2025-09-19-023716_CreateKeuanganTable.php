<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKeuanganTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT','constraint' => 11,'unsigned' => true,'auto_increment' => true],
            'branch_id'     => ['type' => 'INT','constraint' => 11,'unsigned' => true],
            'tanggal'       => ['type' => 'DATE','null' => false],
            'jenis'         => ['type' => 'ENUM("EDC","Transfer","Pengeluaran")','null' => false],
            'sumber'        => ['type' => 'VARCHAR','constraint' => 200,'null' => false],
            'nama_pengirim' => ['type' => 'VARCHAR','constraint' => 100,'null' => true],
            'subtotal'      => ['type' => 'DECIMAL','constraint' => '15,2','null' => false],
            'keterangan'    => ['type' => 'TEXT','null' => true],
            'created_by'    => ['type' => 'INT','constraint' => 11,'unsigned' => true,'null' => true],
            'status'        => ['type' => 'VARCHAR','constraint' => 20,'default' => 'active'],
            'created_at'    => ['type' => 'DATETIME','null' => true],
            'updated_at'    => ['type' => 'DATETIME','null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['branch_id','tanggal']);
        $this->forge->addKey('jenis');
        $this->forge->addKey('created_by');
        $this->forge->addForeignKey('branch_id','branches','id','CASCADE','CASCADE');
        $this->forge->addForeignKey('created_by','users','id','SET NULL','SET NULL');
        $this->forge->createTable('keuangan');
    }

    public function down()
    {
        $this->forge->dropTable('keuangan');
    }
}
