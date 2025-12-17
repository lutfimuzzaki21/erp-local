<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddBranchIdToDetailPenjualan extends Migration
{
    public function up()
    {
        $fields = [
            'branch_id' => ['type'=>'int','null'=>false]
        ];
        $this->forge->addColumn('detail_penjualan', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('detail_penjualan', 'branch_id');
    }
}
