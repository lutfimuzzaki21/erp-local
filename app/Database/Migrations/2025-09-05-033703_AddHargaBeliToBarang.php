<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddHargaBeliToBarang extends Migration
{
    public function up()
    {
        $this->forge->addColumn('barang', [
            'harga_beli' => [
                'type'       => 'BIGINT',
                'constraint' => 20,
                'null'       => true,
                'after'      => 'harga_jual'
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('barang', 'harga_beli');
    }
}
