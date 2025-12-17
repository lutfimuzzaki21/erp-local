<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateAuthTables extends Migration
{
    public function up()
    {
        // roles
        $this->forge->addField([
            'id'          => ['type'=>'INT','constraint'=>20,'unsigned'=>true,'auto_increment'=>true],
            'name'        => ['type'=>'VARCHAR','constraint'=>50],
            'description' => ['type'=>'TEXT','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('name');
        $this->forge->createTable('roles', true);

        // branches (cabang/toko)
        $this->forge->addField([
            'id'      => ['type'=>'INT','constraint'=>20,'unsigned'=>true,'auto_increment'=>true],
            'name'    => ['type'=>'VARCHAR','constraint'=>100],
            'address' => ['type'=>'TEXT','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('name');
        $this->forge->createTable('branches', true);

        // plants (site produksi)
        $this->forge->addField([
            'id'       => ['type'=>'INT','constraint'=>20,'unsigned'=>true,'auto_increment'=>true],
            'name'     => ['type'=>'VARCHAR','constraint'=>100],
            'location' => ['type'=>'TEXT','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('name');
        $this->forge->createTable('plants', true);

        // users
        $this->forge->addField([
            'id'            => ['type'=>'INT','constraint'=>20,'unsigned'=>true,'auto_increment'=>true],
            'username'      => ['type'=>'VARCHAR','constraint'=>100],
            'password_hash' => ['type'=>'VARCHAR','constraint'=>255],
            'role_id'       => ['type'=>'INT','constraint'=>20,'unsigned'=>true],
            'branch_id'     => ['type'=>'INT','constraint'=>20,'unsigned'=>true,'null'=>true],
            'plant_id'      => ['type'=>'INT','constraint'=>20,'unsigned'=>true,'null'=>true],
            'active'        => ['type'=>'TINYINT','constraint'=>1,'default'=>1],
            // pakai TIMESTAMP agar aman di MySQL/MariaDB lama
            'created_at'    => ['type'=>'TIMESTAMP','null'=>false,'default'=>new RawSql('CURRENT_TIMESTAMP')],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('username');
        // foreign keys
        $this->forge->addForeignKey('role_id','roles','id','CASCADE','RESTRICT');
        $this->forge->addForeignKey('branch_id','branches','id','SET NULL','RESTRICT');
        $this->forge->addForeignKey('plant_id','plants','id','SET NULL','RESTRICT');
        $this->forge->createTable('users', true);
    }

    public function down()
    {
        $this->forge->dropTable('users', true);
        $this->forge->dropTable('plants', true);
        $this->forge->dropTable('branches', true);
        $this->forge->dropTable('roles', true);
    }
}
