<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddReturnTables extends Migration
{
    public function up()
    {
        // Tabel returns untuk header returan
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'branch_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'no_retur' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => false,
            ],
            'tanggal' => [
                'type' => 'DATE',
                'null' => false,
            ],
            'customer_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => false,
            ],
            'customer_phone' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
            ],
            'alasan_retur' => [
                'type'       => 'ENUM',
                'constraint' => ['rusak', 'salah_ukuran', 'salah_warna', 'tidak_suka', 'lainnya'],
                'null'       => false,
            ],
            'alasan_lainnya' => [
                'type'       => 'TEXT',
                'null'       => true,
            ],
            'status_verifikasi' => [
                'type'       => 'ENUM',
                'constraint' => ['pending', 'disetujui', 'ditolak'],
                'default'    => 'pending',
                'null'       => false,
            ],
            'status_barang' => [
                'type'       => 'ENUM',
                'constraint' => ['pending', 'dijual_kembali', 'rusak', 'ditukar'],
                'default'    => 'pending',
                'null'       => false,
            ],
            'catatan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'verified_by' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'verified_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'created_by' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => false,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('branch_id');
        $this->forge->addKey('status_verifikasi');
        $this->forge->createTable('returns');

        // Tabel return_details untuk detail barang returan
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'return_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'barang_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'qty_return' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'harga_satuan' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0,
                'null'       => false,
            ],
            'subtotal' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0,
                'null'       => false,
            ],
            'keterangan' => [
                'type'       => 'TEXT',
                'null'       => true,
            ],
            // Reference to original sale
            'riwayat_penjualan_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'detail_penjualan_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            // Untuk penukaran barang
            'is_exchange' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
                'null'       => false,
            ],
            'exchange_barang_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'exchange_qty' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'default'    => 0,
                'null'       => false,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => false,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('return_id');
        $this->forge->addKey('barang_id');
        $this->forge->addForeignKey('return_id', 'returns', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('barang_id', 'barang', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->addForeignKey('riwayat_penjualan_id', 'riwayat_penjualan', 'id', 'SET NULL', 'SET NULL');
        $this->forge->addForeignKey('detail_penjualan_id', 'detail_penjualan', 'id', 'SET NULL', 'SET NULL');
        $this->forge->addForeignKey('exchange_barang_id', 'barang', 'id', 'SET NULL', 'SET NULL');
        $this->forge->createTable('return_details');
    }

    public function down()
    {
        $this->forge->dropTable('return_details');
        $this->forge->dropTable('returns');
    }
}