<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBarang extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'jenis_barang'  => ['type'=>'ENUM("master","variasi","single")','default'=>'single'],
            'parent_id'     => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'null'=>true],
            'msku'          => ['type'=>'VARCHAR','constraint'=>20,'unique'=>true],
            'sku'           => ['type'=>'VARCHAR','constraint'=>20,'unique'=>true],
            'nama'          => ['type'=>'VARCHAR','constraint'=>150],
            'kategori_id'   => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'jenis_id'      => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'supplier_id'   => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'null'=>true],
            'sku_supplier'  => ['type'=>'VARCHAR','constraint'=>100,'null'=>true],
            'warna_id'      => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'null'=>true],
            'ukuran_id'     => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'null'=>true],
            'deskripsi'     => ['type'=>'TEXT','null'=>true],
            'berat'         => ['type'=>'INT','constraint'=>11,'default'=>500],
            'panjang'       => ['type'=>'INT','constraint'=>11,'default'=>40],
            'lebar'         => ['type'=>'INT','constraint'=>11,'default'=>30],
            'tinggi'        => ['type'=>'INT','constraint'=>11,'default'=>10],
            'tags'          => ['type'=>'VARCHAR','constraint'=>255,'null'=>true],
            'harga_jual'    => ['type'=>'DECIMAL','constraint'=>'15,2','default'=>0],
            'foto'          => ['type'=>'VARCHAR','constraint'=>255,'null'=>true],
            'stok'          => ['type'=>'INT','constraint'=>11,'default'=>0],
            'hidden'        => ['type'=>'TINYINT','constraint'=>1,'default'=>0],
            'created_at'    => ['type'=>'DATETIME','null'=>true],
            'updated_at'    => ['type'=>'DATETIME','null'=>true],
        ]);

        $this->forge->addKey('id', true);

        // foreign keys
        $this->forge->addForeignKey('parent_id', 'barang', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('kategori_id', 'kategori', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('jenis_id', 'jenis', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('supplier_id', 'supplier', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('warna_id', 'warna', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('ukuran_id', 'ukuran', 'id', 'SET NULL', 'CASCADE');

        $this->forge->createTable('barang', true, ['ENGINE'=>'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('barang', true);
    }
}
