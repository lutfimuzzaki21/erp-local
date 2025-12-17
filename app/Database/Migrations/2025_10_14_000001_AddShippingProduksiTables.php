<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class AddShippingProduksiTables extends Migration
{
    public function up()
    {
        // shipping_produksi table - for sending produksi items to branch
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'data_barang_produksi_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'qty' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'tanggal_kirim' => ['type' => 'DATETIME', 'null' => false],
            'tanggal_terima' => ['type' => 'DATETIME', 'null' => true],
            'branch_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'plant_id' => ['type' => 'INT', 'constraint' => 20, 'unsigned' => true, 'null' => false],
            'user_kirim_id' => ['type' => 'INT', 'constraint' => 20, 'unsigned' => true, 'null' => false],
            'user_terima_id' => ['type' => 'INT', 'constraint' => 20, 'unsigned' => true, 'null' => true],
            'status' => ['type' => 'ENUM', 'constraint' => ['pending', 'received', 'cancelled'], 'default' => 'pending'],
            'notes' => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => false, 'default' => new RawSql('CURRENT_TIMESTAMP')],
            'updated_at' => ['type' => 'TIMESTAMP', 'null' => false, 'default' => new RawSql('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP')],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('data_barang_produksi_id', 'data_barang_produksi', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('branch_id', 'branches', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('plant_id', 'plants', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('user_kirim_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('user_terima_id', 'users', 'id', 'SET NULL', 'RESTRICT');
        $this->forge->createTable('shipping_produksi', true);

        // Add msku column to data_barang_produksi if not exists
        if (!$this->db->fieldExists('msku', 'data_barang_produksi')) {
            $this->forge->addColumn('data_barang_produksi', [
                'msku' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true, 'after' => 'nama_barang']
            ]);
        }

        // Add sku column to data_barang_produksi if not exists
        if (!$this->db->fieldExists('sku', 'data_barang_produksi')) {
            $this->forge->addColumn('data_barang_produksi', [
                'sku' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true, 'after' => 'msku']
            ]);
        }

    }

    public function down()
    {
        $this->forge->dropTable('shipping_produksi', true);

        // Remove added columns
        if ($this->db->fieldExists('msku', 'data_barang_produksi')) {
            $this->forge->dropColumn('data_barang_produksi', 'msku');
        }
        if ($this->db->fieldExists('sku', 'data_barang_produksi')) {
            $this->forge->dropColumn('data_barang_produksi', 'sku');
        }
    }
}