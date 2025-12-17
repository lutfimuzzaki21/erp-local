<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPhotoLinksToBarangTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('barang', [
            'photo_links' => [
                'type' => 'TEXT',
                'null' => true,
                'comment' => 'JSON array of Google Drive photo links for content creators'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('barang', 'photo_links');
    }
}