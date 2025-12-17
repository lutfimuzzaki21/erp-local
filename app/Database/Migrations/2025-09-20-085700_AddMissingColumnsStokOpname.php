<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddMissingColumnsStokOpname extends Migration
{
    public function up()
    {
        // Tambah kolom yang hilang ke tabel stok_opname
        $fields = [
            'requested_by' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'approved_at'
            ],
            'requested_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'requested_by'
            ],
            'rejected_by' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'requested_at'
            ],
            'rejected_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'rejected_by'
            ],
            'rejection_reason' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'rejected_at'
            ]
        ];

        $this->forge->addColumn('stok_opname', $fields);

        // Update status enum untuk menambah status baru
        $this->db->query("ALTER TABLE stok_opname MODIFY COLUMN status ENUM('draft', 'pending_approval', 'approved', 'rejected', 'cancelled') DEFAULT 'draft'");

        // Tambah foreign key untuk requested_by dan rejected_by
        $this->forge->addForeignKey('requested_by', 'users', 'id', 'SET NULL', 'SET NULL', 'stok_opname');
        $this->forge->addForeignKey('rejected_by', 'users', 'id', 'SET NULL', 'SET NULL', 'stok_opname');
    }

    public function down()
    {
        // Remove foreign keys
        $this->forge->dropForeignKey('stok_opname', 'stok_opname_requested_by_foreign');
        $this->forge->dropForeignKey('stok_opname', 'stok_opname_rejected_by_foreign');

        // Remove kolom yang ditambahkan
        $this->forge->dropColumn('stok_opname', [
            'requested_by', 'requested_at', 'rejected_by', 
            'rejected_at', 'rejection_reason'
        ]);

        // Kembalikan status enum ke semula
        $this->db->query("ALTER TABLE stok_opname MODIFY COLUMN status ENUM('draft', 'approved', 'cancelled') DEFAULT 'draft'");
    }
}