<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLaporanKeuanganTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'              => ['type' => 'INT','constraint' => 11,'unsigned' => true,'auto_increment' => true],
            'branch_id'       => ['type' => 'INT','constraint' => 11,'unsigned' => true],
            'tanggal'         => ['type' => 'DATE','null' => false],
            'penjualan_web'   => ['type' => 'DECIMAL','constraint' => '15,2','default' => 0],
            'marketplace'     => ['type' => 'DECIMAL','constraint' => '15,2','default' => 0],
            'edc_transfer'    => ['type' => 'DECIMAL','constraint' => '15,2','default' => 0],
            'diskon'          => ['type' => 'DECIMAL','constraint' => '15,2','default' => 0],
            'uang_fisik'      => ['type' => 'DECIMAL','constraint' => '15,2','default' => 0],
            'pengeluaran'     => ['type' => 'DECIMAL','constraint' => '15,2','default' => 0],
            'setoran'         => ['type' => 'DECIMAL','constraint' => '15,2','default' => 0],
            'link_bukti'      => ['type' => 'TEXT','null' => true],
            'status'          => ['type' => 'ENUM("draft","submitted","approved","revision")','default' => 'draft'],
            'keterangan_revisi' => ['type' => 'TEXT','null' => true],
            'created_by'      => ['type' => 'INT','constraint' => 11,'unsigned' => true,'null' => true],
            'verified_by'     => ['type' => 'INT','constraint' => 11,'unsigned' => true,'null' => true],
            'verified_at'     => ['type' => 'DATETIME','null' => true],
            'created_at'      => ['type' => 'DATETIME','null' => true],
            'updated_at'      => ['type' => 'DATETIME','null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['branch_id','tanggal']);
        $this->forge->addKey('status');
        $this->forge->addKey('created_by');
        $this->forge->addKey('verified_by');
        $this->forge->addForeignKey('branch_id','branches','id','CASCADE','CASCADE');
        $this->forge->addForeignKey('created_by','users','id','SET NULL','SET NULL');
        $this->forge->addForeignKey('verified_by','users','id','SET NULL','SET NULL');
        $this->forge->createTable('laporan_keuangan');
    }

    public function down()
    {
        $this->forge->dropTable('laporan_keuangan');
    }
}
