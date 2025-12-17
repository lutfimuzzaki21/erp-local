<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateProductionTables extends Migration
{
    public function up()
    {
        // satuan table
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => false],
            'kode' => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => false],
            'keterangan' => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => false, 'default' => new RawSql('CURRENT_TIMESTAMP')],
            'updated_at' => ['type' => 'TIMESTAMP', 'null' => false, 'default' => new RawSql('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP')],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('satuan', true);

        // supplier table
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => false],
            'alamat' => ['type' => 'TEXT', 'null' => true],
            'telepon' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'email' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => false, 'default' => new RawSql('CURRENT_TIMESTAMP')],
            'updated_at' => ['type' => 'TIMESTAMP', 'null' => false, 'default' => new RawSql('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP')],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('supplier', true);

        // jenis table
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => false],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => false, 'default' => new RawSql('CURRENT_TIMESTAMP')],
            'updated_at' => ['type' => 'TIMESTAMP', 'null' => false, 'default' => new RawSql('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP')],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('jenis', true);

        // warna table
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => false],
            'kode_hex' => ['type' => 'VARCHAR', 'constraint' => 7, 'null' => true],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => false, 'default' => new RawSql('CURRENT_TIMESTAMP')],
            'updated_at' => ['type' => 'TIMESTAMP', 'null' => false, 'default' => new RawSql('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP')],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('warna', true);

        // ukuran table
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'jenis_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'nama' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => false],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => false, 'default' => new RawSql('CURRENT_TIMESTAMP')],
            'updated_at' => ['type' => 'TIMESTAMP', 'null' => false, 'default' => new RawSql('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP')],
        ]);
        $this->forge->addForeignKey('jenis_id', 'jenis', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addKey('id', true);
        $this->forge->createTable('ukuran', true);

        // resep table (master resep)
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama_barang' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => false],
            'jenis_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'hpp' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'plant_id' => ['type' => 'INT', 'constraint' => 20, 'unsigned' => true, 'null' => false],
            'user_id' => ['type' => 'INT', 'constraint' => 20, 'unsigned' => true, 'null' => false],
            'hidden' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => false, 'default' => new RawSql('CURRENT_TIMESTAMP')],
            'updated_at' => ['type' => 'TIMESTAMP', 'null' => false, 'default' => new RawSql('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP')],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('jenis_id', 'jenis', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('plant_id', 'plants', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('resep', true);

        // resep_kategori pivot table
        $this->forge->addField([
            'resep_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'kategori_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
        ]);
        $this->forge->addKey(['resep_id', 'kategori_id'], '', 'PRIMARY');
        $this->forge->addForeignKey('resep_id', 'resep', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('kategori_id', 'kategori', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('resep_kategori', true);

        // bahan_baku table
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'kode' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'nama' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => false],
            'satuan_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'harga' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'stok' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'plant_id' => ['type' => 'INT', 'constraint' => 20, 'unsigned' => true, 'null' => false],
            'keterangan' => ['type' => 'TEXT', 'null' => true],
            'hidden' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'user_id' => ['type' => 'INT', 'constraint' => 20, 'unsigned' => true, 'null' => false],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => false, 'default' => new RawSql('CURRENT_TIMESTAMP')],
            'updated_at' => ['type' => 'TIMESTAMP', 'null' => false, 'default' => new RawSql('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP')],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('satuan_id', 'satuan', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('plant_id', 'plants', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('bahan_baku', true);

        // resep_barang_produksi table
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'resep_master_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'nama_barang' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => false],
            'warna_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'ukuran_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'hpp' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'plant_id' => ['type' => 'INT', 'constraint' => 20, 'unsigned' => true, 'null' => false],
            'user_id' => ['type' => 'INT', 'constraint' => 20, 'unsigned' => true, 'null' => false],
            'hidden' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => false, 'default' => new RawSql('CURRENT_TIMESTAMP')],
            'updated_at' => ['type' => 'TIMESTAMP', 'null' => false, 'default' => new RawSql('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP')],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('resep_master_id', 'resep', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('warna_id', 'warna', 'id', 'SET NULL', 'RESTRICT');
        $this->forge->addForeignKey('ukuran_id', 'ukuran', 'id', 'SET NULL', 'RESTRICT');
        $this->forge->addForeignKey('plant_id', 'plants', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('resep_barang_produksi', true);

        // resep_barang_produksi_bahan_baku table
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'resep_barang_produksi_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'bahan_baku_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'qty' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => false, 'default' => new RawSql('CURRENT_TIMESTAMP')],
            'updated_at' => ['type' => 'TIMESTAMP', 'null' => false, 'default' => new RawSql('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP')],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('resep_barang_produksi_id', 'resep_barang_produksi', 'id', 'CASCADE', 'CASCADE', 'fk_rbp_bb_rbp_id');
        $this->forge->addForeignKey('bahan_baku_id', 'bahan_baku', 'id', 'CASCADE', 'RESTRICT', 'fk_rbp_bb_bb_id');
        $this->forge->createTable('resep_barang_produksi_bahan_baku', true);

        // data_barang_produksi table
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'resep_barang_produksi_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'nama_barang' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => false],
            'stok' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'hpp' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'plant_id' => ['type' => 'INT', 'constraint' => 20, 'unsigned' => true, 'null' => false],
            'user_id' => ['type' => 'INT', 'constraint' => 20, 'unsigned' => true, 'null' => false],
            'hidden' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => false, 'default' => new RawSql('CURRENT_TIMESTAMP')],
            'updated_at' => ['type' => 'TIMESTAMP', 'null' => false, 'default' => new RawSql('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP')],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('resep_barang_produksi_id', 'resep_barang_produksi', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('plant_id', 'plants', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('data_barang_produksi', true);

        // pembelian_bahan_baku table
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'tanggal' => ['type' => 'DATE', 'null' => false],
            'supplier_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'total' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'status_verifikasi' => ['type' => 'ENUM', 'constraint' => ['pending', 'approved', 'rejected'], 'default' => 'pending'],
            'tanggal_verifikasi' => ['type' => 'DATETIME', 'null' => true],
            'plant_id' => ['type' => 'INT', 'constraint' => 20, 'unsigned' => true, 'null' => false],
            'user_id' => ['type' => 'INT', 'constraint' => 20, 'unsigned' => true, 'null' => false],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => false, 'default' => new RawSql('CURRENT_TIMESTAMP')],
            'updated_at' => ['type' => 'TIMESTAMP', 'null' => false, 'default' => new RawSql('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP')],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('supplier_id', 'supplier', 'id', 'SET NULL', 'RESTRICT');
        $this->forge->addForeignKey('plant_id', 'plants', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('pembelian_bahan_baku', true);

        // pembelian_bahan_baku_detail table
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'pembelian_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'bahan_baku_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'qty' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'harga' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'subtotal' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => false, 'default' => new RawSql('CURRENT_TIMESTAMP')],
            'updated_at' => ['type' => 'TIMESTAMP', 'null' => false, 'default' => new RawSql('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP')],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('pembelian_id', 'pembelian_bahan_baku', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('bahan_baku_id', 'bahan_baku', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('pembelian_bahan_baku_detail', true);

        // produksi table
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'resep_barang_produksi_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'qty_produksi' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'tanggal_mulai' => ['type' => 'DATETIME', 'null' => false],
            'tanggal_selesai' => ['type' => 'DATETIME', 'null' => true],
            'ongkos_produksi' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'total_ongkos' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'hpp' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'total_hpp' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'total_bahan_terpakai' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'status' => ['type' => 'ENUM', 'constraint' => ['draft', 'in_progress', 'completed', 'cancelled'], 'default' => 'draft'],
            'plant_id' => ['type' => 'INT', 'constraint' => 20, 'unsigned' => true, 'null' => false],
            'user_id' => ['type' => 'INT', 'constraint' => 20, 'unsigned' => true, 'null' => false],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => false, 'default' => new RawSql('CURRENT_TIMESTAMP')],
            'updated_at' => ['type' => 'TIMESTAMP', 'null' => false, 'default' => new RawSql('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP')],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('resep_barang_produksi_id', 'resep_barang_produksi', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('plant_id', 'plants', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('produksi', true);
    }

    public function down()
    {
        $this->forge->dropTable('produksi', true);
        $this->forge->dropTable('pembelian_bahan_baku_detail', true);
        $this->forge->dropTable('pembelian_bahan_baku', true);
        $this->forge->dropTable('data_barang_produksi', true);
        $this->forge->dropTable('resep_barang_produksi_bahan_baku', true);
        $this->forge->dropTable('resep_barang_produksi', true);
        $this->forge->dropTable('bahan_baku', true);
        $this->forge->dropTable('resep_kategori', true);
        $this->forge->dropTable('resep', true);
        $this->forge->dropTable('ukuran', true);
        $this->forge->dropTable('warna', true);
        $this->forge->dropTable('jenis', true);
        $this->forge->dropTable('supplier', true);
        $this->forge->dropTable('satuan', true);
    }
}