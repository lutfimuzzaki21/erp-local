<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class InitInventarisasi extends Migration
{
    public function up()
    {
        /**
         * Table: branches
         */
        $this->forge->addField([
            'id'   => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('branches', true);

        /**
         * Table: users
         */
        $this->forge->addField([
            'id'       => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'username' => ['type' => 'VARCHAR', 'constraint' => 100],
            'password' => ['type' => 'VARCHAR', 'constraint' => 255],
            'role'     => ['type' => 'ENUM("admin","owner","staff")', 'default' => 'staff'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('users', true);

        /**
         * Table: barang
         */
        $this->forge->addField([
            'id'        => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'parent_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'branch_id' => ['type' => 'INT', 'unsigned' => true],
            'nama'      => ['type' => 'VARCHAR', 'constraint' => 150],
            'stok'      => ['type' => 'INT', 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('branch_id', 'branches', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('barang', true);

        /**
         * Table: barang_log
         */
        $this->forge->addField([
            'id'        => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'barang_id' => ['type' => 'INT', 'unsigned' => true],
            'aksi'      => ['type' => 'VARCHAR', 'constraint' => 50],
            'keterangan'=> ['type' => 'TEXT', 'null' => true],
            'stok_awal' => ['type' => 'INT'],
            'stok_akhir'=> ['type' => 'INT'],
            'user_id'   => ['type' => 'INT', 'unsigned' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('barang_id', 'barang', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('barang_log', true);

        /**
         * Table: transfer (header)
         */
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'branch_asal'  => ['type' => 'INT', 'unsigned' => true],
            'branch_tujuan'=> ['type' => 'INT', 'unsigned' => true],
            'user_id'      => ['type' => 'INT', 'unsigned' => true],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('branch_asal', 'branches', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('branch_tujuan', 'branches', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('transfer', true);

        /**
         * Table: transfer_detail (items)
         */
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'transfer_id' => ['type' => 'INT', 'unsigned' => true],
            'barang_id'   => ['type' => 'INT', 'unsigned' => true],
            'jumlah'      => ['type' => 'INT', 'default' => 0],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('transfer_id', 'transfer', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('barang_id', 'barang', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('transfer_detail', true);
    }

    public function down()
    {
        $this->forge->dropTable('transfer_detail', true);
        $this->forge->dropTable('transfer', true);
        $this->forge->dropTable('barang_log', true);
        $this->forge->dropTable('barang', true);
        $this->forge->dropTable('users', true);
        $this->forge->dropTable('branches', true);
    }
}
