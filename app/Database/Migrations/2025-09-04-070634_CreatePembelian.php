<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePembelian extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'branch_id'          => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'no_faktur'          => ['type' => 'VARCHAR', 'constraint' => 50],
            'tanggal'            => ['type' => 'DATE'],
            'total'              => ['type' => 'BIGINT', 'default' => 0],
            'status_verifikasi'  => ['type' => 'ENUM', 'constraint' => ['pending','disetujui','ditolak'], 'default' => 'pending'],
            'catatan'            => ['type' => 'TEXT', 'null' => true],
            'created_by'         => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'created_at'         => ['type' => 'DATETIME', 'null' => true],
            'updated_at'         => ['type' => 'DATETIME', 'null' => true],
            'verified_by'        => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true], // simpan "username (role)" sesuai kebiasaan Anda
            'verified_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('no_faktur');
        $this->forge->addKey('branch_id');
        $this->forge->addKey('tanggal');
        $this->forge->addKey('status_verifikasi');

        $this->forge->createTable('pembelian');
    }

    public function down()
    {
        $this->forge->dropTable('pembelian', true);
    }
}
