<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class MakeBarangKategoriIdNullable extends Migration
{
    public function up()
    {
        // Make kategori_id column nullable and remove foreign key constraint
        $this->forge->dropForeignKey('barang', 'barang_kategori_id_foreign');

        $fields = [
            'kategori_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
                'comment' => 'Deprecated - use barang_kategori pivot table instead'
            ]
        ];

        $this->forge->modifyColumn('barang', $fields);
    }

    public function down()
    {
        // Revert: make kategori_id not nullable and add back foreign key
        $fields = [
            'kategori_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => false
            ]
        ];

        $this->forge->modifyColumn('barang', $fields);
        $this->forge->addForeignKey('kategori_id', 'kategori', 'id', 'CASCADE', 'CASCADE');
    }
}