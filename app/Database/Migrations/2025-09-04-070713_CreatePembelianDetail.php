<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePembelianDetail extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'pembelian_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'barang_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'supplier_id'      => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'sku'              => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'sku_supplier'     => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'nama_barang'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'harga_beli'       => ['type' => 'BIGINT', 'default' => 0],
            'qty'              => ['type' => 'INT', 'default' => 0],
            'subtotal'         => ['type' => 'BIGINT', 'default' => 0],
            'jenis_pembelian'  => ['type' => 'ENUM', 'constraint' => ['restok','barang_baru','barang_master_auto'], 'default' => 'restok'],
            'msku'             => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey(['pembelian_id', 'barang_id']);
        $this->forge->addKey('jenis_pembelian');
        $this->forge->createTable('pembelian_detail');
    }

    public function down()
    {
        $this->forge->dropTable('pembelian_detail', true);
    }
}
