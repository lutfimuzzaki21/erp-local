<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class MigrateExistingKategoriToPivotTable extends Migration
{
    public function up()
    {
        // Migrate existing kategori_id from barang table to barang_kategori pivot table
        $barangWithKategori = $this->db->table('barang')
            ->select('id, kategori_id')
            ->where('kategori_id IS NOT NULL')
            ->get()
            ->getResultArray();

        if (!empty($barangWithKategori)) {
            $data = [];
            foreach ($barangWithKategori as $barang) {
                $data[] = [
                    'barang_id' => $barang['id'],
                    'kategori_id' => $barang['kategori_id']
                ];
            }

            $this->db->table('barang_kategori')->insertBatch($data);
        }
    }

    public function down()
    {
        // Remove all data from barang_kategori table
        $this->db->table('barang_kategori')->truncate();
    }
}