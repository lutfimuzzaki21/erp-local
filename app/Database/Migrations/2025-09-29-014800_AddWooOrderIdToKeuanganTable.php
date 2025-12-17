<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddWooOrderIdToKeuanganTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('keuangan', [
            'woo_order_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
                'after' => 'keterangan'
            ]
        ]);

        // Add index for woo_order_id
        $this->forge->addKey('woo_order_id');
    }

    public function down()
    {
        $this->forge->dropColumn('keuangan', 'woo_order_id');
    }
}