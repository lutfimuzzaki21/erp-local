<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddWooCommerceIdToKategoriTable extends Migration
{
    public function up()
    {
        // Check if column already exists to avoid errors
        $fields = $this->db->getFieldNames('kategori');
        if (!in_array('woocommerce_id', $fields)) {
            $this->forge->addColumn('kategori', [
                'woocommerce_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => true,
                    'after' => 'nama',
                    'comment' => 'ID kategori dari WooCommerce'
                ]
            ]);
        }
    }

    public function down()
    {
        // Check if column exists before dropping
        $fields = $this->db->getFieldNames('kategori');
        if (in_array('woocommerce_id', $fields)) {
            $this->forge->dropColumn('kategori', 'woocommerce_id');
        }
    }
}
