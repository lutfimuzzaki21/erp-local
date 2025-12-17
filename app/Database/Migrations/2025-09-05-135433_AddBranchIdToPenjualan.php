<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddBranchIdToPenjualan extends Migration
{
    public function up()
    {
        $fields = [
            'branch_id' => ['type'=>'int','null'=>false]
        ];
        $this->forge->addColumn('keranjang_penjualan', $fields);
        $this->forge->addColumn('riwayat_penjualan', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('keranjang_penjualan', 'branch_id');
        $this->forge->dropColumn('riwayat_penjualan', 'branch_id');
    }
}
